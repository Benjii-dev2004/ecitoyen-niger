<?php

namespace App\Models;

class PieceJointe extends BaseModel
{
    protected string $table = 'pieces_jointes';
    protected ?string $cleePrimaire = 'id_piece_jointe';
    /**
     * Insère une pièce jointe liée à une soumission.
     * Retourne l'ID inséré, ou false en cas d'échec.
     */
    public function creer(int $idSoumission, array $donneesFichier): int|false
    {
        $sql = "INSERT INTO pieces_jointes 
                    (id_soumission, nom_fichier, chemin, type_mime, taille_octets)
                VALUES 
                    (:id_soumission, :nom_fichier, :chemin, :type_mime, :taille_octets)";

        $stmt = $this->db->prepare($sql);

        $resultat = $stmt->execute([
            ':id_soumission' => $idSoumission,
            ':nom_fichier'   => $donneesFichier['nom_fichier'],
            ':chemin'        => $donneesFichier['chemin'],
            ':type_mime'     => $donneesFichier['type_mime'],
            ':taille_octets' => $donneesFichier['taille_octets'],
        ]);

        if (!$resultat) {
            return false;
        }

        return (int) $this->db->lastInsertId();
    }

    /**
     * Retourne toutes les pièces jointes d'une soumission,
     * triées par ordre d'ajout (la plus ancienne en premier).
     */
    public function listerPourSoumission(int $idSoumission): array
    {
        $sql = "SELECT id_piece_jointe, nom_fichier, chemin, type_mime, taille_octets, created_at
                FROM pieces_jointes
                WHERE id_soumission = :id_soumission
                ORDER BY created_at ASC, id_piece_jointe ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id_soumission' => $idSoumission]);

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}