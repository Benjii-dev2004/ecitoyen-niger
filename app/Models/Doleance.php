<?php

namespace App\Models;

use PDO;

class Doleance extends BaseModel
{
    protected string $table = 'doleances';

    /**
     * Crée la partie "doleance" associée à une soumission existante.
     * 
     * IMPORTANT : Cette méthode doit être appelée APRÈS que la soumission
     * parente a été créée dans la table `soumissions`. La clé étrangère
     * id_soumission exige que la soumission existe déjà.
     * 
     * @param int $idSoumission ID de la soumission parente déjà créée
     * @param string $urgence Niveau d'urgence : 'faible', 'moyenne', 'haute', 'critique'
     * @return int|false ID de la doleance créée, ou false si échec
     */
    public function creer(int $idSoumission, string $urgence = 'moyenne'): int|false
    {
        $sql = "INSERT INTO doleances (id_soumission, urgence) 
                VALUES (:id_soumission, :urgence)";

        $statement = $this->db->prepare($sql);
        $reussi = $statement->execute([
            'id_soumission' => $idSoumission,
            'urgence'       => $urgence,
        ]);

        if (!$reussi) {
            return false;
        }

        return (int) $this->db->lastInsertId();
    }
}