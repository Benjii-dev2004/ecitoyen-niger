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
 * Change le statut d'une soumission de façon ATOMIQUE et TRACÉE.
 * UPDATE du statut + INSERT dans historique_statuts dans une seule transaction :
 * soit les deux réussissent, soit on rollback intégralement.
 *
 * @param int         $idSoumission    La soumission à modifier
 * @param string      $nouveauStatut   Le statut cible (déjà validé par l'appelant)
 * @param int|null    $idModificateur  L'agent qui effectue le changement
 * @param string|null $commentaire     Motif optionnel (ex : raison d'un rejet)
 * @return bool                        true si succès, false si échec (rollback)
 */
public function changerStatut(
    int $idSoumission,
    string $nouveauStatut,
    ?int $idModificateur = null,
    ?string $commentaire = null
): bool {
    try {
        $this->db->beginTransaction();

        // ÉTAPE 1 : lire l'ancien statut (nécessaire pour la trace)
        $sqlLecture = "SELECT statut FROM soumissions WHERE id_soumission = :id LIMIT 1";
        $stmtLecture = $this->db->prepare($sqlLecture);
        $stmtLecture->execute(['id' => $idSoumission]);
        $ligne = $stmtLecture->fetch(PDO::FETCH_ASSOC);

        // Soumission introuvable → on annule (rien à modifier)
        if ($ligne === false) {
            $this->db->rollBack();
            return false;
        }

        $ancienStatut = $ligne['statut'];

        // ÉTAPE 2 : UPDATE du statut dans soumissions
        $sqlUpdate = "UPDATE soumissions 
                      SET statut = :statut 
                      WHERE id_soumission = :id";
        $stmtUpdate = $this->db->prepare($sqlUpdate);
        $stmtUpdate->execute([
            'statut' => $nouveauStatut,
            'id'     => $idSoumission,
        ]);

        // ÉTAPE 3 : INSERT de la trace dans historique_statuts
        $historiqueModel = new HistoriqueStatut();
        $traceOk = $historiqueModel->creer(
            $idSoumission,
            $ancienStatut,
            $nouveauStatut,
            $idModificateur,
            $commentaire
        );

        // Si la trace a échoué → on annule TOUT (statut + trace)
        if ($traceOk === false) {
            $this->db->rollBack();
            return false;
        }

        // Les deux écritures ont réussi : on valide
        $this->db->commit();
        return true;

    } catch (\Throwable $e) {
        $this->db->rollBack();
        return false;
    }
}
/**
 * Prise en charge d'un dossier par un agent : soumis → en_instruction.
 * Enregistre AUSSI quel agent s'occupe du dossier (id_agent_instructeur).
 * Atomique : statut + agent + trace dans une seule transaction.
 *
 * @param int         $idSoumission
 * @param int         $idAgent       L'agent qui prend en charge (= modificateur de la trace)
 * @param string|null $commentaire   Note optionnelle
 * @return bool
 */
public function prendreEnCharge(int $idSoumission, int $idAgent, ?string $commentaire = null): bool
{
    try {
        $this->db->beginTransaction();

        // Lire l'ancien statut (pour la trace)
        $stmt = $this->db->prepare("SELECT statut FROM soumissions WHERE id_soumission = :id LIMIT 1");
        $stmt->execute(['id' => $idSoumission]);
        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($ligne === false) {
            $this->db->rollBack();
            return false;
        }
        $ancienStatut = $ligne['statut'];

        // UPDATE : statut + agent instructeur
        $stmtUpd = $this->db->prepare("
            UPDATE soumissions 
            SET statut = 'en_instruction', id_agent_instructeur = :agent
            WHERE id_soumission = :id
        ");
        $stmtUpd->execute([
            'agent' => $idAgent,
            'id'    => $idSoumission,
        ]);

        // Trace
        $historiqueModel = new HistoriqueStatut();
        $traceOk = $historiqueModel->creer(
            $idSoumission,
            $ancienStatut,
            'en_instruction',
            $idAgent,
            $commentaire
        );

        if ($traceOk === false) {
            $this->db->rollBack();
            return false;
        }

        $this->db->commit();
        return true;

    } catch (\Throwable $e) {
        $this->db->rollBack();
        return false;
    }
}
/**
 * Affectation d'un dossier à un service : en_instruction → affecte.
 * Enregistre AUSSI le service choisi (id_service_affecte).
 * Atomique : statut + service + trace dans une seule transaction.
 *
 * @param int         $idSoumission
 * @param int         $idService     Le service auquel on affecte
 * @param int         $idAgent       L'agent qui affecte (= modificateur de la trace)
 * @param string|null $commentaire   Note optionnelle
 * @return bool
 */
public function affecter(int $idSoumission, int $idService, int $idAgent, ?string $commentaire = null): bool
{
    try {
        $this->db->beginTransaction();

        $stmt = $this->db->prepare("SELECT statut FROM soumissions WHERE id_soumission = :id LIMIT 1");
        $stmt->execute(['id' => $idSoumission]);
        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($ligne === false) {
            $this->db->rollBack();
            return false;
        }
        $ancienStatut = $ligne['statut'];

        // UPDATE : statut + service affecté
        $stmtUpd = $this->db->prepare("
            UPDATE soumissions 
            SET statut = 'affecte', id_service_affecte = :service
            WHERE id_soumission = :id
        ");
        $stmtUpd->execute([
            'service' => $idService,
            'id'      => $idSoumission,
        ]);

        // Trace
        $historiqueModel = new HistoriqueStatut();
        $traceOk = $historiqueModel->creer(
            $idSoumission,
            $ancienStatut,
            'affecte',
            $idAgent,
            $commentaire
        );

        if ($traceOk === false) {
            $this->db->rollBack();
            return false;
        }

        $this->db->commit();
        return true;

    } catch (\Throwable $e) {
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
        $offset = max(0, ($page - 1) * $parPage);

        $idCategorie = $filtres['id_categorie'] ?? null;
        $statut = $filtres['statut'] ?? null;

        $orderBy = match ($tri) {
            'popularite' => 'nb_soutiens DESC, s.created_at DESC',
            default      => 's.created_at DESC',
        };

        // ── NOUVEAU : whitelist du type → table d'extension + colonne métier ──
        [$tableExtension, $colonneMetier] = match ($type) {
            'projet'   => ['projets',   'p.organisation_porteuse AS organisation'],
            default    => ['doleances', 'd.urgence'],
        };
        // alias court : 'd' pour doleances, 'p' pour projets (1re lettre)
        $alias = $tableExtension[0];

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
                {$colonneMetier},
                COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
            FROM soumissions s
            INNER JOIN {$tableExtension} {$alias} ON s.id_soumission = {$alias}.id_soumission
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
 * Liste TOUTES les soumissions d'un utilisateur donné, pour un type donné.
 * Contrairement à listerPubliques(), inclut les soumissions REJETÉES
 * (le porteur a le droit de voir le sort de ses propres dossiers).
 * Pas de pagination ni de filtres : un porteur a peu de soumissions (YAGNI).
 *
 * @param int    $idUser  L'utilisateur dont on veut les soumissions
 * @param string $type    'doleance' ou 'projet'
 * @return array          Liste des soumissions (vide si aucune)
 */
public function listerParUtilisateur(int $idUser, string $type = 'doleance'): array
{
    // Whitelist type → table d'extension + colonne métier (même logique que listerPubliques)
    [$tableExtension, $colonneMetier] = match ($type) {
        'projet'   => ['projets',   'p.organisation_porteuse AS organisation'],
        default    => ['doleances', 'd.urgence'],
    };
    $alias = $tableExtension[0]; // 'p' ou 'd'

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
            {$colonneMetier},
            COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
        FROM soumissions s
        INNER JOIN {$tableExtension} {$alias} ON s.id_soumission = {$alias}.id_soumission
        LEFT JOIN categories c ON s.id_categorie = c.id_categorie
        LEFT JOIN soutiens sout ON s.id_soumission = sout.id_soumission
        WHERE s.type = :type
          AND s.id_user = :id_user
        GROUP BY s.id_soumission
        ORDER BY s.created_at DESC
    ";

    $statement = $this->db->prepare($sql);
    $statement->bindValue(':type', $type, PDO::PARAM_STR);
    $statement->bindValue(':id_user', $idUser, PDO::PARAM_INT);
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

        // ── Whitelist du type → table d'extension (même parade que listerPubliques) ──
        $tableExtension = match ($type) {
            'projet' => 'projets',
            default  => 'doleances',
        };
        $alias = $tableExtension[0]; // 'p' ou 'd'

        $sql = "
            SELECT COUNT(DISTINCT s.id_soumission) AS total
            FROM soumissions s
            INNER JOIN {$tableExtension} {$alias} ON s.id_soumission = {$alias}.id_soumission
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
    }/**
     * Récupère une doléance publique par son ID, avec toutes ses données enrichies.
     * Retourne null si la doléance n'existe pas, ou si elle est rejetée
     * (les rejetées ne sont jamais visibles publiquement).
     */
    /**
 * Liste les soumissions à instruire par un agent (file de travail).
 * Tous types confondus (doléances ET projets), statuts 'soumis' + 'en_instruction'.
 * Tri FIFO : les plus anciennes d'abord (équité administrative).
 * Pas de JOIN d'extension : une file de travail n'a pas besoin des champs
 * métier (urgence/budget) ; le type vient de la colonne s.type de la table mère.
 *
 * @return array Liste des soumissions à traiter (vide si la file est vide)
 */
public function listerAInstruire(): array
{
    $sql = "
        SELECT 
            s.id_soumission,
            s.reference,
            s.type,
            s.titre,
            s.statut,
            s.region,
            s.created_at,
            c.nom AS categorie_nom
        FROM soumissions s
        LEFT JOIN categories c ON s.id_categorie = c.id_categorie
        WHERE s.statut IN ('soumis', 'en_instruction')
        ORDER BY s.created_at ASC
    ";

    $statement = $this->db->prepare($sql);
    $statement->execute();

    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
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
    /**
 * Récupère un dossier complet pour instruction par un agent.
 * Contrairement aux méthodes publiques : TOUS types, TOUS statuts (rejetés inclus).
 * Double LEFT JOIN sur doleances + projets : ramène les champs métier des deux
 * mondes ; selon s.type, l'un des deux groupes de colonnes est NULL.
 *
 * @param int $idSoumission
 * @return array|null  Le dossier complet, ou null si introuvable
 */
public function trouverPourInstruction(int $idSoumission): ?array
{
    $sql = "
        SELECT 
            s.id_soumission,
            s.reference,
            s.type,
            s.titre,
            s.description,
            s.region,
            s.commune,
            s.quartier,
            s.latitude,
            s.longitude,
            s.statut,
            s.contact_nom,
            s.contact_telephone,
            s.contact_email,
            s.id_user,
            s.id_service_affecte,
            s.id_agent_instructeur,
            s.created_at,
            s.updated_at,
            c.nom AS categorie_nom,
            s.id_categorie_suggeree_ia,
            cat_ia.nom AS categorie_suggeree_nom,
            -- Champs spécifiques DOLÉANCE (NULL si projet)
            d.urgence,
            -- Champs spécifiques PROJET (NULL si doléance)
            p.organisation_porteuse,
            p.budget_estime,
            p.duree_mois,
            p.beneficiaires_estimes,
            p.impact_attendu,
            p.plan_mise_en_oeuvre,
            -- Service affecté + agent instructeur (si déjà assignés)
            serv.nom AS service_nom,
            agent.prenom AS agent_prenom,
            agent.nom AS agent_nom
        FROM soumissions s
        LEFT JOIN doleances d  ON s.id_soumission = d.id_soumission
        LEFT JOIN projets p    ON s.id_soumission = p.id_soumission
        LEFT JOIN categories c ON s.id_categorie = c.id_categorie
        LEFT JOIN categories cat_ia ON s.id_categorie_suggeree_ia = cat_ia.id_categorie
        LEFT JOIN services serv ON s.id_service_affecte = serv.id_service
        LEFT JOIN users agent   ON s.id_agent_instructeur = agent.id_user
        WHERE s.id_soumission = :id
        LIMIT 1
    ";

    $statement = $this->db->prepare($sql);
    $statement->execute(['id' => $idSoumission]);
    $resultat = $statement->fetch(PDO::FETCH_ASSOC);

    return $resultat ?: null;
}
    /**
     * Recherche une doléance par sa référence (DOL-YYYY-XXXXX).
     * 
     * IMPORTANT : Cette méthode N'EXCLUT PAS les doléances rejetées,
     * contrairement à trouverPubliquePourId. C'est volontaire :
     * elle est destinée au suivi citoyen, qui a le droit de consulter
     * l'état de sa propre doléance, même rejetée.
     * 
     * La sécurité repose sur le fait que la référence est :
     *   - Personnelle au soumetteur (donnée uniquement à lui)
     *   - Imprévisible (5 chiffres + année = nombreuses combinaisons)
     *   - Jamais exposée publiquement (pas dans le fil)
     * 
     * @param string $reference Référence formatée (déjà normalisée par le contrôleur)
     * @return array|null Données enrichies de la doléance, ou null si introuvable
     */
    public function trouverParReference(string $reference): ?array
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
            WHERE s.reference = :reference
              AND s.type = 'doleance'
            GROUP BY s.id_soumission
            LIMIT 1
        ";

        $statement = $this->db->prepare($sql);
        $statement->execute(['reference' => $reference]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);

        return $resultat ?: null;
    }
    /**
     * Recherche un PROJET public par son ID (page détail via clic sur le fil).
     * Exclut les projets rejetés (cachés du public).
     * Duplication assumée de trouverPubliquePourId : clarté d'intention
     * (6 colonnes métier projet différentes de la doléance).
     *
     * @param int $idSoumission
     * @return array|null
     */
    public function trouverProjetPublicPourId(int $idSoumission): ?array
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
                p.organisation_porteuse,
                p.budget_estime,
                p.duree_mois,
                p.beneficiaires_estimes,
                p.impact_attendu,
                p.plan_mise_en_oeuvre,
                serv.nom AS service_nom,
                agent.prenom AS agent_prenom,
                agent.nom AS agent_nom,
                COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
            FROM soumissions s
            INNER JOIN projets p ON s.id_soumission = p.id_soumission
            LEFT JOIN categories c ON s.id_categorie = c.id_categorie
            LEFT JOIN services serv ON s.id_service_affecte = serv.id_service
            LEFT JOIN users agent ON s.id_agent_instructeur = agent.id_user
            LEFT JOIN soutiens sout ON s.id_soumission = sout.id_soumission
            WHERE s.id_soumission = :id
              AND s.type = 'projet'
              AND s.statut != 'rejete'
            GROUP BY s.id_soumission
            LIMIT 1
        ";

        $statement = $this->db->prepare($sql);
        $statement->execute(['id' => $idSoumission]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);

        return $resultat ?: null;
    }

    /**
     * Recherche un PROJET par sa référence (PRJ-YYYY-XXXXX), pour le suivi citoyen.
     * N'EXCLUT PAS les projets rejetés : le porteur a le droit de suivre
     * l'état de son propre projet, même rejeté (même logique que la doléance).
     * Sécurité : la référence est personnelle, imprévisible, jamais exposée publiquement.
     *
     * @param string $reference Référence déjà normalisée par le contrôleur
     * @return array|null
     */
    public function trouverProjetParReference(string $reference): ?array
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
                p.organisation_porteuse,
                p.budget_estime,
                p.duree_mois,
                p.beneficiaires_estimes,
                p.impact_attendu,
                p.plan_mise_en_oeuvre,
                serv.nom AS service_nom,
                agent.prenom AS agent_prenom,
                agent.nom AS agent_nom,
                COUNT(DISTINCT sout.id_soutien) AS nb_soutiens
            FROM soumissions s
            INNER JOIN projets p ON s.id_soumission = p.id_soumission
            LEFT JOIN categories c ON s.id_categorie = c.id_categorie
            LEFT JOIN services serv ON s.id_service_affecte = serv.id_service
            LEFT JOIN users agent ON s.id_agent_instructeur = agent.id_user
            LEFT JOIN soutiens sout ON s.id_soumission = sout.id_soumission
            WHERE s.reference = :reference
              AND s.type = 'projet'
            GROUP BY s.id_soumission
            LIMIT 1
        ";

        $statement = $this->db->prepare($sql);
        $statement->execute(['reference' => $reference]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);

        return $resultat ?: null;
    }
    /**
 * Liste les dossiers affectés à un service donné (file de travail du service).
 * Statuts actifs uniquement : affecte, valide, en_cours. FIFO.
 *
 * @param int $idService
 * @return array
 */
public function listerParService(int $idService): array
{
    $sql = "
        SELECT 
            s.id_soumission, s.reference, s.type, s.titre, s.statut,
            s.region, s.created_at,
            c.nom AS categorie_nom
        FROM soumissions s
        LEFT JOIN categories c ON s.id_categorie = c.id_categorie
        WHERE s.id_service_affecte = :id_service
          AND s.statut IN ('affecte', 'valide', 'en_cours')
        ORDER BY s.created_at ASC
    ";
    $statement = $this->db->prepare($sql);
    $statement->bindValue(':id_service', $idService, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Compte les soumissions par statut (pour les dashboards).
 * @param array $statuts        Liste de statuts à compter
 * @param int|null $idService   Si fourni, limite au service affecté
 * @return int
 */
public function compterParStatuts(array $statuts, ?int $idService = null): int
{
    if (empty($statuts)) {
        return 0;
    }

    // Placeholders dynamiques sûrs : :s0, :s1... (le nombre vient de nous, pas de l'utilisateur)
    $placeholders = [];
    $params = [];
    foreach (array_values($statuts) as $i => $statut) {
        $placeholders[] = ":s{$i}";
        $params["s{$i}"] = $statut;
    }
    $listeIn = implode(', ', $placeholders);

    $sql = "SELECT COUNT(*) FROM soumissions WHERE statut IN ({$listeIn})";

    if ($idService !== null) {
        $sql .= " AND id_service_affecte = :id_service";
        $params['id_service'] = $idService;
    }

    $statement = $this->db->prepare($sql);
    $statement->execute($params);
    return (int) $statement->fetchColumn();
}
/**
 * Liste TOUS les dossiers d'un service (tous statuts), pour la supervision responsable.
 * Contrairement à listerParService() qui ne montre que la file active.
 *
 * @param int $idService
 * @return array
 */
public function listerToutParService(int $idService): array
{
    $sql = "
        SELECT s.id_soumission, s.reference, s.type, s.titre, s.statut,
               s.region, s.created_at, c.nom AS categorie_nom
        FROM soumissions s
        LEFT JOIN categories c ON s.id_categorie = c.id_categorie
        WHERE s.id_service_affecte = :id_service
        ORDER BY s.created_at DESC
    ";
    $statement = $this->db->prepare($sql);
    $statement->bindValue(':id_service', $idService, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Liste TOUTES les soumissions de la plateforme (tous services, tous statuts),
 * pour la supervision admin (lecture). Calquée sur listerToutParService()
 * mais SANS filtre service. Filtres optionnels par type et statut.
 *
 * @param array $filtres ['type' => string|null, 'statut' => string|null]
 * @return array
 */
public function listerTout(array $filtres = []): array
{
    $type   = $filtres['type']   ?? null;
    $statut = $filtres['statut'] ?? null;

    $sql = "
        SELECT s.id_soumission, s.reference, s.type, s.titre, s.statut,
               s.region, s.created_at,
               c.nom AS categorie_nom,
               serv.nom AS service_nom
        FROM soumissions s
        LEFT JOIN categories c   ON s.id_categorie = c.id_categorie
        LEFT JOIN services serv  ON s.id_service_affecte = serv.id_service
        WHERE (s.type = :type     OR :type_check IS NULL)
          AND (s.statut = :statut OR :statut_check IS NULL)
        ORDER BY s.created_at DESC
    ";
    $statement = $this->db->prepare($sql);
    $statement->bindValue(':type', $type, PDO::PARAM_STR);
    $statement->bindValue(':type_check', $type, PDO::PARAM_STR);
    $statement->bindValue(':statut', $statut, PDO::PARAM_STR);
    $statement->bindValue(':statut_check', $statut, PDO::PARAM_STR);
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Compte les soumissions regroupées par statut (agrégation GROUP BY).
 * @param bool $exclureRejete  true = exclut les rejetées (pages publiques)
 * @return array<string,int>  ex : ['soumis'=>3, 'affecte'=>5] (statuts présents seulement)
 */
public function compterParStatut(bool $exclureRejete = false): array
{
    $where = $exclureRejete ? "WHERE statut != 'rejete'" : "";
    $statement = $this->db->query("SELECT statut, COUNT(*) AS total FROM soumissions {$where} GROUP BY statut");
    $resultat = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $resultat[$ligne['statut']] = (int) $ligne['total'];
    }
    return $resultat;
}
/**
 * Compte les soumissions regroupées par type (doleance / projet).
 * @param bool $exclureRejete  true = exclut les rejetées (pages publiques)
 * @return array<string,int>
 */
public function compterParType(bool $exclureRejete = false): array
{
    $where = $exclureRejete ? "WHERE statut != 'rejete'" : "";
    $statement = $this->db->query("SELECT type, COUNT(*) AS total FROM soumissions {$where} GROUP BY type");
    $resultat = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $resultat[$ligne['type']] = (int) $ligne['total'];
    }
    return $resultat;
}
/**
 * Compte les soumissions regroupées par région (open data).
 * @param bool $exclureRejete  true = exclut les rejetées (pages publiques)
 * @return array<string,int>  trié par effectif décroissant
 */
public function compterParRegion(bool $exclureRejete = false): array
{
    $where = $exclureRejete ? "WHERE statut != 'rejete'" : "";
    $statement = $this->db->query("SELECT region, COUNT(*) AS total FROM soumissions {$where} GROUP BY region ORDER BY total DESC");
    $resultat = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $resultat[$ligne['region']] = (int) $ligne['total'];
    }
    return $resultat;
}
/**
 * Compte les soumissions regroupées par service affecté.
 * Les soumissions sans service (id_service_affecte NULL) sont regroupées
 * sous la clé « Non affecté » (via COALESCE).
 * @return array<string,int>  ex : ['Hydraulique'=>4, 'Non affecté'=>7]
 */
public function compterParService(): array
{
    $sql = "
        SELECT COALESCE(serv.nom, 'Non affecté') AS service_nom, COUNT(*) AS total
        FROM soumissions s
        LEFT JOIN services serv ON s.id_service_affecte = serv.id_service
        GROUP BY service_nom
        ORDER BY total DESC
    ";
    $statement = $this->db->query($sql);
    $resultat = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
        $resultat[$ligne['service_nom']] = (int) $ligne['total'];
    }
    return $resultat;
}
/**
 * Liste les soumissions GÉOLOCALISÉES pour la carte publique.
 * Tous types, coordonnées non nulles, exclut les rejetées (cachées du public).
 * @return array  id_soumission, reference, titre, type, statut, latitude, longitude
 */
public function listerGeolocalisees(): array
{
    $sql = "
        SELECT s.id_soumission, s.reference, s.titre, s.type, s.statut,
               s.latitude, s.longitude
        FROM soumissions s
        WHERE s.latitude IS NOT NULL
          AND s.longitude IS NOT NULL
          AND s.statut != 'rejete'
        ORDER BY s.created_at DESC
    ";
    return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Enregistre la catégorie suggérée par l'IA pour une soumission.
 * @param int|null $idCategorie  id suggéré (déjà validé par l'appelant) ou null pour effacer
 */
public function enregistrerCategorieSuggeree(int $idSoumission, ?int $idCategorie): bool
{
    $sql = "UPDATE soumissions SET id_categorie_suggeree_ia = :cat WHERE id_soumission = :id";
    $statement = $this->db->prepare($sql);
    return $statement->execute([
        'cat' => $idCategorie,
        'id'  => $idSoumission,
    ]);
}
}