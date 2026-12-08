<?php

namespace App\Controllers;

use App\Models\Service;

class ServiceController extends BaseController
{
    private Service $serviceModel;

    public function __construct()
    {
        parent::__construct();
        $this->serviceModel = new Service();
    }

    /**
     * Liste tous les services.
     * URL : GET /services
     */
    public function index(): void
    {
         $this->requireAdmin();
        $services = $this->serviceModel->tousLesEnregistrements();
        $total = $this->serviceModel->compter();

        $this->render('services/liste', [
            'titre' => 'Liste des services',
            'services' => $services,
            'total' => $total,
        ]);
    }

    /**
     * Affiche le détail d'un service.
     * URL : GET /services/{id}
     */
    public function voir(string $id): void
    {
        $service = $this->serviceModel->trouverParId((int) $id);

        if (!$service) {
            $this->render('erreurs/404', ['titre' => 'Service introuvable']);
            return;
        }

        $this->render('services/detail', [
            'titre' => 'Détail du service',
            'service' => $service,
        ]);
    }

    /**
     * Affiche le formulaire de création.
     * URL : GET /services/creer
     */
    public function creer(): void
    {
         $this->requireAdmin();
        $this->render('services/formulaire', [
            'titre' => 'Créer un nouveau service',
            'service' => null,
            'action' => '/services',
            'methode' => 'POST',
        ]);
    }

    /**
     * Enregistre un nouveau service.
     * URL : POST /services
     */
    public function enregistrer(): void
    {
         $this->requireAdmin();
        $donnees = [
            'nom' => trim($this->post('nom', '')),
            'description' => trim($this->post('description', '')),
            'contact_email' => trim($this->post('contact_email', '')),
            'contact_telephone' => trim($this->post('contact_telephone', '')),
        ];

        // Validation simple
        if (empty($donnees['nom'])) {
            $this->render('services/formulaire', [
                'titre' => 'Créer un nouveau service',
                'service' => $donnees,
                'action' => '/services',
                'methode' => 'POST',
                'erreur' => 'Le nom du service est obligatoire.',
            ]);
            return;
        }

        // Vérifier doublon
        if ($this->serviceModel->trouverParNom($donnees['nom'])) {
            $this->render('services/formulaire', [
                'titre' => 'Créer un nouveau service',
                'service' => $donnees,
                'action' => '/services',
                'methode' => 'POST',
                'erreur' => 'Un service avec ce nom existe déjà.',
            ]);
            return;
        }

        // Créer
        $idCree = $this->serviceModel->creer($donnees);

        if ($idCree) {
            $this->redirect('/services');
        } else {
            $this->render('services/formulaire', [
                'titre' => 'Créer un nouveau service',
                'service' => $donnees,
                'action' => '/services',
                'methode' => 'POST',
                'erreur' => 'Erreur lors de la création.',
            ]);
        }
    }

    /**
     * Affiche le formulaire de modification.
     * URL : GET /services/{id}/modifier
     */
    public function modifier(string $id): void
    {
        $service = $this->serviceModel->trouverParId((int) $id);

        if (!$service) {
            $this->render('erreurs/404', ['titre' => 'Service introuvable']);
            return;
        }

        $this->render('services/formulaire', [
            'titre' => 'Modifier le service',
            'service' => $service,
            'action' => "/services/{$id}",
            'methode' => 'POST',
        ]);
    }

    /**
     * Met à jour un service.
     * URL : POST /services/{id}
     */
    public function mettreAJour(string $id): void
    {
        $idInt = (int) $id;
        $service = $this->serviceModel->trouverParId($idInt);

        if (!$service) {
            $this->render('erreurs/404', ['titre' => 'Service introuvable']);
            return;
        }

        $donnees = [
            'nom' => trim($this->post('nom', '')),
            'description' => trim($this->post('description', '')),
            'contact_email' => trim($this->post('contact_email', '')),
            'contact_telephone' => trim($this->post('contact_telephone', '')),
        ];

        if (empty($donnees['nom'])) {
            $this->render('services/formulaire', [
                'titre' => 'Modifier le service',
                'service' => array_merge($service, $donnees),
                'action' => "/services/{$id}",
                'methode' => 'POST',
                'erreur' => 'Le nom du service est obligatoire.',
            ]);
            return;
        }

        $this->serviceModel->modifier($idInt, $donnees);
        $this->redirect('/services');
    }

    /**
     * Supprime un service.
     * URL : POST /services/{id}/supprimer
     */
    public function supprimer(string $id): void
    {
        $this->serviceModel->supprimer((int) $id);
        $this->redirect('/services');
    }
}