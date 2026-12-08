# 🎯 Contexte du projet

Je suis **Ousmane**, étudiant en licence pro à **l'IAT (Institut Africain de Technologie)** au Niger. Je fais mon stage à **l'ANSI (Agence Nationale pour la Société de l'Information)** où je développe ma plateforme de fin d'études : **e-Citoyen Niger**.

## Description du projet

Plateforme web nationale permettant aux citoyens nigériens de soumettre :
- **Doléances** : plaintes/signalements (lampadaires, voirie, eau...) — **SANS inscription**, juste nom + téléphone. Référence : `DOL-2026-00042`
- **Projets citoyens** : initiatives structurantes (associations, ONG, projets agricoles, éducatifs...) — **AVEC inscription + KYC obligatoire** (CNI/passeport/permis). Référence : `PRJ-2026-00015`

## Délai

2 mois. Je suis confortable sur le planning.

# 💻 Stack technique

- **Backend** : PHP 8.4 PUR (pas de framework, MVC artisanal — choix pédagogique pour démontrer la maîtrise des mécanismes sous-jacents lors de la soutenance)
- **BDD** : MySQL 8.4.7 via WAMP
- **Frontend** : HTML/CSS/JS vanilla + Tailwind CDN + Alpine.js (prévu)
- **Carte** : Leaflet.js (prévu)
- **IA** : Claude API (prévu)
- **Méthode d'analyse** : UML (pas MERISE)
- **Versioning** : Git (commits réguliers, GitHub PAS encore configuré)
- **Localisation projet** : `C:\wamp64\www\ecitoyen-niger\`

# 🗄️ Base de données — État actuel

Base : `ecitoyen_niger`. **12 tables créées et opérationnelles**.

## Conventions adoptées (sur conseil du maître de stage)

1. **Convention de nommage** : `id_<table>` partout (PK et FK avec le même nom)
   - Ex : `id_user` PK dans `users` ET FK partout où on référence un user
2. **Séparation users/KYC** : table `users` allégée (12 col) + nouvelle table `verifications_kyc` (12 col)
3. **Table soumissions GARDÉE telle quelle** (22 colonnes) : ratio NULL acceptable, domaine cohérent
4. **InnoDB + utf8mb4 + utf8mb4_unicode_ci** partout

## Liste des 12 tables

1. `services` (id_service, nom, description, contact_email, contact_telephone, timestamps)
2. `categories` (id_categorie, nom, description, type ENUM, id_service FK, actif, timestamps) + UNIQUE(nom,type)
3. `users` (id_user, nom, prenom, email U, telephone U, mot_de_passe, role ENUM, id_service FK, email_verifie_at, actif, timestamps) — 12 colonnes
4. `verifications_kyc` (id_verification, id_user U FK, type_piece, numero_piece, piece_recto/verso, statut, id_user_verificateur FK, verifie_at, motif_rejet, timestamps)
5. `soumissions` (id_soumission, reference U, type, id_user FK, contact_*, titre, description, id_categorie FK, region, commune, quartier, latitude, longitude, statut ENUM 7 valeurs, id_service_affecte FK, id_agent_instructeur FK, resume_ia, id_categorie_suggeree_ia FK, timestamps, 4 INDEX) — 22 colonnes, 5 FK
6. `doleances` (id_doleance, id_soumission U FK CASCADE, urgence ENUM)
7. `projets` (id_projet, id_soumission U FK CASCADE, organisation_porteuse, budget_estime DECIMAL(12,2), duree_mois, beneficiaires_estimes, impact_attendu, plan_mise_en_oeuvre)
8. `pieces_jointes` (id_piece_jointe, id_soumission FK CASCADE, nom_fichier, chemin, type_mime, taille_octets, created_at)
9. `soutiens` (id_soutien, id_soumission FK, id_user FK, date_soutien) + UNIQUE(id_soumission, id_user)
10. `commentaires` (id_commentaire, id_soumission FK, id_user FK, contenu, visible_public BOOL, timestamps)
11. `historique_statuts` (id_historique, id_soumission FK CASCADE, ancien_statut, nouveau_statut, id_user_modificateur FK SET NULL, commentaire, created_at) — audit trail
12. `notifications` (id_notification, id_user FK CASCADE, id_soumission FK SET NULL, titre, message, lu BOOL, created_at)

## Données de test insérées

5 services dans la table `services` :
- Direction de la Voirie
- Service Hydraulique
- Direction de l'Éclairage Public
- Service de la Salubrité
- Direction de l'Éducation

# 🏗️ Mini-framework MVC — État actuel

Architecture MVC artisanale **complète et fonctionnelle**.

## Structure du projet

\`\`\`
ecitoyen-niger/
├── public/
│   ├── .htaccess           ✅ (URL rewriting → index.php)
│   ├── index.php           ✅ (Front Controller)
│   ├── css/, js/
│   └── uploads/{soumissions,identites}/
├── app/
│   ├── Core/
│   │   ├── Database.php    ✅ (Singleton PDO)
│   │   ├── Autoloader.php  ✅ (PSR-4)
│   │   ├── Router.php      ✅ (matching regex avec {id})
│   │   └── View.php        ✅ (système de templates avec extract())
│   ├── Controllers/
│   │   ├── BaseController.php       ✅ (abstract, méthodes render/redirect/post/get)
│   │   ├── AccueilController.php    ✅ (extends BaseController)
│   │   └── ServiceController.php    ✅ (CRUD complet, en cours d'intégration)
│   └── Models/
│       ├── BaseModel.php   ✅ (abstract, connexion PDO + tousLesEnregistrements/trouverParId/supprimer)
│       └── Service.php     ✅ (extends BaseModel, méthodes creer/modifier/trouverParNom/compter)
├── config/
│   └── database.php        ✅
├── database/
│   └── schema.sql          ✅ (12 tables complètes avec convention id_<table>)
├── routes/                 (vide pour l'instant)
└── views/
    ├── accueil.php         ✅
    └── services/           ⏳ (dossier créé, vues à faire)
\`\`\`

## Test fonctionnel actuel

- ✅ http://localhost/ecitoyen-niger/public/ → affiche bien la page d'accueil
- ✅ Mini-framework MVC complet et opérationnel
- ✅ Connexion BD, autoloader, router, vues — tout marche

## Routes définies dans index.php

\`\`\`php
$router->get('/', [App\Controllers\AccueilController::class, 'index']);

// Routes Services (à ajouter pour la prochaine étape)
$router->get('/services', ...);
$router->get('/services/creer', ...);
$router->post('/services', ...);
$router->get('/services/{id}', ...);
$router->get('/services/{id}/modifier', ...);
$router->post('/services/{id}', ...);
$router->post('/services/{id}/supprimer', ...);
\`\`\`

# 📚 Concepts maîtrisés (validés par quiz successifs)

## POO PHP
- ✅ classes vs objets, public/private/protected
- ✅ static vs instance, $this, ::class
- ✅ constructeur, parent::__construct()
- ✅ héritage (extends), classes abstraites
- ✅ namespaces et autoloading PSR-4
- ✅ destructuration `[$a, $b] = $tableau`
- ✅ types de retour (`int|false`, `?array`, `void`, `mixed`)
- ✅ opérateur null coalescent `??`

## Patterns
- ✅ MVC (Model-View-Controller)
- ✅ Front Controller (un seul `index.php`)
- ✅ Singleton (Database)
- ✅ Template View (système de vues avec extract())
- ✅ POST-REDIRECT-GET
- ✅ Table Inheritance (relation 1-1 via UNIQUE)
- ✅ DRY, SRP

## SQL/MySQL
- ✅ PRIMARY KEY, AUTO_INCREMENT, UNSIGNED
- ✅ FOREIGN KEY, ON DELETE CASCADE/SET NULL/RESTRICT
- ✅ UNIQUE simple et composite
- ✅ ENUM, BOOLEAN, TIMESTAMP, DECIMAL pour money/GPS
- ✅ INDEX simples et composites
- ✅ InnoDB, utf8mb4
- ✅ Soft delete (BOOLEAN actif)
- ✅ Audit trail (historique_statuts)
- ✅ Auto-référence (FK vers même table)

## Sécurité
- ✅ PDO + requêtes préparées (anti-injection SQL)
- ✅ Hashage mots de passe (bcrypt via password_hash)
- ✅ Try/catch et exceptions

## Web
- ✅ Routing avec regex (/services/{id} → ([^/]+))
- ✅ Réécriture URL via .htaccess
- ✅ Workflow complet d'une requête HTTP du clic à l'affichage
- ✅ Superglobales $_SERVER, $_POST, $_GET, $_SESSION

# 📄 Documents générés (livrables)

3 documents Word complets dans `/mnt/user-data/outputs/` :

1. **ecitoyen-niger-conception.docx** — Conception initiale du projet (problématique, acteurs, fonctionnalités, planning 8 semaines)

2. **ecitoyen_niger_rapport_stage.docx** — Squelette complet du rapport de stage IAT adapté du modèle d'un ami (page de garde République Niger/IAT, dédicace, remerciements, sigles, 3 chapitres : ANSI/Conception UML/Réalisation, conclusion, biblio, annexes avec budget XOF). Format avec [À COMPLÉTER] en rouge et 💡 conseils en vert.

3. **ecitoyen_modelisation_uml.docx** — Modélisation UML complète : diagramme de classes conceptuel + détaillé (11 classes décrites avec attributs/types), dictionnaire de données (~100 lignes), modèle relationnel, contraintes ON DELETE, 9 phrases prêtes pour la soutenance. **NOTE : ce doc reflète l'ancienne convention `id` simple (avant refactoring) — À METTRE À JOUR plus tard avec convention `id_<table>` et séparation users/verifications_kyc**

# 💬 Préférences pédagogiques (IMPORTANT à respecter)

1. **Ne PAS faire le travail à ma place** mais m'aider à comprendre TOUT
2. **Expliquer chaque concept et chaque ligne de code**
3. **Quiz de vérification systématique** avant d'avancer
4. **Réponses en français**, ton structuré et direct
5. **Ne JAMAIS avancer avec un trou de compréhension**
6. **Travail décomposé en petites étapes**
7. **Récapitulatifs visuels** (schémas, tableaux) demandés régulièrement
8. **Donner des phrases prêtes pour la soutenance** régulièrement

# 🎯 État actuel précis (où on en est)

Je viens de terminer la **Leçon 16** : création du modèle `Service` avec test réussi (PHP discute avec MySQL pour la première fois via test_service.php qui a été supprimé après validation).

**Leçon 17 EN COURS** : création de `ServiceController` complet (le code a été fourni, je dois le créer dans `app/Controllers/ServiceController.php` et ajouter les routes dans `index.php`).

# ⏭️ Prochaines étapes

## Immédiat
- [ ] Créer `app/Controllers/ServiceController.php` (code déjà fourni)
- [ ] Ajouter les 7 routes services dans `public/index.php`
- [ ] Créer le dossier `views/services/` (vide pour l'instant)
- [ ] Vérifier que la page d'accueil marche toujours

## Leçon 18 (à venir)
Créer les 3 vues HTML pour les services :
- `views/services/liste.php` (tableau de tous les services)
- `views/services/detail.php` (détail d'un service)
- `views/services/formulaire.php` (formulaire création/modification)
- Bonus : `views/erreurs/404.php`

## Leçon 19 (test final)
Tester tout le CRUD Services dans le navigateur :
- /services → liste
- /services/creer → formulaire
- POST /services → création
- /services/1 → détail
- /services/1/modifier → modification
- /services/1/supprimer → suppression

## Leçons suivantes (après le CRUD Services)
- **Auth** : login/register/logout (AuthController + ProfilController + KycController)
- **CRUD Categories** (sera rapide car pattern similaire à Services)
- **DoleanceController** (orchestre plusieurs modèles : Soumission + Doleance + PieceJointe + HistoriqueStatut + Notification)
- **ProjetController** (similaire mais pour les projets)
- **Soutien, commentaires**
- **Recherche, filtres, cartographie Leaflet**
- **Intégration IA Claude API** (catégorisation, détection doublons, résumés)
- **Tableau de bord public** (statistiques, open data)

## Tâches transverses
- [ ] Configuration GitHub (push initial — Ousmane a dit "on verra ça après")
- [ ] Mettre à jour `ecitoyen_modelisation_uml.docx` avec la nouvelle convention `id_<table>` et la séparation users/verifications_kyc
- [ ] Plus tard : créer les diagrammes UML graphiques sur draw.io (cas d'utilisation, classes, séquences)
- [ ] Compléter le rapport de stage avec infos perso (nom complet, encadreur, dates, organigramme ANSI)

# 📝 Phrases clés validées pour soutenance

À mémoriser :
- "PDO avec requêtes préparées pour bloquer les injections SQL"
- "Pattern Singleton pour la connexion BD"
- "FLOAT interdit pour de l'argent, DECIMAL exact"
- "Soft delete via BOOLEAN actif pour préserver l'historique"
- "Sur recommandation de mon maître de stage, j'ai séparé users et verifications_kyc pour respecter le SRP"
- "Audit trail via historique_statuts pour traçabilité administrative"
- "Mini-framework MVC inspiré de Laravel/Symfony codé from scratch pour démontrer la maîtrise des mécanismes sous-jacents"
- "Réécriture d'URL via .htaccess pour Front Controller pattern et URLs propres"
- "Pattern POST-REDIRECT-GET pour éviter les doublons en cas de F5 sur un formulaire"
- "Convention de nommage id_<table> pour cohérence visuelle des FK"
- "Pattern Template View : Controller délègue la présentation à un fichier de vue PHP via extract()"
- "DRY : BaseController et BaseModel centralisent le code commun aux controllers/models"

# 🚀 Action de la prochaine conversation

Continuer la **Leçon 17** : finir le ServiceController et tester (sans les vues encore, on ajoute les routes mais on visite juste / pour vérifier que rien n'est cassé). Ensuite enchaîner sur la **Leçon 18** : créer les 3 vues HTML services pour avoir un CRUD fonctionnel.