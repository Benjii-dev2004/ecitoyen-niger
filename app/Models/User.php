<?php

namespace App\Models;

use PDO;

class User extends BaseModel
{
    protected string $table = 'users';

    /**
     * Cherche un utilisateur par email.
     */
    public function trouverParEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = :email AND actif = TRUE LIMIT 1";
        $statement = $this->db->prepare($sql);
        $statement->execute(['email' => $email]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);
        return $resultat ?: null;
    }

    /**
     * Cherche un utilisateur par téléphone.
     */
    public function trouverParTelephone(string $telephone): ?array
    {
        $sql = "SELECT * FROM users WHERE telephone = :telephone AND actif = TRUE LIMIT 1";
        $statement = $this->db->prepare($sql);
        $statement->execute(['telephone' => $telephone]);
        $resultat = $statement->fetch(PDO::FETCH_ASSOC);
        return $resultat ?: null;
    }

    /**
     * Vérifie le mot de passe d'un utilisateur lors de la connexion.
     */
    public function authentifier(string $email, string $motDePasse): ?array
    {
        $user = $this->trouverParEmail($email);
        
        if (!$user) {
            return null;
        }
        
        if (!password_verify($motDePasse, $user['mot_de_passe'])) {
            return null;
        }
        
        unset($user['mot_de_passe']);
        return $user;
    }

    /**
     * Crée un nouvel utilisateur.
     * Le mot de passe est hashé automatiquement.
     * @return int|false L'id du user créé ou false en cas d'échec
     */
    public function creer(array $donnees): int|false
    {
        $sql = "INSERT INTO users 
                (nom, prenom, email, telephone, mot_de_passe, role, actif) 
                VALUES 
                (:nom, :prenom, :email, :telephone, :mot_de_passe, :role, TRUE)";
        
        $statement = $this->db->prepare($sql);
        $resultat = $statement->execute([
            'nom' => $donnees['nom'],
            'prenom' => $donnees['prenom'],
            'email' => $donnees['email'],
            'telephone' => $donnees['telephone'],
            'mot_de_passe' => password_hash($donnees['mot_de_passe'], PASSWORD_DEFAULT),
            'role' => $donnees['role'] ?? 'porteur_projet',
        ]);

        if ($resultat) {
            return (int) $this->db->lastInsertId();
        }
        return false;
    }
    /**
 * Liste les utilisateurs rattachés à un service donné.
 * Utilisé par le responsable pour superviser son équipe.
 * Exclut les comptes désactivés (actif = FALSE) et le mot de passe.
 *
 * @param int $idService
 * @return array
 */
public function listerParService(int $idService): array
{
    $sql = "
        SELECT id_user, nom, prenom, email, telephone, role, actif, created_at
        FROM users
        WHERE id_service = :id_service
          AND actif = TRUE
        ORDER BY role DESC, nom ASC
    ";
    $statement = $this->db->prepare($sql);
    $statement->bindValue(':id_service', $idService, PDO::PARAM_INT);
    $statement->execute();
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
}