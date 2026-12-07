-- Données de démonstration pour l'environnement Docker (lancé automatiquement au premier démarrage)
SET NAMES utf8mb4;
USE selectri;

-- Rôles et compte administrateur de test (mot de passe : Selectri2026)
INSERT INTO `role` (`name`) VALUES ('admin'), ('user');
INSERT INTO `account` (email, `password`, firstname, lastname, id_role)
VALUES ('admin@selectri.fr', '$2y$10$kliWQtAox20pIC0vkb7GWu75T.b7d0FVOqVsaN2XXpg5yFEXIF5Zm', 'Admin', 'SelecTri', (SELECT id FROM `role` WHERE `name` = 'admin'));

-- Catégories de déchets
INSERT INTO waste_category (`name`) VALUES ('Biodéchets'), ('Carton'), ('Métal'), ('Papier'), ('Plastique'), ('Verre');

-- Quelques déchets
INSERT INTO waste_type (`name`, id_waste_category) VALUES
('épluchures de légumes', (SELECT id FROM waste_category WHERE `name` = 'Biodéchets')),
('carton de livraison', (SELECT id FROM waste_category WHERE `name` = 'Carton')),
('canette', (SELECT id FROM waste_category WHERE `name` = 'Métal')),
('journal', (SELECT id FROM waste_category WHERE `name` = 'Papier')),
('bouteille en plastique', (SELECT id FROM waste_category WHERE `name` = 'Plastique')),
('bouteille en verre', (SELECT id FROM waste_category WHERE `name` = 'Verre'));

-- Consignes de tri (une par catégorie)
INSERT INTO instruction (content, id_waste_category) VALUES
('Déposez-les dans le bac à biodéchets ou compostez-les.', (SELECT id FROM waste_category WHERE `name` = 'Biodéchets')),
('Aplatissez-le et déposez-le dans le bac de tri jaune, ou en déchèterie s''il est trop grand.', (SELECT id FROM waste_category WHERE `name` = 'Carton')),
('Mettez dans le bac de tri jaune. Écrasez-la pour gagner de la place.', (SELECT id FROM waste_category WHERE `name` = 'Métal')),
('Déposez-le dans le bac de tri jaune, sans sac.', (SELECT id FROM waste_category WHERE `name` = 'Papier')),
('Videz l''emballage et déposez-le dans le bac de tri jaune.', (SELECT id FROM waste_category WHERE `name` = 'Plastique')),
('Déposez dans le conteneur à verre de votre quartier. Retirez le bouchon et la capsule métallique avant.', (SELECT id FROM waste_category WHERE `name` = 'Verre'));
