# Notes du binome

**Binome :** RAKOTOARIMANANA Davida Fiderana  ETU004037 (A) et RAOLIARISOA Hanitriniaina Larissa ETU004220 (B)
**Groupe / classe :** A / P-18

## Repartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilite (R2) |
| 2 | Saisons, week-end, sejour minimal (R5 a R7) | Remises, taxe, acompte (R8 a R12) |
| 3 | Annulation (R13, R14) | Reservation sure (R9, R15) |

## Architecture choisie

Classes creees dans `src/` et role de chacune (une ligne par classe).

- Base.php : connexion SQLite (fourni)
- Dates.php : outils de dates (fourni)
- Disponibilite.php : verification de disponibilite d'un bungalow (R2) avec une seule requete SQL, peut ignorer une reservation precise
- Validation : Validation de la demande (R1, R3, R4)
- Tarification : Calcul du prix des nuits, saisons, week-end, sejour minimal (R5, R6, R7)
- Remises : Remises de longue duree (R8), fidelite (R9), choix de la plus forte (R10)
- Taxe : Calcul de la taxe de sejour (R11)
- Acompte : Calcul de l'acompte (R12)

**Noms de methodes convenus (Niveau 2) :**

Pour Davida (R5, R6, R7) :
- Tarification::coefficientSaison(string $date): int - Retourne 100 (basse), 120 (moyenne) ou 150 (haute)
- Tarification::estWeekend(string $date): bool - Retourne true si la date est un vendredi ou samedi
- Tarification::prixNuit(int $base, string $date): int - Calcule le prix d'une nuit (base x saison% x week-end% / 10 000)
- Tarification::detailNuits(int $base, string $arrivee, string $depart): array - Retourne un tableau de prix par nuit
- Tarification::sejourMinimal(string $arrivee, string $depart): ?string - Retourne null si OK, sinon message de refus

