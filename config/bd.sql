-- Créer la base si elle n'existe pas
CREATE DATABASE IF NOT EXISTS csguinee;
USE csguinee;

-- Table des partenaires
CREATE TABLE IF NOT EXISTS partenaires (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_ecole VARCHAR(255) NOT NULL,
  commune VARCHAR(100) NOT NULL,
  quartier VARCHAR(100) NOT NULL,
  effectif INT NOT NULL,
  telephone VARCHAR(20) NOT NULL UNIQUE,
  fondateur VARCHAR(150) NOT NULL,
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  email_ecole VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  site_web VARCHAR(255) DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL,
  role ENUM('partenaire') DEFAULT 'partenaire'
);

-- Table des élèves
CREATE TABLE IF NOT EXISTS eleves (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  date_naissance DATE NOT NULL,
  sexe ENUM('M', 'F') NOT NULL,
  telephone VARCHAR(20) UNIQUE,
  email VARCHAR(150) UNIQUE,
  adresse VARCHAR(255),
  date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  id_partenaire INT NOT NULL,
  FOREIGN KEY (id_partenaire) REFERENCES partenaires(id) ON DELETE CASCADE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('eleve') DEFAULT 'eleve'
);

-- Table des formateurs
CREATE TABLE IF NOT EXISTS formateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  telephone VARCHAR(20) UNIQUE,
  email VARCHAR(150) UNIQUE,
  adresse VARCHAR(255),
  date_recrutement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  id_partenaire INT NOT NULL,
  FOREIGN KEY (id_partenaire) REFERENCES partenaires(id) ON DELETE CASCADE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('formateur') DEFAULT 'formateur'
);

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  role ENUM('admin') DEFAULT 'admin'
);

-- Optionnel : Table de logs des connexions
CREATE TABLE IF NOT EXISTS logs_connexions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  role ENUM('admin','partenaire','formateur','eleve') NOT NULL,
  date_connexion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  adresse_ip VARCHAR(50)
);

-- Table de logs des connexions
CREATE TABLE IF NOT EXISTS logs_connexions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  role ENUM('admin','partenaire','formateur','eleve') NOT NULL,
  date_connexion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  adresse_ip VARCHAR(50)
);

ALTER TABLE formateurs 
ADD photo VARCHAR(255) DEFAULT NULL AFTER mot_de_passe;
