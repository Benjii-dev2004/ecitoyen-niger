<?php

namespace App\Models;

use PDO;

class Soumission extends BaseModel
{
    protected string $table = 'soumissions';

    /**
     * Crée une nouvelle soumission (doléance ou projet).
     * 
     * Étapes :
     *   1. INSERT initial avec reference temporaire
     *   2. Récupération de l'ID auto-incrémenté
     *   3. Construction de la référence finale (ex: DOL-2026-00042)
     *   4. UPDATE pour stocker la vraie référence
     * 
     * Le tout dans une transaction pour garantir l'atomicité.
     * 
     * @param array $donnees Données de la soumission
     * @return int|false ID de la soumission créée, ou false si échec
     */
    public function creer(array $donnees): int|false
    {
        try {
            // Démarrage de la transaction
            $this->db->beginTransaction();

            // ÉTAPE 1 : INSERT avec référence temporaire 'TEMP'
            $sql = "INSERT INTO soumissions (
                        reference, type, id_user,
                        contact_nom, contact_telephone, contact_email,
                        titre, description, id_categorie,
                        region, commune, quartier,
                        latitude, longitude,
                        statut
                    ) VALUES (
                        'TEMP', :type, :id_user,
                        :contact_nom, :contact_telephone, :contact_email,
                        :titre, :description, :id_categorie,
                        :region, :commune, :quartier,
                        :latitude, :longitude,
                        'soumis'
                    )";

            $statement = $this->db->prepare($sql);
            $statement->execute([
                'type'              => $donnees['type'],
                'id_user'           => $donnees['id_user']           ?? null,
                'contact_nom'       => $donnees['contact_nom']       ?? null,
                'contact_telephone' => $donnees['contact_telephone'] ?? null,
                'contact_email'     => $donnees['contact_email']     ?? null,
                'titre'             => $donnees['titre'],
                'description'       => $donnees['description'],
                'id_categorie'      => $donnees['id_categorie']      ?? null,
                'region'            => $donnees['region'],
                'commune'           => $donnees['commune']           ?? null,
                'quartier'          => $donnees['quartier']          ?? null,
                'latitude'          => $donnees['latitude']          ?? null,
                'longitude'         => $donnees['longitude']         ?? null,
            ]);

            // ÉTAPE 2 : Récupération de l'ID auto-incrémenté
            $idSoumission = (int) $this->db->lastInsertId();

            // ÉTAPE 3 : Construction de la référence finale
            $reference = $this->genererReference($donnees['type'], $idSoumission);

            // ÉTAPE 4 : UPDATE de la vraie référence
            $sqlUpdate = "UPDATE soumissions 
                          SET reference = :reference 
                          WHERE id_soumission = :id";
            $statementUpdate = $this->db->prepare($sqlUpdate);
            $statementUpdate->execute([
                'reference' => $reference,
                'id'        => $idSoumission,
            ]);

            // Tout s'est bien passé : on valide la transaction
            $this->db->commit();

            return $idSoumission;

        } catch (\Throwable $e) {
            // Quelque chose a échoué : on annule TOUT
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Génère la référence formatée DOL-2026-00042 ou PRJ-2026-00015.
     */
    private function genererReference(string $type, int $idSoumission): string
    {
        $prefixe = ($type === 'doleance') ? 'DOL' : 'PRJ';
        $annee = date('Y');
        $numero = str_pad((string) $idSoumission, 5, '0', STR_PAD_LEFT);

        return "{$prefixe}-{$annee}-{$numero}";
    }
    /**
     * Liste les soumissions publiques (= visibles par tout citoyen).
     * Filtre par type (doleance/projet), exclut les rejetées, supporte
     * filtres optionnels (catégorie, statut), tri (date/popularité)
     * et pagination.
     * 
     * @param string $type 'doleance' ou 'projet'
     * @param array $filtres ['id_categorie' => int|null, 'statut' => string|null]
     * @param string $tri 'date' (défaut) ou 'popularite'
     * @param int $page Numéro de page (1-indexé)
     * @param int $parPage Nombre d'éléments par page
     * @return array Liste des soumissions avec données enrichies
     */
    public function listerPubliques(
        string $type = 'doleance',
        array $filtres = [],
        string $tri = 'date',
        int $page = 1,
        int $parPage = 20
    ): array {
        // Calcul du OFFSET à partir du numéro de page
        $offset = max(0, ($page - 1) * $parPage);

        // Filtres optionnels
        $idCategorie = $filtres['id_categorie'] ?? null;
        $statut = $filtres['statut'] ?? null;

        // Choix du tri (whitelist pour sécurité)
        $orderBy = match ($tri) {
            'popularite' => 'nb_soutiens DESC, s.created_at DESC',
            default      => 's.created_at DESC',
        };

        // Construction de la requête
        $sql = "
            SELECT 
                s.id_soumission,
                s.reference,
                s.titre,
                s.description,
                s.region,
                s.commune,
                s.quartier,
                s.statut,
                s.created_at,
                s.contact_nom,
                s.id_user,
                c.nom AS categorie_nom,
                d.urgence,
                COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
            FROM soumissions s
            INNER JOIN doleances d ON s.id_soumission = d.id_soumission
            LEFT JOIN categories c ON s.id_categorie = c.id_categorie
            LEFT JOIN soutiens sout ON s.id_soumission = sout.id_soumission
            WHERE s.type = :type
              AND s.statut != 'rejete'
              AND (s.id_categorie = :id_categorie OR :id_categorie_check IS NULL)
              AND (s.statut = :statut OR :statut_check IS NULL)
            GROUP BY s.id_soumission
            ORDER BY {$orderBy}
            LIMIT :limite OFFSET :decalage
        ";

        $statement = $this->db->prepare($sql);

        // Bind manuel des paramètres (LIMIT/OFFSET exigent bindValue avec type)
        $statement->bindValue(':type', $type, PDO::PARAM_STR);
        $statement->bindValue(':id_categorie', $idCategorie, PDO::PARAM_INT);
        $statement->bindValue(':id_categorie_check', $idCategorie, PDO::PARAM_INT);
        $statement->bindValue(':statut', $statut, PDO::PARAM_STR);
        $statement->bindValue(':statut_check', $statut, PDO::PARAM_STR);
        $statement->bindValue(':limite', $parPage, PDO::PARAM_INT);
        $statement->bindValue(':decalage', $offset, PDO::PARAM_INT);

        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compte le nombre total de soumissions publiques (pour la pagination).
     * Mêmes filtres que listerPubliques() mais sans LIMIT/OFFSET.
     */
    public function compterPubliques(string $type = 'doleance', array $filtres = []): int
    {
        $idCategorie = $filtres['id_categorie'] ?? null;
        $statut = $filtres['statut'] ?? null;

        $sql = "
            SELECT COUNT(DISTINCT s.id_soumission) AS total
            FROM soumissions s
            INNER JOIN doleances d ON s.id_soumission = d.id_soumission
            WHERE s.type = :type
              AND s.statut != 'rejete'
              AND (s.id_categorie = :id_categorie OR :id_categorie_check IS NULL)
              AND (s.statut = :statut OR :statut_check IS NULL)
        ";

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':type', $type, PDO::PARAM_STR);
        $statement->bindValue(':id_categorie', $idCategorie, PDO::PARAM_INT);
        $statement->bindValue(':id_categorie_check', $idCategorie, PDO::PARAM_INT);
        $statement->bindValue(':statut', $statut, PDO::PARAM_STR);
        $statement->bindValue(':statut_check', $statut, PDO::PARAM_STR);

        $statement->execute();
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);

        return (int) ($resultat['total'] ?? 0);
    }
    /**
     * Récupère une doléance publique par son ID, avec toutes ses données enrichies.
     * Retourne null si la doléance n'existe pas, ou si elle est rejetée
     * (les rejetées ne sont jamais visibles publiquement).
     */
    public function trouverPubliquePourId(int $idSoumission): ?array
    {
        $sql = "
            SELECT 
                s.id_soumission,
                s.reference,
                s.titre,
                s.description,
                s.region,
                s.commune,
                s.quartier,
                s.latitude,
                s.longitude,
                s.statut,
                s.contact_nom,
                s.id_user,
                s.id_service_affecte,
                s.id_agent_instructeur,
                s.created_at,
                s.updated_at,
                c.nom AS categorie_nom,
                d.urgence,
                serv.nom AS service_nom,
                agent.prenom AS agent_prenom,
                agent.nom AS agent_nom,
                COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
            FROM soumissions s
            INNER JOIN doleances d ON s.id_soumission = d.id_soumission
            LEFT JOIN categories c ON s.id_categorie = c.id_categorie
            LEFT JOIN services serv ON s.id_service_affecte = serv.id_service
            LEFT JOIN users agent ON s.id_agent_instructeur = agent.id_user
            LEFT JOIN soutiens sout ON s.id_soumission = sout.id_soumission
            WHERE s.id_soumission = :id
              AND s.type = 'doleance'
              AND s.statut != 'rejete'
            GROUP BY s.id_soumission
            LIMIT 1
        ";

        $statement = $this->db->prepare($sql);
        $statement->execute(['id' => $idSoumission]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);

        return $resultat ?: null;
    }
}