Pour Larissa (R8 a R12) :
- Remises::remiseLongueDuree(int $nombreNuits): ?array - Retourne ['type' => 'longue duree', 'pourcentage' => X] ou null
- Remises::remiseFidelite(PDO $db, string $email, string $dateDuJour, array $nuits): ?array - Retourne ['type' => 'fidelite', 'pourcentage' => X] ou null
- Remises::remiseLaPlusForte(?array $remise1, ?array $remise2): ?array - Choisit la remise la plus forte (longue duree en cas d'egalite)
- Remises::calculerRemise(int $sousTotal, int $pourcentage): int - Calcule le montant de la remise arrondi
- Taxe::calculerTaxe(int $adultes, int $nombreNuits): int - 2 000 Ar par adulte et par nuit, max 7 nuits
- Acompte::calculerAcompte(int $net, string $arrivee, string $dateDuJour): int - 30% du net arrondi au millier superieur, ou net entier si arrivee < 7 jours

## Tableau de chevauchement (Niveau 1)

| Periode 1 | Periode 2 | Chevauchement ? |
|---|---|---|
| 10 -> 14 janvier | 14 -> 16 janvier | non |
| 10 -> 14 janvier | 13 -> 15 janvier | oui |
| 10 -> 20 janvier | 12 -> 13 janvier | oui |
| 10 -> 12 janvier | 10 -> 12 janvier | oui |

## Cas limites reperes (au moins 5)

| N° | Exigence | Cas limite | Decision prise | Comment verifie |
|---|---|---|---|---|
| 1 | R1 | Date invalide : 30 février 2027 | Refus "Date d'arrivée invalide" | Test avec curl ou modification du formulaire HTML |
| 2 | R3 | Capacité : 2 adultes + 3 enfants dans bungalow 2 places (2 + ceil(3/2) = 4 > 2) | Refus "Capacité dépassée : 4 places pour 2" | Formulaire Vanille 2 adultes/3 enfants |
| 3 | R4 | Arrivée dans le passé : date du jour 2026-12-18, arrivée 2026-12-10 | Refus "L'arrivée ne peut pas être dans le passé" | Formulaire avec date antérieure à la date du jour simulée |
| 4 | R4 | Séjour de 30 nuits exactement (limite maximale) | Accepté (<= 30) | Calculer nuits entre deux dates séparées de 30 jours |
| 5 | R2 | Arrivée le jour d'un départ : départ 14 janvier, arrivée 14 janvier | Accepté (ne se chevauchent pas) | Condition arrivee < depart ET :arrivee < depart = 14 < 14 = faux |

## Table de decision de l'annulation

| Jours avant l'arrivee | Hors haute saison | Haute saison | Penalite (% du net) |
|---|---|---|---|
| 14 ou plus | 14 ou plus | 28 ou plus | 0 % |
| 7 a 13 | 7 a 13 | 14 a 27 | 30 % |
| 2 a 6 | 2 a 6 | 4 a 13 | 70 % |
| 0 ou 1, ou arrivee depassee | 0 ou 1 | 0 a 3 | 100 % |

## Reponses aux questions

1. Condition unique a deux comparaisons pour le chevauchement de deux periodes [arrivee1, depart1[ et [arrivee2, depart2[ :
   `arrivee1 < depart2 ET arrivee2 < depart1`
   Cette condition couvre les quatre cas du tableau.

2. La disponibilite doit accepter une arrivee le jour d'un depart car :
   - Le jour du depart n'est pas une nuit (un client ne dort pas le jour de son depart)
   - Dans la vie reelle : un client qui part le 14 janvier a 11h peut laisser la chambre propre pour un autre client qui arrive le 14 janvier a 15h
   - Cela permet une meilleure utilisation du bungalow (pas de jour vide inutile)
   - Le nettoyage peut se faire entre le depart et l'arrivee

3. Difference entre "non cumulable" (R10) et "non applicable" (R9) :
   - Non cumulable (R10) : les deux remises existent mais on ne peut pas les appliquer ensemble, on choisit la plus forte (exemple C : remise de fidelite 8% existe mais la remise de longue duree 10% est plus forte, donc on applique celle-la)
   - Non applicable (R9) : la remise de fidelite n'existe pas du tout dans certaines conditions (exemple E : haute saison, donc la remise de fidelite est totalement desactivee)

4. Pourquoi la taxe est de 28 000 Ar pour 14 nuits dans l'exemple F :
   - La taxe de sejour est de 2 000 Ar par adulte et par nuit, mais uniquement sur les 7 premieres nuits
   - 2 adultes x 2 000 Ar x 7 nuits = 28 000 Ar
   - Les nuits au-dela de la 7eme ne sont pas taxees

5. Une arrivee le 14 juillet 2027 (saison moyenne) et une arrivee le 15 juillet 2027 (haute saison), annulees 13 jours avant, ont des penalites differentes (30 % et 70 %) :
   - Le 14 juillet est en saison moyenne (120 %), donc les seuils normaux s'appliquent : 7 a 13 jours avant = 30 % de penalite.
   - Le 15 juillet est en haute saison (150 %), donc les seuils sont doubles (R14) : 13 jours avant en haute saison equivalent a 4 a 13 jours hors haute saison = 70 % de penalite.

6. Pourquoi supprimer la ligne (DELETE) serait une erreur pour la gerante :
   - Perte de l'historique des annulations (penalite appliquee, remboursement verse).
   - Perte de l'historique des clients (qui a annule, quand, pour quel montant), utile pour la fidelisation et le suivi.

7. Sequence d'evenements qui produit une double reservation entre la verification et l'insertion :
   - Client A et Client B envoient une demande de reservation en meme temps pour le meme bungalow
   - Temps T1 : Client A verifie la disponibilite (0 conflits) mais n'insere pas encore
   - Temps T2 : Client B verifie la disponibilite (0 conflits) car Client A n'a pas encore insere
   - Temps T3 : Client A insere sa reservation
   - Temps T4 : Client B insere sa reservation
   - Resultat : deux reservations pour la meme periode (double reservation)
   
   Pourquoi BEGIN IMMEDIATE l'empeche :
   - BEGIN IMMEDIATE verrouille la base en ecriture des le debut de la transaction
   - Si Client A commence sa transaction avec BEGIN IMMEDIATE, Client B est bloque des la tentative de verifier
   - Client B attend que Client A termine (COMMIT ou ROLLBACK)
   - Quand Client B peut verifier, la reservation de Client A est deja visible (1 conflit)
   - Client B voit que le bungalow est occupe et refuse la demande

## Bogue le plus instructif

**Symptôme :** La méthode `validerDuree` dans Validation.php est appelée avec 3 paramètres (arrivee, depart, adultes) mais ne prend que 2 paramètres (arrivee, depart). Le paramètre adultes n'est pas utilisé.

**Cause :** Une erreur de signature de méthode lors de l'écriture du code. La méthode ne vérifie que la durée, pas le nombre d'adultes, donc le paramètre est inutile.

**Correction :** Supprimer le paramètre inutile dans l'appel ligne 24 : `$refusDuree = self::validerDuree($demande['arrivee'], $demande['depart']);`

## Captures d'ecran

Les captures d'ecran sont disponibles dans le dossier `capturesEcran/` :
- devis.png : Calcul d'un devis (Vanille, 4-7 fevrier 2027)
- devis-details.png : Details nuit par nuit du devis
- refus-bungalow-occupe.png : Refus pour indisponibilite (Ylang, 14-16 janvier 2027)
- reservation-succes.png : Reservation enregistree avec succes
- resa.png : Liste des reservations
- annulation-reservation.png : Annulation d'une reservation (refus pour sejour termine)

## Bonus A : Prochaine arrivee libre

Classe ajoutee : `RechercheDates.php`
- Methode : `RechercheDates::prochaineArriveeLibre(PDO $db, int $idBungalow, int $nombreNuits, string $dateDebut): ?string`
- Fonction : Cherche la premiere date d'arrivee a partir de laquelle un nombre de nuits est libre (horizon d'un an)
- Route ajoutee : `POST /recherche` dans `public/index.php`
- Formulaire ajoute dans `app/views/accueil.php`

## Bonus B : Declencheur SQL

Fichier cree : `bonus-declencheur.sql`
- Trigger : `avant_insertion_reservation` (BEFORE INSERT sur table reservation)
- Fonction : Refuse l'insertion d'une reservation CONFIRMEE qui chevauche une autre reservation CONFIRMEE ou une fermeture
- Message d'erreur : "CHEVAUCHEMENT"
- Condition : Le trigger s'applique uniquement quand NEW.statut = 'CONFIRMEE'

Script de test : `test-trigger.php`
- Test 1 : INSERT sans chevauchement → reussi
- Test 2 : INSERT avec chevauchement → refuse avec "CHEVAUCHEMENT"
- Test 3 : INSERT avec statut ANNULEE → reussi (trigger ignore)

**Question bonus :** Le declencheur ne rend pas BEGIN IMMEDIATE inutile car :
- Le trigger s'execute pendant l'INSERT, APRES que la transaction a commence
- Deux clients peuvent encore commencer leur transaction simultanement, verifier la disponibilite (sans trigger car pas encore d'INSERT), puis faire l'INSERT en meme temps
- BEGIN IMMEDIATE verrouille la base des le debut de la transaction, ce qui empeche la situation de concurrence avant meme l'INSERT
