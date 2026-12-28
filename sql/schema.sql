-- Anfa Location : structure de la base
-- Installation : mysql -u root < sql/schema.sql
CREATE DATABASE IF NOT EXISTS anfa_location CHARACTER SET utf8mb4;
USE anfa_location;

CREATE TABLE IF NOT EXISTS vehicules (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(80)  NOT NULL UNIQUE,
  categorie     ENUM('citadine','berline','suv')     NOT NULL,
  boite         ENUM('manuelle','automatique')       NOT NULL,
  carburant     ENUM('essence','diesel','hybride')   NOT NULL,
  places        TINYINT UNSIGNED NOT NULL DEFAULT 5,
  prix_jour     DECIMAL(8,2) NOT NULL,              -- en dirhams
  image         VARCHAR(255) NOT NULL,
  disponible    BOOLEAN NOT NULL DEFAULT TRUE,      -- FALSE : retiré du catalogue
  CHECK (prix_jour > 0)
);

CREATE TABLE IF NOT EXISTS clients (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom           VARCHAR(100) NOT NULL,              -- nom et prénom
  email         VARCHAR(190) NOT NULL UNIQUE,
  telephone     VARCHAR(30)  NOT NULL,
  mot_de_passe  VARCHAR(255) NOT NULL,              -- empreinte password_hash(), jamais en clair
  role          ENUM('client','admin') NOT NULL DEFAULT 'client',
  cree_le       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reservations (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  vehicule_id   INT UNSIGNED NOT NULL,
  client_id     INT UNSIGNED NULL,                  -- NULL : réservation sans compte
  nom           VARCHAR(100) NOT NULL,
  telephone     VARCHAR(30)  NOT NULL,
  lieu          ENUM('aeroport','gare','agence') NOT NULL,
  date_depart   DATE NOT NULL,
  date_retour   DATE NOT NULL,
  prix_jour     DECIMAL(8,2) NOT NULL,              -- prix au moment de la réservation
  total         DECIMAL(10,2) AS (prix_jour * DATEDIFF(date_retour, date_depart)) STORED,
  statut        ENUM('en_attente','confirmee','annulee','terminee') NOT NULL DEFAULT 'en_attente',
  cree_le       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (date_retour > date_depart),
  FOREIGN KEY (vehicule_id) REFERENCES vehicules(id),
  FOREIGN KEY (client_id)   REFERENCES clients(id),
  INDEX (vehicule_id, date_depart, date_retour)     -- pour chercher les dates déjà prises
);
