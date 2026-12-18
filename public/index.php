<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;
use Bungalows\Tarification;
use Bungalows\Remises;
use Bungalows\Taxe;
use Bungalows\Acompte;
use Bungalows\Annulation;
use Bungalows\RechercheDates;
use Bungalows\Dates;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

/**
 * Affiche la page. Variables transmises à la vue (toutes facultatives) :
 *   saisie    : tableau des champs du formulaire, pour les réafficher
 *   resultat  : ['erreurs' => [textes], 'lignes' => [[libellé, valeur], ...],
 *                'detail' => [[nuit, prix], ...], 'reservable' => true|false]
 *   message   : ['type' => 'ok' | 'erreur', 'texte' => '...']
 */
function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

/** Lit les champs du formulaire de demande de séjour. */
function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
        'nombre_nuits' => (int) ($d->nombre_nuits ?? 0),
        'date_debut' => (string) ($d->date_debut ?? ''),
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /reserver', function () {
    $db = Base::ouvrir();
    $demande = demande();
    $jour = jourDuFormulaire();

    // Récupérer le bungalow
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    if (!$bungalow) {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Numéro de bungalow inexistant'],
            'saisie' => $demande,
        ]);
        return;
    }

    // Validation de la demande (R1, R3, R4)
    $refus = Validation::validerDemande($demande, $jour, $bungalow);

    if (!empty($refus)) {
        page([
            'resultat' => ['erreurs' => $refus],
            'saisie' => $demande,
        ]);
        return;
    }

    // R2 : Controle de disponibilite
    $refusDisponibilite = [];
    if (!Disponibilite::estDisponible($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
        $refusDisponibilite[] = 'Bungalow occupe sur cette periode';
    }

    // R7 : Controle du sejour minimal
    $refusSejourMinimal = Tarification::sejourMinimal($demande['arrivee'], $demande['depart']);
    if ($refusSejourMinimal !== null) {
        $refusDisponibilite[] = $refusSejourMinimal;
    }

    if (!empty($refusDisponibilite)) {
        page([
            'resultat' => ['erreurs' => $refusDisponibilite],
            'saisie' => $demande,
        ]);
        return;
    }

    // Calcul du devis complet (R5, R6, R8 a R12)
    $nuits = Tarification::detailNuits($bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
    $sousTotal = array_sum($nuits);
    $nombreNuits = count($nuits);

    $remiseDuree = Remises::remiseLongueDuree($nombreNuits);
    $remiseFidelite = Remises::remiseFidelite($db, $demande['email'], $jour, array_keys($nuits));
    $remiseChoisie = Remises::remiseLaPlusForte($remiseDuree, $remiseFidelite);

    $remiseMontant = 0;
    if ($remiseChoisie !== null) {
        $remiseMontant = Remises::calculerRemise($sousTotal, $remiseChoisie['pourcentage']);
    }

    $net = $sousTotal - $remiseMontant;
    $taxe = Taxe::calculerTaxe($demande['adultes'], $nombreNuits);
    $acompte = Acompte::calculerAcompte($net, $demande['arrivee'], $jour);

    // R15 : Transaction pour la reservation (verrouillage des le debut)
    try {
        $db->exec('BEGIN IMMEDIATE');

        // Re-verifier la disponibilite dans la transaction
        if (!Disponibilite::estDisponible($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
            $db->exec('ROLLBACK');
            page([
                'message' => ['type' => 'erreur', 'texte' => 'Bungalow occupe (double reservation evitee)'],
                'saisie' => $demande,
            ]);
            return;
        }

        // Insertion de la reservation
        $stmt = $db->prepare("
            INSERT INTO reservation (
                id_bungalow, nom_client, email, arrivee, depart,
                adultes, enfants, statut, net, taxe, verse, cree_le
            ) VALUES (?, ?, ?, ?, ?, ?, ?, 'CONFIRMEE', ?, ?, ?, ?)
        ");
        $stmt->execute([
            $demande['id_bungalow'],
            $demande['nom_client'],
            $demande['email'],
            $demande['arrivee'],
            $demande['depart'],
            $demande['adultes'],
            $demande['enfants'],
            $net,
            $taxe,
            $acompte,
            $jour,
        ]);

        $db->exec('COMMIT');

        page([
            'message' => ['type' => 'ok', 'texte' => 'Reservation enregistree avec succes'],
            'saisie' => $demande,
        ]);
    } catch (Exception $e) {
        $db->exec('ROLLBACK');
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Erreur lors de la reservation'],
            'saisie' => $demande,
        ]);
    }
});

