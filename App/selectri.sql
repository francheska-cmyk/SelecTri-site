CREATE DATABASE IF NOT EXISTS selectri CHARSET utf8mb4;
CREATE USER 'selectri_user'@'localhost' IDENTIFIED BY 'mon_mot_de_passe'; 
GRANT ALL PRIVILEGES ON selectri.* TO 'selectri_user'@'localhost'; 
FLUSH PRIVILEGES; 

use selectri; 
CREATE TABLE IF NOT EXISTS `role` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL UNIQUE
) ENGINE = InnoDB;

CREATE TABLE  IF NOT EXISTS `account` (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    reset_token VARCHAR(255),
    reset_token_expires_at DATETIME,
    id_role INT NOT NULL,
    CONSTRAINT fk_account_role FOREIGN KEY (id_role) REFERENCES `role`(id)
) ENGINE = InnoDB;

-- TABLES LIEES AUX DECHETS ----
CREATE TABLE  IF NOT EXISTS waste_site (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    latitude DECIMAL(11, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    opening_hours VARCHAR(255) NULL,
    site_type VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS waste_category (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL UNIQUE,
    co2_value_kg DECIMAL(6, 2),   -- indicatif, peut manquer selon la source API
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS waste_type (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL UNIQUE,
    id_waste_category INT,  
    CONSTRAINT fk_waste_type_category FOREIGN KEY (id_waste_category) REFERENCES waste_category (id) ON DELETE CASCADE
) ENGINE = InnoDB;


-- les consignes de tri liés aux déchets --
CREATE TABLE IF NOT EXISTS instruction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME, 
    id_waste_category INT NOT NULL,  
    CONSTRAINT fk_instruction_category FOREIGN KEY (id_waste_category) REFERENCES waste_category (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS tips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tips_content TEXT NOT NULL
) ENGINE = InnoDB;

CREATE TABLE  IF NOT EXISTS badge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL UNIQUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    limit_value INT NOT NULL,
    image VARCHAR(255),
    `description` TEXT,
    badge_type VARCHAR(50) NOT NULL
) ENGINE = InnoDB;

CREATE TABLE  IF NOT EXISTS challenge (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    expired_at DATETIME NULL,
    estimated_co2_kg DECIMAL(8, 2) NOT NULL,   -- indicatif
    frequency VARCHAR(50),
    `description` TEXT NOT NULL
) ENGINE = InnoDB;

-- repairer (Navigation et recherche - carte des reparateurs labellises)
-- Table isolee dans MCD/MLD(pas encore de relation modelisee)

CREATE TABLE  IF NOT EXISTS repairer (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    latitude DECIMAL(11, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    address VARCHAR(255) NOT NULL,
    service VARCHAR(255) NOT NULL
) ENGINE = InnoDB;

-- Tables de jonction 

CREATE TABLE IF NOT EXISTS waste_site_category (
    id_waste_category INT NOT NULL,
    id_waste_site INT NOT NULL,
    PRIMARY KEY (id_waste_category, id_waste_site),
    CONSTRAINT fk_accept_category FOREIGN KEY (id_waste_category) REFERENCES waste_category (id) ON DELETE CASCADE,
    CONSTRAINT fk_accept_waste_site FOREIGN KEY (id_waste_site) REFERENCES waste_site (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS waste_category_tip (
    id_waste_category INT NOT NULL,
    id_tips INT NOT NULL,
    PRIMARY KEY (id_waste_category, id_tips),
    CONSTRAINT fk_apply_category FOREIGN KEY (id_waste_category) REFERENCES waste_category (id) ON DELETE CASCADE,
    CONSTRAINT fk_apply_tips FOREIGN KEY (id_tips) REFERENCES tips (id) ON DELETE CASCADE
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS account_badge (
    id_account INT NOT NULL,
    id_badge INT NOT NULL,
    earned_at DATETIME NOT NULL,
    PRIMARY KEY (id_account, id_badge),
    CONSTRAINT fk_earn_account FOREIGN KEY (id_account) REFERENCES `account` (id) ON DELETE CASCADE,
    CONSTRAINT fk_earn_badge FOREIGN KEY (id_badge) REFERENCES badge (id)
) ENGINE = InnoDB;


CREATE TABLE  IF NOT EXISTS challenge_participation (
    id_account INT NOT NULL,
    id_challenge INT NOT NULL,
    completed_at DATETIME,
    PRIMARY KEY (id_account, id_challenge),
    CONSTRAINT fk_participate_account FOREIGN KEY (id_account) REFERENCES  `account` (id) ON DELETE CASCADE,
    CONSTRAINT fk_participate_challenge FOREIGN KEY (id_challenge) REFERENCES challenge (id)
) ENGINE = InnoDB;


CREATE TABLE IF NOT EXISTS challenge_waste_category (
    id_waste_category INT NOT NULL,
    id_challenge INT NOT NULL,
    PRIMARY KEY (id_waste_category, id_challenge),
    CONSTRAINT fk_target_category FOREIGN KEY (id_waste_category) REFERENCES waste_category (id) ON DELETE CASCADE,
    CONSTRAINT fk_target_challenge FOREIGN KEY (id_challenge) REFERENCES challenge (id) ON DELETE CASCADE
) ENGINE = InnoDB;


-- LES INSERT
USE selectri;
INSERT INTO waste_category (`name`, co2_value_kg) VALUES
('Verre', 0.52),
('Métal', NULL),
('Plastique', NULL),
('Carton', NULL),
('Papier', NULL),
('Biodéchets', NULL);

INSERT INTO waste_type (`name`, id_waste_category) VALUES 
('Bouteille de bière', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Pot de confiture', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Bouteille de vin', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Canette de soda', (SELECT id FROM waste_category WHERE name = 'Métal')),
('Boîte de conserve', (SELECT id FROM waste_category WHERE name = 'Métal')),
('Bouteille d''eau en plastique', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Flacon de shampoing', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Boîte de céréales', (SELECT id FROM waste_category WHERE name = 'Carton')),
('Carton d''emballage', (SELECT id FROM waste_category WHERE name = 'Carton')),
('Journal', (SELECT id FROM waste_category WHERE name = 'Papier')),
('Enveloppe', (SELECT id FROM waste_category WHERE name = 'Papier')),
('Épluchures de légumes', (SELECT id FROM waste_category WHERE name = 'Biodéchets')),
('Marc de café', (SELECT id FROM waste_category WHERE name = 'Biodéchets'));

INSERT INTO instruction (content, id_waste_category) VALUES 
('Déposez dans le conteneur à verre de votre quartier. Retirez le bouchon et la capsule métallique avant.', (SELECT id FROM waste_category WHERE id = 1)),
('Mettez dans le bac de tri jaune. Écrasez-la pour gagner de la place.', (SELECT id FROM waste_category WHERE id = 2)),
('Videz l''emballage et déposez-le dans le bac de tri jaune.', (SELECT id FROM waste_category WHERE id = 3)),
('Aplatissez-le et déposez-le dans le bac de tri jaune, ou en déchèterie s''il est trop grand.', (SELECT id FROM waste_category WHERE id = 4)),
('Déposez-le dans le bac de tri jaune, sans sac.', (SELECT id FROM waste_category WHERE id = 5)),
('Déposez-les dans le bac à biodéchets ou compostez-les.', (SELECT id FROM waste_category WHERE id = 6));

-- 2 nouvelles catégories
INSERT INTO waste_category (`name`, co2_value_kg) VALUES
('Textile', NULL),
('Piles', NULL);

-- 20 nouveaux déchets
INSERT INTO waste_type (`name`, id_waste_category) VALUES
('Bocal de conserve', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Pot de yaourt en verre', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Flacon de parfum', (SELECT id FROM waste_category WHERE name = 'Verre')),
('Canette de bière', (SELECT id FROM waste_category WHERE name = 'Métal')),
('Barquette en aluminium', (SELECT id FROM waste_category WHERE name = 'Métal')),
('Pot de yaourt en plastique', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Barquette en plastique', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Film plastique d''emballage', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Bidon de lessive', (SELECT id FROM waste_category WHERE name = 'Plastique')),
('Brique de lait', (SELECT id FROM waste_category WHERE name = 'Carton')),
('Rouleau de papier toilette', (SELECT id FROM waste_category WHERE name = 'Carton')),
('Magazine', (SELECT id FROM waste_category WHERE name = 'Papier')),
('Prospectus', (SELECT id FROM waste_category WHERE name = 'Papier')),
('Cahier', (SELECT id FROM waste_category WHERE name = 'Papier')),
('Restes de repas', (SELECT id FROM waste_category WHERE name = 'Biodéchets')),
('Coquilles d''œufs', (SELECT id FROM waste_category WHERE name = 'Biodéchets')),
('T-shirt', (SELECT id FROM waste_category WHERE name = 'Textile')),
('Chaussures', (SELECT id FROM waste_category WHERE name = 'Textile')),
('Pile bâton', (SELECT id FROM waste_category WHERE name = 'Piles')),
('Pile bouton', (SELECT id FROM waste_category WHERE name = 'Piles'));

-- Les consignes des 2 nouvelles catégories
INSERT INTO instruction (content, id_waste_category) VALUES
('Ne pas mettre dans le bac de tri. Déposez les textiles propres et secs, dans un sac fermé, dans un point de collecte des textiles.', (SELECT id FROM waste_category WHERE name = 'Textile')),
('Ne pas mettre dans le bac de tri ni avec les ordures ménagères. Rapportez-les dans un magasin qui vend des piles ou en déchèterie.', (SELECT id FROM waste_category WHERE name = 'Piles'));







-- Vérification des insert into sur les 33 déchets avec les bonnes infos 
SELECT wt.name AS dechet, wc.name AS categorie, i.content AS consigne
FROM waste_type wt
JOIN waste_category wc ON wc.id = wt.id_waste_category
LEFT JOIN instruction i ON i.id_waste_category = wc.id;








