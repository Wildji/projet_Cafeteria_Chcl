SET NAMES utf8mb4;
DROP DATABASE IF EXISTS cafeteria;
CREATE DATABASE cafeteria CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafeteria;

CREATE TABLE categorie (id_categorie INT AUTO_INCREMENT PRIMARY KEY,
nom_categorie VARCHAR(50) NOT NULL UNIQUE)ENGINE=InnoDB;

CREATE TABLE utilisateur(id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
nom_complet VARCHAR(50) NOT NULL,
identifiant VARCHAR(50) NOT NULL UNIQUE,
mot_de_passe VARCHAR(255) NOT NULL,
role ENUM('gérant ','caissier','client') NOT NULL DEFAULT 'client',
actif BOOLEAN NOT NULL DEFAULT 1,
date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP)ENGINE=InnoDB;

CREATE TABLE produit(id_produit INT AUTO_INCREMENT PRIMARY KEY,
nom_produit VARCHAR(50) NOT NULL UNIQUE,
prix DECIMAL(10,2) NOT NULL CHECK (prix > 0 ),
quantite_stock INT UNSIGNED NOT NULL DEFAULT 0,
seuil_minimum INT UNSIGNED NOT NULL DEFAULT 5,
disponibilite BOOLEAN NOT NULL DEFAULT 1,
id_categorie INT NOT NULL,
FOREIGN KEY (id_categorie) REFERENCES categorie(id_categorie)
)ENGINE=InnoDB;

CREATE TABLE vente(id_vente INT AUTO_INCREMENT PRIMARY KEY,
numero_ticket INT NOT NULL UNIQUE,
date_heure DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
total DECIMAL(10,2) NOT NULL DEFAULT 0,
id_utilisateur INT NOT NULL,
FOREIGN KEY(id_utilisateur) REFERENCES utilisateur(id_utilisateur)
 )ENGINE=InnoDB;

 CREATE TABLE ligne_vente(id_ligne_vente INT AUTO_INCREMENT PRIMARY KEY,
 quantite INT UNSIGNED NOT NULL CHECK(quantite >= 1),
 prix_unitaire DECIMAL(10,2) NOT NULL,
 sous_total DECIMAL(10,2) NOT NULL,
 id_vente INT NOT NULL,
 id_produit INT NOT NULL,
 FOREIGN KEY (id_vente) REFERENCES vente(id_vente),
 FOREIGN key (id_produit) REFERENCES produit(id_produit)
 )ENGINE=InnoDB;

INSERT INTO utilisateur (id_utilisateur, nom_complet, identifiant, mot_de_passe, role) VALUES
(1, 'Gérant Test',   'gerant',   '$2y$10$4I2zw0cPJ4TKKRm80VoRAuytSoQ51w.R0JBQUZozXEnp3xcQiDypG',   'gerant'),
(2, 'Caissier Test', 'caissier', '$2y$10$tjlpoUPY6KndAs1XFvJRW.MvgG9icIykgAxxNOME5v2VgH/oCsc9u', 'caissier'),
(3, 'Client Test',   'client',   '$2y$10$hT8BFKGI59yVg3EfKKdxg.SEuEUPdBfgiKSb8AgGVDXK3HwVeN4q2',   'client');

INSERT INTO categorie (id_categorie, nom_categorie) VALUES
(1, 'Boissons'), (2, 'Plats'), (3, 'Sandwichs'), (4, 'Desserts');

INSERT INTO produit (id_produit, nom_produit, prix, quantite_stock, seuil_minimum, id_categorie) VALUES
(1,  'Eau 500 ml',             50.00, 40, 10, 1),
(2,  'Jus de grenadia',        75.00, 25,  5, 1),
(3,  'Jus de cerise',          75.00,  3,  5, 1),
(4,  'Boisson gazeuse',       100.00, 30,  5, 1),
(5,  'Café',                   50.00, 20,  5, 1),
(6,  'Riz aux pois et poulet', 350.00, 15, 5, 2),
(7,  'Spaghetti',             200.00, 12,  5, 2),
(8,  'Bouillon',              300.00,  0,  5, 2),
(9,  'Banane pesée et griot', 400.00, 10,  5, 2),
(10, 'Sandwich au poulet',    150.00, 18,  5, 3),
(11, 'Sandwich au jambon',    125.00,  2,  5, 3),
(12, 'Sandwich aux œufs',     100.00, 14,  5, 3),
(13, 'Gâteau',                 75.00, 16,  5, 4),
(14, 'Pâté au poulet',        100.00, 22,  5, 4),
(15, 'Crème glacée',          125.00,  9,  5, 4);

INSERT INTO vente (id_vente, numero_ticket, date_heure, id_utilisateur)
SELECT n, n,
       DATE_FORMAT(CURDATE(), '%Y-%m-01')
         + INTERVAL FLOOR((n - 1) * DAY(CURDATE()) / 20) DAY
         + INTERVAL (480 + n) MINUTE,
       2
FROM (SELECT 1 AS n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4
      UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8
      UNION ALL SELECT 9 UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
      UNION ALL SELECT 13 UNION ALL SELECT 14 UNION ALL SELECT 15 UNION ALL SELECT 16
      UNION ALL SELECT 17 UNION ALL SELECT 18 UNION ALL SELECT 19 UNION ALL SELECT 20
     ) AS numeros;

INSERT INTO ligne_vente (quantite, prix_unitaire, sous_total, id_vente, id_produit)
SELECT 1 + v.id_vente % 3, p.prix, (1 + v.id_vente % 3) * p.prix, v.id_vente, p.id_produit
FROM vente v JOIN produit p ON p.id_produit = 1 + v.id_vente % 15;

INSERT INTO ligne_vente (quantite, prix_unitaire, sous_total, id_vente, id_produit)
SELECT 1, p.prix, p.prix, v.id_vente, p.id_produit
FROM vente v JOIN produit p ON p.id_produit = 1 + (v.id_vente + 6) % 15;

UPDATE vente v SET total =
    (SELECT SUM(l.sous_total) FROM ligne_vente l WHERE l.id_vente = v.id_vente);
