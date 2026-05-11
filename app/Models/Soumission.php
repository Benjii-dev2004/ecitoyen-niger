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
}