<?php

namespace App\Controllers;

use App\Models\Soumission;
use App\Models\User;

class ResponsableController extends BaseController
{
    /**
     * Tableau de bord du responsable : supervision de SON service.
     * URL : GET /responsable
     */
    public function dashboard(): void
    {
        $this->requireRole(['responsable']);

        $idService = (int) ($_SESSION['id_service'] ?? 0);

        // Pas de service rattaché → on affiche un avertissement
        if ($idService === 0) {
            $this->render('responsable/dashboard', [
                'titre'       => 'Espace Responsable',
                'prenom'      => $_SESSION['prenom'] ?? 'Responsable',
                'nomService'  => null,
                'sansService' => true,
                'compteurs'   => [],
                'equipe'      => [],
            ]);
            return;
        }

        $soumissionModel = new Soumission();
        $userModel       = new User();

        $compteurs = [
            'affectes'  => $soumissionModel->compterParStatuts(['affecte'], $idService),
            'en_cours'  => $soumissionModel->compterParStatuts(['en_cours'], $idService),
            'termines'  => $soumissionModel->compterParStatuts(['termine'], $idService),
        ];

        $equipe = $userModel->listerParService($idService);

        $this->render('responsable/dashboard', [
            'titre'       => 'Espace Responsable',
            'prenom'      => $_SESSION['prenom'] ?? 'Responsable',
            'nomService'  => $_SESSION['nom_service'] ?? null,
            'sansService' => false,
            'compteurs'   => $compteurs,
            'equipe'      => $equipe,
        ]);
    }
    /**
 * Liste détaillée des membres du service.
 * URL : GET /responsable/equipe
 */
public function equipe(): void
{
    $this->requireRole(['responsable']);
    $idService = (int) ($_SESSION['id_service'] ?? 0);

    $equipe = [];
    if ($idService > 0) {
        $equipe = (new \App\Models\User())->listerParService($idService);
    }

    $this->render('responsable/equipe', [
        'titre'      => 'Mon équipe',
        'nomService' => $_SESSION['nom_service'] ?? null,
        'equipe'     => $equipe,
    ]);
}

/**
 * Liste de tous les dossiers du service (supervision, tous statuts).
 * URL : GET /responsable/soumissions
 */
public function soumissions(): void
{
    $this->requireRole(['responsable']);
    $idService = (int) ($_SESSION['id_service'] ?? 0);

    $soumissions = [];
    if ($idService > 0) {
        $soumissions = (new \App\Models\Soumission())->listerToutParService($idService);
    }

    $this->render('responsable/soumissions', [
        'titre'       => 'Dossiers du service',
        'nomService'  => $_SESSION['nom_service'] ?? null,
        'soumissions' => $soumissions,
    ]);
}
}