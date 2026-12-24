CREATE DATABASE IF NOT EXISTS ecommerce_simple;
USE ecommerce_simple;

-- Table utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100),
    nom VARCHAR(100),
    email VARCHAR(255),
    mot_de_passe VARCHAR(255)
);

-- Table catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150)
);

-- Table produits (version simplifiée)
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(200),
    description TEXT,
    prix DECIMAL(10,2),
    categorie_id INT,
    FOREIGN KEY (categorie_id) REFERENCES categories(id)
);

INSERT INTO categories (nom) VALUES
('Micro-ordinateurs'),
('Écrans'),
('Accessoires'),
('Composants');

INSERT INTO produits (nom, description, prix, categorie_id) VALUES
('Raspberry Pi 4 - 4Go', 'Mini ordinateur Raspberry Pi 4 avec 4Go de RAM', 69.99, 1),
('Raspberry Pi 5 - 8Go', 'Nouvelle génération Raspberry Pi 5, 8Go de RAM', 89.99, 1),
('Boîtier Raspberry Pi 4', 'Boîtier de protection noir pour Raspberry Pi 4', 9.99, 3),
('Carte microSD 64Go', 'Carte microSD UHS-I 64Go idéale pour Raspberry Pi', 14.90, 3),
('Alimentation Raspberry Pi USB-C', 'Alimentation officielle USB-C 5.1V/3A', 12.99, 3),

('Écran 7 pouces HDMI', 'Écran tactile 7" compatible Raspberry Pi', 69.90, 2),
('Écran portable 15.6"', 'Écran portable Full HD 15.6" pour PC ou Pi', 129.00, 2),
('Écran 24" Full HD', 'Moniteur 24 pouces 1080p', 119.00, 2),
('Écran 27" 144Hz', 'Moniteur gaming 27 pouces 144Hz', 229.00, 2),

('Clavier mécanique RGB', 'Clavier mécanique rétroéclairé RGB', 59.90, 3),
('Souris gaming', 'Souris gaming 7200 DPI', 24.99, 3),
('Hub USB 3.0 – 4 ports', 'Hub USB 3.0 à 4 ports haute vitesse', 14.99, 3),
('Disque SSD 500Go', 'SSD SATA 500Go pour système et stockage', 49.90, 4),
('SSD NVMe 1To', 'SSD NVMe ultra-rapide 1To', 89.90, 4),
('Barrette RAM 8Go DDR4', 'Mémoire RAM 8Go DDR4 2666MHz', 29.90, 4),

('Ventilateur Raspberry Pi', 'Ventilateur silencieux pour refroidissement Raspberry Pi', 5.99, 3),
('Caméra officielle Raspberry Pi', 'Caméra HD 8MP pour Raspberry Pi', 29.99, 3),
('Câble HDMI 1m', 'Câble HDMI haute qualité 1 mètre', 6.50, 3),
('Batterie USB 10000mAh', 'Batterie externe 10000mAh pour alimentation mobile', 19.99, 3),
('Routeur WiFi AX3000', 'Routeur WiFi 6 AX3000 haute performance', 119.90, 1);

