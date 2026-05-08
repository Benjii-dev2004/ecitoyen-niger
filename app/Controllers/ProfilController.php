<?php

namespace App\Controllers;

class ProfilController extends BaseController
{
    /**
     * Affiche le tableau de bord du porteur de projet.
     */
    public function dashboard(): void
    {
        // 1. Sécurité : seul un porteur de projet peut accéder à cette page
        $this->requireRole(['porteur_projet']);

        // 2. Récupération des infos de l'utilisateur depuis la session
        $donnees = [
            'titre'  => 'Mon tableau de bord',
            'prenom' => $_SESSION['prenom'] ?? 'Citoyen',
            'nom'    => $_SESSION['nom'] ?? '',
        ];

        // 3. Affichage de la vue avec les données
        $this->render('profil/dashboard', $donnees);
    }
}