-- Création du compte administrateur de SelecTri 
use selectri;

-- (IGNORE : pas d'erreur si le rôle existe déjà)
INSERT IGNORE INTO `role` (`name`) VALUES ('admin'), ('user');

-- 2. Le compte admin
-- Le mot de passe n'est jamais écrit en clair. On colle son hash, obtenu dans un terminal avec :
--    php -r "echo password_hash('VotreMotDePasse', PASSWORD_DEFAULT);"
INSERT INTO `account` (email, `password`, firstname, lastname, id_role)
VALUES ('admin@selectri.fr', 'COLLER_LE_HASH_ICI', 'Admin', 'SelecTri', (SELECT id FROM `role` WHERE `name` = 'admin'));

UPDATE selectri.account SET password = '$2y$10$c9deoNxZQJohT4BnRIfgleXn3ULBm7TAUrcDpvsed4R1uEMOFLnH6' WHERE email = 'admin@selectri.fr';