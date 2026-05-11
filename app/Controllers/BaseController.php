<?php

namespace App\Controllers;

use App\Core\View;

abstract class BaseController
{
    protected View $view;

    public function __construct()
    {
        $this->view = new View();
    }

    /**
     * Affiche une vue avec des données.
     */
    protected function render(string $vue, array $donnees = []): void
    {
        $this->view->render($vue, $donnees);
    }

    /**
     * Redirige vers une autre URL et arrête le script.
     */
    protected function redirect(string $url): void
    {
        $basePath = '/ecitoyen-niger/public';
        header("Location: {$basePath}{$url}");
        exit;
    }

    /**
     * Récupère une donnée envoyée en POST (avec valeur par défaut).
     */
    protected function post(string $cle, mixed $defaut = null): mixed
    {
        return $_POST[$cle] ?? $defaut;
    }

    /**
     * Récupère une donnée envoyée en GET (avec valeur par défaut).
     */
    protected function get(string $cle, mixed $defaut = null): mixed
    {
        return $_GET[$cle] ?? $defaut;
    }
    /**
 * Vérifie que l'utilisateur est connecté.
 * Sinon, redirige vers la page de connexion.
 */
protected function requireAuth(): void
{
    if (!isset($_SESSION['id_user'])) {
        $this->redirect('/login');
        exit;
    }
}

/**
 * Vérifie que l'utilisateur a un rôle parmi ceux autorisés.
 * @param array $rolesAutorises Ex: ['admin', 'agent']
 */
protected function requireRole(array $rolesAutorises): void
{
    $this->requireAuth();
    
    if (!in_array($_SESSION['role'], $rolesAutorises, true)) {
        http_response_code(403);
        $this->render('erreurs/403', ['titre' => 'Accès refusé']);
        exit;
    }
}

/**
 * Vérifie que l'utilisateur est admin.
 */
protected function requireAdmin(): void
{
    $this->requireRole(['admin']);
}
/**
     * Génère un token CSRF unique pour le formulaire, et le stocke en session.
     * Le token est valide pour UNE seule soumission (one-shot).
     * 
     * Usage : dans une vue de formulaire :
     *   <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
     * 
     * @return string Token aléatoire de 64 caractères hexadécimaux
     */
    protected function genererTokenCsrf(): string
    {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    /**
     * Vérifie que le token CSRF reçu correspond à celui stocké en session.
     * Si OK : invalide le token (one-shot) et retourne true.
     * Si KO : retourne false (la requête doit être refusée).
     * 
     * @return bool true si valide, false sinon
     */
    protected function verifierTokenCsrf(): bool
    {
        // Token reçu via POST
        $tokenRecu = $this->post('csrf_token', '');

        // Token attendu (stocké en session)
        $tokenAttendu = $_SESSION['csrf_token'] ?? null;

        // Aucun token en session OU pas de token reçu → refus
        if ($tokenAttendu === null || empty($tokenRecu)) {
            return false;
        }

        // Comparaison en temps constant (résistant aux attaques temporelles)
        $valide = hash_equals($tokenAttendu, $tokenRecu);

        // One-shot : on supprime le token de la session, valide ou non
        unset($_SESSION['csrf_token']);

        return $valide;
    }
}