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
    /**
 * Liste les doléances soumises par le porteur connecté.
 * URL : GET /profil/doleances
 */
public function mesDoleances(): void
{
    // 1. Sécurité : réservé au porteur de projet
    $this->requireRole(['porteur_projet']);

    // 2. Récupération de l'id du porteur connecté
    $idUser = (int) $_SESSION['id_user'];

    // 3. Récupération de SES doléances (rejetées incluses)
    $soumissionModel = new \App\Models\Soumission();
    $doleances = $soumissionModel->listerParUtilisateur($idUser, 'doleance');

    // 4. Affichage
    $this->render('profil/doleances', [
        'titre'     => 'Mes doléances',
        'doleances' => $doleances,
    ]);
}

/**
 * Liste les projets soumis par le porteur connecté.
 * URL : GET /profil/projets
 */
public function mesProjets(): void
{
    // 1. Sécurité : réservé au porteur de projet
    $this->requireRole(['porteur_projet']);

    // 2. Récupération de l'id du porteur connecté
    $idUser = (int) $_SESSION['id_user'];

    // 3. Récupération de SES projets (rejetés inclus)
    $soumissionModel = new \App\Models\Soumission();
    $projets = $soumissionModel->listerParUtilisateur($idUser, 'projet');

    // 4. Affichage
    $this->render('profil/projets', [
        'titre'   => 'Mes projets',
        'projets' => $projets,
    ]);
}
}