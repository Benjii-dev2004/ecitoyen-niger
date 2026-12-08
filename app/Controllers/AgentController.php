<?php

namespace App\Controllers;

class AgentController extends BaseController
{
    /**
     * Affiche le tableau de bord agent.
     */
    public function dashboard(): void
{
    $this->requireRole(['agent']);

    $soumissionModel = new \App\Models\Soumission();
    $estAffectation  = $this->estServiceAffectation();
    $idService       = (int) ($_SESSION['id_service'] ?? 0);

    if ($estAffectation) {
        // Dispatcher : compteurs de la file d'instruction
        $compteurs = [
            'a_instruire'    => $soumissionModel->compterParStatuts(['soumis', 'en_instruction']),
            'nouveaux'       => $soumissionModel->compterParStatuts(['soumis']),
            'en_instruction' => $soumissionModel->compterParStatuts(['en_instruction']),
        ];
    } else {
        // Service : compteurs de SA file
        $compteurs = [
            'a_traiter' => $soumissionModel->compterParStatuts(['affecte', 'en_cours'], $idService),
            'affectes'  => $soumissionModel->compterParStatuts(['affecte'], $idService),
            'en_cours'  => $soumissionModel->compterParStatuts(['en_cours'], $idService),
        ];
    }

    $this->render('agent/dashboard', [
        'titre'         => 'Espace Agent',
        'prenom'        => $_SESSION['prenom'] ?? 'Agent',
        'nom'           => $_SESSION['nom'] ?? '',
        'estAffectation'=> $estAffectation,
        'nomService'    => $_SESSION['nom_service'] ?? null,
        'compteurs'     => $compteurs,
    ]);
}
    /**
 * Affiche la file de travail : les soumissions à instruire.
 * Statuts 'soumis' + 'en_instruction', tous types, FIFO.
 * URL : GET /agent/soumissions
 */
public function soumissions(): void
{
    // 1. Sécurité : réservé aux agents
    $this->requireRole(['agent']);
    if (!$this->estServiceAffectation()) {
        $this->render('erreurs/403', [
            'titre'   => 'Accès réservé',
            'message' => "Seul le service Affectation peut instruire les soumissions. Consultez « Mon service » pour vos dossiers.",
        ]);
        return;
    }

    // 2. Récupération de la file de travail
    $soumissionModel = new \App\Models\Soumission();
    $soumissions = $soumissionModel->listerAInstruire();

    // 3. Affichage
    $this->render('agent/soumissions', [
        'titre'       => 'Soumissions à instruire',
        'soumissions' => $soumissions,
    ]);
}
/**
 * Affiche la page d'instruction d'un dossier (lecture + actions).
 * Accès agent uniquement. Tous types, tous statuts.
 * URL : GET /agent/soumissions/{id}
 */
public function instruire(string $id): void
{
    // 1. Sécurité : réservé aux agents
    $this->requireRole(['agent']);
    if (!$this->estServiceAffectation()) {
        $this->render('erreurs/403', [
            'titre'   => 'Accès réservé',
            'message' => "Seul le service Affectation peut instruire les soumissions. Consultez « Mon service » pour vos dossiers.",
        ]);
        return;
    }

    // 2. Validation de l'ID (entier strictement positif)
    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->render('erreurs/404', [
            'titre'   => 'Dossier introuvable',
            'message' => "Ce dossier n'existe pas.",
        ]);
        return;
    }

    $idSoumission = (int) $id;

    // 3. Récupération du dossier complet (tous types, tous statuts)
    $soumissionModel = new \App\Models\Soumission();
    $dossier = $soumissionModel->trouverPourInstruction($idSoumission);

    if ($dossier === null) {
        $this->render('erreurs/404', [
            'titre'   => 'Dossier introuvable',
            'message' => "Ce dossier n'existe pas.",
        ]);
        return;
    }

    // 4. Historique des changements de statut (audit trail)
    $historiqueModel = new \App\Models\HistoriqueStatut();
    $historique = $historiqueModel->listerPourSoumission($idSoumission);

    // 5. Liste des services (pour le <select> d'affectation)
    $serviceModel = new \App\Models\Service();
    $serviceModel = new \App\Models\Service();
    $services = array_values(array_filter(
        $serviceModel->tousLesEnregistrements(),
        fn($s) => $s['nom'] !== 'Affectation'
    ));

    // 6. Flash messages one-shot (résultat d'une action précédente)
    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    // 7. Affichage
    $this->render('agent/instruire', [
        'titre'       => 'Instruction — ' . $dossier['reference'],
        'dossier'     => $dossier,
        'historique'  => $historique,
        'services'    => $services,
        'csrfToken'   => $this->genererTokenCsrf(),
        'flashSucces' => $flashSucces,
        'flashErreur' => $flashErreur,
    ]);
}
/**
 * Traite une action d'instruction (POST).
 * URL : POST /agent/soumissions/{id}/traiter
 */
