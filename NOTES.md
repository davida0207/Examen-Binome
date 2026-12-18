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
| 1 | | | | |

## Table de decision de l'annulation

| Jours avant l'arrivee | Hors haute saison | Haute saison | Penalite (% du net) |
|---|---|---|---|
| 14 ou plus | 14 ou plus | 28 ou plus | 0 % |
| 7 a 13 | 7 a 13 | 14 a 27 | 30 % |
| 2 a 6 | 2 a 6 | 4 a 13 | 70 % |
| 0 ou 1, ou arrivee depassee | 0 ou 1 | 0 a 3 | 100 % |

## Reponses aux questions

1. Condition unique à deux comparaisons pour le chevauchement de deux périodes [arrivee1, depart1[ et [arrivee2, depart2[ :
   `arrivee1 < depart2 ET arrivee2 < depart1`
   Cette condition couvre les quatre cas du tableau. 

5. Une arrivée le 14 juillet 2027 (saison moyenne) et une arrivée le 15 juillet 2027 (haute saison), annulées 13 jours avant, ont des pénalités différentes (30 % et 70 %) :
   - Le 14 juillet est en saison moyenne (120 %), donc les seuils normaux s'appliquent : 7 à 13 jours avant = 30 % de pénalité.
   - Le 15 juillet est en haute saison (150 %), donc les seuils sont doublés (R14) : 13 jours avant en haute saison équivalent à 4 à 13 jours hors haute saison = 70 % de pénalité.

6. Pourquoi supprimer la ligne (DELETE) serait une erreur pour la gérante :
   - Perte de l'historique des annulations (pénalité appliquée, remboursement versé).
   - Perte de l'historique des clients (qui a annulé, quand, pour quel montant), utile pour la fidélisation et le suivi. 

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

Cinq lignes : le symptome, la cause, la correction.
