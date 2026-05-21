CREATE DATABASE IF NOT EXISTS gestion_immo;
USE gestion_immo;

CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    telephone VARCHAR(20),
    password VARCHAR(255),
    adresse VARCHAR(255),
    role VARCHAR(20) DEFAULT 'client'
);

CREATE TABLE proprietes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255),
    description TEXT,
    ville VARCHAR(100),
    adresse VARCHAR(255),
    prix_location DECIMAL(10,2),
    prix_achat DECIMAL(10,2),
    photo VARCHAR(255)
);

CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    propriete_id INT,
    date_transaction DATE,
    montant DECIMAL(10,2),
    FOREIGN KEY (client_id) REFERENCES clients(id),
    FOREIGN KEY (propriete_id) REFERENCES proprietes(id)
);

CREATE TABLE demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT,
    id_propriete INT,
    type VARCHAR(50),
    prix DECIMAL(10,2),
    message TEXT,
    duree_location INT,
    statut VARCHAR(50) DEFAULT 'en attente',
    date_demande DATE,
    FOREIGN KEY (id_client) REFERENCES clients(id),
    FOREIGN KEY (id_propriete) REFERENCES proprietes(id)
);