public function traiter(string $id): void
{
    $this->requireRole(['agent']);
    if (!$this->estServiceAffectation()) {
        $this->render('erreurs/403', [
            'titre'   => 'Accès réservé',
            'message' => "Seul le service Affectation peut instruire les soumissions. Consultez « Mon service » pour vos dossiers.",
        ]);
        return;
    }

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Veuillez réessayer.';
        $this->redirect('/agent/soumissions/' . (int) $id);
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $idSoumission = (int) $id;
    $idAgent      = (int) $_SESSION['id_user'];
    $action       = $this->post('action', '');

    $soumissionModel = new \App\Models\Soumission();
    $dossier = $soumissionModel->trouverPourInstruction($idSoumission);

    if ($dossier === null) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $statutActuel = $dossier['statut'];

    // Validation serveur de la machine à états : (action, statut courant) doit être légal
    $transitionLegale = match ($action) {
        'prendre_en_charge' => $statutActuel === 'soumis',
        'affecter'          => $statutActuel === 'en_instruction',
        'rejeter'           => in_array($statutActuel, ['soumis', 'en_instruction'], true),
        default             => false,
    };

    if (!$transitionLegale) {
        $_SESSION['flash_erreur'] = "Action impossible : le dossier est au statut « {$statutActuel} ».";
        $this->redirect('/agent/soumissions/' . $idSoumission);
        return;
    }

    // Exécution selon l'action
    $ok = match ($action) {
        'prendre_en_charge' => $soumissionModel->prendreEnCharge($idSoumission, $idAgent),
        'rejeter'           => $soumissionModel->changerStatut($idSoumission, 'rejete', $idAgent),
        'affecter'          => $this->traiterAffectation($soumissionModel, $idSoumission, $idAgent),
    };

    if ($ok === false) {
        $_SESSION['flash_erreur'] = "Échec du traitement. Réessayez.";
    } else {
        $_SESSION['flash_succes'] = "Action effectuée avec succès.";
    }

    $this->redirect('/agent/soumissions/' . $idSoumission);
}
/**
 * Demande à l'IA (Claude) de suggérer une catégorie pour le dossier.
 * Réservé au dispatcher (service Affectation). L'IA propose, l'agent décide.
 * URL : POST /agent/soumissions/{id}/categoriser
 */
public function suggererCategorie(string $id): void
{
    $this->requireRole(['agent']);
    if (!$this->estServiceAffectation()) {
        $this->render('erreurs/403', [
            'titre'   => 'Accès réservé',
            'message' => "Seul le service Affectation peut instruire les soumissions.",
        ]);
        return;
    }

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/agent/soumissions/' . (int) $id);
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $idSoumission = (int) $id;
    $soumissionModel = new \App\Models\Soumission();
    $dossier = $soumissionModel->trouverPourInstruction($idSoumission);

    if ($dossier === null) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $claude = new \App\Core\ClaudeService();
    if (!$claude->estConfigure()) {
        $_SESSION['flash_erreur'] = "L'IA n'est pas configurée (clé API manquante dans config/claude.php).";
        $this->redirect('/agent/soumissions/' . $idSoumission);
        return;
    }

    // Catégories candidates = celles actives du même type que la soumission
    $categories = (new \App\Models\Categorie())->listerActivesPourType($dossier['type']);
    $idSuggere = $claude->suggererCategorie($dossier['titre'], $dossier['description'], $categories);

    if ($idSuggere === null) {
        $_SESSION['flash_erreur'] = "L'IA n'a pas pu proposer de catégorie. Réessayez.";
        $this->redirect('/agent/soumissions/' . $idSoumission);
        return;
    }

    $ok = $soumissionModel->enregistrerCategorieSuggeree($idSoumission, $idSuggere);
    $_SESSION[$ok ? 'flash_succes' : 'flash_erreur'] = $ok
        ? "Catégorie suggérée par l'IA enregistrée."
        : "Échec de l'enregistrement de la suggestion.";
    $this->redirect('/agent/soumissions/' . $idSoumission);
}
/**
 * Affiche les dossiers affectés au service de l'agent connecté.
 * URL : GET /agent/service
 */
