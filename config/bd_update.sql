-- ============================================
-- SCRIPT DE MISE À JOUR - BASE DE DONNÉES PRODUCTION
-- À EXÉCUTER SUR u571860992_csguinee (Hébergeur en ligne)
-- VERSION SANS INSERTION DE COURS
-- ============================================

-- 1. AJOUT DES NOUVELLES COLONNES DANS LA TABLE `eleves` (si elles n'existent pas)

-- Vérifier et ajouter la colonne `solde`
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_NAME = 'eleves' AND COLUMN_NAME = 'solde' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 'ALTER TABLE `eleves` ADD COLUMN `solde` DECIMAL(10,2) DEFAULT 0.00 AFTER `photo`', 'SELECT "Column solde already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Vérifier et ajouter la colonne `monnaie_virtuelle`
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_NAME = 'eleves' AND COLUMN_NAME = 'monnaie_virtuelle' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 'ALTER TABLE `eleves` ADD COLUMN `monnaie_virtuelle` DECIMAL(10,2) DEFAULT 0.00 AFTER `solde`', 'SELECT "Column monnaie_virtuelle already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- 2. MODIFIER LA TABLE `lecons` (ajouter duree avec DEFAULT 0 si elle n'existe pas)
SET @exist := (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_NAME = 'lecons' AND COLUMN_NAME = 'duree' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `lecons` ADD COLUMN `duree` INT NOT NULL DEFAULT 0 AFTER `video_url`', 
    'ALTER TABLE `lecons` MODIFY COLUMN `duree` INT NOT NULL DEFAULT 0');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- 3. CRÉER LA TABLE `certificats` SI ELLE N'EXISTE PAS
CREATE TABLE IF NOT EXISTS `certificats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_cours` int(11) NOT NULL,
  `code_certificat` varchar(50) NOT NULL,
  `date_obtention` timestamp NOT NULL DEFAULT current_timestamp(),
  `note_finale` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_certificat` (`code_certificat`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_cours` (`id_cours`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. CRÉER LA TABLE `progres_eleves` SI ELLE N'EXISTE PAS
CREATE TABLE IF NOT EXISTS `progres_eleves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_lecon` int(11) NOT NULL,
  `termine` tinyint(1) DEFAULT 0,
  `note_quiz` decimal(5,2) DEFAULT NULL,
  `date_completion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_lecon` (`id_lecon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 5. CRÉER LA TABLE `transactions` SI ELLE N'EXISTE PAS
CREATE TABLE IF NOT EXISTS `transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_cours` int(11) NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `operateur` enum('orange','mtn') DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `statut` enum('en_attente','paye','echoue','rembourse') DEFAULT 'en_attente',
  `date_transaction` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `reference` (`reference`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_cours` (`id_cours`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 6. AJOUTER LES CONTRAINTES DE CLÉS ÉTRANGÈRES (si elles n'existent pas)

-- Certificats - clé étrangère id_eleve
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'certificats_ibfk_1' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `certificats` ADD CONSTRAINT `certificats_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key certificats_ibfk_1 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Certificats - clé étrangère id_cours
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'certificats_ibfk_2' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `certificats` ADD CONSTRAINT `certificats_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key certificats_ibfk_2 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Progres_eleves - clé étrangère id_eleve
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'progres_eleves_ibfk_1' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `progres_eleves` ADD CONSTRAINT `progres_eleves_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key progres_eleves_ibfk_1 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Progres_eleves - clé étrangère id_lecon
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'progres_eleves_ibfk_2' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `progres_eleves` ADD CONSTRAINT `progres_eleves_ibfk_2` FOREIGN KEY (`id_lecon`) REFERENCES `lecons` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key progres_eleves_ibfk_2 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Transactions - clé étrangère id_eleve
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'transactions_ibfk_1' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `transactions` ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key transactions_ibfk_1 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Transactions - clé étrangère id_cours
SET @exist := (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_NAME = 'transactions_ibfk_2' AND TABLE_SCHEMA = DATABASE());
SET @sqlstmt := IF(@exist = 0, 
    'ALTER TABLE `transactions` ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE',
    'SELECT "Foreign key transactions_ibfk_2 already exists"');
PREPARE stmt FROM @sqlstmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;


-- 7. AFFICHER LE RÉSUMÉ DES MODIFICATIONS
SELECT '=== MISE À JOUR TERMINÉE AVEC SUCCÈS ===' as statut;
SELECT 'Structure ajoutée/mise à jour :' as action;
SELECT '- Colonnes solde et monnaie_virtuelle dans eleves' as element
UNION ALL
SELECT '- Colonne duree dans lecons (NOT NULL DEFAULT 0)' as element
UNION ALL
SELECT '- Table certificats' as element
UNION ALL
SELECT '- Table progres_eleves' as element
UNION ALL
SELECT '- Table transactions' as element
UNION ALL
SELECT '- Contraintes de clés étrangères' as element;

-- Afficher l'état actuel des tables
SELECT '=== ÉTAT ACTUEL DE LA BASE ===' as info;
SELECT 
    (SELECT COUNT(*) FROM `cours`) as total_cours,
    (SELECT COUNT(*) FROM `lecons`) as total_lecons,
    (SELECT COUNT(*) FROM `eleves`) as total_eleves,
    (SELECT COUNT(*) FROM `certificats`) as total_certificats,
    (SELECT COUNT(*) FROM `progres_eleves`) as total_progres,
    (SELECT COUNT(*) FROM `transactions`) as total_transactions;