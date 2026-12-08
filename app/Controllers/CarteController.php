<?php

namespace App\Controllers;

class CarteController extends BaseController
{
    /**
     * Carte publique de toutes les soumissions géolocalisées.
     * URL : GET /carte
     */
    public function index(): void
    {
        $soumissionModel = new \App\Models\Soumission();
        $soumissions = $soumissionModel->listerGeolocalisees();

        $this->render('carte/index', [
            'titre'       => 'Carte des soumissions',
            'soumissions' => $soumissions,
        ]);
    }
}
