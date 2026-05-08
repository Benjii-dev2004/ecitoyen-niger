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

        // 2. Données pour la vue
        $donnees = [
            'titre'  => 'Administration',
            'prenom' => $_SESSION['prenom'] ?? 'Admin',
            'nom'    => $_SESSION['nom'] ?? '',
        ];

        // 3. Affichage
        $this->render('admin/dashboard', $donnees);
    }
}