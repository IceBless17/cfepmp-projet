# CFPEMP - Site web dynamique

Application PHP procedurale structuree pour le Centre de Formation, d'Etudes, de Perfectionnement et de Mise a niveau en Commande Publique.

## Stack

- Frontend: HTML5, CSS3, JavaScript
- Backend: PHP 8 procedural structure
- Base de donnees: MongoDB, base `cfepmp`
- Dependances: Composer + `mongodb/mongodb`

## Installation

1. Activer l'extension PHP MongoDB.
2. Installer Composer si necessaire.
3. Installer les dependances:

```bash
composer install
```

4. Initialiser MongoDB:

```bash
mongosh < database/schema.js
mongosh < database/seed.js
```

5. Lancer le serveur local:

```bash
php -S 127.0.0.1:8000
```

Identifiant de demonstration apres seed (base: cfepmp):

- Admin: `admin@cfpemp.cd`
- Formateur: `formateur@cfpemp.cd`
- Mot de passe: `password`

## Modules realises

- Vitrine institutionnelle: accueil, centre, formations, sessions, equipe, blog, actualites, evenements, contact.
- Authentification: inscription etudiant, connexion, deconnexion, compte en attente.
- Espace etudiant: suivi des inscriptions, documents, attestations, notifications.
- Administration: statistiques, validation des comptes, acceptation/refus des inscriptions, gestion basique des contenus.
- MongoDB: collections, indexes, seed de demonstration pour la base `cfpemp`.

## Regles metier implementees

- Un compte etudiant cree depuis le site commence avec le statut `en_attente`.
- Seul l'admin peut activer un compte.
- Une demande d'inscription est possible uniquement sur une session `ouverte`.
- Un etudiant ne peut pas avoir plusieurs demandes ou inscriptions actives en meme temps.
- Les documents pedagogiques sont visibles aux etudiants ayant une inscription `acceptee`.

## Note environnement

Sur cette machine, PHP est present mais l'extension `mongodb` et Composer ne sont pas encore disponibles dans le terminal actuel. Le code est pret pour `mongodb/mongodb`; il faudra activer l'extension et installer les dependances avant execution complete.