public function service(): void
{
    $this->requireRole(['agent']);

    $idService = $_SESSION['id_service'] ?? null;

    if ($idService === null) {
        $this->render('agent/service', [
            'titre'       => 'Mon service',
            'soumissions' => [],
            'sansService' => true,
        ]);
        return;
    }

    $soumissionModel = new \App\Models\Soumission();
    $soumissions = $soumissionModel->listerParService((int) $idService);

    $this->render('agent/service', [
        'titre'       => 'Mon service',
        'soumissions' => $soumissions,
        'sansService' => false,
    ]);
}
/**
 * Page de traitement d'un dossier par le service destinataire.
 * Accès : agent NON-dispatcher, dont le service == service affecté du dossier.
 * URL : GET /agent/service/{id}
 */
public function traiterService(string $id): void
{
    $this->requireRole(['agent']);

    if ($this->estServiceAffectation()) {
        $this->render('erreurs/403', [
            'titre'   => 'Accès réservé',
            'message' => "Le service Affectation n'a pas de file de traitement. Utilisez « Soumissions à instruire ».",
        ]);
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $idSoumission = (int) $id;
    $idService    = (int) ($_SESSION['id_service'] ?? 0);

    $soumissionModel = new \App\Models\Soumission();
    $dossier = $soumissionModel->trouverPourInstruction($idSoumission);

    // Doit exister ET être affecté au service de l'agent (cloisonnement)
    if ($dossier === null || (int) $dossier['id_service_affecte'] !== $idService) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'est pas affecté à votre service."]);
        return;
    }

    $historiqueModel = new \App\Models\HistoriqueStatut();
    $historique = $historiqueModel->listerPourSoumission($idSoumission);

    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    $this->render('agent/traiter_service', [
        'titre'       => 'Traitement — ' . $dossier['reference'],
        'dossier'     => $dossier,
        'historique'  => $historique,
        'csrfToken'   => $this->genererTokenCsrf(),
        'flashSucces' => $flashSucces,
        'flashErreur' => $flashErreur,
    ]);
}

/**
 * Exécute une action du service destinataire (POST).
 * URL : POST /agent/service/{id}/traiter
 */
public function executerService(string $id): void
{
    $this->requireRole(['agent']);

    if ($this->estServiceAffectation()) {
        $this->render('erreurs/403', ['titre' => 'Accès réservé', 'message' => "Action non autorisée."]);
        return;
    }

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/agent/service/' . (int) $id);
        return;
    }

    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'existe pas."]);
        return;
    }

    $idSoumission = (int) $id;
    $idAgent      = (int) $_SESSION['id_user'];
    $idService    = (int) ($_SESSION['id_service'] ?? 0);
    $action       = $this->post('action', '');

    $soumissionModel = new \App\Models\Soumission();
    $dossier = $soumissionModel->trouverPourInstruction($idSoumission);

    // Cloisonnement : le dossier doit être affecté à MON service
    if ($dossier === null || (int) $dossier['id_service_affecte'] !== $idService) {
        $this->render('erreurs/404', ['titre' => 'Dossier introuvable', 'message' => "Ce dossier n'est pas affecté à votre service."]);
        return;
    }

    $statutActuel = $dossier['statut'];

    // Machine à états côté service (validation serveur)
    $transitionLegale = match ($action) {
        'demarrer'  => $statutActuel === 'affecte',
        'terminer'  => $statutActuel === 'en_cours',
        'rejeter'   => in_array($statutActuel, ['affecte', 'en_cours'], true),
        default     => false,
    };

    if (!$transitionLegale) {
        $_SESSION['flash_erreur'] = "Action impossible au statut « {$statutActuel} ».";
        $this->redirect('/agent/service/' . $idSoumission);
        return;
    }

    $nouveauStatut = match ($action) {
        'demarrer' => 'en_cours',
        'terminer' => 'termine',
        'rejeter'  => 'rejete',
    };

    $ok = $soumissionModel->changerStatut($idSoumission, $nouveauStatut, $idAgent);

    $_SESSION[$ok ? 'flash_succes' : 'flash_erreur'] = $ok ? 'Action effectuée avec succès.' : 'Échec du traitement.';
    $this->redirect('/agent/service/' . $idSoumission);
}

/**
 * Sous-traitement de l'affectation (vérifie le service choisi avant d'appeler le modèle).
 */
private function traiterAffectation(\App\Models\Soumission $model, int $idSoumission, int $idAgent): bool
{
    $idService = $this->post('id_service', '');

    if (!ctype_digit((string) $idService) || (int) $idService <= 0) {
        $_SESSION['flash_erreur'] = "Veuillez choisir un service valide.";
        return false;
    }

    // Interdiction d'affecter au service dispatcher lui-même
    $service = (new \App\Models\Service())->trouverParId((int) $idService);
    if ($service === null || $service['nom'] === 'Affectation') {
        $_SESSION['flash_erreur'] = "Service de destination invalide.";
        return false;
    }

    return $model->affecter($idSoumission, (int) $idService, $idAgent);
}
}