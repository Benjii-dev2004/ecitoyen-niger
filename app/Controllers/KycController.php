<?php

namespace App\Controllers;

use App\Models\VerificationKyc;

class KycController extends BaseController
{
    private VerificationKyc $kycModel;
    private const TAILLE_MAX = 5 * 1024 * 1024; // 5 Mo
    private const TYPES_AUTORISES = ['image/jpeg', 'image/png', 'application/pdf'];
    private const EXTENSIONS_AUTORISEES = ['jpg', 'jpeg', 'png', 'pdf'];

    public function __construct()
    {
        parent::__construct();
        $this->kycModel = new VerificationKyc();
    }

    /**
     * Affiche le formulaire d'upload KYC.
     * URL : GET /profil/kyc
     */
    public function formulaire(): void
    {
        // Vérification : connecté et porteur de projet
        if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'porteur_projet') {
            $this->redirect('/login');
            return;
        }

        $verification = $this->kycModel->trouverParUser($_SESSION['id_user']);

        $this->render('kyc/formulaire', [
            'titre' => 'Vérification d\'identité',
            'verification' => $verification,
        ]);
    }

    /**
     * Traite l'upload des pièces.
     * URL : POST /profil/kyc
     */
    public function soumettre(): void
    {
        if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'porteur_projet') {
            $this->redirect('/login');
            return;
        }

        $idUser = $_SESSION['id_user'];

        // Si déjà une vérification en cours/validée
        if ($this->kycModel->trouverParUser($idUser)) {
            $this->render('kyc/formulaire', [
                'titre' => 'Vérification d\'identité',
                'erreur' => 'Une demande de vérification est déjà en cours pour votre compte.',
            ]);
            return;
        }

        $typePiece = $this->post('type_piece', '');
        $numeroPiece = trim($this->post('numero_piece', ''));

        // Validation des champs texte
        if (!in_array($typePiece, ['cni', 'passeport', 'permis_conduire'])) {
            $this->afficherErreur('Type de pièce invalide.');
            return;
        }

        if (empty($numeroPiece) || strlen($numeroPiece) < 5) {
            $this->afficherErreur('Le numéro de pièce est requis (5 caractères minimum).');
            return;
        }

        // Upload du recto (obligatoire)
        $cheminRecto = $this->traiterUpload('piece_recto', $idUser, 'recto');
        if (!$cheminRecto) {
            return; // Erreur déjà affichée
        }

        // Upload du verso (optionnel pour passeport)
        $cheminVerso = null;
        if ($typePiece !== 'passeport' && !empty($_FILES['piece_verso']['name'])) {
            $cheminVerso = $this->traiterUpload('piece_verso', $idUser, 'verso');
            if (!$cheminVerso) {
                return;
            }
        }

        // Enregistrement en BD
        $idCree = $this->kycModel->creer([
            'id_user' => $idUser,
            'type_piece' => $typePiece,
            'numero_piece' => $numeroPiece,
            'piece_identite_recto' => $cheminRecto,
            'piece_identite_verso' => $cheminVerso,
        ]);

        if ($idCree) {
            $this->redirect('/profil');
        } else {
            $this->afficherErreur('Erreur lors de l\'enregistrement.');
        }
    }

    /**
     * Traite un upload sécurisé.
     * @return string|null Le chemin du fichier ou null en cas d'erreur
     */
    private function traiterUpload(string $champ, int $idUser, string $suffixe): ?string
    {
        // 1. Vérification de la présence du fichier
        if (!isset($_FILES[$champ]) || $_FILES[$champ]['error'] !== UPLOAD_ERR_OK) {
            $this->afficherErreur("Erreur lors de l'upload du fichier ($champ).");
            return null;
        }

        $fichier = $_FILES[$champ];

        // 2. Vérification de la taille
        if ($fichier['size'] > self::TAILLE_MAX) {
            $this->afficherErreur('Le fichier est trop volumineux (max 5 Mo).');
            return null;
        }

        // 3. Vérification du type MIME
        if (!in_array($fichier['type'], self::TYPES_AUTORISES)) {
            $this->afficherErreur('Type de fichier non autorisé. Utilisez JPG, PNG ou PDF.');
            return null;
        }

        // 4. Vérification de l'extension
        $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, self::EXTENSIONS_AUTORISEES)) {
            $this->afficherErreur('Extension de fichier non autorisée.');
            return null;
        }

        // 5. Génération d'un nom de fichier sécurisé et unique
        $nomFichier = 'user_' . $idUser . '_' . $suffixe . '_' . time() . '.' . $extension;
        $dossierUploads = __DIR__ . '/../../public/uploads/identites/';

        // Création du dossier s'il n'existe pas
        if (!is_dir($dossierUploads)) {
            mkdir($dossierUploads, 0755, true);
        }

        $cheminComplet = $dossierUploads . $nomFichier;

        // 6. Déplacement du fichier
        if (!move_uploaded_file($fichier['tmp_name'], $cheminComplet)) {
            $this->afficherErreur('Erreur lors du déplacement du fichier.');
            return null;
        }

        // On retourne le chemin relatif (à stocker en BD)
        return 'uploads/identites/' . $nomFichier;
    }

    /**
     * Affiche le formulaire avec un message d'erreur.
     */
    private function afficherErreur(string $message): void
    {
        $verification = $this->kycModel->trouverParUser($_SESSION['id_user']);
        $this->render('kyc/formulaire', [
            'titre' => 'Vérification d\'identité',
            'erreur' => $message,
            'verification' => $verification,
        ]);
    }
}