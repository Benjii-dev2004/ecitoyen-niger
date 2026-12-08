<?php

namespace App\Controllers;

class AdminController extends BaseController
{
    /**
     * Affiche le tableau de bord administrateur.
     */
    public function dashboard(): void
    {
        // 1. Sécurité : seul un admin peut accéder ici
        $this->requireAdmin();

        // 2. Compteurs globaux de la plateforme
        $soumissionModel = new \App\Models\Soumission();
        $kycModel        = new \App\Models\VerificationKyc();
        $userModel       = new \App\Models\User();

        $parStatut = $soumissionModel->compterParStatut();
        $parType   = $soumissionModel->compterParType();
        $kyc       = $kycModel->compterParStatut();

        // 3. Données pour la vue
        $donnees = [
            'titre'            => 'Administration',
            'prenom'           => $_SESSION['prenom'] ?? 'Admin',
            'nom'              => $_SESSION['nom'] ?? '',
            'totalSoumissions' => array_sum($parStatut),
            'nbDoleances'      => $parType['doleance'] ?? 0,
            'nbProjets'        => $parType['projet'] ?? 0,
            // KYC « à traiter » = en_attente + en_cours_verification
            'kycEnAttente'     => ($kyc['en_attente'] ?? 0) + ($kyc['en_cours_verification'] ?? 0),
            'nbUtilisateurs'   => $userModel->compterActifs(),
        ];

        // 4. Affichage
        $this->render('admin/dashboard', $donnees);
    }
    /**
 * Liste tous les utilisateurs de la plateforme.
 * URL : GET /admin/utilisateurs
 */
public function utilisateurs(): void
{
    $this->requireAdmin();

    $userModel = new \App\Models\User();
    $utilisateurs = $userModel->listerTous();

    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    $this->render('admin/utilisateurs', [
        'titre'        => 'Gestion des utilisateurs',
        'utilisateurs' => $utilisateurs,
        'flashSucces'  => $flashSucces,
        'flashErreur'  => $flashErreur,
        'csrfToken'    => $this->genererTokenCsrf(),
    ]);
}
/**
 * Affiche la liste des KYC en attente (admin + agents Affectation)
 */
public function kyc(): void
{
    // Garde : admin OU agent du service Affectation
    $this->requireAuth();
    if (!$this->estVerificateurKyc()) {
        http_response_code(403);
        $this->render('erreurs/403', [
            'titre'   => 'Accès refusé',
            'message' => 'Seuls les administrateurs et les agents du service Affectation peuvent valider les KYC.',
        ]);
        return;
    }

    $kycModel = new \App\Models\VerificationKyc();
    $kycs = $kycModel->listerEnAttente();

    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    $this->render('admin/kyc/lister', [
        'titre'       => 'KYC en attente de validation',
        'kycs'        => $kycs,
        'flashSucces' => $flashSucces,
        'flashErreur' => $flashErreur,
        'csrfToken'   => $this->genererTokenCsrf(),
    ]);
}

/**
 * Valider un KYC (statut → verifie).
 * URL : POST /admin/kyc/valider/{id}
 */
public function validerKyc(string $id): void
{
    $this->requireAuth();
    if (!$this->estVerificateurKyc()) {
        http_response_code(403);
        $this->render('erreurs/403', ['titre' => 'Accès refusé']);
        return;
    }

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/kyc');
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $_SESSION['flash_erreur'] = 'Identifiant KYC invalide.';
        $this->redirect('/admin/kyc');
        return;
    }
    $id = (int) $id;

    $kycModel = new \App\Models\VerificationKyc();
    $kyc = $kycModel->trouverParId($id);
    if (!$kyc || !in_array($kyc['statut'], ['en_attente', 'en_cours_verification'], true)) {
        $_SESSION['flash_erreur'] = "Ce dossier n'est plus en attente de vérification.";
        $this->redirect('/admin/kyc');
        return;
    }

    $ok = $kycModel->valider($id, (int) $_SESSION['id_user']);
    $_SESSION[$ok ? 'flash_succes' : 'flash_erreur'] = $ok
        ? 'KYC validé avec succès.'
        : 'Erreur lors de la validation.';
    $this->redirect('/admin/kyc');
}

/**
 * Rejeter un KYC avec motif (statut → rejete).
 * URL : POST /admin/kyc/rejeter/{id}
 */
