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
            (nom, prenom, email, telephone, mot_de_passe, role, id_service, actif, doit_changer_mdp)
            VALUES
            (:nom, :prenom, :email, :telephone, :mot_de_passe, :role, :id_service, TRUE, :doit_changer_mdp)";

    $statement = $this->db->prepare($sql);
    $resultat = $statement->execute([
        'nom'              => $donnees['nom'],
        'prenom'           => $donnees['prenom'],
        'email'            => $donnees['email'],
        'telephone'        => $donnees['telephone'],
        'mot_de_passe'     => password_hash($donnees['mot_de_passe'], PASSWORD_DEFAULT),
        'role'             => $donnees['role'] ?? 'porteur_projet',
        'id_service'       => $donnees['id_service'] ?? null,
        // 1 si compte créé par l'admin (mot de passe temporaire) ; 0 pour l'auto-inscription porteur
        'doit_changer_mdp' => !empty($donnees['doit_changer_mdp']) ? 1 : 0,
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
/**
 * Liste tous les utilisateurs (pour l'admin), avec le nom de leur service.
 * Inclut les comptes désactivés (l'admin doit pouvoir les réactiver).
 * Pas de mot de passe exposé.
 *
 * @return array
 */
public function listerTous(): array
{
    $sql = "
        SELECT u.id_user, u.nom, u.prenom, u.email, u.telephone,
               u.role, u.actif, u.id_service, u.created_at,
               s.nom AS service_nom
        FROM users u
        LEFT JOIN services s ON u.id_service = s.id_service
        ORDER BY u.actif DESC, u.role DESC, u.nom ASC
    ";
    $statement = $this->db->query($sql);
    return $statement->fetchAll(PDO::FETCH_ASSOC);
}
/**
 * Active ou désactive un compte (soft delete).
 * @param int  $idUser
 * @param bool $actif   true = réactiver, false = désactiver
 * @return bool
 */
public function definirActif(int $idUser, bool $actif): bool
{
    $sql = "UPDATE users SET actif = :actif WHERE id_user = :id";
    $statement = $this->db->prepare($sql);
    return $statement->execute([
        'actif' => $actif ? 1 : 0,
        'id'    => $idUser,
    ]);
}

/**
 * Compte le nombre d'administrateurs ACTIFS (pour empêcher de désactiver le dernier).
 * @return int
 */
public function compterAdminsActifs(): int
{
    $sql = "SELECT COUNT(*) FROM users WHERE role = 'admin' AND actif = TRUE";
    $statement = $this->db->query($sql);
    return (int) $statement->fetchColumn();
}

/**
 * Compte tous les utilisateurs actifs (tous rôles confondus). Pour le dashboard admin.
 * @return int
 */
public function compterActifs(): int
{
    $sql = "SELECT COUNT(*) FROM users WHERE actif = TRUE";
    return (int) $this->db->query($sql)->fetchColumn();
}

/**
 * Change le mot de passe d'un utilisateur et lève l'obligation de changement.
 * Le mot de passe est hashé ici (jamais stocké en clair).
 * @return bool
 */
public function changerMotDePasse(int $idUser, string $nouveauMotDePasse): bool
{
    $sql = "UPDATE users
            SET mot_de_passe = :hash, doit_changer_mdp = 0
            WHERE id_user = :id";
    $statement = $this->db->prepare($sql);
    return $statement->execute([
        'hash' => password_hash($nouveauMotDePasse, PASSWORD_DEFAULT),
        'id'   => $idUser,
    ]);
}
}