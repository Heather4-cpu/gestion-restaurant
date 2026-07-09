-- ============================================================
-- Base de données : Gestion des stocks et dépenses - Restaurant
-- ============================================================

CREATE DATABASE IF NOT EXISTS restaurant_gestion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE restaurant_gestion;

-- ---------------------------------
-- Table des produits en stock
-- ---------------------------------
CREATE TABLE IF NOT EXISTS produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    categorie VARCHAR(80) NOT NULL DEFAULT 'Divers',
    unite VARCHAR(20) NOT NULL DEFAULT 'unité',
    quantite DECIMAL(10,2) NOT NULL DEFAULT 0,
    seuil_alerte DECIMAL(10,2) NOT NULL DEFAULT 0,
    prix_unitaire DECIMAL(10,2) NOT NULL DEFAULT 0,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_maj DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------
-- Table des mouvements de stock (entrées / sorties)
-- ---------------------------------
CREATE TABLE IF NOT EXISTS mouvements_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    type ENUM('entree','sortie') NOT NULL,
    quantite DECIMAL(10,2) NOT NULL,
    motif VARCHAR(255) DEFAULT NULL,
    date_mouvement DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produit_id) REFERENCES produits(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------
-- Table des dépenses quotidiennes
-- ---------------------------------
CREATE TABLE IF NOT EXISTS depenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(200) NOT NULL,
    categorie VARCHAR(80) NOT NULL DEFAULT 'Divers',
    montant DECIMAL(12,2) NOT NULL DEFAULT 0,
    mode_paiement ENUM('Espèces','Mobile Money','Carte','Virement','Autre') NOT NULL DEFAULT 'Espèces',
    date_depense DATE NOT NULL,
    note VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------
-- Données de démonstration (optionnel)
-- ---------------------------------
INSERT INTO produits (nom, categorie, unite, quantite, seuil_alerte, prix_unitaire) VALUES
('Riz blanc', 'Céréales', 'kg', 25, 10, 2200),
('Huile de cuisson', 'Condiments', 'litre', 8, 5, 6500),
('Poulet', 'Viandes', 'kg', 12, 6, 9500),
('Tomates', 'Légumes', 'kg', 4, 8, 1800),
('Oignons', 'Légumes', 'kg', 15, 5, 1500);

INSERT INTO depenses (libelle, categorie, montant, mode_paiement, date_depense, note) VALUES
('Achat légumes marché', 'Approvisionnement', 45000, 'Espèces', CURDATE(), 'Fournisseur habituel'),
('Facture électricité', 'Charges', 120000, 'Virement', CURDATE(), NULL),
('Réparation four', 'Maintenance', 35000, 'Espèces', CURDATE(), 'Technicien externe');