public function rejeterKyc(string $id): void
{
    $this->requireAuth();
    if (!$this->estVerificateurKyc()) {
        http_response_code(403);
        $this->render('erreurs/403', ['titre' => 'Accès refusé']);
        return;
    }

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/kyc');
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $_SESSION['flash_erreur'] = 'Identifiant KYC invalide.';
        $this->redirect('/admin/kyc');
        return;
    }
    $id = (int) $id;

    $motif = trim($this->post('motif_rejet', ''));
    if ($motif === '') {
        $_SESSION['flash_erreur'] = 'Le motif de rejet est obligatoire.';
        $this->redirect('/admin/kyc');
        return;
    }

    $kycModel = new \App\Models\VerificationKyc();
    $kyc = $kycModel->trouverParId($id);
    if (!$kyc || !in_array($kyc['statut'], ['en_attente', 'en_cours_verification'], true)) {
        $_SESSION['flash_erreur'] = "Ce dossier n'est plus en attente de vérification.";
        $this->redirect('/admin/kyc');
        return;
    }

    $ok = $kycModel->rejeter($id, (int) $_SESSION['id_user'], $motif);
    $_SESSION[$ok ? 'flash_succes' : 'flash_erreur'] = $ok
        ? 'KYC rejeté.'
        : 'Erreur lors du rejet.';
    $this->redirect('/admin/kyc');
}
/**
 * Vue globale (lecture admin) de TOUTES les soumissions, tous services/statuts.
 * Filtres optionnels par type et statut (en query string).
 * URL : GET /admin/soumissions
 */
public function soumissions(): void
{
    $this->requireAdmin();

    // Filtres optionnels, validés en whitelist (null si absent/invalide)
    $typesValides   = ['doleance', 'projet'];
    $statutsValides = ['soumis', 'en_instruction', 'affecte', 'valide', 'en_cours', 'termine', 'rejete'];

    $type   = $this->get('type', '');
    $statut = $this->get('statut', '');

    $filtres = [
        'type'   => in_array($type, $typesValides, true)     ? $type   : null,
        'statut' => in_array($statut, $statutsValides, true) ? $statut : null,
    ];

    $soumissionModel = new \App\Models\Soumission();
    $soumissions = $soumissionModel->listerTout($filtres);

    $this->render('admin/soumissions', [
        'titre'        => 'Toutes les soumissions',
        'soumissions'  => $soumissions,
        'filtreType'   => $filtres['type'],
        'filtreStatut' => $filtres['statut'],
    ]);
}
/**
 * Tableau de bord statistique (lecture admin) : agrégats de la plateforme.
 * URL : GET /admin/statistiques
 */
public function statistiques(): void
{
    $this->requireAdmin();

    $soumissionModel = new \App\Models\Soumission();
    $kycModel        = new \App\Models\VerificationKyc();

    $this->render('admin/statistiques', [
        'titre'        => 'Statistiques',
        'parStatut'    => $soumissionModel->compterParStatut(),
        'parType'      => $soumissionModel->compterParType(),
        'parService'   => $soumissionModel->compterParService(),
        'kycParStatut' => $kycModel->compterParStatut(),
    ]);
}
/**
 * Affiche le formulaire de création de compte.
 * URL : GET /admin/utilisateurs/creer
 */
public function creerUtilisateur(): void
{
    $this->requireAdmin();

    $this->render('admin/creer_utilisateur', [
        'titre'     => 'Nouveau compte',
        'services'  => (new \App\Models\Service())->tousLesEnregistrements(),
        'csrfToken' => $this->genererTokenCsrf(),
    ]);
}

/**
 * Traite la création d'un compte (POST).
 * URL : POST /admin/utilisateurs
 */
public function enregistrerUtilisateur(): void
{
    $this->requireAdmin();

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/utilisateurs/creer');
        return;
    }

    $donnees = [
        'nom'        => trim($this->post('nom', '')),
        'prenom'     => trim($this->post('prenom', '')),
        'email'      => trim(strtolower($this->post('email', ''))),
        'telephone'  => trim($this->post('telephone', '')),
        'role'       => $this->post('role', ''),
        'id_service' => $this->post('id_service', ''),
    ];

    $erreur = $this->validerCreationUtilisateur($donnees);
    if ($erreur !== null) {
        $_SESSION['flash_erreur'] = $erreur;
        $this->redirect('/admin/utilisateurs/creer');
        return;
    }

    // Génération du mot de passe temporaire
    $motDePasseTemporaire = $this->genererMotDePasse();

    $userModel = new \App\Models\User();
    $idUser = $userModel->creer([
        'nom'          => $donnees['nom'],
        'prenom'       => $donnees['prenom'],
        'email'        => $donnees['email'],
        'telephone'    => $donnees['telephone'],
        'mot_de_passe' => $motDePasseTemporaire,
        'role'         => $donnees['role'],
        'id_service'   => in_array($donnees['role'], ['agent', 'responsable'], true)
                            ? (int) $donnees['id_service']
                            : null,
        // Compte créé par l'admin avec mot de passe temporaire → changement forcé à la 1re connexion
        'doit_changer_mdp' => 1,
    ]);

    if ($idUser === false) {
        $_SESSION['flash_erreur'] = "Erreur lors de la création. Réessayez.";
        $this->redirect('/admin/utilisateurs/creer');
        return;
    }

    // Affiche le mot de passe temporaire UNE fois (one-shot)
    $_SESSION['flash_succes'] = "Compte créé pour {$donnees['prenom']} {$donnees['nom']}. "
        . "Mot de passe temporaire : {$motDePasseTemporaire} — communiquez-le maintenant, il ne sera plus affiché.";
    $this->redirect('/admin/utilisateurs');
}
/**
 * Active ou désactive un compte utilisateur (soft delete).
 * URL : POST /admin/utilisateurs/{id}/toggle
 */
