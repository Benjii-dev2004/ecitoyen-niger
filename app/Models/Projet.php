<?php

namespace App\Models;

use PDO;

class Projet extends BaseModel
{
    protected string $table = 'projets';

    /**
     * Crée la ligne projet liée à une soumission.
     * Doit être appelée APRÈS Soumission::creer() (FK obligatoire).
     *
     * @param int   $idSoumission L'ID de la soumission parente
     * @param array $donnees      Données métier (toutes optionnelles)
     *                            Clés possibles :
     *                            - organisation_porteuse (string|null)
     *                            - budget_estime         (float|null)
     *                            - duree_mois            (int|null)
     *                            - beneficiaires_estimes (int|null)
     *                            - impact_attendu        (string|null)
     *                            - plan_mise_en_oeuvre   (string|null)
     * @return int|false ID du projet créé, ou false en cas d'échec
     */
    public function creer(int $idSoumission, array $donnees): int|false
    {
        $sql = "INSERT INTO projets 
                    (id_soumission, organisation_porteuse, budget_estime, duree_mois,
                     beneficiaires_estimes, impact_attendu, plan_mise_en_oeuvre)
                VALUES 
                    (:id_soumission, :organisation_porteuse, :budget_estime, :duree_mois,
                     :beneficiaires_estimes, :impact_attendu, :plan_mise_en_oeuvre)";

        $stmt = $this->db->prepare($sql);

        $resultat = $stmt->execute([
            ':id_soumission'         => $idSoumission,
            ':organisation_porteuse' => $donnees['organisation_porteuse'] ?? null,
            ':budget_estime'         => $donnees['budget_estime'] ?? null,
            ':duree_mois'            => $donnees['duree_mois'] ?? null,
            ':beneficiaires_estimes' => $donnees['beneficiaires_estimes'] ?? null,
            ':impact_attendu'        => $donnees['impact_attendu'] ?? null,
            ':plan_mise_en_oeuvre'   => $donnees['plan_mise_en_oeuvre'] ?? null,
        ]);

        if (!$resultat) {
            return false;
        }

        return (int) $this->db->lastInsertId();
    }
}