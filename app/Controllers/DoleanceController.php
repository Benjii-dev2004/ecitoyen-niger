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
}