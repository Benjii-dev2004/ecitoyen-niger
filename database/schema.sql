-- ===================================================================
-- e-Citoyen Niger — Schéma de la base de données
-- Auteur : Ousmane
-- Description : Plateforme nationale de doléances et projets citoyens
-- Convention : Clés primaires nommées id_<table>, FK identiques aux PK
-- ===================================================================

-- -------------------------------------------------------------------
-- Table : services
-- -------------------------------------------------------------------
CREATE TABLE services (
    id_service INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    contact_email VARCHAR(150),
    contact_telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : categories
-- -------------------------------------------------------------------
CREATE TABLE categories (
    id_categorie INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    description TEXT,
    type ENUM('doleance', 'projet', 'les_deux') NOT NULL DEFAULT 'doleance',
    id_service INT UNSIGNED NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_nom_type (nom, type),
    
    CONSTRAINT fk_categories_service
        FOREIGN KEY (id_service) 
        REFERENCES services(id_service)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : users (allégée, KYC séparé)
-- -------------------------------------------------------------------
CREATE TABLE users (
    id_user INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('porteur_projet', 'agent', 'responsable', 'admin') NOT NULL DEFAULT 'porteur_projet',
    id_service INT UNSIGNED NULL,
    email_verifie_at TIMESTAMP NULL,
    actif BOOLEAN NOT NULL DEFAULT TRUE,
    -- 1 = l'utilisateur doit changer son mot de passe à la prochaine connexion
    -- (comptes créés par l'admin ; les porteurs qui s'inscrivent eux-mêmes restent à 0)
    doit_changer_mdp TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_users_service
        FOREIGN KEY (id_service) 
        REFERENCES services(id_service)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : verifications_kyc (NOUVELLE - sortie de users)
-- -------------------------------------------------------------------
CREATE TABLE verifications_kyc (
    id_verification INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_user INT UNSIGNED NOT NULL UNIQUE,
    type_piece ENUM('cni', 'passeport', 'permis_conduire') NOT NULL,
    numero_piece VARCHAR(50) NOT NULL,
    piece_identite_recto VARCHAR(255) NOT NULL,
    piece_identite_verso VARCHAR(255) NULL,
    statut ENUM('en_attente', 'en_cours_verification', 'verifie', 'rejete') NOT NULL DEFAULT 'en_attente',
    id_user_verificateur INT UNSIGNED NULL,
    verifie_at TIMESTAMP NULL,
    motif_rejet TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_verifications_user
        FOREIGN KEY (id_user) 
        REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_verifications_verificateur
        FOREIGN KEY (id_user_verificateur) 
        REFERENCES users(id_user)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : soumissions (TABLE PIVOT - 22 colonnes, gardée telle quelle)
-- -------------------------------------------------------------------
CREATE TABLE soumissions (
    id_soumission INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    reference VARCHAR(20) NOT NULL UNIQUE,
    type ENUM('doleance', 'projet') NOT NULL,
    id_user INT UNSIGNED NULL,
    contact_nom VARCHAR(150) NULL,
    contact_telephone VARCHAR(20) NULL,
    contact_email VARCHAR(150) NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    id_categorie INT UNSIGNED NULL,
    region VARCHAR(100) NOT NULL,
    commune VARCHAR(100) NULL,
    quartier VARCHAR(150) NULL,
    latitude DECIMAL(10, 8) NULL,
    longitude DECIMAL(11, 8) NULL,
    statut ENUM(
        'soumis', 'en_instruction', 'affecte', 
        'valide', 'rejete', 'en_cours', 'termine'
    ) NOT NULL DEFAULT 'soumis',
    id_service_affecte INT UNSIGNED NULL,
    id_agent_instructeur INT UNSIGNED NULL,
    resume_ia TEXT NULL,
    id_categorie_suggeree_ia INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_statut (statut),
    INDEX idx_type (type),
    INDEX idx_region (region),
    INDEX idx_created_at (created_at),
    
    CONSTRAINT fk_soumissions_user
        FOREIGN KEY (id_user) 
        REFERENCES users(id_user)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_soumissions_categorie
        FOREIGN KEY (id_categorie) 
        REFERENCES categories(id_categorie)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_soumissions_service
        FOREIGN KEY (id_service_affecte) 
        REFERENCES services(id_service)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_soumissions_agent
        FOREIGN KEY (id_agent_instructeur) 
        REFERENCES users(id_user)
        ON DELETE SET NULL
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_soumissions_categorie_ia
        FOREIGN KEY (id_categorie_suggeree_ia) 
        REFERENCES categories(id_categorie)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : doleances
-- -------------------------------------------------------------------
CREATE TABLE doleances (
    id_doleance INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL UNIQUE,
    urgence ENUM('faible', 'moyenne', 'haute', 'critique') NOT NULL DEFAULT 'moyenne',
    
    CONSTRAINT fk_doleances_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : projets
-- -------------------------------------------------------------------
CREATE TABLE projets (
    id_projet INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL UNIQUE,
    organisation_porteuse VARCHAR(200) NULL,
    budget_estime DECIMAL(12, 2) NULL,
    duree_mois INT UNSIGNED NULL,
    beneficiaires_estimes INT UNSIGNED NULL,
    impact_attendu TEXT NULL,
    plan_mise_en_oeuvre TEXT NULL,
    
    CONSTRAINT fk_projets_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : pieces_jointes
-- -------------------------------------------------------------------
CREATE TABLE pieces_jointes (
    id_piece_jointe INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin VARCHAR(500) NOT NULL,
    type_mime VARCHAR(100) NOT NULL,
    taille_octets INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_soumission (id_soumission),
    
    CONSTRAINT fk_pieces_jointes_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : soutiens
-- -------------------------------------------------------------------
CREATE TABLE soutiens (
    id_soutien INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL,
    id_user INT UNSIGNED NOT NULL,
    date_soutien TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_soutien (id_soumission, id_user),
    
    INDEX idx_soumission (id_soumission),
    INDEX idx_user (id_user),
    
    CONSTRAINT fk_soutiens_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_soutiens_user
        FOREIGN KEY (id_user) 
        REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : commentaires
-- -------------------------------------------------------------------
CREATE TABLE commentaires (
    id_commentaire INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL,
    id_user INT UNSIGNED NOT NULL,
    contenu TEXT NOT NULL,
    visible_public BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_soumission (id_soumission),
    INDEX idx_user (id_user),
    
    CONSTRAINT fk_commentaires_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_commentaires_user
        FOREIGN KEY (id_user) 
        REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : historique_statuts (audit trail)
-- -------------------------------------------------------------------
CREATE TABLE historique_statuts (
    id_historique INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_soumission INT UNSIGNED NOT NULL,
    ancien_statut VARCHAR(50) NULL,
    nouveau_statut VARCHAR(50) NOT NULL,
    id_user_modificateur INT UNSIGNED NULL,
    commentaire TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_soumission (id_soumission),
    INDEX idx_created_at (created_at),
    
    CONSTRAINT fk_historique_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_historique_user
        FOREIGN KEY (id_user_modificateur) 
        REFERENCES users(id_user)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- -------------------------------------------------------------------
-- Table : notifications
-- -------------------------------------------------------------------
CREATE TABLE notifications (
    id_notification INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    id_user INT UNSIGNED NOT NULL,
    id_soumission INT UNSIGNED NULL,
    titre VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    lu BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_lu (id_user, lu),
    INDEX idx_created_at (created_at),
    
    CONSTRAINT fk_notifications_user
        FOREIGN KEY (id_user) 
        REFERENCES users(id_user)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_notifications_soumission
        FOREIGN KEY (id_soumission) 
        REFERENCES soumissions(id_soumission)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;