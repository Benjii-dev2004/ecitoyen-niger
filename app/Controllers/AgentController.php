<?php

namespace App\Controllers;

class AgentController extends BaseController
{
    /**
     * Affiche le tableau de bord agent.
     */
    public function dashboard(): void
    {
        // 1. Sécurité : seul un agent peut accéder ici
        $this->requireRole(['agent']);

        // 2. Données pour la vue
        $donnees = [
            'titre'  => 'Espace Agent',
            'prenom' => $_SESSION['prenom'] ?? 'Agent',
            'nom'    => $_SESSION['nom'] ?? '',
        ];

        // 3. Affichage
        $this->render('agent/dashboard', $donnees);
    }
}