public function toggleUtilisateur(string $id): void
{
    $this->requireAdmin();

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/utilisateurs');
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $_SESSION['flash_erreur'] = 'Utilisateur invalide.';
        $this->redirect('/admin/utilisateurs');
        return;
    }

    $idCible = (int) $id;
    $idAdminConnecte = (int) $_SESSION['id_user'];

    $userModel = new \App\Models\User();
    $cible = $userModel->trouverParId($idCible);

    if ($cible === null) {
        $_SESSION['flash_erreur'] = "Cet utilisateur n'existe pas.";
        $this->redirect('/admin/utilisateurs');
        return;
    }

    // GARDE 1 : ne pas se désactiver soi-même
    if ($idCible === $idAdminConnecte) {
        $_SESSION['flash_erreur'] = "Vous ne pouvez pas désactiver votre propre compte.";
        $this->redirect('/admin/utilisateurs');
        return;
    }

    $estActif = (bool) $cible['actif'];

    // GARDE 2 : ne pas désactiver le DERNIER admin actif
    if ($estActif && $cible['role'] === 'admin' && $userModel->compterAdminsActifs() <= 1) {
        $_SESSION['flash_erreur'] = "Impossible de désactiver le dernier administrateur actif.";
        $this->redirect('/admin/utilisateurs');
        return;
    }

    // Toggle : si actif → on désactive ; si désactivé → on réactive
    $userModel->definirActif($idCible, !$estActif);

    $_SESSION['flash_succes'] = $estActif
        ? "Compte de {$cible['prenom']} {$cible['nom']} désactivé."
        : "Compte de {$cible['prenom']} {$cible['nom']} réactivé.";

    $this->redirect('/admin/utilisateurs');
}
/**
 * Liste toutes les catégories.
 * URL : GET /admin/categories
 */
public function categories(): void
{
    $this->requireAdmin();

    $categorieModel = new \App\Models\Categorie();
    $categories = $categorieModel->listerToutes();

    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    $this->render('admin/categories', [
        'titre'      => 'Gestion des catégories',
        'categories' => $categories,
        'csrfToken'  => $this->genererTokenCsrf(),
        'flashSucces'=> $flashSucces,
        'flashErreur'=> $flashErreur,
    ]);
}
/**
 * Formulaire de création d'une catégorie.
 * URL : GET /admin/categories/creer
 */
public function creerCategorie(): void
{
    $this->requireAdmin();
    $this->render('admin/form_categorie', [
        'titre'     => 'Nouvelle catégorie',
        'categorie' => null,  // null = mode création
        'services'  => (new \App\Models\Service())->tousLesEnregistrements(),
        'csrfToken' => $this->genererTokenCsrf(),
    ]);
}

/**
 * Formulaire de modification d'une catégorie existante.
 * URL : GET /admin/categories/{id}/modifier
 */
public function modifierCategorie(string $id): void
{
    $this->requireAdmin();

    if (!ctype_digit($id) || (int) $id <= 0) {
        $_SESSION['flash_erreur'] = 'Catégorie invalide.';
        $this->redirect('/admin/categories');
        return;
    }

    $categorie = (new \App\Models\Categorie())->trouverParId((int) $id);
    if ($categorie === null) {
        $_SESSION['flash_erreur'] = "Cette catégorie n'existe pas.";
        $this->redirect('/admin/categories');
        return;
    }

    $this->render('admin/form_categorie', [
        'titre'     => 'Modifier la catégorie',
        'categorie' => $categorie,  // données existantes = mode modification
        'services'  => (new \App\Models\Service())->tousLesEnregistrements(),
        'csrfToken' => $this->genererTokenCsrf(),
    ]);
}

/**
 * Traite la création OU la modification d'une catégorie (POST).
 * URL : POST /admin/categories  (id en champ caché si modification)
 */
