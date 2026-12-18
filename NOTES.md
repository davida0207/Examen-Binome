# Notes du binôme

**Binôme :** RAKOTOARIMANANA Davida Fiderana (A) et Prénom NOM (B)
**Groupe / classe :** A / P-18

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Validation` : Validation de la demande (R1, R3, R4)
- `Tarification` : Calcul du prix des nuits, saisons, week-end, séjour minimal (R5, R6, R7)

**Noms de méthodes convenus (Niveau 2) :**

Pour Davida (R5, R6, R7) :
- `Tarification::coefficientSaison(string $date): int` - Retourne 100 (basse), 120 (moyenne) ou 150 (haute)
- `Tarification::estWeekend(string $date): bool` - Retourne true si la date est un vendredi ou samedi
- `Tarification::prixNuit(int $base, string $date): int` - Calcule le prix d'une nuit (base × saison% × week-end% / 10 000)
- `Tarification::detailNuits(int $base, string $arrivee, string $depart): array` - Retourne un tableau de prix par nuit
- `Tarification::sejourMinimal(string $arrivee, string $depart): ?string` - Retourne null si OK, sinon message de refus

Pour Larissa (R8 à R12) :
- `Remises::remiseLongueDuree(int $nombreNuits): ?array` - Retourne ['type' => 'longue durée', 'pourcentage' => X] ou null
- `Remises::remiseFidelite(PDO $db, string $email, string $dateDuJour, array $nuits): ?array` - Retourne ['type' => 'fidélité', 'pourcentage' => X] ou null
- `Remises::remiseLaPlusForte(?array $remise1, ?array $remise2): ?array` - Choisit la remise la plus forte (longue durée en cas d'égalité)
- `Remises::calculerRemise(int $sousTotal, int $pourcentage): int` - Calcule le montant de la remise arrondi
- `Taxe::calculerTaxe(int $adultes, int $nombreNuits): int` - 2 000 Ar par adulte et par nuit, max 7 nuits
- `Acompte::calculerAcompte(int $net, string $arrivee, string $dateDuJour): int` - 30% du net arrondi au millier supérieur, ou net entier si arrivée < 7 jours

## Tableau de chevauchement (Niveau 1)

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | non |
| 10 → 14 janvier | 13 → 15 janvier | oui |
| 10 → 20 janvier | 12 → 13 janvier | oui |
| 10 → 12 janvier | 10 → 12 janvier | oui |

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. Condition unique à deux comparaisons pour le chevauchement de deux périodes [arrivee1, depart1[ et [arrivee2, depart2[ :
   `arrivee1 < depart2 ET arrivee2 < depart1`
   Cette condition couvre les quatre cas du tableau. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
