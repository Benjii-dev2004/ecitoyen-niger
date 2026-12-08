<?php

namespace App\Controllers;

use App\Models\Categorie;
use App\Models\Soumission;
use App\Models\Projet;

class ProjetController extends BaseController
{
    private Categorie $categorieModel;
    private Soumission $soumissionModel;
    private Projet $projetModel;

    public function __construct()
    {
        parent::__construct();
        $this->categorieModel = new Categorie();
        $this->soumissionModel = new Soumission();
        $this->projetModel = new Projet();
    }

    /**
     * Affiche le formulaire de soumission de projet.
     * Accès : porteur_projet avec KYC vérifié uniquement.
     * URL : GET /projets/creer
     */
    public function creer(): void
    {
        // Middleware : auth + rôle porteur + KYC vérifié
        $this->requireKycValide();

        $this->render('projets/creer', [
            'titre'      => 'Soumettre un projet',
            'categories' => $this->categorieModel->listerActivesPourType('projet'),
            'regions'    => $this->getRegions(),
            'csrfToken'  => $this->genererTokenCsrf(),
        ]);
    }

    /**
     * Traite la soumission du formulaire de projet.
     * URL : POST /projets
     */
    public function enregistrer(): void
    {
        // 1. Middleware : auth + rôle porteur + KYC vérifié
        $this->requireKycValide();

        // 2. Vérification CSRF
        if (!$this->verifierTokenCsrf()) {
            $this->redirect('/projets/creer');
            return;
        }

        // 3. Récupération des données POST
        $donnees = [
            'titre'                  => trim($this->post('titre', '')),
            'description'            => trim($this->post('description', '')),
            'id_categorie'           => $this->post('id_categorie', null),
            'region'                 => trim($this->post('region', '')),
            'commune'                => trim($this->post('commune', '')),
            'quartier'               => trim($this->post('quartier', '')),
            'latitude'               => trim($this->post('latitude', '')),
            'longitude'              => trim($this->post('longitude', '')),
            // Champs spécifiques au projet
            'organisation_porteuse'  => trim($this->post('organisation_porteuse', '')),
            'budget_estime'          => trim($this->post('budget_estime', '')),
            'duree_mois'             => trim($this->post('duree_mois', '')),
            'beneficiaires_estimes'  => trim($this->post('beneficiaires_estimes', '')),
            'impact_attendu'         => trim($this->post('impact_attendu', '')),
            'plan_mise_en_oeuvre'    => trim($this->post('plan_mise_en_oeuvre', '')),
        ];

        // 4. Validation côté serveur
        $erreur = $this->validerProjet($donnees);

        if ($erreur !== null) {
            $this->render('projets/creer', [
                'titre'      => 'Soumettre un projet',
                'categories' => $this->categorieModel->listerActivesPourType('projet'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => $erreur,
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 5. Validation préliminaire des photos (nombre max)
        $fichiersUploades = [];
        if (!empty($_FILES['photos']) && !empty($_FILES['photos']['name'][0])) {
            $fichiersUploades = $this->transposerFichiers($_FILES['photos']);

            if (count($fichiersUploades) > 3) {
                $this->render('projets/creer', [
                    'titre'      => 'Soumettre un projet',
                    'categories' => $this->categorieModel->listerActivesPourType('projet'),
                    'regions'    => $this->getRegions(),
                    'donnees'    => $donnees,
                    'erreur'     => "Maximum 3 photos autorisées.",
                    'csrfToken'  => $this->genererTokenCsrf(),
                ]);
                return;
            }
        }

        // 6. Création de la soumission (table soumissions)
        $idSoumission = $this->soumissionModel->creer([
            'type'              => 'projet',
            'id_user'           => (int) $_SESSION['id_user'],
            'contact_nom'       => null, // récupéré via id_user
            'contact_telephone' => null,
            'contact_email'     => null,
            'titre'             => $donnees['titre'],
            'description'       => $donnees['description'],
            'id_categorie'      => (int) $donnees['id_categorie'],
            'region'            => $donnees['region'],
            'commune'           => $donnees['commune'] ?: null,
            'quartier'          => $donnees['quartier'] ?: null,
            'latitude'          => $donnees['latitude'] !== '' ? (float) $donnees['latitude'] : null,
            'longitude'         => $donnees['longitude'] !== '' ? (float) $donnees['longitude'] : null,
        ]);

        if ($idSoumission === false) {
            $this->render('projets/creer', [
                'titre'      => 'Soumettre un projet',
                'categories' => $this->categorieModel->listerActivesPourType('projet'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => "Erreur technique lors de l'enregistrement. Réessayez.",
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 7. Création du projet (table projets, liée à la soumission)
        $idProjet = $this->projetModel->creer($idSoumission, [
            'organisation_porteuse' => $donnees['organisation_porteuse'] ?: null,
            'budget_estime'         => $donnees['budget_estime'] !== '' ? (float) $donnees['budget_estime'] : null,
            'duree_mois'            => $donnees['duree_mois'] !== '' ? (int) $donnees['duree_mois'] : null,
            'beneficiaires_estimes' => $donnees['beneficiaires_estimes'] !== '' ? (int) $donnees['beneficiaires_estimes'] : null,
            'impact_attendu'        => $donnees['impact_attendu'] ?: null,
            'plan_mise_en_oeuvre'   => $donnees['plan_mise_en_oeuvre'] ?: null,
        ]);

        if ($idProjet === false) {
            // Rollback : supprimer la soumission orpheline
            $this->soumissionModel->supprimer($idSoumission);

            $this->render('projets/creer', [
                'titre'      => 'Soumettre un projet',
                'categories' => $this->categorieModel->listerActivesPourType('projet'),
                'regions'    => $this->getRegions(),
                'donnees'    => $donnees,
                'erreur'     => "Erreur technique lors de l'enregistrement. Réessayez.",
                'csrfToken'  => $this->genererTokenCsrf(),
            ]);
            return;
        }

        // 8. Traitement des photos uploadées (rejet partiel si erreur photo)
        if (!empty($fichiersUploades)) {
            $pieceJointeModel = new \App\Models\PieceJointe();
            foreach ($fichiersUploades as $fichier) {
                $donneesFichier = $this->traiterUploadPhoto($fichier);
                if ($donneesFichier !== false) {
                    $pieceJointeModel->creer($idSoumission, $donneesFichier);
                }
            }
        }

        // 9. Récupération de la référence générée pour la confirmation
        $soumission = $this->soumissionModel->trouverParId($idSoumission);
        $_SESSION['flash_reference'] = $soumission['reference'];

        // 10. Pattern POST-REDIRECT-GET
        $this->redirect('/projets/confirmation');
    }

    /**
     * Affiche la page de confirmation après soumission d'un projet.
     * URL : GET /projets/confirmation
     */
    public function confirmation(): void
    {
        $reference = $_SESSION['flash_reference'] ?? null;
        unset($_SESSION['flash_reference']);

        if ($reference === null) {
            $this->redirect('/');
            return;
        }

        $this->render('projets/confirmation', [
            'titre'     => 'Projet enregistré',
            'reference' => $reference,
        ]);
    }
    /**
     * Affiche le fil public des projets citoyens.
     * Accès : public (aucune authentification requise).
     * URL : GET /projets
     */
    public function index(): void
    {
        // 1. Lecture des paramètres GET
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

        $page = max(1, $page);
        $parPage = 20;

        // 3. Récupération des projets de la page courante
        $filtres = [
            'id_categorie' => $idCategorie,
            'statut'       => $statut,
        ];

        $projets = $this->soumissionModel->listerPubliques(
            type:     'projet',
            filtres:  $filtres,
            tri:      $tri,
            page:     $page,
            parPage:  $parPage
        );

        // 4. Calcul de la pagination
        $totalProjets = $this->soumissionModel->compterPubliques('projet', $filtres);
        $totalPages = max(1, (int) ceil($totalProjets / $parPage));

        // 5. Garde-fou : page demandée au-delà du total → retour à la dernière
        if ($page > $totalPages) {
            $this->redirect('/projets?page=' . $totalPages);
            return;
        }

        // 6. Catégories pour le filtre déroulant
        $categories = $this->categorieModel->listerActivesPourType('projet');

        // 7. Affichage de la vue
        $this->render('projets/index', [
            'titre'         => 'Fil des projets citoyens',
            'projets'       => $projets,
            'categories'    => $categories,
            'totalProjets'  => $totalProjets,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'parPage'       => $parPage,
            'filtreActuel'  => [
                'id_categorie' => $idCategorie,
                'statut'       => $statut,
                'tri'          => $tri,
            ],
        ]);
    }
    /**
     * Affiche la page détail d'un projet citoyen.
     * Accès : public.
     * URL : GET /projets/{id}
     */
    
    public function voir(string $id): void
    {
        // 1. Validation : entier strictement positif
        if (!ctype_digit($id) || (int) $id <= 0) {
            $this->notFound();
            return;
        }

        // 2. Récupération du projet enrichi (méthode dédiée projet)
        $projet = $this->soumissionModel->trouverProjetPublicPourId((int) $id);

        // 3. null = n'existe pas / rejeté / est une doléance → 404
        if ($projet === null) {
            $this->notFound();
            return;
        }

        // 4. L'utilisateur connecté a-t-il déjà soutenu ?
        $aDejaSoutenu = false;
        if (isset($_SESSION['id_user'])) {
            $soutienModel = new \App\Models\Soutien();
            $aDejaSoutenu = $soutienModel->aDejaSoutenu(
                (int) $_SESSION['id_user'],
                (int) $id
            );
        }

        // 5. Commentaires visibles avec auteurs
        $commentaireModel = new \App\Models\Commentaire();
        $commentaires = $commentaireModel->listerPourSoumission((int) $id);

        // 6. Photos liées à la soumission
        $pieceJointeModel = new \App\Models\PieceJointe();
        $piecesJointes = $pieceJointeModel->listerPourSoumission((int) $id);

        // 7. Flash messages one-shot
        $flashSucces = $_SESSION['flash_succes'] ?? null;
        $flashErreur = $_SESSION['flash_erreur'] ?? null;
        unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

        // 8. Affichage de la vue détail projet
        $this->render('projets/detail', [
            'titre'         => $projet['titre'],
            'projet'        => $projet,
            'aDejaSoutenu'  => $aDejaSoutenu,
            'commentaires'  => $commentaires,
            'piecesJointes' => $piecesJointes,
            'csrfToken'     => $this->genererTokenCsrf(),
            'flashSucces'   => $flashSucces,
            'flashErreur'   => $flashErreur,
            'venuParSuivi'  => false,   // sera true depuis le suivi par référence (3B.6)
        ]);
    }

    /**
     * Affiche une page 404 spécifique aux projets.
     * Privée (dupliquée de DoleanceController : message différent).
     */
    

    /**
     * Valide les données d'un projet.
     * @return string|null Message d'erreur, ou null si OK
     */
    private function validerProjet(array $donnees): ?string
    {
        // Champs OBLIGATOIRES (communs aux soumissions)
        if (empty($donnees['titre'])) {
            return 'Le titre est obligatoire.';
        }
        if (mb_strlen($donnees['titre']) < 5) {
            return 'Le titre doit contenir au moins 5 caractères.';
        }

        if (empty($donnees['description'])) {
            return 'La description est obligatoire.';
        }
        if (mb_strlen($donnees['description']) < 20) {
            return 'La description doit contenir au moins 20 caractères.';
        }

        if (empty($donnees['id_categorie']) || !is_numeric($donnees['id_categorie'])) {
            return 'Veuillez choisir une catégorie.';
        }

        if (empty($donnees['region']) || !in_array($donnees['region'], $this->getRegions(), true)) {
            return 'Veuillez choisir une région valide.';
        }

        // Validation des champs SPÉCIFIQUES au projet (tous optionnels mais bornés)
        if (!empty($donnees['organisation_porteuse'])
            && mb_strlen($donnees['organisation_porteuse']) > 200) {
            return "Le nom de l'organisation ne peut pas dépasser 200 caractères.";
        }

        if ($donnees['budget_estime'] !== '') {
            if (!is_numeric($donnees['budget_estime']) || (float) $donnees['budget_estime'] < 0) {
                return "Le budget estimé doit être un nombre positif.";
            }
            if ((float) $donnees['budget_estime'] > 9999999999.99) {
                return "Le budget estimé est trop élevé.";
            }
        }

        if ($donnees['duree_mois'] !== '') {
            if (!ctype_digit($donnees['duree_mois'])
                || (int) $donnees['duree_mois'] < 1
                || (int) $donnees['duree_mois'] > 60) {
                return "La durée doit être un entier entre 1 et 60 mois.";
            }
        }

        if ($donnees['beneficiaires_estimes'] !== '') {
            if (!ctype_digit($donnees['beneficiaires_estimes'])
                || (int) $donnees['beneficiaires_estimes'] < 1
                || (int) $donnees['beneficiaires_estimes'] > 20000000) {
                return "Le nombre de bénéficiaires doit être un entier positif réaliste.";
            }
        }

        if (!empty($donnees['impact_attendu'])
            && (mb_strlen($donnees['impact_attendu']) < 20 || mb_strlen($donnees['impact_attendu']) > 2000)) {
            return "L'impact attendu doit contenir entre 20 et 2000 caractères.";
        }

        if (!empty($donnees['plan_mise_en_oeuvre'])
            && (mb_strlen($donnees['plan_mise_en_oeuvre']) < 20 || mb_strlen($donnees['plan_mise_en_oeuvre']) > 2000)) {
            return "Le plan de mise en œuvre doit contenir entre 20 et 2000 caractères.";
        }

        // Au moins UN champ spécifique projet doit être renseigné
        $champsSpecifiques = [
            'organisation_porteuse',
            'budget_estime',
            'duree_mois',
            'beneficiaires_estimes',
            'impact_attendu',
            'plan_mise_en_oeuvre',
        ];
        $auMoinsUn = false;
        foreach ($champsSpecifiques as $champ) {
            if (!empty($donnees[$champ])) {
                $auMoinsUn = true;
                break;
            }
        }
        if (!$auMoinsUn) {
            return "Veuillez renseigner au moins un détail du projet (budget, durée, organisation, impact, plan, ou nombre de bénéficiaires).";
        }

        return null;
    }

    /**
     * Liste centralisée des régions du Niger.
     */
    private function notFound(): void
    {
        http_response_code(404);
        $this->render('erreurs/404', [
            'titre'   => 'Projet introuvable',
            'message' => "Le projet demandé n'existe pas ou n'est plus accessible.",
        ]);
    }
    /**
 * Toggle soutien sur un projet (like / unlike).
 * Authentification obligatoire.
 * URL : POST /projets/{id}/soutenir
 */
public function soutenir(string $id): void
{
    // 1. Authentification obligatoire
    $this->requireAuth();

    // 2. Vérification CSRF
    if (!$this->verifierTokenCsrf()) {
        $this->redirect('/projets/' . (int) $id);   // ← adapté
        return;
    }

    // 3. Validation de l'ID
    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->notFound();
        return;
    }

    $idSoumission = (int) $id;
    $idUser = (int) $_SESSION['id_user'];

    // 4. Vérification que le PROJET existe et est public
    $projet = $this->soumissionModel->trouverProjetPublicPourId($idSoumission);  // ← adapté
    if ($projet === null) {
        $this->notFound();
        return;
    }

    // 5. Toggle like / unlike
    $soutienModel = new \App\Models\Soutien();

    if ($soutienModel->aDejaSoutenu($idUser, $idSoumission)) {
        $soutienModel->retirer($idUser, $idSoumission);
    } else {
        $soutienModel->creer($idUser, $idSoumission);
    }

    // 6. POST-REDIRECT-GET
    $this->redirect('/projets/' . $idSoumission);   // ← adapté
}

/**
 * Crée un commentaire sur un projet.
 * URL : POST /projets/{id}/commenter
 */
public function commenter(string $id): void
{
    // 1. Authentification obligatoire
    $this->requireAuth();

    // 2. CSRF
    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Veuillez réessayer.';
        $this->redirect('/projets/' . (int) $id);   // ← adapté
        return;
    }

    // 3. Validation ID
    if (!ctype_digit($id) || (int) $id <= 0) {
        $this->notFound();
        return;
    }

    $idSoumission = (int) $id;
    $idUser = (int) $_SESSION['id_user'];

    // 4. Vérification que le PROJET existe et est public
    $projet = $this->soumissionModel->trouverProjetPublicPourId($idSoumission);  // ← adapté
    if ($projet === null) {
        $this->notFound();
        return;
    }

    // 5. Récupération + validation du contenu
    $contenu = trim($this->post('contenu', ''));
    $erreur = $this->validerCommentaire($contenu);   // ← à copier aussi (voir plus bas)

    if ($erreur !== null) {
        $_SESSION['flash_erreur'] = $erreur;
        $this->redirect('/projets/' . $idSoumission);   // ← adapté
        return;
    }

    // 6. Création
    $commentaireModel = new \App\Models\Commentaire();
    $idCommentaire = $commentaireModel->creer($idUser, $idSoumission, $contenu);

    if ($idCommentaire === false) {
        $_SESSION['flash_erreur'] = 'Erreur technique lors de l\'enregistrement. Réessayez.';
        $this->redirect('/projets/' . $idSoumission);   // ← adapté
        return;
    }

    // 7. Succès
    $_SESSION['flash_succes'] = 'Votre commentaire a été publié.';
    $this->redirect('/projets/' . $idSoumission . '#commentaires');   // ← adapté
}
/**
 * Valide le contenu d'un commentaire (longueur min/max).
 * Retourne un message d'erreur, ou null si tout est OK.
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
/**
 * Affiche le formulaire de suivi d'un projet par référence.
 * Accès public (pas d'auth : un porteur peut suivre sans être connecté).
 * URL : GET /projets/suivre
 */
public function suivre(): void
{
    $this->render('projets/suivre', [
        'titre' => 'Suivre un projet',
    ]);
}
/**
 * Recherche un projet par sa référence et affiche son détail.
 * Affiche aussi les projets rejetés (droit du porteur à suivre son dossier).
 * URL : POST /projets/suivre
 */
public function rechercherParReference(): void
{
    // 1. Récupération et normalisation de la référence saisie
    $referenceBrute = (string) $this->post('reference', '');
    $reference = strtoupper(trim($referenceBrute));

    // 2. Validation : référence non vide
    if (empty($reference)) {
        $this->render('projets/suivre', [                       // ← adapté
            'titre'           => 'Suivre un projet',            // ← adapté
            'erreur'          => 'Veuillez saisir une référence.',
            'referenceSaisie' => $referenceBrute,
        ]);
        return;
    }

    // 3. Recherche en BD (méthode dédiée projet, SANS filtre rejete)
    $projet = $this->soumissionModel->trouverProjetParReference($reference);  // ← adapté

    // 4. Rien trouvé → message neutre (anti-énumération)
    if ($projet === null) {                                     // ← adapté
        $this->render('projets/suivre', [                       // ← adapté
            'titre'           => 'Suivre un projet',            // ← adapté
            'erreur'          => 'Aucun projet trouvé avec cette référence. Vérifiez votre saisie.',  // ← adapté
            'referenceSaisie' => $referenceBrute,
        ]);
        return;
    }

    // 5. Projet trouvé : préparer les données pour la vue détail
    $aDejaSoutenu = false;
    if (isset($_SESSION['id_user'])) {
        $soutienModel = new \App\Models\Soutien();
        $aDejaSoutenu = $soutienModel->aDejaSoutenu(
            (int) $_SESSION['id_user'],
            (int) $projet['id_soumission']                      // ← adapté
        );
    }

    $commentaireModel = new \App\Models\Commentaire();
    $commentaires = $commentaireModel->listerPourSoumission(
        (int) $projet['id_soumission']                          // ← adapté
    );

    $pieceJointeModel = new \App\Models\PieceJointe();
    $piecesJointes = $pieceJointeModel->listerPourSoumission(
        (int) $projet['id_soumission']                          // ← adapté
    );

    $flashSucces = $_SESSION['flash_succes'] ?? null;
    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_succes'], $_SESSION['flash_erreur']);

    // 6. Render DIRECT de la vue détail (pas de redirect : court-circuite
    //    le filtre rejete de voir(), pour afficher un projet rejeté)
    $this->render('projets/detail', [                           // ← adapté
        'titre'         => $projet['titre'],
        'projet'        => $projet,                             // ← adapté (clé + variable)
        'aDejaSoutenu'  => $aDejaSoutenu,
        'commentaires'  => $commentaires,
        'piecesJointes' => $piecesJointes,
        'csrfToken'     => $this->genererTokenCsrf(),
        'flashSucces'   => $flashSucces,
        'flashErreur'   => $flashErreur,
        'venuParSuivi'  => true,
    ]);
}
}