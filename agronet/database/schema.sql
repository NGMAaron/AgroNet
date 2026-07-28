CREATE DATABASE IF NOT EXISTS agronet CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agronet;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid CHAR(36) NOT NULL UNIQUE,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(30) NULL,
    pays VARCHAR(100) NOT NULL,
    type_acteur ENUM('acheteur','vendeur','les_deux','admin') NOT NULL DEFAULT 'acheteur',
    est_verifie TINYINT(1) NOT NULL DEFAULT 0,
    est_actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE wallets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    solde_disponible DECIMAL(12,2) NOT NULL DEFAULT 0,
    solde_en_attente DECIMAL(12,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE boutiques (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL UNIQUE,
    nom VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT NULL,
    region VARCHAR(100) NOT NULL,
    commission DECIMAL(5,2) NOT NULL DEFAULT 6.00,
    est_verifie TINYINT(1) NOT NULL DEFAULT 0,
    est_actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id INT UNSIGNED NULL,
    nom VARCHAR(120) NOT NULL,
    slug VARCHAR(140) NOT NULL UNIQUE,
    image_url VARCHAR(255) NULL,
    ordre SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    est_actif TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE produits (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    boutique_id INT UNSIGNED NOT NULL,
    categorie_id INT UNSIGNED NOT NULL,
    nom VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description_courte VARCHAR(500) NULL,
    description TEXT NULL,
    prix DECIMAL(12,2) NOT NULL,
    prix_ancien DECIMAL(12,2) NULL,
    unite VARCHAR(40) NOT NULL DEFAULT 'unité',
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    region_origine VARCHAR(100) NULL,
    note_moyenne DECIMAL(3,2) NOT NULL DEFAULT 0,
    est_en_vedette TINYINT(1) NOT NULL DEFAULT 0,
    est_actif TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_produits_catalogue (categorie_id, est_actif, created_at),
    INDEX idx_produits_boutique (boutique_id),
    FOREIGN KEY (boutique_id) REFERENCES boutiques(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
) ENGINE=InnoDB;

INSERT INTO categories (nom, slug, ordre) VALUES
('Céréales', 'cereales', 1), ('Légumes frais', 'legumes-frais', 2), ('Fruits', 'fruits', 3),
('Viande et volaille', 'viande-volaille', 4), ('Poissons', 'poissons', 5), ('Bio et naturel', 'bio-naturel', 6),
('Épices et condiments', 'epices-condiments', 7), ('Huiles', 'huiles', 8);
