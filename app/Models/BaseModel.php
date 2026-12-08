<?php

namespace App\Models;

use App\Core\Database;
use PDO;

abstract class BaseModel
{
    protected PDO $db;
    protected string $table;
    protected ?string $cleePrimaire = null;   // 🆕 PK explicite ; null = fallback rtrim 

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Récupère tous les enregistrements de la table.
     */
    public function tousLesEnregistrements(): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $statement = $this->db->query($sql);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un enregistrement par son id.
     */
    public function trouverParId(int $id): ?array
{
    // PK déclarée par la fille, sinon fallback historique (rtrim du 's' final)
    $colonneId = $this->cleePrimaire ?? ('id_' . rtrim($this->table, 's'));
    $sql = "SELECT * FROM {$this->table} WHERE {$colonneId} = :id LIMIT 1";
    $statement = $this->db->prepare($sql);
    $statement->execute(['id' => $id]);
    $resultat = $statement->fetch(PDO::FETCH_ASSOC);
    return $resultat ?: null;
}

    /**
     * Supprime un enregistrement par son id.
     */
    public function supprimer(int $id): bool
    {
         $colonneId = $this->cleePrimaire ?? ('id_' . rtrim($this->table, 's'));
        $sql = "DELETE FROM {$this->table} WHERE {$colonneId} = :id";
        $statement = $this->db->prepare($sql);
        return $statement->execute(['id' => $id]);
    }
}