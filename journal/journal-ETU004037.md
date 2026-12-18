# Journal de bord individuel

**Nom et prénom :** RAKOTOARIMANANA Davida Fiderana
**Numéro étudiant :** ETU004037
**Binôme avec :** RAOLIARISOA Hanitriniaina Larissa (ETU004220)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

|| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
||---|---|---|---|---|---|---|
|| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
|| 1 | 18/12 11h50 | 1 | NOTES.md : répartition, tableau chevauchement, Question 1 | `81fa93e` | - | - |
|| 2 | 18/12 12h00 | 1 | Création classe Validation.php (R1, R3, R4) | `80f907e` | - | - |
|| 3 | 18/12 12h00 | 1 | Route POST /devis dans index.php | `80f907e` | - | - |
|| 4 | 18/12 12h02 | 1 | Jeux d'essai validation N1-11 | `80f907e` | 8 tests passés | - |
|| 5 | 18/12 12h23 | 2 | NOTES.md : noms de méthodes Niveau 2 | `65b0a57` | - | - |
|| 6 | 18/12 12h23 | 2 | Création classe Tarification.php (R5, R6, R7) | `65b0a57` | Tests prix et séjour minimal passés | - |
|| 7 | 18/12 13h59 | 3 | NOTES.md : table de décision annulation, Questions 5 et 6 | `82d62f3` | - | - |
|| 8 | 18/12 13h59 | 3 | Création classe Annulation.php (R13, R14) | `82d62f3` | Tests pénalité passés | - |
|| 9 | 18/12 13h59 | 3 | Route POST /annuler/@id dans index.php | `82d62f3` | - | - |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

|| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
||---|---|---|---|
|| 1 | fc73047 | Code Disponibilite.php correct : une seule requete SQL pour chevauchement, condition arrivee < depart ET :arrivee < depart | ada029c |
|| 2 | 74c3d71 | Code Remises.php correct : R8, R9, R10 bien implementes, choix de la plus forte | 55cb430 |
|| 3 | 3448a8a | Code concurrence.php correct : preuve de BEGIN IMMEDIATE fonctionnelle | a060770 |

## Étiquettes de fin de niveau posées par moi

|| Niveau | Étiquette Git | Hash |
||---|---|---|
|| 1 | `niveau-1` | 4072fbf |
|| 2 | `niveau-2` | b1a0640 |
|| 3 | `niveau-3` | a060770 |