Flight::route('POST /devis', function () {
    $db = Base::ouvrir();
    $demande = demande();
    $jour = jourDuFormulaire();

    // Récupérer le bungalow
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    if (!$bungalow) {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Numéro de bungalow inexistant'],
            'saisie' => $demande,
        ]);
        return;
    }

    // Validation de la demande (R1, R3, R4)
    $refus = Validation::validerDemande($demande, $jour, $bungalow);

    if (!empty($refus)) {
        page([
            'resultat' => ['erreurs' => $refus],
            'saisie' => $demande,
        ]);
    } else {
        // R2 : Controle de disponibilite (seulement si la demande est valide)
        $refusDisponibilite = [];
        if (!Disponibilite::estDisponible($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
            $refusDisponibilite[] = 'Bungalow occupe sur cette periode';
        }

        // R7 : Controle du sejour minimal (seulement si la demande est valide)
        $refusSejourMinimal = Tarification::sejourMinimal($demande['arrivee'], $demande['depart']);
        if ($refusSejourMinimal !== null) {
            $refusDisponibilite[] = $refusSejourMinimal;
        }

        if (!empty($refusDisponibilite)) {
            page([
                'resultat' => ['erreurs' => $refusDisponibilite],
                'saisie' => $demande,
            ]);
        } else {
            // R5, R6 : Calcul du devis (tarification de base)
            $nuits = Tarification::detailNuits($bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
            $sousTotal = array_sum($nuits);
            $nombreNuits = count($nuits);

            // R8, R9, R10 : Remises
            $remiseDuree = Remises::remiseLongueDuree($nombreNuits);
            $remiseFidelite = Remises::remiseFidelite($db, $demande['email'], $jour, array_keys($nuits));
            $remiseChoisie = Remises::remiseLaPlusForte($remiseDuree, $remiseFidelite);

            $remiseMontant = 0;
            $remiseTexte = 'aucune';
            if ($remiseChoisie !== null) {
                $remiseMontant = Remises::calculerRemise($sousTotal, $remiseChoisie['pourcentage']);
                $remiseTexte = $remiseChoisie['type'] . ' ' . $remiseChoisie['pourcentage'] . '% : ' . $remiseMontant . ' Ar';
            }

            $net = $sousTotal - $remiseMontant;

            // R11 : Taxe de sejour
            $taxe = Taxe::calculerTaxe($demande['adultes'], $nombreNuits);

            // R12 : Acompte
            $acompte = Acompte::calculerAcompte($net, $demande['arrivee'], $jour);
            $total = $net + $taxe;

            // Affichage du devis complet
            $lignes = [
                ['Nombre de nuits', $nombreNuits],
                ['Sous-total', $sousTotal . ' Ar'],
                ['Remise', $remiseTexte],
                ['Net', $net . ' Ar'],
                ['Taxe de sejour', $taxe . ' Ar'],
                ['Total', $total . ' Ar'],
                ['Acompte', $acompte . ' Ar'],
            ];

            $detail = [];
            foreach ($nuits as $date => $prix) {
                $detail[] = [$date, $prix . ' Ar'];
            }

            page([
                'resultat' => [
                    'lignes' => $lignes,
                    'detail' => $detail,
                    'reservable' => true,
                ],
                'saisie' => $demande,
            ]);
        }
    }
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

// Bonus A : Prochaine arrivée libre
Flight::route('POST /recherche', function () {
    $db = Base::ouvrir();
    $demande = demande();

    // Récupérer le bungalow
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    if (!$bungalow) {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Numéro de bungalow inexistant'],
            'saisie' => $demande,
        ]);
        return;
    }

    $nombreNuits = (int) ($demande['nombre_nuits'] ?? 3);
    $dateDebut = $demande['date_debut'] ?? date('Y-m-d');

    // Chercher la prochaine arrivée libre
    $prochaineArrivee = RechercheDates::prochaineArriveeLibre(
        $db,
        $demande['id_bungalow'],
        $nombreNuits,
        $dateDebut
    );

    if ($prochaineArrivee !== null) {
        $dateDepart = Dates::ajouter($prochaineArrivee, $nombreNuits);
        $lignes = [
            ['Première arrivée libre', $prochaineArrivee],
            ['Départ correspondant', $dateDepart],
            ['Nombre de nuits', (string) $nombreNuits],
        ];
        page([
            'resultat' => ['lignes' => $lignes],
            'saisie' => $demande,
        ]);
    } else {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Aucune date libre trouvée dans l\'horizon d\'un an'],
            'saisie' => $demande,
        ]);
    }
});

Flight::route('POST /annuler/@id', function ($id) {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();

    // Récupérer la réservation
    $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
    $stmt->execute([$id]);
    $reservation = $stmt->fetch();

    if (!$reservation) {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Réservation inconnue'],
        ]);
        return;
    }

    // Vérifier que la réservation n'est pas déjà annulée
    if ($reservation['statut'] === 'ANNULEE') {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Réservation déjà annulée'],
        ]);
        return;
    }

    // Vérifier que la date d'annulation n'est pas égale ou postérieure au départ
    if ($jour >= $reservation['depart']) {
        page([
            'message' => ['type' => 'erreur', 'texte' => 'Séjour terminé, annulation impossible'],
        ]);
        return;
    }

    // Calculer la pénalité (R13, R14)
    $penalite = Annulation::penalite($jour, $reservation['arrivee'], $reservation['net']);
    $remboursement = Annulation::calculerRemboursement($reservation['verse'], $penalite['montant']);

    // Mettre à jour la réservation (suppression logique)
    $stmt = $db->prepare('UPDATE reservation SET statut = ?, penalite = ?, remboursement = ?, annulee_le = ? WHERE id = ?');
    $stmt->execute([
        'ANNULEE',
        $penalite['montant'],
        $remboursement['remboursement'],
        $jour,
        $id,
    ]);

    // Afficher le résultat
    $lignes = [
        ['Net', number_format($reservation['net'], 0, ' ', ' ') . ' Ar'],
        ['Versé', number_format($reservation['verse'], 0, ' ', ' ') . ' Ar'],
        ['Pénalité (' . $penalite['pourcentage'] . '%)', number_format($penalite['montant'], 0, ' ', ' ') . ' Ar'],
        ['Remboursement', number_format($remboursement['remboursement'], 0, ' ', ' ') . ' Ar'],
        ['Reste dû', number_format($remboursement['reste_du'], 0, ' ', ' ') . ' Ar'],
    ];

    page([
        'message' => ['type' => 'ok', 'texte' => 'Réservation annulée'],
        'resultat' => ['lignes' => $lignes],
    ]);
});

Flight::start();
