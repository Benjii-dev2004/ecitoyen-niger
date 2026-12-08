<?php

namespace App\Models;

use PDO;

class Commentaire extends BaseModel
{
    protected string $table = 'commentaires';

    /**
     * Liste tous les commentaires VISIBLES d'une doléance, avec les infos
     * de l'auteur (prénom, nom, rôle) via JOIN sur users.
     * Triés du plus ancien au plus récent (conversation chronologique).
     */
    public function listerPourSoumission(int $idSoumission): array
    {
        $sql = "
            SELECT 
                c.id_commentaire,
                c.contenu,
                c.created_at,
                c.id_user,
                u.prenom AS auteur_prenom,
                u.nom AS auteur_nom,
                u.role AS auteur_role
            FROM commentaires c
            INNER JOIN users u ON c.id_user = u.id_user
            WHERE c.id_soumission = :id_soumission
              AND c.visible_public = 1
            ORDER BY c.created_at ASC
        ";

        $statement = $this->db->prepare($sql);
        $statement->execute(['id_soumission' => $idSoumission]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouveau commentaire (visible_public à 1 par défaut côté MySQL).
     */
    public function creer(int $idUser, int $idSoumission, string $contenu): int|false
    {
        $sql = "
            INSERT INTO commentaires (id_user, id_soumission, contenu)
            VALUES (:id_user, :id_soumission, :contenu)
        ";

        $statement = $this->db->prepare($sql);
        $reussi = $statement->execute([
            'id_user'       => $idUser,
            'id_soumission' => $idSoumission,
            'contenu'       => $contenu,
        ]);

        if (!$reussi) {
            return false;
        }

        return (int) $this->db->lastInsertId();
    }
}