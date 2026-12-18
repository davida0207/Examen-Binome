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

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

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

## Bogue le plus instructif

Cinq lignes : le symptome, la cause, la correction.
