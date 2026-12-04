-- ============================================================
-- minishop.sql - Structure + données de test du projet MiniShop
-- Import : phpMyAdmin > Importer, ou  mysql -u root < minishop.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS minishop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE minishop;

-- Suppression des anciennes tables (ordre inverse des dépendances)
DROP TABLE IF EXISTS lignes_commande;
DROP TABLE IF EXISTS commandes;
DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS utilisateurs;

-- ------------------------------------------------------------
-- Table des utilisateurs (le mot de passe est HACHÉ avec bcrypt)
-- ------------------------------------------------------------
CREATE TABLE utilisateurs (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom           VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    mot_de_passe  VARCHAR(255) NOT NULL,
    role          ENUM('client', 'admin') NOT NULL DEFAULT 'client',
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uk_utilisateurs_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table des produits
-- ------------------------------------------------------------
CREATE TABLE produits (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom           VARCHAR(150) NOT NULL,
    slug          VARCHAR(180) NOT NULL,
    description   TEXT NOT NULL,
    prix          DECIMAL(10,2) NOT NULL,
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table des commandes
-- ------------------------------------------------------------
CREATE TABLE commandes (
    id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_utilisateur INT UNSIGNED NOT NULL,
    total          DECIMAL(10,2) NOT NULL,
    statut         VARCHAR(30) NOT NULL DEFAULT 'En attente',
    date_commande  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_commandes_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs (id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table des lignes de commande
-- (nom et prix conservés tels qu'au moment de l'achat ;
--  si le produit est supprimé, id_produit devient NULL)
-- ------------------------------------------------------------
CREATE TABLE lignes_commande (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_commande   INT UNSIGNED NOT NULL,
    id_produit    INT UNSIGNED NULL,
    nom_produit   VARCHAR(150) NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    quantite      INT UNSIGNED NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_lignes_commande
        FOREIGN KEY (id_commande) REFERENCES commandes (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_lignes_produit
        FOREIGN KEY (id_produit) REFERENCES produits (id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DONNÉES DE TEST
-- ============================================================

-- 2 utilisateurs (mots de passe hachés)
--   admin@minishop.ma  /  Admin123!
--   client@minishop.ma /  Client123!
INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('Administrateur', 'admin@minishop.ma',  '$2b$10$HflPsMLCcjghpePPJxRyTuACn9x.TjbzKORgqVuBaUI.nJI2IAHsO', 'admin'),
('Client Test',    'client@minishop.ma', '$2b$10$Tkqm8.gFdTXltFb6h8NNDOrYEg53qiKTPwA5Jzfvg04l8OijcoLJ2', 'client');

-- 10 produits
INSERT INTO produits (nom, slug, description, prix) VALUES
('Clé USB 64 Go', 'cle-usb-64-go',
 'Clé USB 3.0 de 64 Go avec une vitesse de lecture élevée, boîtier métallique résistant et capuchon de protection. Idéale pour transporter vos documents, photos et vidéos partout avec vous.', 89.00),
('Souris sans fil', 'souris-sans-fil',
 'Souris optique sans fil 2,4 GHz, ergonomique et silencieuse, avec récepteur USB nano et autonomie de 12 mois avec une seule pile.', 149.50),
('Clavier mécanique', 'clavier-mecanique',
 'Clavier mécanique rétroéclairé avec switches bleus, disposition AZERTY, repose-poignet amovible et touches anti-ghosting pour le travail comme pour le jeu.', 650.00),
('Écran 24 pouces Full HD', 'ecran-24-pouces-full-hd',
 'Écran IPS 24 pouces Full HD 75 Hz avec bords fins, entrées HDMI et VGA, et technologie réduisant la fatigue visuelle lors des longues sessions de travail.', 1250.00),
('Casque audio Bluetooth', 'casque-audio-bluetooth',
 'Casque Bluetooth 5.0 avec réduction de bruit, micro intégré et 30 heures d''autonomie. Coussinets doux pour un confort optimal toute la journée.', 799.90),
('Disque dur externe 1 To', 'disque-dur-externe-1-to',
 'Disque dur externe portable de 1 To en USB 3.0, compact et léger, compatible Windows, macOS et Linux. Parfait pour vos sauvegardes.', 720.00),
('Webcam HD 1080p', 'webcam-hd-1080p',
 'Webcam Full HD avec microphone intégré et mise au point automatique, idéale pour les cours en ligne et les visioconférences.', 299.00),
('Sac à dos pour ordinateur', 'sac-a-dos-pour-ordinateur',
 'Sac à dos étanche pour ordinateur portable 15,6 pouces, avec compartiments multiples, port de charge USB et bretelles rembourrées.', 349.00),
('Tapis de souris XXL', 'tapis-de-souris-xxl',
 'Grand tapis de souris 80 x 30 cm avec surface lisse et base antidérapante en caoutchouc.', 99.00),
('Batterie externe 20000 mAh', 'batterie-externe-20000-mah',
 'Batterie externe 20000 mAh avec deux ports USB et charge rapide, pour recharger smartphone et tablette plusieurs fois en déplacement.', 280.00);
