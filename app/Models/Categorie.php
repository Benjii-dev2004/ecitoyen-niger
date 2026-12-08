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
    /**
 * Liste TOUTES les catégories (tous types, actives + inactives) avec le nom du service.
 * Pour l'admin. Triées par type puis nom.
 */
public function listerToutes(): array
{
    $sql = "
        SELECT c.id_categorie, c.nom, c.description, c.type, c.actif,
               c.id_service, s.nom AS service_nom
        FROM categories c
        LEFT JOIN services s ON c.id_service = s.id_service
        ORDER BY c.type ASC, c.nom ASC
    ";
    $statement = $this->db->query($sql);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Crée une nouvelle catégorie.
 * @return int|false  id créé, ou false (ex : violation UNIQUE(nom,type))
 */
public function creer(array $donnees): int|false
{
    try {
        $sql = "INSERT INTO categories (nom, description, type, id_service, actif)
                VALUES (:nom, :description, :type, :id_service, 1)";
        $statement = $this->db->prepare($sql);
        $ok = $statement->execute([
            'nom'         => $donnees['nom'],
            'description' => $donnees['description'] ?? null,
            'type'        => $donnees['type'],
            'id_service'  => $donnees['id_service'] ?? null,
        ]);
        return $ok ? (int) $this->db->lastInsertId() : false;
    } catch (\Throwable $e) {
        return false; // ex : doublon UNIQUE(nom, type)
    }
}

/**
 * Modifie une catégorie existante.
 */
public function modifier(int $id, array $donnees): bool
{
    try {
        $sql = "UPDATE categories
                SET nom = :nom, description = :description,
                    type = :type, id_service = :id_service
                WHERE id_categorie = :id";
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id'          => $id,
            'nom'         => $donnees['nom'],
            'description' => $donnees['description'] ?? null,
            'type'        => $donnees['type'],
            'id_service'  => $donnees['id_service'] ?? null,
        ]);
    } catch (\Throwable $e) {
        return false;
    }
}

/**
 * Active ou désactive une catégorie (soft delete).
 */
public function definirActif(int $id, bool $actif): bool
{
    $sql = "UPDATE categories SET actif = :actif WHERE id_categorie = :id";
    $statement = $this->db->prepare($sql);
    return $statement->execute([
        'actif' => $actif ? 1 : 0,
        'id'    => $id,
    ]);
}
}