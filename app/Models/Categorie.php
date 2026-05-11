<?php

namespace App\Models;

use PDO;

class Categorie extends BaseModel
{
    protected string $table = 'categories';

    /**
     * Liste les catégories actives pour un type donné (doleance ou projet).
     * Triées alphabétiquement pour faciliter le choix utilisateur.
     * 
     * @param string $type 'doleance' ou 'projet'
     * @return array Liste des catégories actives
     */
    public function listerActivesPourType(string $type): array
    {
        $sql = "SELECT * FROM categories 
                WHERE type = :type 
                  AND actif = 1
                ORDER BY nom ASC";

        $statement = $this->db->prepare($sql);
        $statement->execute(['type' => $type]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}