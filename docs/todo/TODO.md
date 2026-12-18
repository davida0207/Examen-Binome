# TODO complet - TP Flight PHP : Bungalows de Nosy Be

Binome : **Davida** (personne A) et **Larissa** (personne B).
La repartition suit exactement le tableau 1.4 du TP : A fait la premiere colonne, B la seconde, a chaque niveau.

| Niveau | Davida (A) | Larissa (B) |
|---|---|---|
| 1 | Validation de la demande (R1, R3, R4) | Disponibilite (R2) |
| 2 | Saisons, week-end, sejour minimal (R5 a R7) | Remises, taxe, acompte (R8 a R12) |
| 3 | Annulation (R13, R14) | Reservation sure (R9, R15) |

Legende : **Les deux** = chacun le fait de son cote ou ensemble, et le note dans son propre journal.

## Regles permanentes (a respecter a chaque tache)

- Au moins un commit par tache, message court en francais (exemple : "Ajout du controle de capacite"), puis `git push`.
- Chaque personne note dans son journal : date et heure, niveau, tache, hash du commit (7 premiers caracteres de `git log --oneline`), jeu d'essai verifie.
- Le hash du journal doit correspondre a un commit de son auteur, visible dans l'historique en ligne.
- Chaque usage d'un assistant IA est declare dans son journal IA individuel : outil, demande, reponse gardee / modifiee / rejetee, modifications, verification, hash du commit.
- Dates en texte `AAAA-MM-JJ`. Une nuit = la date du soir ; le jour du depart n'est pas une nuit.
- Montants en entiers (ariary), aucun nombre a virgule. Arrondi : `intdiv(valeur * pourcentage + moitie_du_diviseur, diviseur)`.
- La date du jour est un **parametre** des methodes (champ "Date du jour (simulation)"), jamais un `date()` dans une regle.
- Chaque refus s'affiche en texte clair dans la page.
- Routes courtes dans `public/index.php` ; regles de gestion dans des classes de `src/` (espace de noms `Bungalows`).
- Aucun mot de passe, cle ou donnee personnelle reelle dans le depot public.
- Pour repartir d'une base neuve : supprimer `data/bungalows.sqlite`.
- Le design de la page n'est touche **qu'a la toute fin** (phase 6), une fois tous les niveaux valides.

---

## Phase 0 - Preparation

- [ ] **P0-01** (Les deux) Lancer `composer install` puis `php -S localhost:8000 -t public` ; verifier que la page affiche les bungalows, le formulaire et les reservations.
- [ ] **P0-02** (Davida) Creer le depot vide en visibilite **publique** (GitHub ou GitLab.com), sans fichier d'initialisation ; ajouter Larissa comme collaboratrice avec droit d'ecriture.
- [ ] **P0-03** (Davida) Dans le dossier du projet : `git init`, `git add .`, premier commit `Projet de depart`, `git remote add origin <adresse>`, `git push -u origin main`.
- [ ] **P0-04** (Larissa) Accepter l'invitation, faire `git clone`, travailler avec son propre compte et pousser apres chaque commit.
- [ ] **P0-05** (Les deux) Verifier que le depot s'ouvre dans une fenetre de navigation privee sans connexion ; le `.gitignore` fourni exclut deja `vendor/` et la base SQLite.
- [ ] **P0-06** (Davida) Copier `journal/modele-journal.md` en `journal/journal-ETU<numero de Davida>.md`.
- [ ] **P0-07** (Larissa) Copier `journal/modele-journal.md` en `journal/journal-ETU<numero de Larissa>.md`.
- [ ] **P0-08** (Davida) Copier `journal/modele-journal-ia.md` en `journal/journal-ia-ETU<numero de Davida>.md`.
- [ ] **P0-09** (Larissa) Copier `journal/modele-journal-ia.md` en `journal/journal-ia-ETU<numero de Larissa>.md`.
- [ ] **P0-10** (Les deux) Ouvrir `NOTES.md` et poser la structure : repartition, architecture, cas limites (5 minimum), table de decision de l'annulation, reponses aux questions 1 a 7, un bogue instructif.

---

## Phase 1 - Niveau 1 : disponibilite et validation

