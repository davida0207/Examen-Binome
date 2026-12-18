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
