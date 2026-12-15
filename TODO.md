# TODO — TP Préparation Examen (Décembre 2026)

**Coopérative de livraison à moto, Antananarivo** — PHP Flight MVC, MySQL ou PostgreSQL

## Consignes de remplissage

- Ce fichier est à placer à la racine du dépôt Git du groupe, sous le nom `TODO.md`.
- Cocher chaque case terminée : `[ ]` devient `[x]`.
- Renseigner la colonne **Statut** : `À faire`, `En cours`, `Fait` ou `Bloqué`.
- Renseigner la colonne **Qui** avec le prénom de la personne responsable.
- Faire un commit à chaque étape cochée, puis pousser sur le dépôt (`git push`) afin de rendre l'avancement visible.
- Indiquer en dernière colonne le point bloquant éventuel ou une remarque courte.

## Identification du groupe

| Champ | Valeur |
|---|---|
| Étudiant 1 :| Ramiandrasoa, Balita Itokiana  |
| Étudiant 1 :| ETU004643  |
| Étudiant 1 :|Itokiana2007  |
| Étudiant 2 :| Andriamarosoa, Harena Fanamby Martchella  |
| Étudiant 2 :| ETU004854  |
| Étudiant 2 :| Martchella4854  |
| Base de donne| Mysql  |
| Lien du dépôt Git | https://github.com/Itokiana2007/ExamenWeb_Decembre.git|
| Date de dernière mise à jour | 14-12-2026 |

## Avancement global

| Partie | Progression (cases cochées / total) |
|---|---|
| 0. Préparation | / 6 |
| 1. Conception de la base | / 8 |
| 2. Jeu de données de test | / 6 |
| 3. Saisie des tournées | / 5 |
| 4. Requêtes : bénéfices et rentabilité | / 6 |
| 5. Pannes et disponibilité | / 5 |
| 6. Salaire des livreurs | / 7 |
| 7. Application web (Flight MVC) | / 7 |
| 8. Finalisation | / 5 |

---

## 0. Préparation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Dépôt Git créé et partagé avec l'enseignant | ETU004643 | Fait | Tout va bien |
| [X] | Projet Flight MVC installé (`composer install`) et page d'accueil affichée | ETU004854 | Fait | Fait |
| [X] | Structure MVC en place (`controllers`, `models`, `views`, `config`) | ETU004643 | À faire | Copie coller |
| [X] | Connexion à la base configurée et testée | ETU004643| À faire | C'est la copie du TP etudiant |
| [X] | Répartition des tâches entre les deux membres du binôme | ETU004854/ETU004643| À faire | |
| [X] | Lecture complète du sujet et liste des questions au besoin |ETU004854/ETU004643 | À faire | |

## 1. Conception de la base de données

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Règles de gestion listées (livreur change de moto d'un jour à l'autre, jamais en cours de tournée) | ETU004854 | fait | je n;ai pas vraiment compris l'etape |
| [X] | Modèle conceptuel de données (MCD) dessiné | ETU004854 | fait | pas capable de faire la photo et tout j'ai donne ma base deja faite en broillon a l'Ia et l'a demande de generer|
| [X] | Modèle logique de données (MLD) rédigé | ETU004854 | faits | c'etait sur papier|
| [X] | Tables de référence : motos, livreurs, dépôts, zones de livraison | ETU004854 | fait | |
| [X] | Distance en km définie par couple (dépôt de départ, zone de livraison) | ETU004854 | fait | |
| [X] | Table des tournées : début, fin, recette, carburant, moto, livreur, dépôt, zone | ETU004854 | fait | |
| [X] | Table des pannes de moto (date de début, date de fin) | | À faire | |
| [X] | Paramètres du salaire : versement minimum par moto, pourcentages 25 % et 8 % (historisés) | ETU004854 | fait | |

Livrables de cette partie : schéma (image ou PDF) et script `create_tables.sql` dans le dépôt.

## 2. Jeu de données de test

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Script `insert_data.sql` créé | | À faire | |
| [X] | Au moins 4 motos et 4 livreurs | | À faire | |
| [X] | Au moins 2 dépôts et 4 zones (ex : Analakely, Ivandry) avec distances | ETU004643 | fait | |
| [X] | Tournées réparties sur au moins 2 mois, avec plusieurs tournées par jour | ETU004854 | fait | |
| [X] | Cas particuliers présents : un livreur sur deux motos à deux jours différents | ETU004643 | fait | |
| [X] | Pannes insérées, dont une qui chevauche deux mois | ETU004854 | fait | |

