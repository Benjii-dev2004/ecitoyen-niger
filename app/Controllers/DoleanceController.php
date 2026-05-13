<?php

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\Soumission;
use App\Models\Doleance;

class DoleanceController extends BaseController
{
    private Categorie $categorieModel;
    private Soumission $soumissionModel;
    private Doleance $doleanceModel;

    public function __construct()
    {
        parent::__construct();
        $this->categorieModel = new Categorie();
        $this->soumissionModel = new Soumission();
        $this->doleanceModel = new Doleance();
    }

    /**
     * Affiche le formulaire de soumission de doléance.
     * Accessible publiquement (pas d'authentification requise).
     * URL : GET /doleances/creer
     */
    public function creer(): void
{
    $categories = $this->categorieModel->listerActivesPourType('doleance');

    $this->render('doleances/creer', [
        'titre'      => 'Soumettre une doléance',
        'categories' => $categories,
        'regions'    => $this->getRegions(),
        'csrfToken'  => $this->genererTokenCsrf(),
    ]);
}
    /**
     * Traite la soumission du formulaire de doléance.
     * URL : POST /doleances
     */
    public function enregistrer(): void
    {
        // 1. Récupération des données POST avec nettoyage
        $donnees = [
            'contact_nom'       => trim($this->post('contact_nom', '')),
            'contact_telephone' => trim($this->post('contact_telephone', '')),
            'contact_email'     => trim(strtolower($this->post('contact_email', ''))),
            'titre'             => trim($this->post('titre', '')),
            'description'       => trim($this->post('description', '')),
            'id_categorie'      => $this->post('id_categorie', null),
            'region'            => trim($this->post('region', '')),
            'commune'           => trim($this->post('commune', '')),
            'quartier'          => trim($this->post('quartier', '')),
            'urgence'           => $this->post('urgence', 'moyenne'),
        ];

        // 2. Validation côté serveur
        $erreur = $this->validerDoleance($donnees);

        if ($erreur !== null) {
            // Erreur : on réaffiche le formulaire avec les données et le message
            $this->render('doleances/creer', [
                'titre'      => 'Soumettre une doléance',
                'categories' => $this->categorieModel->listerActivesPourType('doleance'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => $erreur,
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 3. Création de la soumission (table soumissions)
        $idSoumission = $this->soumissionModel->creer([
            'type'              => 'doleance',
            'id_user'           => null, // citoyen anonyme
            'contact_nom'       => $donnees['contact_nom'],
            'contact_telephone' => $donnees['contact_telephone'],
            'contact_email'     => $donnees['contact_email'] ?: null,
            'titre'             => $donnees['titre'],
            'description'       => $donnees['description'],
            'id_categorie'      => (int) $donnees['id_categorie'],
            'region'            => $donnees['region'],
            'commune'           => $donnees['commune'] ?: null,
            'quartier'          => $donnees['quartier'] ?: null,
            'latitude'          => null, // Leaflet plus tard
            'longitude'         => null,
        ]);

        if ($idSoumission === false) {
            $this->render('doleances/creer', [
                'titre'      => 'Soumettre une doléance',
                'categories' => $this->categorieModel->listerActivesPourType('doleance'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => "Erreur technique lors de l'enregistrement. Réessayez.",
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 4. Création de la doleance (table doleances, liée à la soumission)
        $idDoleance = $this->doleanceModel->creer($idSoumission, $donnees['urgence']);

        if ($idDoleance === false) {
            // Échec : on supprime la soumission orpheline pour ne pas corrompre la BD
            $this->soumissionModel->supprimer($idSoumission);

            $this->render('doleances/creer', [
                'titre'      => 'Soumettre une doléance',
                'categories' => $this->categorieModel->listerActivesPourType('doleance'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => "Erreur technique lors de l'enregistrement. Réessayez.",
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 5. Récupération de la référence générée pour la confirmation
        $soumission = $this->soumissionModel->trouverParId($idSoumission);
        $_SESSION['flash_reference'] = $soumission['reference'];

        // 6. Pattern POST-REDIRECT-GET : on redirige vers la page de confirmation
        $this->redirect('/doleances/confirmation');
    }

    /**
     * Valide les données d'une doléance.
     * @return string|null Message d'erreur, ou null si OK
     */
    private function validerDoleance(array $donnees): ?string
    {
        // Coordonnées obligatoires
        if (empty($donnees['contact_nom'])) {
            return 'Votre nom est obligatoire.';
        }
        if (strlen($donnees['contact_nom']) < 2) {
            return 'Le nom doit contenir au moins 2 caractères.';
        }

        if (empty($donnees['contact_telephone'])) {
            return 'Votre numéro de téléphone est obligatoire.';
        }
        if (strlen($donnees['contact_telephone']) < 8) {
            return 'Le numéro de téléphone doit contenir au moins 8 chiffres.';
        }

        // Email facultatif mais doit être valide s'il est fourni
        if (!empty($donnees['contact_email'])
            && !filter_var($donnees['contact_email'], FILTER_VALIDATE_EMAIL)) {
            return "L'email n'est pas valide.";
        }

        // Titre et description
        if (empty($donnees['titre'])) {
            return 'Le titre est obligatoire.';
        }
        if (strlen($donnees['titre']) < 5) {
            return 'Le titre doit contenir au moins 5 caractères.';
        }

        if (empty($donnees['description'])) {
            return 'La description est obligatoire.';
        }
        if (strlen($donnees['description']) < 20) {
            return 'La description doit contenir au moins 20 caractères.';
        }

        // Catégorie
        if (empty($donnees['id_categorie']) || !is_numeric($donnees['id_categorie'])) {
            return 'Veuillez choisir une catégorie.';
        }

        // Région
        if (empty($donnees['region']) || !in_array($donnees['region'], $this->getRegions(), true)) {
            return 'Veuillez choisir une région valide.';
        }

        // Urgence : doit être dans l'ENUM
        if (!in_array($donnees['urgence'], ['faible', 'moyenne', 'haute', 'critique'], true)) {
            return "Le niveau d'urgence est invalide.";
        }

        return null; // Tout est OK
    }

    /**
     * Liste centralisée des régions du Niger.
     * Utilisée dans creer() et validerDoleance().
     */
    private function getRegions(): array
    {
        return [
            'Agadez', 'Diffa', 'Dosso', 'Maradi',
            'Niamey', 'Tahoua', 'Tillabéri', 'Zinder',
        ];
    }
    /**
     * Affiche la page de confirmation après soumission d'une doléance.
     * Lit la référence en session (flash message), puis la supprime.
     * URL : GET /doleances/confirmation
     */
    public function confirmation(): void
    {
        // 1. Lecture de la référence en session
        $reference = $_SESSION['flash_reference'] ?? null;

        // 2. Suppression immédiate (one-shot)
        unset($_SESSION['flash_reference']);

        // 3. Si pas de référence → l'utilisateur arrive sans soumission préalable
        //    (accès direct à l'URL, F5 après affichage, etc.)
        //    On redirige vers l'accueil
        if ($reference === null) {
            $this->redirect('/');
            return;
        }

        // 4. Affichage de la page de confirmation
        $this->render('doleances/confirmation', [
            'titre'     => 'Doléance enregistrée',
            'reference' => $reference,
        ]);
    }
    /**
     * Affiche le fil public des doléances avec filtres, tri et pagination.
     * Accessible publiquement (aucun citoyen connecté ou non peut consulter).
     * URL : GET /doleances
     */
    public function index(): void
    {
        // 1. Lecture des paramètres GET avec valeurs par défaut
        $idCategorie = $this->get('categorie', null);
        $statut      = $this->get('statut', null);
        $tri         = $this->get('tri', 'date');
        $page        = (int) $this->get('page', 1);

        // 2. Validation et normalisation (whitelist)
        $idCategorie = ($idCategorie !== null && is_numeric($idCategorie))
            ? (int) $idCategorie
            : null;

        $statutsAutorises = ['soumis', 'en_instruction', 'affecte', 'valide', 'en_cours', 'termine'];
        $statut = in_array($statut, $statutsAutorises, true) ? $statut : null;

        $tri = in_array($tri, ['date', 'popularite'], true) ? $tri : 'date';

        $page = max(1, $page); // jamais inférieur à 1
        $parPage = 20;

        // 3. Récupération des soumissions de la page courante
        $filtres = [
            'id_categorie' => $idCategorie,
            'statut'       => $statut,
        ];

        $doleances = $this->soumissionModel->listerPubliques(
            type:     'doleance',
            filtres:  $filtres,
            tri:      $tri,
            page:     $page,
            parPage:  $parPage
        );

        // 4. Calcul de la pagination
        $totalDoleances = $this->soumissionModel->compterPubliques('doleance', $filtres);
        $totalPages = max(1, (int) ceil($totalDoleances / $parPage));

        // 5. Si la page demandée est au-delà du total, on revient à la dernière
        if ($page > $totalPages) {
            $this->redirect('/doleances?page=' . $totalPages);
            return;
        }

        // 6. Récupération des catégories pour le filtre déroulant
        $categories = $this->categorieModel->listerActivesPourType('doleance');

        // 7. Affichage de la vue
        $this->render('doleances/index', [
            'titre'           => 'Fil des doléances',
            'doleances'       => $doleances,
            'categories'      => $categories,
            'totalDoleances'  => $totalDoleances,
            'page'            => $page,
            'totalPages'      => $totalPages,
            'parPage'         => $parPage,
            'filtreActuel'    => [
                'id_categorie' => $idCategorie,
                'statut'       => $statut,
                'tri'          => $tri,
            ],
        ]);
    }
    /**
     * Affiche la page de détail public d'une doléance.
     * Accessible à tous (citoyen connecté ou non).
     * Si la doléance n'existe pas, est rejetée, ou est un projet : 404.
     * URL : GET /doleances/{id}
     */
   public function voir(string $id): void
{
    // 1. Validation : l'ID doit être un entier strictement positif
    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->notFound();
        return;
    }

    // 2. Récupération de la doléance avec toutes ses données enrichies
    $doleance = $this->soumissionModel->trouverPubliquePourId((int) $id);

    // 3. Si null : n'existe pas / est rejetée / est un projet → 404
    if ($doleance === null) {
        $this->notFound();
        return;
    }

    // 4. Vérifier si l'utilisateur connecté a déjà soutenu
    $aDejaSoutenu = false;
    if (isset($_SESSION['id_user'])) {
        $soutienModel = new \App\Models\Soutien();
        $aDejaSoutenu = $soutienModel->aDejaSoutenu(
            (int) $_SESSION['id_user'],
            (int) $id
        );
    }

    // 5. Récupérer les commentaires visibles avec auteurs
    $commentaireModel = new \App\Models\Commentaire();
    $commentaires = $commentaireModel->listerPourSoumission((int) $id);

    // 6. Lecture et suppression des flash messages (one-shot)
    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    // 7. Affichage de la vue détail
    $this->render('doleances/detail', [
        'titre'         => $doleance['titre'],
        'doleance'      => $doleance,
        'aDejaSoutenu'  => $aDejaSoutenu,
        'commentaires'  => $commentaires,
        'csrfToken'     => $this->genererTokenCsrf(),
        'flashSucces'   => $flashSucces,
        'flashErreur'   => $flashErreur,
    ]);
}

    /**
     * Affiche la page 404 (utilisée quand une doléance n'est pas trouvée).
     */
    private function notFound(): void
    {
        http_response_code(404);
        $this->render('erreurs/404', [
            'titre'   => 'Doléance introuvable',
            'message' => "La doléance demandée n'existe pas ou n'est plus accessible.",
        ]);
    }
    /**
     * Toggle du soutien d'un utilisateur connecté sur une doléance.
     * Si déjà soutenue → retire le soutien (unlike).
     * Sinon → ajoute le soutien (like).
     * URL : POST /doleances/{id}/soutenir
     */
    public function soutenir(string $id): void
    {
        // 1. Authentification obligatoire (sinon redirect login)
        $this->requireAuth();

        // 2. Vérification du token CSRF (anti-double-submit, anti-CSRF)
        if (!$this->verifierTokenCsrf()) {
            $this->redirect('/doleances/' . (int) $id);
            return;
        }

        // 3. Validation de l'ID (entier strictement positif)
        if (!ctype_digit($id) || (int) $id <= 0) {
            $this->notFound();
            return;
        }

        $idSoumission = (int) $id;
        $idUser = (int) $_SESSION['id_user'];

        // 4. Vérification que la doléance existe et est publique
        $doleance = $this->soumissionModel->trouverPubliquePourId($idSoumission);
        if ($doleance === null) {
            $this->notFound();
            return;
        }

        // 5. Toggle : like ou unlike selon l'état actuel
        $soutienModel = new \App\Models\Soutien();

        if ($soutienModel->aDejaSoutenu($idUser, $idSoumission)) {
            $soutienModel->retirer($idUser, $idSoumission);
        } else {
            $soutienModel->creer($idUser, $idSoumission);
        }

        // 6. Redirection vers la page détail (POST-REDIRECT-GET)
        $this->redirect('/doleances/' . $idSoumission);
    }
    /**
     * Crée un nouveau commentaire sur une doléance.
     * Authentification obligatoire.
     * URL : POST /doleances/{id}/commenter
     */
    public function commenter(string $id): void
    {
        // 1. Authentification obligatoire
        $this->requireAuth();

        // 2. Vérification du token CSRF
        if (!$this->verifierTokenCsrf()) {
            $_SESSION['flash_erreur'] = 'Session expirée. Veuillez réessayer.';
            $this->redirect('/doleances/' . (int) $id);
            return;
        }

        // 3. Validation de l'ID
        if (!ctype_digit($id) || (int) $id <= 0) {
            $this->notFound();
            return;
        }

        $idSoumission = (int) $id;
        $idUser = (int) $_SESSION['id_user'];

        // 4. Vérification que la doléance existe et est publique
        $doleance = $this->soumissionModel->trouverPubliquePourId($idSoumission);
        if ($doleance === null) {
            $this->notFound();
            return;
        }

        // 5. Récupération et validation du contenu
        $contenu = trim($this->post('contenu', ''));
        $erreur = $this->validerCommentaire($contenu);

        if ($erreur !== null) {
            $_SESSION['flash_erreur'] = $erreur;
            $this->redirect('/doleances/' . $idSoumission);
            return;
        }

        // 6. Création du commentaire
        $commentaireModel = new \App\Models\Commentaire();
        $idCommentaire = $commentaireModel->creer($idUser, $idSoumission, $contenu);

        if ($idCommentaire === false) {
            $_SESSION['flash_erreur'] = 'Erreur technique lors de l\'enregistrement. Réessayez.';
            $this->redirect('/doleances/' . $idSoumission);
            return;
        }

        // 7. Succès : flash + redirect (POST-REDIRECT-GET)
        $_SESSION['flash_succes'] = 'Votre commentaire a été publié.';
        $this->redirect('/doleances/' . $idSoumission . '#commentaires');
    }

    /**
     * Valide le contenu d'un commentaire.
     * @return string|null Message d'erreur, ou null si OK
     */
   private function validerCommentaire(string $contenu): ?string
{
    if (empty($contenu)) {
        return 'Le commentaire ne peut pas être vide.';
    }
    if (mb_strlen($contenu) < 3) {
        return 'Le commentaire doit contenir au moins 3 caractères.';
    }
    if (mb_strlen($contenu) > 1000) {
        return 'Le commentaire ne peut pas dépasser 1000 caractères.';
    }
    return null;
}
}