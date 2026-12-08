<?php

namespace App\Controllers;

use App\Models\User;

class AuthController extends BaseController
{
    private User $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    /**
     * Affiche le formulaire de connexion.
     * URL : GET /login
     */
    public function loginForm(): void
    {
        // Si déjà connecté, on redirige
        if (isset($_SESSION['id_user'])) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/login', [
            'titre' => 'Connexion',
        ]);
    }

    /**
     * Traite la soumission du formulaire de connexion.
     * URL : POST /login
     */
    public function login(): void
    {
        $email = trim($this->post('email', ''));
        $motDePasse = $this->post('mot_de_passe', '');

        if (empty($email) || empty($motDePasse)) {
            $this->render('auth/login', [
                'titre' => 'Connexion',
                'erreur' => 'Veuillez remplir tous les champs.',
                'email' => $email,
            ]);
            return;
        }

        $user = $this->userModel->authentifier($email, $motDePasse);

        if (!$user) {
            $this->render('auth/login', [
                'titre' => 'Connexion',
                'erreur' => 'Email ou mot de passe incorrect.',
                'email' => $email,
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['id_service'] = $user['id_service'] ?? null;

        // Nom du service (pour distinguer le dispatcher "Affectation")
        $_SESSION['nom_service'] = null;
        if (!empty($user['id_service'])) {
            $serv = (new \App\Models\Service())->trouverParId((int) $user['id_service']);
            $_SESSION['nom_service'] = $serv['nom'] ?? null;
        }

        // Obligation de changer le mot de passe à la 1re connexion (comptes créés par l'admin).
        // Tant que le flag est posé, requireAuth() force le passage par /profil/mot-de-passe.
        $_SESSION['doit_changer_mdp'] = !empty($user['doit_changer_mdp']);
        if ($_SESSION['doit_changer_mdp']) {
            $this->redirect('/profil/mot-de-passe');
            return;
        }

        $this->redirect($this->urlDashboard($user['role']));
    }
    public function logout(): void
    {
        // Vider la session
        $_SESSION = [];

        // Détruire le cookie de session
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Détruire la session
        session_destroy();

        // Redirection vers l'accueil
        $this->redirect('/');
    }
    /**
 * Affiche le formulaire d'inscription.
 * URL : GET /register
 */
public function registerForm(): void
{
    if (isset($_SESSION['id_user'])) {
        $this->redirect('/');
        return;
    }

    $this->render('auth/register', [
        'titre' => 'Créer un compte',
    ]);
}

/**
 * Traite la soumission du formulaire d'inscription.
 * URL : POST /register
 */
public function register(): void
{
    // 1. Récupération des données
    $donnees = [
        'nom' => trim($this->post('nom', '')),
        'prenom' => trim($this->post('prenom', '')),
        'email' => trim(strtolower($this->post('email', ''))),
        'telephone' => trim($this->post('telephone', '')),
        'mot_de_passe' => $this->post('mot_de_passe', ''),
        'mot_de_passe_confirm' => $this->post('mot_de_passe_confirm', ''),
    ];

    // 2. Validation
    $erreur = $this->validerInscription($donnees);

    if ($erreur !== null) {
        // On retire les mots de passe avant de réafficher (sécurité)
        unset($donnees['mot_de_passe'], $donnees['mot_de_passe_confirm']);
        $this->render('auth/register', [
            'titre' => 'Créer un compte',
            'erreur' => $erreur,
            'donnees' => $donnees,
        ]);
        return;
    }

    // 3. Création de l'utilisateur (rôle porteur_projet par défaut)
    $idUser = $this->userModel->creer([
        'nom' => $donnees['nom'],
        'prenom' => $donnees['prenom'],
        'email' => $donnees['email'],
        'telephone' => $donnees['telephone'],
        'mot_de_passe' => $donnees['mot_de_passe'],
        // role par défaut = porteur_projet
    ]);

    if (!$idUser) {
        $this->render('auth/register', [
            'titre' => 'Créer un compte',
            'erreur' => 'Erreur lors de la création du compte. Réessayez.',
            'donnees' => $donnees,
        ]);
        return;
    }

    // 4. Connexion automatique
    session_regenerate_id(true);
    $_SESSION['id_user'] = $idUser;
    $_SESSION['nom'] = $donnees['nom'];
    $_SESSION['prenom'] = $donnees['prenom'];
    $_SESSION['email'] = $donnees['email'];
    $_SESSION['role'] = 'porteur_projet';
    // Le porteur crée lui-même son compte : pas d'obligation de changement.
    $_SESSION['doit_changer_mdp'] = false;

    // 5. Redirection vers l'accueil avec un message de bienvenue
    $this->redirect($this->urlDashboard('porteur_projet'));
}

/**
 * Valide les données d'inscription.
 * @return string|null Message d'erreur ou null si OK
 */
private function validerInscription(array $donnees): ?string
{
    // Champs obligatoires
    if (empty($donnees['nom']) || empty($donnees['prenom'])) {
        return 'Le nom et le prénom sont obligatoires.';
    }

    if (empty($donnees['email'])) {
        return "L'email est obligatoire.";
    }

    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        return "L'email n'est pas valide.";
    }

    if (empty($donnees['telephone'])) {
        return 'Le téléphone est obligatoire.';
    }

    if (strlen($donnees['telephone']) < 8) {
        return 'Le téléphone doit contenir au moins 8 chiffres.';
    }

    // Mot de passe
    if (strlen($donnees['mot_de_passe']) < 8) {
        return 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (!preg_match('/[A-Za-z]/', $donnees['mot_de_passe']) || !preg_match('/[0-9]/', $donnees['mot_de_passe'])) {
        return 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
    }

    if ($donnees['mot_de_passe'] !== $donnees['mot_de_passe_confirm']) {
        return 'Les deux mots de passe ne correspondent pas.';
    }

    // Vérification doublons
    if ($this->userModel->trouverParEmail($donnees['email'])) {
        return 'Cet email est déjà utilisé.';
    }

    if ($this->userModel->trouverParTelephone($donnees['telephone'])) {
        return 'Ce numéro de téléphone est déjà utilisé.';
    }

    return null; // Tout va bien
}
/**
 * Retourne l'URL du dashboard correspondant au rôle de l'utilisateur.
 */
private function urlDashboard(string $role): string
{
    return match ($role) {
        'admin' => '/admin',
        'agent' => '/agent',
        'responsable' => '/responsable',
        default => '/profil', // porteur_projet par défaut
    };
}
}