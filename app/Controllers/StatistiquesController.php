<?php

namespace App\Controllers;

class StatistiquesController extends BaseController
{
    /**
     * Statistiques publiques (open data) : agrégats de transparence.
     * Exclut les soumissions rejetées (cachées du public).
     * URL : GET /statistiques
     */
    public function index(): void
    {
        $soumissionModel = new \App\Models\Soumission();

        $parStatut = $soumissionModel->compterParStatut(true);

        $this->render('statistiques/index', [
            'titre'     => 'Statistiques publiques',
            'total'     => array_sum($parStatut),
            'parStatut' => $parStatut,
            'parType'   => $soumissionModel->compterParType(true),
            'parRegion' => $soumissionModel->compterParRegion(true),
        ]);
    }
}
