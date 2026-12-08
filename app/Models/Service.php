<?php

namespace App\Models;

use PDO;

class Service extends BaseModel
{
    protected string $table = 'services';

    /**
     * Crée un nouveau service.
     * @return int|false L'id créé ou false en cas d'échec
     */
    public function creer(array $donnees): int|false
    {
        $sql = "INSERT INTO services (nom, description, contact_email, contact_telephone) 
                VALUES (:nom, :description, :email, :telephone)";
        
        $statement = $this->db->prepare($sql);
        $resultat = $statement->execute([
            'nom' => $donnees['nom'],
            'description' => $donnees['description'] ?? null,
            'email' => $donnees['contact_email'] ?? null,
            'telephone' => $donnees['contact_telephone'] ?? null,
        ]);

        if ($resultat) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }

    /**
     * Modifie un service existant.
     */
    public function modifier(int $id, array $donnees): bool
    {
        $sql = "UPDATE services 
                SET nom = :nom, 
                    description = :description, 
                    contact_email = :email, 
                    contact_telephone = :telephone
                WHERE id_service = :id";
        
        $statement = $this->db->prepare($sql);
        return $statement->execute([
            'id' => $id,
            'nom' => $donnees['nom'],
            'description' => $donnees['description'] ?? null,
            'email' => $donnees['contact_email'] ?? null,
            'telephone' => $donnees['contact_telephone'] ?? null,
        ]);
    }

    /**
     * Cherche un service par son nom (utile pour vérifier les doublons).
     */
    public function trouverParNom(string $nom): ?array
    {
        $sql = "SELECT * FROM services WHERE nom = :nom LIMIT 1";
        $statement = $this->db->prepare($sql);
        $statement->execute(['nom' => $nom]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);
        return $resultat ?: null;
    }

    /**
     * Compte le nombre total de services.
     */
    public function compter(): int
    {
        $sql = "SELECT COUNT(*) FROM services";
        $statement = $this->db->query($sql);
        return (int) $statement->fetchColumn();
    }
}