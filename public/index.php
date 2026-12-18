<?php
declare(strict_types=1);

// Lancer : php -S localhost:8000 -t public   (depuis le dossier du projet)
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Annulation;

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
    ];
}

/** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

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
        // Pour l'instant, juste "demande acceptable"
        // Le contrôle de disponibilité (R2) sera ajouté par Larissa
        page([
            'message' => ['type' => 'ok', 'texte' => 'Demande acceptable'],
            'saisie' => $demande,
        ]);
    }
});

// À AJOUTER PAR VOUS (voir tp-etudiant.md) :
//   POST /reserver       enregistre la réservation
//   POST /annuler/@id    annule une réservation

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
