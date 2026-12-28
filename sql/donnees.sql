-- Les neuf véhicules de la page d'accueil (sans doublon si on relance)
-- Installation : mysql -u root < sql/donnees.sql
SET NAMES utf8mb4;
USE anfa_location;
INSERT IGNORE INTO vehicules (nom, categorie, boite, carburant, prix_jour, image) VALUES
('Dacia Sandero', 'citadine', 'manuelle', 'essence', 250, 'img/cars/sandero.webp'),
('Renault Clio 5', 'citadine', 'manuelle', 'essence', 300, 'img/cars/clio.webp'),
('Peugeot 208', 'citadine', 'automatique', 'essence', 350, 'img/cars/p208.webp'),
('Dacia Logan', 'berline', 'manuelle', 'diesel', 280, 'img/cars/logan.webp'),
('Peugeot 301', 'berline', 'manuelle', 'diesel', 320, 'img/cars/p301.webp'),
('Hyundai Accent', 'berline', 'automatique', 'essence', 400, 'img/cars/accent.webp'),
('Dacia Duster', 'suv', 'manuelle', 'diesel', 450, 'img/cars/duster.webp'),
('Hyundai Tucson', 'suv', 'automatique', 'diesel', 700, 'img/cars/tucson.webp'),
('Kia Sportage', 'suv', 'automatique', 'hybride', 750, 'img/cars/sportage.webp');
