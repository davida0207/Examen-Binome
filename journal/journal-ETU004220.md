**Journal de bord individuel**  
**Nom et prénom :** RAOLIARISOA Hanitriniaina Larissa  
   
 **Numéro étudiant :** ETU004220  
   
 **Binôme avec :** RAKOTOARIMANANA Davida Fiderana (ETU004037)  
**Mode d'emploi**  
1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.  
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).  
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.  
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.  
Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.  
**Journal**  
  
|  |  |  |  |  |  |  |  
| - | - | - | - | - | - | - |  
| **N°** |  **Date et heure** |  **Niveau** |  **Tâche réalisée** |  **Hash du commit** |  **Jeu d'essai vérifié** |  **Remarque** |  
| 0 |  *(exemple)* 18/12 10h50 |  1 |  Contrôle de capacité (R3) |  `a1b2c3d` |  Vanille 2/5 : refus |  Oubli de l'arrondi supérieur, corrigé |  
| 1 |  18/12 11h47 |  0 |  Ajout de docs |  8b640fb |    |    |  
| 2 |  18/12 11h58 |  1 |  N1-08 |  cc8e4f8 |  sera verifie avec N1-12 |    |
| 3 |  18/12 12h25 |  1 |  N1-10 et N1-12 |  ea28573 |  Ylang 14-16 refus, 16-18 accepte, Vanille 2-4 refus, 27-2-1 accepte, 8-10 accepte |    |
| 4 |  18/12 12h35 |  2 |  N2-01 |  23f1c65 |  architecture niveau 2 et noms des methodes |    |
| 5 |  18/12 12h50 |  2 |  N2-08 a N2-12 |  34f0ec7 |  creation classes Remises, Taxe et Acompte |    |
| 6 |  18/12 13h05 |  2 |  N2-07 et integration |  55cb430 |  devis complet dans POST /devis |    |
| 7 |  18/12 13h10 |  2 |  N2-13 |  74c3d71 |  tous les cas A a H corrects, sejour minimal OK |    |
| 8 |  18/12 13h20 |  2 |  N2-15 |  e7ee233 |  relecture croisee Tarification.php |    |
| 9 |  18/12 13h35 |  3 |  N3-07 et N3-08 |  c6abf4d |  route POST /reserver avec transaction BEGIN IMMEDIATE |    |
| 10 |  18/12 13h40 |  3 |  N3-10 |  27add70 |  script concurrence.php pour preuve transaction |  base en memoire pour eviter blocage SQLite |   |
| 11 |  18/12 14h20 |  3 |  N3-13 et NOTES.md |  3ab28b4 |  question 7 repondue, table de decision ajoutee, architecture completee |    |
| 12 |  18/12 14h45 |  3 |  N3-11 et N3-15 |  a_verifier |  tests reservation OK (creation, double refuse, annulation, recreation), relecture Annulation.php correcte |    |  
  
   
**Relectures croisées**  
À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.  
  
|  |  |  |  |  
| - | - | - | - |  
| **Niveau** |  **Hash relu** |  **Remarque faite à l'autre** |  **Suite donnée (hash)** |  
| 1 |  fc73047 |  Code Validation.php correct : R1, R3, R4 bien implementes, procedure d'affichage respectee |  ada029c |
| 2 |  677b6f3 |  Code Tarification.php correct : R5, R6, R7 bien implementes, calculs et arrondis OK |  a_verifier |  
| 3 |  37fb0df |  Code Annulation.php correct : R13 et R14 bien implementes, penalites et seuils haute saison OK |  a_verifier |  
  
   
**Étiquettes de fin de niveau posées par moi**

|  |  |  |
| - | - | - |
| **Niveau** |  **Étiquette Git** |  **Hash** |
| 1 |  `niveau-1` |  fc73047 |
| 2 |  `niveau-2` |  74c3d71 |
| 3 |  `niveau-3` |  a_verifier |  
  
   
