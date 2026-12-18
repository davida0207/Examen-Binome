# Journal d'usage de l'IA individuel

**Nom et prénom :** RAOLIARISOA Hanitriniaina Larissa
**Numéro étudiant :** ETU004220
**Binôme avec :** RAKOTOARIMANANA Davida Fiderana (ETU004037)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 18/12 14h00 | Devin Desktop, SWE-1.6 | Correction script concurrence.php et completion NOTES.md niveau 3 | Modifiee | Base en memoire au lieu de fichier SQLite pour eviter blocage, question 7 repondue | Script execute avec succes : partie (a) montre double reservation, partie (b) montre BEGIN IMMEDIATE efficace | 3ab28b4 |
| 2 | 18/12 14h45 | Devin Desktop, SWE-1.6 | Tests niveau 3 et relecture Annulation.php | Gardée | Tests curl pour reservation, annulation, recreation verifies ; relecture code Annulation.php correcte | Tous les tests N3-11 passes, code Annulation.php conforme R13 et R14 | 3448a8a |
| 3 | | | | | | | |

## Bilan personnel (trois à cinq lignes)

1. Un cas ou l'IA s'est trompee : Elle a propose une version de concurrence.php qui ne fonctionnait pas, j'ai du corriger moi-meme.
2. Une chose comprise grace a elle : L'explication de la question 7 sur la sequence de double reservation.
3. Une regle (R1 a R15) que je sais maintenant expliquer sans elle : Tout le code que j'ai ecrit moi-meme (Disponibilite, Remises, Taxe, Acompte).

## Declaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influence mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livre.
