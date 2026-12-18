# Notes du binome

**Binôme :** RAKOTOARIMANANA Davida Fiderana  ETU004037 (A) et RAOLIARISOA Hanitriniaina Larissa ETU004220 (B)
**Groupe / classe :** A / P-18

## Repartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5 à R7) | Remises, taxe, acompte (R8 à R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes creees dans `src/` et role de chacune (une ligne par classe).

- Base.php : connexion SQLite (fourni)
- Dates.php : outils de dates (fourni)
- Disponibilite.php : verification de disponibilite d'un bungalow (R2) avec une seule requete SQL, peut ignorer une reservation precise
- Validation.php : validation de la demande (R1, R3, R4) - Davida
- Tarification.php : calcul du prix des nuits (R5, R6) et sejour minimal (R7) - Davida
  - methode prixNuit(string $date, int $prixBase) : int
  - methode saison(string $date) : int (100, 120 ou 150)
  - methode estWeekend(string $date) : bool
  - methode sejourMinimal(array $nuits) : int (1, 3 ou 5)
- Remises.php : remises de longue duree (R8), fidelite (R9), non-cumul (R10) - Larissa
  - methode remiseLongueDuree(int $nombreNuits) : int (0, 10 ou 15)
  - methode remiseFidelite(PDO $db, string $email, string $dateJour, array $nuits) : int (0, 5 ou 8)
  - methode remiseLaPlusForte(int $remiseDuree, int $remiseFidelite) : array [type, pourcentage]
- Paiement.php : taxe de sejour (R11) et acompte (R12) - Larissa
  - methode taxeSejour(int $adultes, int $nombreNuits) : int
  - methode acompte(int $net, string $arrivee, string $dateJour) : int
## Tableau de chevauchement (Niveau 1)

| Période 1 | Période 2 | Chevauchement ? |
|---|---|---|
| 10 → 14 janvier | 14 → 16 janvier | non |
| 10 → 14 janvier | 13 → 15 janvier | oui |
| 10 → 20 janvier | 12 → 13 janvier | oui |
| 10 → 12 janvier | 10 → 12 janvier | oui |

## Cas limites repérés (au moins 5)

## Cas limites reperes (au moins 5)

| N° | Exigence | Cas limite | Decision prise | Comment verifie |
|---|---|---|---|---|
| 1 | | | | |

## Table de decision de l'annulation

| Jours avant l'arrivee | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Reponses aux questions

1. Tableau de chevauchement et condition unique :
   - 10 -> 14 janvier / 14 -> 16 janvier : non (depart le jour de l'arrivee)
   - 10 -> 14 janvier / 13 -> 15 janvier : oui (nuits 13 et 14 en commun)
   - 10 -> 20 janvier / 12 -> 13 janvier : oui (nuit 12 en commun)
   - 10 -> 12 janvier / 10 -> 12 janvier : oui (nuits 10 et 11 en commun)

   Condition unique : deux periodes [A, D) et [a, d) se chevauchent si et seulement si : A < d ET a < D
   (l'arrivee de l'une est avant le depart de l'autre, dans les deux sens)

2. La disponibilite doit accepter une arrivee le jour d'un depart car :
   - Le jour du depart n'est pas une nuit (un client ne dort pas le jour de son depart)
   - Dans la vie reelle : un client qui part le 14 janvier a 11h peut laisser la chambre propre pour un autre client qui arrive le 14 janvier a 15h
   - Cela permet une meilleure utilisation du bungalow (pas de jour vide inutile)
   - Le nettoyage peut se faire entre le depart et l'arrivee
1. Condition unique à deux comparaisons pour le chevauchement de deux périodes [arrivee1, depart1[ et [arrivee2, depart2[ :
   `arrivee1 < depart2 ET arrivee2 < depart1`
   Cette condition couvre les quatre cas du tableau. 

## Bogue le plus instructif

Cinq lignes : le symptome, la cause, la correction.