- [ ] **N1-01** (Les deux) Completer a la main le tableau de chevauchement et le noter dans `NOTES.md` :
  - 10 -> 14 janvier / 14 -> 16 janvier : non
  - 10 -> 14 janvier / 13 -> 15 janvier : oui
  - 10 -> 20 janvier / 12 -> 13 janvier : oui
  - 10 -> 12 janvier / 10 -> 12 janvier : oui
- [ ] **N1-02** (Les deux) **Question 1** : trouver la condition unique a deux comparaisons qui couvre les quatre cas (dessin de deux segments sur une droite) et la noter dans `NOTES.md`.
- [ ] **N1-03** (Davida) Creer la route `POST /devis` dans `public/index.php` : route courte, elle appelle les classes de `src/` et affiche soit la liste des refus, soit un message "demande acceptable" (variables `resultat`, `message`, `saisie`).
- [ ] **N1-04** (Davida) **R1** : les deux dates sont de vraies dates `AAAA-MM-JJ` (le 30 fevrier est refuse) ; arrivee pas dans le passe (arriver le jour meme est permis) ; depart strictement apres l'arrivee.
- [ ] **N1-05** (Davida) **R4** : sejour de 30 nuits au plus ; au moins un adulte.
- [ ] **N1-06** (Davida) **R3** : `adultes + enfants/2` (arrondi au superieur) ne depasse pas la capacite du bungalow ; numero de bungalow inexistant refuse.
- [ ] **N1-07** (Davida) Procedure d'affichage des refus : si une date est invalide, seul ce refus s'affiche ; les refus de duree, d'adulte et de capacite s'affichent ensemble s'ils se cumulent.
- [ ] **N1-08** (Larissa) **R2** : disponibilite par **une seule requete SQL** qui compte les lignes en conflit, avec parametres lies, sans boucle PHP sur toutes les reservations. Seules les reservations `CONFIRMEE` comptent ; les fermetures bloquent comme des reservations (debut inclus, fin exclue) ; un depart le jour J et une arrivee le jour J ne se chevauchent pas.
- [ ] **N1-09** (Larissa) Prevoir que la disponibilite puisse ignorer une reservation precise (parametre optionnel).
- [ ] **N1-10** (Les deux) Brancher la disponibilite dans `POST /devis`, apres la validation (le controle de disponibilite n'a lieu que si la demande est valide).
- [ ] **N1-11** (Davida) Jeux d'essai validation, date du jour simulee **2026-12-18** :
  - Ylang 10 -> 13 fevrier 2027, 2 adultes / 1 enfant : refus capacite
  - Vanille 10 -> 13 fevrier 2027, 2 / 4 : accepte
  - Vanille 10 -> 13 fevrier 2027, 2 / 5 : refus capacite
  - Vanille 10 -> 13 fevrier 2027, 0 / 1 : refus, au moins un adulte
  - Vanille 30 fevrier -> 4 mars 2027, 2 / 0 : refus date invalide (tester avec une requete `curl`)
  - Vanille 10 -> 10 fevrier 2027 : refus, depart pas apres l'arrivee
  - Vanille 10 fevrier -> 13 mars 2027 : refus, plus de 30 nuits
  - Ylang 10 -> 12 decembre 2026 : refus, arrivee dans le passe
- [ ] **N1-12** (Larissa) Jeux d'essai disponibilite, date du jour simulee **2026-12-18**, 2 adultes / 0 enfant :
  - Ylang 14 -> 16 janvier 2027 : refus occupe (Rasoa Miora)
  - Ylang 13 -> 15 janvier 2027 : refus occupe (une nuit en commun)
  - Ylang 12 -> 16 janvier 2027 : refus occupe
  - Ylang 16 -> 18 janvier 2027 : accepte (arrivee le jour d'un depart)
  - Vanille 2 -> 4 mars 2027 : refus occupe (fermeture)
  - Vanille 27 fevrier -> 1er mars 2027 : accepte (depart le jour de la fermeture)
  - Vanille 8 -> 10 mars 2027 : accepte (arrivee le jour de la reouverture)
- [ ] **N1-13** (Les deux) **Question 2** dans `NOTES.md` : pourquoi la disponibilite doit accepter une arrivee le jour d'un depart ? Donner un exemple de la vie reelle.
- [ ] **N1-14** (Davida) Relire le code de Larissa (niveau 1) avant de passer au niveau 2.
- [ ] **N1-15** (Larissa) Relire le code de Davida (niveau 1) avant de passer au niveau 2.
- [ ] **N1-16** (Les deux) Commits et journaux a jour, poser l'etiquette `niveau-1` et pousser : `git push --tags`.

---

## Phase 2 - Niveau 2 : tarification

- [ ] **N2-01** (Les deux) Avant de coder, convenir ensemble des noms des methodes : Larissa (B) a besoin du prix des nuits ecrit par Davida (A). Noter dans `NOTES.md` (architecture).
- [ ] **N2-02** (Les deux) Ecrire sur une feuille l'ordre de calcul : nuits -> prix de chaque nuit -> sous-total -> remise de duree ? remise de fidelite (sauf haute saison) ? -> la plus forte -> net -> taxe -> total -> acompte.
- [ ] **N2-03** (Davida) **R5** : saison de chaque nuit, bornes incluses.
  - haute (150 %) : du 15 juillet au 15 septembre, et du 15 decembre au 5 janvier
  - moyenne (120 %) : du 1er mai au 14 juillet, et du 16 septembre au 30 novembre
  - basse (100 %) : le reste (6 janvier au 30 avril, 1er au 14 decembre)
- [ ] **N2-04** (Davida) **R6** : nuits du vendredi et du samedi majorees de 20 %, multipliees avec la saison. Prix d'une nuit = `base x saison% x week-end% / 10 000`, arrondi a l'ariary le plus proche (0,5 vers le haut), en entiers.
- [ ] **N2-05** (Davida) **R7** : sejour minimal de 5 nuits si au moins une nuit tombe entre le 24 decembre et le 1er janvier (inclus) ; sinon 3 nuits si au moins une nuit est de haute saison ; sinon 1 nuit. L'exigence la plus forte s'applique.
- [ ] **N2-06** (Davida) Jeux d'essai prix et sejour minimal :
  - Vanille (180 000 Ar) : jeudi 4 fevrier 2027 = 180 000 ; vendredi 5 fevrier 2027 = 216 000 ; vendredi 16 juillet 2027 = 324 000
  - Vanille 24 -> 27 decembre 2027 : refus (5 nuits minimum)
  - Vanille 14 -> 16 juillet 2027 : refus (3 nuits minimum, la nuit du 15 est de haute saison)
  - Vanille 20 -> 23 decembre 2027 : accepte
- [ ] **N2-07** (Davida) Completer `POST /devis` : apres les controles du niveau 1, controle du sejour minimal (R7) puis calcul du devis. Le sejour minimal et l'indisponibilite ne sont controles que si la demande est valide ; les deux refus peuvent alors s'afficher ensemble. Le devis affiche : nombre de nuits, sous-total, remise (type et pourcentage), net, taxe de sejour, total, acompte, avec le detail nuit par nuit.
- [ ] **N2-08** (Larissa) **R8** : remise de longue duree sur le total des nuits : 10 % a partir de 7 nuits, 15 % a partir de 14 nuits.
- [ ] **N2-09** (Larissa) **R9** : remise de fidelite 5 % (au moins 2 sejours termines), 8 % (au moins 5). Elle ne s'applique pas si au moins une nuit du sejour est de haute saison. Un sejour termine est une reservation `CONFIRMEE` dont le depart est a la date du jour ou avant ; compte en base a partir du courriel (majuscules et espaces autour ignores) et de la date du jour.
- [ ] **N2-10** (Larissa) **R10** : les remises ne se cumulent pas, on applique la plus forte ; a egalite, la remise de longue duree. Remise en ariary = `sous_total x pourcentage / 100`, arrondie a l'ariary le plus proche (0,5 vers le haut).
- [ ] **N2-11** (Larissa) **R11** : taxe de sejour de 2 000 Ar par adulte et par nuit, sur les 7 premieres nuits seulement ; enfants exoneres ; jamais remisee ; payee sur place.
- [ ] **N2-12** (Larissa) **R12** : acompte = 30 % du net (hors taxe), arrondi au millier d'ariary superieur, sans depasser le net. Si l'arrivee est dans moins de 7 jours (a la date du jour), le net entier est exige.
- [ ] **N2-13** (Larissa) Jeux d'essai devis (date du jour simulee **2026-12-18**, 2 adultes sauf indication, clients inconnus sans sejour termine) :

| Cas | Bungalow, sejour, client | Nuits | Sous-total | Remise | Net | Taxe | Acompte |
|---|---|---|---|---|---|---|---|
| A | Vanille, 4 -> 7 fevrier 2027, inconnu | 3 | 612 000 | aucune | 612 000 | 12 000 | 184 000 |
| B | Vanille, 8 -> 15 fevrier 2027, inconnu | 7 | 1 332 000 | longue duree 10 % : 133 200 | 1 198 800 | 28 000 | 360 000 |
| C | idem B, `faly@exemple.mg` | 7 | 1 332 000 | longue duree 10 % : 133 200 | 1 198 800 | 28 000 | 360 000 |
| D | Vanille, 8 -> 13 fevrier 2027, `faly@exemple.mg`, 3 adultes + 1 enfant | 5 | 936 000 | fidelite 8 % : 74 880 | 861 120 | 30 000 | 259 000 |
| D2 | Vanille, 8 -> 13 fevrier 2027, `rakoto@exemple.mg` | 5 | 936 000 | fidelite 5 % : 46 800 | 889 200 | 20 000 | 267 000 |
| E | Vanille, 13 -> 18 juillet 2027, `faly@exemple.mg` | 5 | 1 350 000 | aucune (haute saison) | 1 350 000 | 20 000 | 405 000 |
| F | Baobab, 1er -> 15 mars 2027, inconnu | 14 | 3 700 000 | longue duree 15 % : 555 000 | 3 145 000 | 28 000 | 944 000 |
| G | Baobab, 1er -> 11 mars 2027, inconnu, **date du jour 2027-02-26** | 10 | 2 600 000 | longue duree 10 % : 260 000 | 2 340 000 | 28 000 | 2 340 000 (net entier, arrivee dans moins de 7 jours) |
| H | Vanille, 28 decembre 2027 -> 3 janvier 2028, inconnu, 2 adultes + 2 enfants | 6 | 1 728 000 | aucune | 1 728 000 | 24 000 | 519 000 |

- [ ] **N2-14** (Les deux) Repondre dans `NOTES.md` : **Question 3** (difference entre "non cumulable" R10 et "non applicable" R9, exemples C et E) et **Question 4** (pourquoi la taxe est de 28 000 Ar pour 14 nuits dans l'exemple F).
- [ ] **N2-15** (Davida) Relire le code de Larissa (niveau 2) avant de passer au niveau 3.
- [ ] **N2-16** (Larissa) Relire le code de Davida (niveau 2) avant de passer au niveau 3.
- [ ] **N2-17** (Les deux) Commits et journaux a jour, poser l'etiquette `niveau-2` et pousser : `git push --tags`.

---

## Phase 3 - Niveau 3 : annulation et reservation sure

- [ ] **N3-01** (Les deux) Lire `schema.sql` et reperer les colonnes de la table `reservation` (statut, net, taxe, acompte verse, penalite, remboursement, date d'annulation) avant de coder.
- [ ] **N3-02** (Davida) Construire dans `NOTES.md` la **table de decision** de l'annulation : une ligne par palier, pour les deux saisons (elle sert a ecrire le code et a choisir les cas de test).

| Jours avant l'arrivee | Hors haute saison | Haute saison | Penalite (% du net) |
|---|---|---|---|
| 14 ou plus | 14 ou plus | 28 ou plus | 0 % |
| 7 a 13 | 7 a 13 | 14 a 27 | 30 % |
| 2 a 6 | 2 a 6 | 4 a 13 | 70 % |
| 0 ou 1, ou arrivee depassee | 0 ou 1 | 0 a 3 | 100 % |

- [ ] **N3-03** (Davida) **R13** : penalite en pourcentage du **net** selon le nombre de jours entre la date d'annulation et l'arrivee, arrondie a l'ariary le plus proche (0,5 vers le haut). `remboursement = max(0, verse - penalite)`. `reste du = max(0, penalite - verse)`.
- [ ] **N3-04** (Davida) **R14** : si la **nuit d'arrivee** est de haute saison (coefficient 150), les seuils de jours sont doubles. Seule la nuit d'arrivee compte, pas le reste du sejour.
- [ ] **N3-05** (Davida) Route `POST /annuler/@id` : suppression **logique** (la ligne reste, statut `ANNULEE`), enregistrement de la penalite, du remboursement et de la date d'annulation (date du jour du formulaire). Refus : reservation inconnue, reservation deja annulee, date d'annulation egale ou posterieure au depart (sejour termine). Une reservation annulee ne bloque plus le bungalow.
- [ ] **N3-06** (Davida) Jeux d'essai annulation, base neuve (suppression de `data/bungalows.sqlite`) a chaque essai :
  - Rakoto (Ylang, 10 -> 14 janvier 2027, net 456 000, verse 137 000) annulee le 27 decembre 2026 (14 jours) : penalite 0, remboursement 137 000, reste du 0
  - idem le 3 janvier 2027 (7 jours) : 30 % = 136 800, remboursement 200, reste du 0
  - idem le 5 janvier 2027 (5 jours) : 70 % = 319 200, remboursement 0, reste du 182 200
  - Haute saison : creer Vanille 10 -> 15 aout 2027 pour un client inconnu (net 1 458 000, taxe 20 000, acompte verse 438 000), puis annuler le 13 juillet 2027 (28 jours) : penalite 0, remboursement 438 000, reste du 0
  - le 28 juillet 2027 (13 jours) : 70 % = 1 020 600, remboursement 0, reste du 582 600
  - le 6 aout 2027 (4 jours) : 70 % = 1 020 600, remboursement 0, reste du 582 600
  - le 7 aout 2027 (3 jours) : 100 % = 1 458 000, remboursement 0, reste du 1 020 000
  - annuler une reservation deja annulee : refus
  - annuler a la date du depart ou apres : refus (sejour termine)
- [ ] **N3-07** (Larissa) Route `POST /reserver` : refait tous les controles et le calcul du devis, puis enregistre la reservation avec le net, la taxe et l'acompte (considere comme **verse**). Un numero de bungalow inexistant est refuse.
- [ ] **N3-08** (Larissa) **R15** : verification de disponibilite et insertion dans **une seule transaction** demarree par `BEGIN IMMEDIATE`, terminee par `COMMIT` ou `ROLLBACK` dans **tous** les cas, meme en cas d'exception.
- [ ] **N3-09** (Larissa) **R9 cote reservation** : verifier que le compte des sejours termines ignore un sejour annule ou futur.
- [ ] **N3-10** (Larissa) Ecrire `concurrence.php` : deux connexions SQLite sur le meme fichier qui montrent (a) qu'une verification suivie d'une insertion **sans verrou** laisse passer une double reservation ; (b) que la methode de reservation protegee refuse la seconde demande tant que la premiere est en cours.
- [ ] **N3-11** (Larissa) Jeux d'essai reservation : creer Vanille 10 -> 15 aout 2027 (client inconnu, date du jour 2026-12-18) et verifier net 1 458 000, taxe 20 000, acompte 438 000 ; reserver deux fois de suite le meme sejour : le second est refuse (bungalow occupe) ; apres une annulation, recreer la meme reservation : accepte ; un sejour annule ou futur ne compte pas pour la fidelite.
- [ ] **N3-12** (Davida) Repondre dans `NOTES.md` : **Question 5** (pourquoi 30 % pour une arrivee le 14 juillet 2027 et 70 % pour une arrivee le 15 juillet 2027, annulees 13 jours avant) et **Question 6** (pourquoi un `DELETE` serait une erreur : deux informations perdues).
- [ ] **N3-13** (Larissa) Repondre dans `NOTES.md` : **Question 7** (dessiner la sequence d'evenements qui produit une double reservation entre la verification et l'insertion, puis expliquer en quoi `BEGIN IMMEDIATE` l'empeche).
- [ ] **N3-14** (Davida) Relire le code de Larissa (niveau 3).
- [ ] **N3-15** (Larissa) Relire le code de Davida (niveau 3).
- [ ] **N3-16** (Les deux) Commits et journaux a jour, poser l'etiquette `niveau-3` et pousser : `git push --tags`.

---

## Phase 4 - Bonus (travail du TP marque "Bonus")

- [ ] **B-01** (Davida) **Bonus A** : pour un bungalow, un nombre de nuits et une date de debut de recherche, trouver la premiere date d'arrivee a partir de laquelle ces nuits consecutives sont libres (ou "aucune" dans un horizon d'un an) ; l'ajouter a la page.
- [ ] **B-02** (Larissa) **Bonus B** : ecrire `bonus-declencheur.sql` avec un `TRIGGER` SQLite qui refuse l'insertion d'une reservation `CONFIRMEE` chevauchant une autre, avec le message `CHEVAUCHEMENT` ; le montrer avec deux `INSERT` directs.
- [ ] **B-03** (Larissa) **Question bonus** dans `NOTES.md` : le declencheur rend-il `BEGIN IMMEDIATE` inutile ? Argumenter.

---

## Phase 5 - Finalisation de NOTES.md et des journaux

- [ ] **F-01** (Davida) Completer dans `NOTES.md` la repartition du travail et au moins 3 cas limites (exigence, cas, decision, comment verifie).
- [ ] **F-02** (Larissa) Completer dans `NOTES.md` l'architecture (classes, methodes) et au moins 3 cas limites (exigence, cas, decision, comment verifie), ce qui donne 5 cas limites ou plus au total.
- [ ] **F-03** (Larissa) Decrire dans `NOTES.md` un bogue instructif rencontre pendant le TP.
- [ ] **F-04** (Les deux) Verifier que `NOTES.md` contient : repartition, architecture, au moins 5 cas limites, table de decision de l'annulation, reponses aux questions 1 a 7, un bogue instructif.
- [ ] **F-05** (Davida) Finaliser son journal de bord (hash corrects, relectures croisees, etiquettes) et son journal IA (declaration, bilan personnel).
- [ ] **F-06** (Larissa) Finaliser son journal de bord (hash corrects, relectures croisees, etiquettes) et son journal IA (declaration, bilan personnel).

---

## Phase 6 - Integration du design (uniquement a la fin)

A ne commencer que lorsque les niveaux 1, 2 et 3 (et les bonus choisis) sont valides et etiquetes. Aucune fonctionnalite ni regle de gestion n'est ajoutee ou modifiee dans cette phase.

- [ ] **D-01** (Davida) Mise en forme de `app/views/accueil.php` : formulaire, affichage des refus et du devis.
- [ ] **D-02** (Larissa) Mise en forme de `app/views/accueil.php` : liste des bungalows, liste des reservations, messages de confirmation et d'annulation.
- [ ] **D-03** (Les deux) Rejouer les jeux d'essai cles (N1-11, N1-12, N2-13, N3-06, N3-11) pour verifier qu'aucune regle n'a change, puis commit et push.

---

## Phase 7 - Captures et livraison

- [ ] **L-01** (Davida) Captures d'ecran de la page : un devis et un refus.
- [ ] **L-02** (Larissa) Captures d'ecran de la page : une reservation et une annulation.
- [ ] **L-03** (Les deux) Verifier le contenu du depot : code complet (routes dans `public/index.php`, classes dans `src/`), `concurrence.php`, un journal de bord par personne, un journal IA par personne, `NOTES.md` complete, captures d'ecran.
- [ ] **L-04** (Les deux) Pousser tous les commits et etiquettes (`git push`, `git push --tags`) avant la cloture annoncee en seance : seuls les commits pousses sont pris en compte. Reverifier l'ouverture du depot en navigation privee.
- [ ] **L-05** (Davida) Livrer l'adresse du depot public du binome a l'enseignant.
- [ ] **L-06** (Les deux) Chacun doit pouvoir expliquer et modifier tout le code en seance (usage de l'IA autorise seulement s'il est declare).

---

## Points de vigilance (annexe du TP)

- Bornes des periodes : utiliser `<=` au lieu de `<` rend le depart et l'arrivee du meme jour incompatibles.
- Dates en texte : `2027-2-5` n'est pas une date valide au format demande.
- Le jour du depart n'est pas une nuit.
- Arrondis : pas de `float`, pas de centimes d'ariary.
- "Au moins une nuit" : R7 et R9 se testent sur toutes les nuits, R14 seulement sur la nuit d'arrivee.
- Date du jour passee en parametre, jamais un `date('Y-m-d')` dans une regle.
- Transaction : toute sortie de la methode (erreur ou succes) doit fermer la transaction.
