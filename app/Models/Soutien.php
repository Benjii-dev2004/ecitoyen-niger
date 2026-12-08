<?php

namespace App\Models;

use PDO;

class Soutien extends BaseModel
{
    protected string $table = 'soutiens';

    /**
     * Vérifie si un utilisateur a déjà soutenu une doléance.
     */
    public function aDejaSoutenu(int $idUser, int $idSoumission): bool
    {
        $sql = "SELECT COUNT(*) AS total 
                FROM soutiens 
                WHERE id_user = :id_user 
                  AND id_soumission = :id_soumission";

        $statement = $this->db->prepare($sql);
        $statement->execute([
            'id_user'       => $idUser,
            'id_soumission' => $idSoumission,
        ]);

        $resultat = $statement->fetch(PDO::FETCH_ASSOC);
        return ((int) $resultat['total']) > 0;
    }

    /**
     * Crée un soutien (utilisateur soutient une doléance).
     */
    public function creer(int $idUser, int $idSoumission): bool
    {
        $sql = "INSERT INTO soutiens (id_user, id_soumission, date_soutien) 
                VALUES (:id_user, :id_soumission, NOW())";

        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id_user'       => $idUser,
            'id_soumission' => $idSoumission,
        ]);
    }

    /**
     * Supprime un soutien (utilisateur retire son soutien).
     * NOTE : Cette méthode surcharge BaseModel::supprimer() qui prend 1 seul ID.
     */
    public function retirer(int $idUser, int $idSoumission): bool
    {
        $sql = "DELETE FROM soutiens 
                WHERE id_user = :id_user 
                  AND id_soumission = :id_soumission";

        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id_user'       => $idUser,
            'id_soumission' => $idSoumission,
        ]);
    }
}