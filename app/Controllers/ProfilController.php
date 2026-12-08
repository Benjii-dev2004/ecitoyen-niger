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

/**
 * Affiche le formulaire de changement de mot de passe.
 * Accessible à tout utilisateur connecté ; imposé à la 1re connexion
 * des comptes créés par l'admin (cf. requireAuth).
 * URL : GET /profil/mot-de-passe
 */
public function formulaireMotDePasse(): void
{
    $this->requireAuth();

    $flashErreur = $_SESSION['flash_erreur'] ?? null;
    unset($_SESSION['flash_erreur']);

    $this->render('profil/mot_de_passe', [
        'titre'     => 'Changer mon mot de passe',
        'force'     => !empty($_SESSION['doit_changer_mdp']),
        'flashErreur' => $flashErreur,
        'csrfToken' => $this->genererTokenCsrf(),
    ]);
}

/**
 * Traite le changement de mot de passe (POST).
 * URL : POST /profil/mot-de-passe
 */
public function changerMotDePasse(): void
{
    $this->requireAuth();

    if (!$this->verifierTokenCsrf()) {
        $_SESSION['flash_erreur'] = 'Session expirée. Réessayez.';
        $this->redirect('/profil/mot-de-passe');
        return;
    }

    $nouveau  = $this->post('mot_de_passe', '');
    $confirme = $this->post('mot_de_passe_confirm', '');

    // Validation serveur (mêmes règles que l'inscription)
    $erreur = null;
    if (strlen($nouveau) < 8) {
        $erreur = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif (!preg_match('/[A-Za-z]/', $nouveau) || !preg_match('/[0-9]/', $nouveau)) {
        $erreur = 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
    } elseif ($nouveau !== $confirme) {
        $erreur = 'Les deux mots de passe ne correspondent pas.';
    }

    if ($erreur !== null) {
        $_SESSION['flash_erreur'] = $erreur;
        $this->redirect('/profil/mot-de-passe');
        return;
    }

    $userModel = new \App\Models\User();
    $ok = $userModel->changerMotDePasse((int) $_SESSION['id_user'], $nouveau);

    if (!$ok) {
        $_SESSION['flash_erreur'] = 'Échec du changement. Réessayez.';
        $this->redirect('/profil/mot-de-passe');
        return;
    }

    // L'obligation est levée : on nettoie le flag de session
    $_SESSION['doit_changer_mdp'] = false;
    $_SESSION['flash_succes'] = 'Mot de passe mis à jour avec succès.';

    // Redirection vers le tableau de bord correspondant au rôle
    $dest = match ($_SESSION['role'] ?? '') {
        'admin'       => '/admin',
        'agent'       => '/agent',
        'responsable' => '/responsable',
        default       => '/profil',
    };
    $this->redirect($dest);
}
}