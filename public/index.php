<?php

/**
 * ===================================================================
 * Front Controller — Point d'entrée unique de l'application
 * 
 * Toutes les requêtes HTTP passent par ce fichier grâce à la
 * réécriture d'URL configurée dans .htaccess.
 * ===================================================================
 */

// 1. Démarrage de la session
session_start();
// Définir le chemin racine du projet
define('ROOT_PATH', dirname(__DIR__));

// 2. Chargement de l'autoloader
require __DIR__ . '/../app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Router;

Autoloader::register();

// Fonctions utilitaires globales (icônes SVG, etc.)
require __DIR__ . '/../app/Core/helpers.php';

// 3. Création du Router
$router = new Router();

// 4. Définition des routes
$router->get('/', [App\Controllers\AccueilController::class, 'index']);
// Carte publique des soumissions géolocalisées (Phase 6)
$router->get('/carte', [App\Controllers\CarteController::class, 'index']);
// Statistiques publiques (open data, Phase 6)
$router->get('/statistiques', [App\Controllers\StatistiquesController::class, 'index']);
// Routes pour les services
$router->get('/services', [App\Controllers\ServiceController::class, 'index']);
$router->get('/services/creer', [App\Controllers\ServiceController::class, 'creer']);
$router->post('/services', [App\Controllers\ServiceController::class, 'enregistrer']);
$router->get('/services/{id}', [App\Controllers\ServiceController::class, 'voir']);
$router->get('/services/{id}/modifier', [App\Controllers\ServiceController::class, 'modifier']);
$router->post('/services/{id}', [App\Controllers\ServiceController::class, 'mettreAJour']);
$router->post('/services/{id}/supprimer', [App\Controllers\ServiceController::class, 'supprimer']);
// Routes authentification
$router->get('/login', [App\Controllers\AuthController::class, 'loginForm']);
$router->post('/login', [App\Controllers\AuthController::class, 'login']);
$router->post('/logout', [App\Controllers\AuthController::class, 'logout']);
$router->get('/register', [App\Controllers\AuthController::class, 'registerForm']);
$router->post('/register', [App\Controllers\AuthController::class, 'register']);
$router->get('/profil', [App\Controllers\ProfilController::class, 'dashboard']);
$router->get('/profil/mot-de-passe',  [App\Controllers\ProfilController::class, 'formulaireMotDePasse']);
$router->post('/profil/mot-de-passe', [App\Controllers\ProfilController::class, 'changerMotDePasse']);
$router->get('/profil/kyc', [App\Controllers\KycController::class, 'formulaire']);
$router->post('/profil/kyc', [App\Controllers\KycController::class, 'soumettre']);

$router->get('/admin', [App\Controllers\AdminController::class, 'dashboard']);
$router->get('/admin/categories/creer',        [App\Controllers\AdminController::class, 'creerCategorie']);
$router->post('/admin/categories/{id}/toggle', [App\Controllers\AdminController::class, 'toggleCategorie']);
$router->post('/admin/categories',             [App\Controllers\AdminController::class, 'enregistrerCategorie']);
$router->get('/admin/categories/{id}/modifier',[App\Controllers\AdminController::class, 'modifierCategorie']);
$router->get('/admin/categories', [App\Controllers\AdminController::class, 'categories']);
$router->get('/admin/utilisateurs/creer', [App\Controllers\AdminController::class, 'creerUtilisateur']);
$router->post('/admin/utilisateurs',      [App\Controllers\AdminController::class, 'enregistrerUtilisateur']);
$router->get('/admin/utilisateurs', [App\Controllers\AdminController::class, 'utilisateurs']);
$router->post('/admin/utilisateurs/{id}/toggle', [App\Controllers\AdminController::class, 'toggleUtilisateur']);
// Vue globale des soumissions (lecture admin)
$router->get('/admin/soumissions', [App\Controllers\AdminController::class, 'soumissions']);
// Tableau de bord statistique (lecture admin)
$router->get('/admin/statistiques', [App\Controllers\AdminController::class, 'statistiques']);
// Routes KYC (administration)
$router->get('/admin/kyc', [App\Controllers\AdminController::class, 'kyc']);
$router->post('/admin/kyc/valider/{id}', [App\Controllers\AdminController::class, 'validerKyc']);
$router->post('/admin/kyc/rejeter/{id}', [App\Controllers\AdminController::class, 'rejeterKyc']);

