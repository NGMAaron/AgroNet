-- ============================================================
--  AGRONET — SCHÉMA BASE DE DONNÉES
--  Fichier : config/schema.sql
--  Commande : mysql -u root -p < config/schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS agronet
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE agronet;

-- ── Table utilisateurs ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS utilisateurs (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid            CHAR(36) NOT NULL UNIQUE,
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    email           VARCHAR(191) NOT NULL UNIQUE,
    mot_de_passe    VARCHAR(255) NOT NULL,
    pays            VARCHAR(100) NOT NULL DEFAULT 'Gabon',
    ville           VARCHAR(100) NOT NULL,
    acteur          ENUM(
                      'agriculteur',
                      'transformateur',
                      'distributeur',
                      'cooperative',
                      'restaurant',
                      'particulier',
                      'autre'
                    ) NOT NULL DEFAULT 'particulier',
    avatar          VARCHAR(500)  NULL,
    est_verifie     TINYINT(1)   NOT NULL DEFAULT 0,
    est_actif       TINYINT(1)   NOT NULL DEFAULT 1,
    token_verif     VARCHAR(100) NULL,
    derniere_co     DATETIME     NULL,
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_email    (email),
    INDEX idx_acteur   (acteur),
    INDEX idx_ville    (ville),
    INDEX idx_actif    (est_actif)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Table sessions ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS sessions (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    token       VARCHAR(128) NOT NULL UNIQUE,
    ip          VARCHAR(45)  NULL,
    user_agent  VARCHAR(500) NULL,
    expire_le   DATETIME     NOT NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_token    (token),
    INDEX idx_user_id  (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Table logs ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS logs_auth (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NULL,
    action      ENUM('inscription','connexion','deconnexion','echec') NOT NULL,
    ip          VARCHAR(45)  NULL,
    user_agent  VARCHAR(500) NULL,
    details     TEXT         NULL,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_user_id (user_id),
    INDEX idx_action  (action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ── Données de test ──────────────────────────────────────────
-- Mot de passe pour tous : "password123" (bcrypt)
INSERT IGNORE INTO utilisateurs
    (uuid, nom, prenom, email, mot_de_passe, pays, ville, acteur, est_verifie)
VALUES
    (UUID(), 'Lendoye', 'Alice', 'alice@agronet.ga',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'Gabon', 'Libreville', 'agriculteur', 1),
    (UUID(), 'Koné', 'Dramane', 'kone@agronet.ga',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'Gabon', 'Port-Gentil', 'distributeur', 1),
    (UUID(), 'Bakayoko', 'Mariam', 'acheteur@agronet.ga',
     '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
     'Gabon', 'Franceville', 'particulier', 1);
