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

    // Obligation de changer le mot de passe (1re connexion d'un compte créé par l'admin) :
    // on bloque l'accès à tout, SAUF la page de changement elle-même et la déconnexion.
    if (!empty($_SESSION['doit_changer_mdp'])) {
        $uri = $_SERVER['REQUEST_URI'] ?? '';
        if (!str_contains($uri, '/profil/mot-de-passe') && !str_contains($uri, '/logout')) {
            $this->redirect('/profil/mot-de-passe');
            exit;
        }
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
 * Vérifie que l'utilisateur connecté est un porteur de projet
 * dont le KYC a été VÉRIFIÉ (statut = 'verifie').
 * 
 * Sinon : redirige vers une page 403 avec un message contextuel
 * selon le statut KYC actuel.
 */
protected function requireKycValide(): void
{
    // 1. Auth obligatoire
    $this->requireAuth();

    // 2. Rôle 'porteur_projet' obligatoire
    if (($_SESSION['role'] ?? null) !== 'porteur_projet') {
        http_response_code(403);
        $this->render('erreurs/403', [
            'titre'   => 'Accès refusé',
            'message' => "Seuls les porteurs de projet inscrits peuvent soumettre des projets citoyens.",
        ]);
        exit;
    }

    // 3. Récupération du KYC en BD
    $verifKycModel = new \App\Models\VerificationKyc();
    $kyc = $verifKycModel->trouverParUser((int) $_SESSION['id_user']);

    // 4. Si KYC vérifié → on laisse passer (sortie silencieuse)
    if ($kyc !== null && $kyc['statut'] === 'verifie') {
        return;
    }

    // 5. Sinon : page 403 avec message contextuel selon l'état du KYC
    $statut = $kyc['statut'] ?? null;

    [$titre, $message, $lienCta, $libelleCta] = match ($statut) {
        'en_attente', 'en_cours_verification' => [
            'KYC en cours d\'examen',
            "Votre dossier KYC a bien été reçu et est en cours d'examen par nos agents. Vous pourrez soumettre un projet dès qu'il aura été validé.",
            '/profil',
            'Retour à mon tableau de bord',
        ],
        'rejete' => [
            'KYC rejeté',
            "Votre dossier KYC a été rejeté. Veuillez consulter les détails dans votre tableau de bord et soumettre un nouveau dossier.",
            '/profil/kyc',
            'Soumettre un nouveau KYC',
        ],
        default => [ // null = aucun KYC soumis
            'Vérification d\'identité requise',
            "Pour soumettre un projet citoyen, vous devez d'abord faire vérifier votre identité (KYC). C'est une étape obligatoire et rapide.",
            '/profil/kyc',
            'Soumettre mon KYC',
        ],
    };

    http_response_code(403);
    $this->render('erreurs/403', [
        'titre'      => $titre,
        'message'    => $message,
        'lienCta'    => $lienCta,
        'libelleCta' => $libelleCta,
    ]);
    exit;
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
        // Token stable pour toute la session (patron OWASP « Synchronizer Token »).
        // On ne régénère PAS à chaque affichage : sinon un re-rendu intermédiaire
        // (bouton Précédent, 2e onglet) périme le token des pages déjà ouvertes
        // et provoque « Session expirée » au clic suivant.
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Vérifie que le token CSRF reçu correspond à celui stocké en session.
     * Le token est persistant (par session), pas one-shot : il reste valide
     * tant que la session dure.
     * Si OK : retourne true. Si KO : retourne false (requête refusée).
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

        // Token persistant par session : on NE le supprime PAS après usage.
        // Il reste valide tant que la session dure, ce qui évite les faux
        // « Session expirée » (bouton Précédent, 2e onglet, re-soumission).
        return $valide;
    }
    protected function traiterUploadPhoto(array $fichier): array|false
{
    // -------------------------------------------------------------
    // Constantes de validation
    // -------------------------------------------------------------
    $TAILLE_MAX = 5 * 1024 * 1024; // 5 Mo
    $TYPES_MIME_OK = ['image/jpeg', 'image/png'];
    $EXTENSIONS_OK = ['jpg', 'jpeg', 'png'];
    $DOSSIER_DESTINATION = __DIR__ . '/../../public/uploads/soumissions/';

    // -------------------------------------------------------------
    // Vérification 1 : code d'erreur PHP
    // -------------------------------------------------------------
    // UPLOAD_ERR_OK = 0 = pas d'erreur
    if ($fichier['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    // -------------------------------------------------------------
    // Vérification 2 : taille
    // -------------------------------------------------------------
    if ($fichier['size'] <= 0 || $fichier['size'] > $TAILLE_MAX) {
        return false;
    }

    // -------------------------------------------------------------
    // Vérification 3 : extension whitelist
    // -------------------------------------------------------------
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $EXTENSIONS_OK, true)) {
        return false;
    }

    // -------------------------------------------------------------
    // Vérification 4 : MIME réel via finfo_file (lecture des octets)
    // -------------------------------------------------------------
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeReel = finfo_file($finfo, $fichier['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeReel, $TYPES_MIME_OK, true)) {
        return false;
    }

    // -------------------------------------------------------------
    // Génération d'un nom unique côté serveur
    // -------------------------------------------------------------
    $nomUnique = bin2hex(random_bytes(16)) . '.' . $extension;
    $cheminAbsolu = $DOSSIER_DESTINATION . $nomUnique;

    // -------------------------------------------------------------
    // Déplacement sécurisé via move_uploaded_file
    // -------------------------------------------------------------
    if (!move_uploaded_file($fichier['tmp_name'], $cheminAbsolu)) {
        return false;
    }

    // -------------------------------------------------------------
    // Succès : on retourne les données pour BD
    // -------------------------------------------------------------
    return [
        'nom_fichier'   => $fichier['name'], // nom ORIGINAL (juste pour affichage)
        'chemin'        => 'uploads/soumissions/' . $nomUnique, // chemin RELATIF
        'type_mime'     => $mimeReel,
        'taille_octets' => $fichier['size'],
    ];
}
/** True si l'agent connecté appartient au service dispatcher "Affectation". */
protected function estServiceAffectation(): bool
{
    return ($_SESSION['nom_service'] ?? '') === 'Affectation';
}
/**
 * True si l'utilisateur connecté peut vérifier les KYC :
 * admin OU agent du service dispatcher "Affectation".
 * (cf. CLAUDE.md §9.1 : vérificateurs = agents service Affectation + admin)
 */
protected function estVerificateurKyc(): bool
{
    $role = $_SESSION['role'] ?? '';
    return $role === 'admin' || ($role === 'agent' && $this->estServiceAffectation());
}
protected function transposerFichiers(array $filesEntry): array
{
    $resultat = [];
    $nbFichiers = count($filesEntry['name']);

    for ($i = 0; $i < $nbFichiers; $i++) {
        $resultat[] = [
            'name'     => $filesEntry['name'][$i],
            'type'     => $filesEntry['type'][$i],
            'tmp_name' => $filesEntry['tmp_name'][$i],
            'error'    => $filesEntry['error'][$i],
            'size'     => $filesEntry['size'][$i],
        ];
    }

    return $resultat;
}
/**
 * Retourne la liste des 8 régions administratives du Niger.
 * Utilisée par les formulaires de localisation (doléances + projets).
 * Remontée ici (pull-up) car partagée par plusieurs contrôleurs.
 */
protected function getRegions(): array
{
    return [
        'Agadez', 'Diffa', 'Dosso', 'Maradi',
        'Niamey', 'Tahoua', 'Tillabéri', 'Zinder',
    ];
}

}