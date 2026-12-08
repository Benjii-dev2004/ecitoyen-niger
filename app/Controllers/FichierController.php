<?php

namespace App\Controllers;

use App\Models\VerificationKyc;

class FichierController extends BaseController
{
    /**
     * Servir une pièce d'identité (recto ou verso) après vérification des droits
     * 
     * @param mixed $idVerification
     * @param mixed $cote
     */
    public function voirIdentite($idVerification, $cote): void
    {
        // 1. Auth obligatoire
        $this->requireAuth();

        // 2. Vérifier que l'ID est numérique
        if (!is_numeric($idVerification)) {
            http_response_code(404);
            echo 'Identifiant invalide.';
            exit;
        }
        $idVerification = (int) $idVerification;

        // 3. Vérifier les droits : admin OU agent du service Affectation
        if (!$this->estVerificateurKyc()) {
            http_response_code(403);
            echo 'Accès interdit – vous n\'êtes pas autorisé à voir ces pièces.';
            exit;
        }

        // 4. Récupérer la vérification KYC
        $kycModel = new VerificationKyc();
        $kyc = $kycModel->trouverParId($idVerification);
        if (!$kyc) {
            http_response_code(404);
            echo 'Vérification KYC introuvable.';
            exit;
        }

        // 5. Déterminer le chemin du fichier selon le côté demandé
        if ($cote === 'recto') {
            $cheminRelatif = $kyc['piece_identite_recto'] ?? null;
        } elseif ($cote === 'verso') {
            $cheminRelatif = $kyc['piece_identite_verso'] ?? null;
        } else {
            http_response_code(404);
            echo 'Côté invalide (utilisez "recto" ou "verso").';
            exit;
        }

        if (empty($cheminRelatif)) {
            http_response_code(404);
            echo 'Aucun fichier n\'est associé à ce côté.';
            exit;
        }

        // 6. Construire le chemin absolu
        $cheminAbsolu = ROOT_PATH . '/public/' . $cheminRelatif;

        if (!file_exists($cheminAbsolu)) {
            http_response_code(404);
            echo 'Le fichier physique est introuvable sur le serveur.';
            exit;
        }

        // 7. Servir le fichier avec les bons headers
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $cheminAbsolu);
        finfo_close($finfo);

        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($cheminAbsolu));
        header('Content-Disposition: inline; filename="' . basename($cheminAbsolu) . '"');
        readfile($cheminAbsolu);
        exit;
    }
}