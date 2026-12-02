# Registre de présence par QR code

Application web de gestion des présences en classe. Le professeur démarre une séance et affiche un **QR code qui change toutes les 30 secondes** ; les étudiants le scannent avec la caméra de leur téléphone pour enregistrer leur présence. Le but est d'empêcher un étudiant de se déclarer présent depuis l'extérieur de la salle.

> Projet de démonstration développé en PHP et MySQL. Voir la section [Limites et pistes d'amélioration](#limites-et-pistes-damélioration).

## Fonctionnalités

**Professeur**
- Connexion et espace dédié.
- Choix du groupe et de la matière, puis création d'une séance.
- QR code dynamique, renouvelé toutes les 30 secondes.
- Liste des étudiants du groupe mise à jour automatiquement (toutes les 5 secondes).
- Correction manuelle : un clic bascule un étudiant entre *présent* et *absent* (utile pour un étudiant sans téléphone).
- Déconnexion.

**Étudiant**
- Connexion et espace dédié.
- Scan du QR code avec la caméra (page *enregistrement*).
- Historique des séances par matière et par trimestre (page *history*) : la matière s'affiche en rouge au-delà de 3 absences, et chaque séance apparaît en vert (présent) ou en rouge (absent).
- Déconnexion.

## Comment le QR code est sécurisé

Le QR code ne contient pas un simple numéro de séance, mais trois éléments séparés par un point :

```
id_séance . créneau . signature
```

- `créneau` : `time() / 30`, un nouveau créneau toutes les 30 secondes ;
- `signature` : les 16 premiers caractères de `HMAC-SHA256(id_séance | code | créneau, SECRET)`.

Le `code` (6 chiffres) est généré à la création de la séance et reste côté serveur. Le `SECRET` est défini dans `db.php`. À la réception, `scan.php` recalcule la signature et la compare à celle du QR code. Il n'accepte que le créneau courant ou le précédent, soit **30 à 60 secondes de validité**.

Le QR code n'est de plus accepté que :
- pour une séance du jour (`dat = CURDATE()`) ;
- pour un étudiant appartenant au groupe de la séance.

Une photo du QR code envoyée plus d'une minute plus tard est donc refusée.

## Technologies

- PHP 7.1 ou supérieur (mysqli, sessions)
- MySQL / MariaDB (moteur InnoDB)
- HTML, CSS, JavaScript
- [qrcodejs](https://cdnjs.com/libraries/qrcodejs) pour générer le QR code (via cdnjs)
- [html5-qrcode](https://www.npmjs.com/package/html5-qrcode) pour le scanner (via unpkg)

## Structure du projet

| Fichier | Rôle |
|---|---|
| `index.php` | Page de connexion, redirection selon le rôle |
| `etudiant.php` | Espace étudiant (menu et `iframe`) |
| `enregistrement.php` | Scanner de QR code (caméra) |
| `history.php` | Historique de présence de l'étudiant |
| `profeseur.php` | Espace professeur : création de séance, QR code, liste des présences |
| `qr.php` | Renvoie en JSON le jeton courant du QR code |
| `scan.php` | Vérifie le jeton scanné et enregistre la présence |
| `logout.php` | Déconnexion |
| `db.php` | Connexion à la base, fonctions `q()`, `q1()`, `hach()` et constante `SECRET` |
| `data.sql` | Schéma de la base et données de départ |
| `style.css` | Feuille de style |

## Base de données

| Table | Colonnes | Rôle |
|---|---|---|
| `groupe` | `id_group`, `nom`, `anne` | Les groupes d'étudiants |
| `user` | `id`, `passeword`, `rol` | Comptes de connexion (`rol` : `e` étudiant, `p` professeur) |
| `etudiant` | `id_e`, `nom`, `id_group` | Les étudiants et leur groupe |
| `prefeceur` | `id_p`, `nom` | Les professeurs |
| `matiere` | `nomMat` | Les matières |
| `pref_groupe_mat` | `id_profseur`, `nomMat`, `id_g` | Matière enseignée par un professeur à un groupe |
| `siences` | `id_s`, `id_group`, `id_profseur`, `matiere`, `code`, `dat` | Les séances |
| `presence` | `id_s`, `id_e`, `pre` | Présence d'un étudiant à une séance (`p` présent, `a` absent) |

À la création d'une séance, une ligne `pre = 'a'` est ajoutée pour chaque étudiant du groupe. Le scan du QR code, ou une correction manuelle du professeur, la passe à `p`.

## Installation

1. **Cloner le dépôt**

   ```bash
   git clone https://github.com/<votre-utilisateur>/<nom-du-depot>.git
   ```

2. **Créer la base de données** puis importer `data.sql` (par exemple avec phpMyAdmin, après avoir sélectionné la base). Attention : le script supprime et recrée les tables.

3. **Configurer `db.php`** : renseigner l'hôte, l'utilisateur, le mot de passe et le nom de la base, puis remplacer la valeur de `SECRET` par une longue chaîne aléatoire, par exemple :

   ```bash
   php -r "echo bin2hex(random_bytes(24));"
   ```

4. **Déployer** les fichiers dans le dossier du serveur web (`htdocs`, `www`, etc.) et ouvrir `index.php`.

5. **HTTPS** : l'accès à la caméra l'exige (sauf sur `localhost`).

## Comptes de test

| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Professeur (mona) | `12345678` | `123456` |
| Étudiant (raslen, groupe 2GLSI1) | `12401369` | `123456` |

## Utilisation

1. Le professeur se connecte, choisit un groupe et une matière, puis clique sur *cree sience*.
2. Le QR code s'affiche et se renouvelle toutes les 30 secondes. Le professeur le projette dans la salle.
3. Les étudiants se connectent, ouvrent *enregistrement*, appuient sur *Ouvrir la caméra* et scannent le QR code.
4. Leur nom passe à *Présent* dans la liste du professeur en quelques secondes. Le professeur peut corriger manuellement.
5. Les étudiants consultent leurs absences dans *history*.

## Limites et pistes d'amélioration

- Version de démonstration : les mots de passe sont stockés en clair et les requêtes SQL sont construites par concaténation. Avant tout usage réel, utiliser `password_hash()` et des requêtes préparées.
- Pas de page d'administration : groupes, matières et utilisateurs s'ajoutent directement en SQL.
- Les listes « groupe » et « matière » du professeur sont indépendantes : la combinaison n'est pas vérifiée côté serveur.
- Les trimestres sont codés en dur dans `history.php` (T1 : 15 septembre au 31 décembre, T2 : le reste de l'année).
- Une séance n'est valable que le jour de sa création.
- Une photo du QR code transmise en direct reste utilisable quelques secondes : une vérification de la position géographique renforcerait le contrôle.
- Les bibliothèques JavaScript sont chargées depuis un CDN : une connexion Internet est nécessaire.

## Auteur

Raslen