public function enregistrerCategorie(): void
{
    $this->requireAdmin();

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/categories');
        return;
    }

    $id = $this->post('id_categorie', '');  // vide = création
    $donnees = [
        'nom'         => trim($this->post('nom', '')),
        'description' => trim($this->post('description', '')),
        'type'        => $this->post('type', ''),
        'id_service'  => $this->post('id_service', ''),
    ];

    // Validation
    if ($donnees['nom'] === '') {
        $_SESSION['flash_erreur'] = 'Le nom est obligatoire.';
        $this->redirect('/admin/categories');
        return;
    }
    if (!in_array($donnees['type'], ['doleance', 'projet'], true)) {
        $_SESSION['flash_erreur'] = 'Type invalide.';
        $this->redirect('/admin/categories');
        return;
    }

    // Service optionnel : NULL si non choisi
    $donnees['id_service'] = ctype_digit((string) $donnees['id_service']) && (int) $donnees['id_service'] > 0
        ? (int) $donnees['id_service']
        : null;

    $categorieModel = new \App\Models\Categorie();

    if (ctype_digit((string) $id) && (int) $id > 0) {
        // Modification
        $ok = $categorieModel->modifier((int) $id, $donnees);
        $msgOk = 'Catégorie modifiée.';
    } else {
        // Création
        $ok = $categorieModel->creer($donnees);
        $msgOk = 'Catégorie créée.';
    }

    if ($ok === false) {
        $_SESSION['flash_erreur'] = "Échec : une catégorie de même nom existe peut-être déjà pour ce type.";
    } else {
        $_SESSION['flash_succes'] = $msgOk;
    }
    $this->redirect('/admin/categories');
}
/**
 * Active ou désactive une catégorie (soft delete).
 * URL : POST /admin/categories/{id}/toggle
 */
public function toggleCategorie(string $id): void
{
    $this->requireAdmin();

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/admin/categories');
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $_SESSION['flash_erreur'] = 'Catégorie invalide.';
        $this->redirect('/admin/categories');
        return;
    }

    $categorieModel = new \App\Models\Categorie();
    $categorie = $categorieModel->trouverParId((int) $id);

    if ($categorie === null) {
        $_SESSION['flash_erreur'] = "Cette catégorie n'existe pas.";
        $this->redirect('/admin/categories');
        return;
    }

    $estActive = (bool) $categorie['actif'];
    $categorieModel->definirActif((int) $id, !$estActive);

    $_SESSION['flash_succes'] = $estActive
        ? "Catégorie « {$categorie['nom']} » désactivée."
        : "Catégorie « {$categorie['nom']} » réactivée.";

    $this->redirect('/admin/categories');
}
/**
 * Valide les données de création d'un compte par l'admin.
 */
private function validerCreationUtilisateur(array $donnees): ?string
{
    if (empty($donnees['nom']) || empty($donnees['prenom'])) {
        return 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($donnees['email'], FILTER_VALIDATE_EMAIL)) {
        return "L'email n'est pas valide.";
    }
    if (strlen($donnees['telephone']) < 8) {
        return 'Le téléphone doit contenir au moins 8 chiffres.';
    }

    // Whitelist des rôles (anti-injection de rôle bidon)
    $rolesValides = ['porteur_projet', 'agent', 'responsable', 'admin'];
    if (!in_array($donnees['role'], $rolesValides, true)) {
        return 'Rôle invalide.';
    }

    // Service obligatoire pour agent/responsable
    if (in_array($donnees['role'], ['agent', 'responsable'], true)) {
        if (!ctype_digit((string) $donnees['id_service']) || (int) $donnees['id_service'] <= 0) {
            return 'Un service est obligatoire pour un agent ou un responsable.';
        }
    }

    // Unicité email + téléphone
    $userModel = new \App\Models\User();
    if ($userModel->trouverParEmail($donnees['email'])) {
        return 'Cet email est déjà utilisé.';
    }
    if ($userModel->trouverParTelephone($donnees['telephone'])) {
        return 'Ce numéro de téléphone est déjà utilisé.';
    }

    return null;
}

/**
 * Génère un mot de passe temporaire lisible (lettres + chiffres, ~10 car.).
 */
private function genererMotDePasse(): string
{
    // Alphabet sans caractères ambigus (pas de O/0, I/l)
    $alphabet = 'ABCDEFGHJKMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
    $mdp = '';
    $max = strlen($alphabet) - 1;
    for ($i = 0; $i < 10; $i++) {
        $mdp .= $alphabet[random_int(0, $max)]; // random_int = cryptographiquement sûr
    }
    return $mdp;
}
}