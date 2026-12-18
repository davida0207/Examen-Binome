# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTOARIMANANA  Davida Fiderana
**Numéro étudiant :** ETU4037
**Binôme avec :** RAOLIARISOA Hanitriniaina Larissa (ETU4220)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h50 | Cascade, SWE-1.6 | Implémenter Niveau 1 : Validation (R1, R3, R4) et route POST /devis | Gardée | Aucune modification | Tests curl : 8 validations passées | `80f907e` |
| 2 | 12h00 | Cascade, SWE-1.6 | Mettre à jour journal avec les hashes de commit | Gardée | Aucune modification | Vérification des hashes dans git log | `4072fbf` |
| 3 | 12h23 | Cascade, SWE-1.6 | Implémenter Niveau 2 : Tarification (R5, R6, R7) | Gardée | Aucune modification | Tests PHP : prix et séjour minimal passés | `65b0a57` |
| 4 | 13h59 | Cascade, SWE-1.6 | Implémenter Niveau 3 : Annulation (R13, R14) et route POST /annuler/@id | Gardée | Correction : `Dates::ecart()` remplacé par `Dates::ecartJours()` | Tests PHP : pénalités calculées correctement | `82d62f3` |
| 5 | 14h00 | Cascade, SWE-1.6 | Répondre aux Questions 5 et 6 dans NOTES.md | Gardée | Aucune modification | Vérification avec l'énoncé | `82d62f3` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : L'IA a utilisé `Dates::ecart()` qui n'existe pas, l'erreur PHP m'a permis de corriger en `Dates::ecartJours()`.
2. Une chose comprise grâce à elle : La structure des classes et la séparation des responsabilités (Validation, Tarification, Annulation) pour organiser le code.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : R14 - En haute saison, les seuils de jours pour les pénalités d'annulation sont doublés (14 jours au lieu de 7 pour 30%, etc.).

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [] Je peux expliquer l'ensemble du code livré.
