<?php

namespace App\Models;

use PDO;

class HistoriqueStatut extends BaseModel
{
    protected string $table = 'historique_statuts';
    protected ?string $cleePrimaire = 'id_historique';   // 🆕 sinon rtrim → id_historique_statut (faux)

    /**
     * Enregistre une ligne d'historique (audit trail d'un changement de statut).
     * Destinée à être appelée À L'INTÉRIEUR d'une transaction gérée par l'appelant
     * (Soumission::changerStatut), pour garantir l'atomicité changement + trace.
     *
     * @param int         $idSoumission       La soumission concernée
     * @param string      $ancienStatut       Statut avant changement
     * @param string      $nouveauStatut      Statut après changement
     * @param int|null    $idModificateur     L'utilisateur qui a fait le changement (null si système)
     * @param string|null $commentaire        Motif / note optionnelle
     * @return bool                           Succès de l'INSERT
     */

    /**
 * Liste l'historique des changements de statut d'une soumission.
 * Ordre chronologique (du plus ancien au plus récent) = lecture naturelle d'un parcours.
 * LEFT JOIN sur users : une trace survit à la suppression de son auteur (FK SET NULL),
 * donc on ne perd jamais une ligne d'audit même si le modificateur n'existe plus.
 *
 * @param int $idSoumission
 * @return array  Lignes d'historique (vide si aucun changement enregistré)
 */
public function listerPourSoumission(int $idSoumission): array
{
    $sql = "
        SELECT 
            h.id_historique,
            h.ancien_statut,
            h.nouveau_statut,
            h.commentaire,
            h.created_at,
            u.prenom AS modificateur_prenom,
            u.nom    AS modificateur_nom,
            u.role   AS modificateur_role
        FROM historique_statuts h
        LEFT JOIN users u ON h.id_user_modificateur = u.id_user
        WHERE h.id_soumission = :id
        ORDER BY h.created_at ASC, h.id_historique ASC
    ";

    $statement = $this->db->prepare($sql);
    $statement->execute(['id' => $idSoumission]);

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
    public function creer(
        int $idSoumission,
        string $ancienStatut,
        string $nouveauStatut,
        ?int $idModificateur = null,
        ?string $commentaire = null
    ): bool {
        $sql = "
            INSERT INTO historique_statuts
                (id_soumission, ancien_statut, nouveau_statut, id_user_modificateur, commentaire)
            VALUES
                (:id_soumission, :ancien_statut, :nouveau_statut, :id_modificateur, :commentaire)
        ";

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            'id_soumission'   => $idSoumission,
            'ancien_statut'   => $ancienStatut,
            'nouveau_statut'  => $nouveauStatut,
            'id_modificateur' => $idModificateur,
            'commentaire'     => $commentaire,
        ]);
    }
}