$router->get('/agent', [App\Controllers\AgentController::class, 'dashboard']);
$router->get('/responsable', [App\Controllers\ResponsableController::class, 'dashboard']);
$router->get('/agent/soumissions', [App\Controllers\AgentController::class, 'soumissions']);
$router->get('/agent/service', [App\Controllers\AgentController::class, 'service']);
$router->post('/agent/service/{id}/traiter',    [App\Controllers\AgentController::class, 'executerService']);
$router->get('/agent/service/{id}',             [App\Controllers\AgentController::class, 'traiterService']);
$router->post('/agent/soumissions/{id}/traiter', [App\Controllers\AgentController::class, 'traiter']);
$router->post('/agent/soumissions/{id}/categoriser', [App\Controllers\AgentController::class, 'suggererCategorie']);
$router->get('/agent/soumissions/{id}', [App\Controllers\AgentController::class, 'instruire']);

// (D'autres routes seront ajoutées ici plus tard)
// Routes doléances (soumission publique sans inscription)
$router->get('/doleances', [App\Controllers\DoleanceController::class, 'index']);
$router->get('/doleances/creer', [App\Controllers\DoleanceController::class, 'creer']);
$router->post('/doleances', [App\Controllers\DoleanceController::class, 'enregistrer']);
$router->get('/doleances/confirmation', [App\Controllers\DoleanceController::class, 'confirmation']);
$router->post('/doleances/{id}/soutenir', [App\Controllers\DoleanceController::class, 'soutenir']);
$router->get('/doleances/suivre', [App\Controllers\DoleanceController::class, 'suivre']);                   
$router->post('/doleances/suivre', [App\Controllers\DoleanceController::class, 'rechercherParReference']);      
$router->post('/doleances/{id}/commenter', [App\Controllers\DoleanceController::class, 'commenter']);
$router->get('/doleances/{id}', [App\Controllers\DoleanceController::class, 'voir']);
// Routes projets (soumission par porteurs avec KYC validé)
$router->get('/projets', [App\Controllers\ProjetController::class, 'index']);
$router->get('/projets/creer', [App\Controllers\ProjetController::class, 'creer']);
$router->post('/projets', [App\Controllers\ProjetController::class, 'enregistrer']);
$router->get('/projets/confirmation', [App\Controllers\ProjetController::class, 'confirmation']);
$router->get('/projets/suivre',  [App\Controllers\ProjetController::class, 'suivre']);
$router->post('/projets/suivre', [App\Controllers\ProjetController::class, 'rechercherParReference']);
$router->get('/profil/doleances', [App\Controllers\ProfilController::class, 'mesDoleances']);
$router->get('/profil/projets',   [App\Controllers\ProfilController::class, 'mesProjets']);
$router->post('/projets/{id}/soutenir',  [App\Controllers\ProjetController::class, 'soutenir']);
$router->post('/projets/{id}/commenter', [App\Controllers\ProjetController::class, 'commenter']);
$router->get('/projets/{id}', [App\Controllers\ProjetController::class, 'voir']);

$router->get('/responsable/equipe',      [App\Controllers\ResponsableController::class, 'equipe']);
$router->get('/responsable/soumissions', [App\Controllers\ResponsableController::class, 'soumissions']);
// Routes sécurisées pour les pièces d'identité (KYC)
$router->get('/fichier/identite/{id}/{cote}', [App\Controllers\FichierController::class, 'voirIdentite']);


// 5. Récupération de la méthode HTTP et de l'URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// 6. Si on est dans un sous-dossier (cas WAMP), on retire le préfixe
$basePath = '/ecitoyen-niger/public';
if (str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath));
}
if ($uri === '') {
    $uri = '/';
}

// 7. Délégation au Router
$router->dispatch($method, $uri);