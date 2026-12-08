# e-Citoyen Niger

Plateforme web de participation citoyenne développée lors de mon stage de fin de licence (Informatique de gestion, IAT Niamey) à l'**ANSI** — Agence Nationale pour la Société de l'Information du Niger.

Les citoyens peuvent :

- **déposer une doléance** (lampadaire en panne, voirie, eau…) sans créer de compte, puis la suivre avec une référence `DOL-2026-XXXXX` ;
- **soumettre un projet citoyen** (association, ONG, projet agricole ou éducatif) après inscription et vérification d'identité (KYC), avec une référence `PRJ-2026-XXXXX` ;
- **soutenir et commenter** les soumissions publiées, et les voir sur une carte.

Côté administration, chaque dossier suit un circuit complet : soumission → instruction → affectation à un service → traitement → clôture, avec un historique de chaque changement de statut.

## Fonctionnalités

- Espaces par rôle : **administrateur**, **responsable de service**, **agent**, **porteur de projet**
- Back-office agent : instruction, affectation aux services, traitement, tableaux de bord
- Vérification d'identité (KYC) avec validation par l'administration
- Upload sécurisé de photos et pièces jointes (taille, extension, type MIME, nom aléatoire)
- Cartographie des soumissions avec Leaflet et OpenStreetMap
- Statistiques et gestion des utilisateurs, services et catégories
- Sécurité : requêtes préparées PDO, protection CSRF, mots de passe bcrypt, contrôle d'accès par rôle, transactions pour l'historique des statuts

## Stack technique

| Couche | Technologie |
|---|---|
| Backend | PHP 8 pur, architecture MVC codée de zéro (routeur, contrôleurs, modèles, vues) |
| Base de données | MySQL 8 (12 tables, InnoDB, utf8mb4) |
| Frontend | HTML, Tailwind CSS (CDN), JavaScript |
| Carte | Leaflet + OpenStreetMap |
| Conception | UML |

## Structure

```
app/
  Controllers/   logique des pages (doléances, projets, agent, admin, KYC…)
  Core/          routeur, autoloader, connexion BD, vues, helpers
  Models/        accès aux données (PDO)
config/          fichiers de configuration (exemples fournis)
database/        schema.sql
public/          point d'entrée index.php, CSS, JS, images
views/           gabarits PHP par espace
```

## Installation locale (WAMP / XAMPP)

1. Clonez le dépôt dans le dossier web (`C:\wamp64\www\ecitoyen-niger`).
2. Créez la base `ecitoyen_niger` et importez `database/schema.sql`.
3. Copiez `config/database.example.php` en `config/database.php` et renseignez vos accès MySQL.
4. (Optionnel) Copiez `config/claude.example.php` en `config/claude.php` pour les fonctions IA.
5. Ouvrez `http://localhost/ecitoyen-niger/public/`.

## Auteur

**Ousmane Adamou** — [Benjii-dev2004](https://github.com/Benjii-dev2004)
