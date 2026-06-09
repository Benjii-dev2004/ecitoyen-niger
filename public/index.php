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

// 2. Chargement de l'autoloader
require __DIR__ . '/../app/Core/Autoloader.php';

use App\Core\Autoloader;
use App\Core\Router;

Autoloader::register();

// 3. Création du Router
$router = new Router();

// 4. Définition des routes
$router->get('/', [App\Controllers\AccueilController::class, 'index']);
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
$router->get('/profil/kyc', [App\Controllers\KycController::class, 'formulaire']);
$router->post('/profil/kyc', [App\Controllers\KycController::class, 'soumettre']);
$router->get('/admin', [App\Controllers\AdminController::class, 'dashboard']);
$router->get('/agent', [App\Controllers\AgentController::class, 'dashboard']);
$router->get('/responsable', [App\Controllers\ResponsableController::class, 'dashboard']);
$router->get('/agent/soumissions', [App\Controllers\AgentController::class, 'soumissions']);
$router->get('/agent/service', [App\Controllers\AgentController::class, 'service']);
$router->post('/agent/service/{id}/traiter',    [App\Controllers\AgentController::class, 'executerService']);
$router->get('/agent/service/{id}',             [App\Controllers\AgentController::class, 'traiterService']);
$router->post('/agent/soumissions/{id}/traiter', [App\Controllers\AgentController::class, 'traiter']);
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