-- Fichier: database.sql
CREATE DATABASE IF NOT EXISTS gestion_parc_it;
USE gestion_parc_it;

-- Table des utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'it', 'employe') DEFAULT 'employe',
    service VARCHAR(100),
    telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table du matériel
CREATE TABLE materiel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asset_id VARCHAR(50) UNIQUE NOT NULL,
    type ENUM('pc_fixe', 'portable', 'ecran', 'clavier', 'souris', 'serveur', 'autre') DEFAULT 'pc_fixe',
    marque VARCHAR(50),
    modele VARCHAR(100),
    numero_serie VARCHAR(100),
    date_achat DATE,
    fin_garantie DATE,
    statut ENUM('disponible', 'attribue', 'en_panne', 'maintenance', 'reforme') DEFAULT 'disponible',
    utilisateur_id INT NULL,
    localisation VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE SET NULL
);

-- Table des demandes de matériel
CREATE TABLE demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employe_id INT NOT NULL,
    materiel_type VARCHAR(50),
    justification TEXT,
    statut ENUM('en_attente', 'validee', 'annulee') DEFAULT 'en_attente',
    date_demande TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_traitement TIMESTAMP NULL,
    traite_par INT NULL,
    FOREIGN KEY (employe_id) REFERENCES utilisateurs(id),
    FOREIGN KEY (traite_par) REFERENCES utilisateurs(id)
);

-- Table des pannes
CREATE TABLE pannes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materiel_id INT NOT NULL,
    employe_id INT NOT NULL,
    description TEXT NOT NULL,
    urgence ENUM('basse', 'moyenne', 'haute', 'critique') DEFAULT 'moyenne',
    statut ENUM('en_attente', 'en_cours', 'resolue') DEFAULT 'en_attente',
    date_declaration TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_resolution TIMESTAMP NULL,
    notes_technicien TEXT,
    FOREIGN KEY (materiel_id) REFERENCES materiel(id),
    FOREIGN KEY (employe_id) REFERENCES utilisateurs(id)
);

-- Ajouter cette table à votre base de données
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action VARCHAR(255),
    equipement_id INT,
    utilisateur VARCHAR(100),
    date_action TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion d'un admin par défaut (password: admin123)
INSERT INTO utilisateurs (nom, email, password, role) VALUES 
('Administrateur', 'admin@entreprise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insertion d'un IT par défaut (password: it123)
INSERT INTO utilisateurs (nom, email, password, role) VALUES 
('Technicien IT', 'it@entreprise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'it');

-- Insertion d'un employé par défaut (password: employe123)
INSERT INTO utilisateurs (nom, email, password, role, service) VALUES 
('Jean Dupont', 'employe@entreprise.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'employe', 'Commercial');

-- Insertion de matériel de démonstration
INSERT INTO materiel (asset_id, type, marque, modele, numero_serie, statut, localisation) VALUES
('PC-COM-001', 'pc_fixe', 'Dell', 'Optiplex 7090', 'SN789012', 'disponible', 'Bureau 101'),
('PORT-001', 'portable', 'Lenovo', 'ThinkPad X1', 'SN345678', 'attribue', 'Service Commercial'),
('ECR-001', 'ecran', 'Dell', 'P2722H', 'SN901234', 'disponible', 'Stock');