# 3. Saisie des tournées

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Formulaire de saisie : date et heure de début | ETU004643 | Fait | View ok |
| [x] | Formulaire de saisie : date et heure de fin | ETU004643 | Fait | View ok|
| [X] | Formulaire de saisie : montant de la recette (frais de livraison encaissés) |ETU004854 | Fait |Pas encore tester |
| [X] | Formulaire de saisie : montant du carburant | ETU004854| Fait | Attendais la connexion avec BDD |
| [X] | Contrôle : un livreur ne change pas de moto en cours de tournée, et la fin est postérieure au début |ETU004643 | Fait | pas encore tester|

## 4. Requêtes : bénéfices et rentabilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | 1. Liste par jour des motos et du livreur correspondant | ETU004643 | fait | |
| [X] | 1.a Colonne « kilomètres effectués » | ETU004854 | fait | |
| [X] | 1.b Colonne « montant recette » |  ETU004854 | fait | |
| [X] | 1.c Colonne « montant carburant » | ETU004643 | fait | |
| [X] | 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant |  ETU004854 | fait | |
| [X] | 3. Total du montant bénéfice par jour | ETU004854 | fait | |
| [X] | 4. Tournées les plus rentables par jour | ETU004643 | fait | |

Livrable : fichier `requetes.sql` contenant les requêtes numérotées comme dans le sujet.

## 5. Pannes et disponibilité

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Saisie d'une période de panne pour une moto |  ETU004854 | fait | |
| [X] | 1. Motos disponibles à une date donnée (non en panne à cette date) |  ETU004854 | fait | |
| [X] | 2. Taux de pannes par mois et par moto, en pourcentage (base : 25 jours de travail par mois) |  ETU004643 | fait | |
| [X] | Cas testé : panne à cheval sur deux mois |  ETU004854 | fait | |
| [X] | Résultats vérifiés à la main sur un exemple |  ETU004643 | fait | |

## 6. Salaire des livreurs

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Saisie du versement minimum par moto | ETU004643 | fait | |
| [X] | Versement du jour = total des recettes de la moto pour la journée | ETU004643 | fait | |
| [X] | Règle : 25 % du versement si versement ≥ minimum | ETU004643 | fait | |
| [X] | Règle : 8 % du versement si versement < minimum |  ETU004854 | fait | |
| [X] | Pourcentages (25 % et 8 %) modifiables depuis l'application |  ETU004854 | fait | |
| [X] | Affichage du salaire journalier de chaque livreur |  ETU004854 | fait | |
| [X] | Vérification : après modification des pourcentages, les anciens salaires restent inchangés |  ETU004854 | fait | |

Indice de conception : conserver l'historique des paramètres avec une date d'application, ou enregistrer le pourcentage utilisé au moment du calcul.

## 7. Application web (Flight MVC)

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [X] | Routes définies et documentées |4854/4643 | Fait | |
| [X] | Page liste journalière motos / livreurs (requête 1) |4643 | Fait | |
| [ ] | Pages bénéfice par moto et bénéfice par jour (requêtes 2 et 3) | | À faire | |
| [ ] | Page des tournées les plus rentables par jour (requête 4) | | À faire | |
| [ ] | Pages pannes : saisie, motos disponibles, taux de pannes | | À faire | |
| [ ] | Page salaire journalier et page de paramétrage des pourcentages | | À faire | |
| [ ] | Navigation entre les pages (menu) | | À faire | |

## 8. Finalisation

| ✔ | Tâche | Qui | Statut | Remarque |
|---|---|---|---|---|
| [ ] | Application testée de bout en bout avec le jeu de données | | À faire | |
| [ ] | Dépôt propre : `create_tables.sql`, `insert_data.sql`, `requetes.sql`, schéma, `README.md` | | À faire | |
| [ ] | `README.md` : installation, identifiants de test, répartition du travail | | À faire | |
| [ ] | Dernier commit poussé avant l'heure limite | | À faire | |
| [ ] | Les deux membres du binôme sont capables d'expliquer toutes les requêtes | | À faire | |

---

## Journal de bord 

| Date | Travail réalisé | Difficultés rencontrées | Prochaine étape |
|---|---|---|---|
| | | | |
| | | | |
| | | | |
