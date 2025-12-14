-- Création de la base de données
CREATE DATABASE IF NOT EXISTS contacts_db;
USE contacts_db;

-- Création de la table des contacts
CREATE TABLE IF NOT EXISTS contacts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    address VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de données d'exemple
INSERT INTO contacts (first_name, last_name, phone_number, email, address) VALUES
('Jean', 'Dupont', '+33612345678', 'jean.dupont@email.com', '123 rue de Paris, 75000 Paris'),
('Marie', 'Martin', '+33687654321', 'marie.martin@email.com', '456 avenue Lyon, 69000 Lyon'),
('Pierre', 'Bernard', '+33698765432', 'pierre.bernard@email.com', '789 boulevard Marseille, 13000 Marseille');

-- Création d'un index sur l'email
CREATE INDEX idx_email ON contacts(email);
