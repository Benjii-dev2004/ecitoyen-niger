<?php

namespace App\Models;

use PDO;

class VerificationKyc extends BaseModel
{
    protected string $table = 'verifications_kyc';
    // PK non déductible par rtrim('verifications_kyc','s') → déclaration explicite (cf. CLAUDE.md §4.1)
    protected ?string $cleePrimaire = 'id_verification';

    /**
     * Trouve la vérification KYC d'un utilisateur.
     */
    public function trouverParUser(int $idUser): ?array
    {
        $sql = "SELECT * FROM verifications_kyc WHERE id_user = :id_user LIMIT 1";
        $statement = $this->db->prepare($sql);
        $statement->execute(['id_user' => $idUser]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);
        return $resultat ?: null;
    }

    /**
     * Crée une demande de vérification KYC.
     */
    public function creer(array $donnees): int|false
    {
        $sql = "INSERT INTO verifications_kyc 
                (id_user, type_piece, numero_piece, piece_identite_recto, piece_identite_verso, statut) 
                VALUES 
                (:id_user, :type_piece, :numero_piece, :recto, :verso, 'en_attente')";
        
        $statement = $this->db->prepare($sql);
        $resultat = $statement->execute([
            'id_user' => $donnees['id_user'],
            'type_piece' => $donnees['type_piece'],
            'numero_piece' => $donnees['numero_piece'],
            'recto' => $donnees['piece_identite_recto'],
            'verso' => $donnees['piece_identite_verso'] ?? null,
        ]);

        if ($resultat) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Liste toutes les KYC en attente (pour les agents).
     */
    public function listerEnAttente(): array
    {
        $sql = "SELECT v.*, u.nom, u.prenom, u.email, u.telephone
                FROM verifications_kyc v
                INNER JOIN users u ON u.id_user = v.id_user
                WHERE v.statut IN ('en_attente', 'en_cours_verification')
                ORDER BY v.created_at ASC";
        $statement = $this->db->query($sql);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Valide une vérification (par un agent).
     */
    public function valider(int $idVerification, int $idAgent): bool
    {
        $sql = "UPDATE verifications_kyc 
                SET statut = 'verifie', 
                    id_user_verificateur = :id_agent, 
                    verifie_at = NOW() 
                WHERE id_verification = :id";
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id' => $idVerification,
            'id_agent' => $idAgent,
        ]);
    }

    /**
     * Rejette une vérification (par un agent).
     */
    public function rejeter(int $idVerification, int $idAgent, string $motif): bool
    {
        $sql = "UPDATE verifications_kyc 
                SET statut = 'rejete', 
                    id_user_verificateur = :id_agent, 
                    verifie_at = NOW(), 
                    motif_rejet = :motif 
                WHERE id_verification = :id";
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id' => $idVerification,
            'id_agent' => $idAgent,
            'motif' => $motif,
        ]);
    }

    /**
     * Compte les vérifications KYC regroupées par statut (agrégation GROUP BY).
     * @return array<string,int>  ex : ['en_attente'=>2, 'verifie'=>5]
     */
    public function compterParStatut(): array
    {
        $statement = $this->db->query("SELECT statut, COUNT(*) AS total FROM verifications_kyc GROUP BY statut");
        $resultat = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $resultat[$ligne['statut']] = (int) $ligne['total'];
        }
        return $resultat;
    }
}