-- Table des cours
CREATE TABLE `cours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `prix` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duree` int(11) DEFAULT NULL COMMENT 'Durée en heures',
  `niveau` enum('debutant','intermediaire','avance') DEFAULT 'debutant',
  `statut` enum('actif','inactif') DEFAULT 'actif',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des leçons
CREATE TABLE `lecons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_cours` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `contenu` longtext NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `duree` int(11) DEFAULT NULL COMMENT 'Durée en minutes',
  `ordre` int(11) DEFAULT 0,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_cours` (`id_cours`),
  CONSTRAINT `lecons_ibfk_1` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des quiz
CREATE TABLE `quiz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_lecon` int(11) NOT NULL,
  `titre` varchar(255) NOT NULL,
  `note_max` decimal(5,2) DEFAULT 20.00,
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_lecon` (`id_lecon`),
  CONSTRAINT `quiz_ibfk_1` FOREIGN KEY (`id_lecon`) REFERENCES `lecons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des questions de quiz
CREATE TABLE `questions_quiz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_quiz` int(11) NOT NULL,
  `question` text NOT NULL,
  `type` enum('qcm','texte') DEFAULT 'qcm',
  `points` decimal(5,2) DEFAULT 1.00,
  `ordre` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `id_quiz` (`id_quiz`),
  CONSTRAINT `questions_quiz_ibfk_1` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des réponses possibles
CREATE TABLE `reponses_quiz` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_question` int(11) NOT NULL,
  `reponse` text NOT NULL,
  `est_correcte` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `id_question` (`id_question`),
  CONSTRAINT `reponses_quiz_ibfk_1` FOREIGN KEY (`id_question`) REFERENCES `questions_quiz` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des inscriptions aux cours (payantes)
CREATE TABLE `inscriptions_cours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_cours` int(11) NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_expiration` date DEFAULT NULL,
  `montant_paye` decimal(10,2) NOT NULL,
  `statut_paiement` enum('en_attente','paye','echoue') DEFAULT 'en_attente',
  `reference_paiement` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_cours` (`id_cours`),
  CONSTRAINT `inscriptions_cours_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inscriptions_cours_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des progrès des élèves
CREATE TABLE `progres_eleves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_lecon` int(11) NOT NULL,
  `termine` tinyint(1) DEFAULT 0,
  `note_quiz` decimal(5,2) DEFAULT NULL,
  `date_completion` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_lecon` (`id_lecon`),
  CONSTRAINT `progres_eleves_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `progres_eleves_ibfk_2` FOREIGN KEY (`id_lecon`) REFERENCES `lecons` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des réponses des élèves aux quiz
CREATE TABLE `reponses_eleves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  `id_reponse` int(11) DEFAULT NULL,
  `reponse_texte` text DEFAULT NULL,
  `est_correcte` tinyint(1) DEFAULT 0,
  `date_reponse` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_question` (`id_question`),
  KEY `id_reponse` (`id_reponse`),
  CONSTRAINT `reponses_eleves_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reponses_eleves_ibfk_2` FOREIGN KEY (`id_question`) REFERENCES `questions_quiz` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reponses_eleves_ibfk_3` FOREIGN KEY (`id_reponse`) REFERENCES `reponses_quiz` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `eleves` ADD `solde` decimal(10,2) DEFAULT 0.00;

-- Table des transactions
CREATE TABLE `transactions` (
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
  KEY `id_cours` (`id_cours`),
  CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des certificats
CREATE TABLE `certificats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_eleve` int(11) NOT NULL,
  `id_cours` int(11) NOT NULL,
  `code_certificat` varchar(50) NOT NULL,
  `date_obtention` timestamp NOT NULL DEFAULT current_timestamp(),
  `note_finale` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code_certificat` (`code_certificat`),
  KEY `id_eleve` (`id_eleve`),
  KEY `id_cours` (`id_cours`),
  CONSTRAINT `certificats_ibfk_1` FOREIGN KEY (`id_eleve`) REFERENCES `eleves` (`id`) ON DELETE CASCADE,
  CONSTRAINT `certificats_ibfk_2` FOREIGN KEY (`id_cours`) REFERENCES `cours` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `cours` ADD `vues` int(11) DEFAULT 0;
ALTER TABLE `cours` ADD `popularite` int(11) DEFAULT 0;
ALTER TABLE `eleves` ADD `monnaie_virtuelle` decimal(10,2) DEFAULT 0.00;

SUPPRESSION DES COURS : 
-- Supprimer d'abord les dépendances
DELETE FROM inscriptions_cours;
DELETE FROM progres_eleves;
DELETE FROM transactions;
DELETE FROM certificats;

-- Supprimer les leçons
DELETE FROM lecons;

-- Supprimer les cours
DELETE FROM cours;

-- Réinitialiser les auto-incréments
ALTER TABLE cours AUTO_INCREMENT = 1;
ALTER TABLE lecons AUTO_INCREMENT = 1;
ALTER TABLE inscriptions_cours AUTO_INCREMENT = 1;
ALTER TABLE transactions AUTO_INCREMENT = 1;

--AJOUT DES COURS : 

INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Robotique pour Enfants - GRATUIT', 'Découvrez la robotique de façon amusante ! Apprenez comment fonctionnent les robots, leurs capteurs et comment les programmer. Parfait pour les enfants de 7 à 12 ans.', 0, 4, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(1, 'C\'est quoi un robot ?', 'Découvrez ce qu\'est un robot, ses différentes parties et comment il fonctionne. Une introduction ludique à la robotique.', 'https://www.youtube.com/watch?v=GhB8hBv_pPI', 8, 1),
(1, 'Les capteurs des robots', 'Apprenez comment les robots utilisent leurs capteurs pour voir, entendre et sentir le monde autour d\'eux.', 'https://www.youtube.com/watch?v=8oJ2yKbQ5uY', 10, 2),
(1, 'Programmer un robot', 'Découvrez comment on donne des instructions aux robots pour qu\'ils exécutent des tâches.', 'https://www.youtube.com/watch?v=7J6kYXmZQwE', 12, 3);

-- ============================================
-- COURS 2: Électronique pour Enfants (GRATUIT)
-- Chaîne: Electroboom / Science Kids
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Électronique pour Enfants - GRATUIT', 'Apprenez les bases de l\'électronique : circuits, LED, résistances et comment construire vos premiers montages.', 0, 5, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(2, 'Qu\'est-ce que l\'électricité ?', 'Découvrez comment fonctionne l\'électricité et les circuits simples.', 'https://www.youtube.com/watch?v=8jQjT9qPxZc', 7, 1),
(2, 'Les composants électroniques', 'Apprenez à reconnaître les LED, résistances, piles et moteurs.', 'https://www.youtube.com/watch?v=QZwneRb-zqA', 10, 2),
(2, 'Construire son premier circuit', 'Créez votre premier circuit avec une LED qui s\'allume.', 'https://www.youtube.com/watch?v=Q5nTWH6iNvo', 15, 3),
(2, 'Les dangers de l\'électricité', 'Apprenez les règles de sécurité à respecter avec l\'électricité.', 'https://www.youtube.com/watch?v=wKzGqR7Y8-M', 5, 4);

-- ============================================
-- COURS 3: Découverte des Robots LEGO (GRATUIT)
-- Chaîne: LEGO Education / Bricks
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Robots LEGO pour Enfants - GRATUIT', 'Construisez et programmez vos propres robots avec LEGO ! Une façon amusante d\'apprendre la robotique.', 0, 6, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(3, 'Introduction aux LEGO robots', 'Découvrez les kits LEGO robotique et leurs possibilités.', 'https://www.youtube.com/watch?v=7wBkWz1JhE8', 8, 1),
(3, 'Construire son premier robot LEGO', 'Suivez le guide pour assembler votre premier robot LEGO.', 'https://www.youtube.com/watch?v=8eFzVH3YzMk', 20, 2),
(3, 'Programmer avec LEGO', 'Apprenez à programmer les mouvements de votre robot LEGO.', 'https://www.youtube.com/watch?v=3N2r7cF5QZs', 15, 3),
(3, 'Défi : Robot suiveur de ligne', 'Programmez votre robot pour qu\'il suive une ligne noire.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 18, 4);

-- ============================================
-- COURS 4: Micro:bit pour Enfants (GRATUIT)
-- Chaîne: Micro:bit Educational Foundation
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Micro:bit pour Enfants - GRATUIT', 'Découvrez la carte Micro:bit, un mini-ordinateur pour apprendre la programmation par le jeu.', 0, 5, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(4, 'Découverte de la Micro:bit', 'Présentation de la carte Micro:bit et de ses capteurs.', 'https://www.youtube.com/watch?v=u2u7UJSRv6k', 8, 1),
(4, 'Premier programme avec MakeCode', 'Créez votre premier programme pour allumer des LEDs.', 'https://www.youtube.com/watch?v=K7Wh0c5_mZg', 12, 2),
(4, 'Créer un jeu avec Micro:bit', 'Programmez un jeu simple avec les boutons et l\'écran LED.', 'https://www.youtube.com/watch?v=8_1K5FcFg7k', 15, 3),
(4, 'Projet : Thermomètre numérique', 'Utilisez le capteur de température de la Micro:bit.', 'https://www.youtube.com/watch?v=5VYjJqcC2Aw', 10, 4);

-- ============================================
-- COURS 5: Découverte des Robots (PAYANT)
-- Chaîne: Robotics Academy / KidzRobotix
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('La Grande Aventure des Robots', 'Un cours complet pour découvrir les robots, les construire et les programmer comme un vrai ingénieur !', 75000, 10, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(5, 'Histoire des robots', 'Découvrez l\'évolution des robots depuis l\'antiquité jusqu\'à aujourd\'hui.', 'https://www.youtube.com/watch?v=MVg0Ft6U1kY', 10, 1),
(5, 'Les robots dans la vie quotidienne', 'Explorez comment les robots nous aident à la maison, à l\'hôpital et dans les usines.', 'https://www.youtube.com/watch?v=1hC9b7Y8y8I', 12, 2),
(5, 'Les robots aspirateurs', 'Comment fonctionnent les robots aspirateurs comme Roomba ?', 'https://www.youtube.com/watch?v=6PBi-LH3wXU', 8, 3),
(5, 'Les robots dans l\'espace', 'Découvrez les robots envoyés sur Mars et dans l\'espace.', 'https://www.youtube.com/watch?v=G8e7ZJoQYwU', 10, 4),
(5, 'Les robots humanoïdes', 'Présentation des robots qui ressemblent aux humains.', 'https://www.youtube.com/watch?v=4G_y1MqExeU', 12, 5);

-- ============================================
-- COURS 6: Programmation avec Scratch (GRATUIT)
-- Chaîne: Scratch Team / Tuto Scratch
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Programmation avec Scratch - GRATUIT', 'Apprenez à programmer en créant des jeux et des animations avec Scratch, le langage visuel de MIT.', 0, 8, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(6, 'Découverte de Scratch', 'Présentation de l\'interface Scratch et création d\'un premier projet.', 'https://www.youtube.com/watch?v=wNIWqPpBjWU', 10, 1),
(6, 'Les blocs de mouvement', 'Apprenez à déplacer votre personnage avec les blocs de mouvement.', 'https://www.youtube.com/watch?v=Kp6c9qW8qVw', 12, 2),
(6, 'Créer un jeu de course', 'Programmez un jeu où votre personnage doit éviter des obstacles.', 'https://www.youtube.com/watch?v=Gj6kYHXCWf4', 20, 3),
(6, 'Ajouter des sons et musiques', 'Intégrez des effets sonores et de la musique dans vos projets.', 'https://www.youtube.com/watch?v=u1iu8bBbhLU', 10, 4),
(6, 'Créer une animation', 'Créez une petite histoire animée avec plusieurs personnages.', 'https://www.youtube.com/watch?v=9uFjr5J0xzA', 15, 5);

-- ============================================
-- COURS 7: Maîtriser la Programmation (PAYANT)
-- Chaîne: FreeCodeCamp / Programming with Mosh
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Maîtrisez la Programmation', 'Un cours complet pour apprendre les bases de la programmation avec Python. Idéal pour les enfants à partir de 10 ans.', 150000, 15, 'intermediaire', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(7, 'Introduction à la programmation', 'Pourquoi apprendre à programmer ? Les bases de l\'algorithmique.', 'https://www.youtube.com/watch?v=rfscVS0vtbw', 12, 1),
(7, 'Installer Python', 'Apprenez à installer Python sur votre ordinateur.', 'https://www.youtube.com/watch?v=YYXdXT2l-Gg', 8, 2),
(7, 'Votre premier programme', 'Créez votre premier programme : "Hello World" en Python.', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 10, 3),
(7, 'Les variables', 'Apprenez à stocker des informations dans des variables.', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 12, 4),
(7, 'Les conditions if/else', 'Programmez des décisions avec les conditions.', 'https://www.youtube.com/watch?v=DLn3jOsNRVE', 15, 5),
(7, 'Les boucles', 'Répétez des actions avec les boucles for et while.', 'https://www.youtube.com/watch?v=DLn3jOsNRVE', 18, 6),
(7, 'Créer un jeu simple', 'Programmez un jeu de devinettes en Python.', 'https://www.youtube.com/watch?v=8ext9G7xspg', 20, 7);

-- ============================================
-- COURS 8: Construire son premier robot (PAYANT)
-- Chaîne: Robotics Kits / Makeblock
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Construisez Votre Premier Robot', 'Un guide pas à pas pour construire et programmer votre premier robot. Aucune expérience requise !', 200000, 12, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(8, 'Le matériel nécessaire', 'Découvrez les composants dont vous aurez besoin.', 'https://www.youtube.com/watch?v=UvDmDvS1iik', 10, 1),
(8, 'Assembler le châssis', 'Montez la structure de votre robot.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 20, 2),
(8, 'Connecter les moteurs', 'Apprenez à brancher les moteurs à la carte de contrôle.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 15, 3),
(8, 'Ajouter les capteurs', 'Installez les capteurs ultrason pour détecter les obstacles.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 18, 4),
(8, 'Programmer le robot', 'Écrivez le code pour faire avancer votre robot.', 'https://www.youtube.com/watch?v=fJWR7dBuc18', 20, 5),
(8, 'Défi : Éviter les obstacles', 'Programmez votre robot pour qu\'il contourne les obstacles.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 15, 6);

-- ============================================
-- COURS 9: Atelier Scientifique (GRATUIT)
-- Chaîne: Les Petits Débrouillards
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Atelier Scientifique pour Enfants - GRATUIT', 'Des expériences amusantes pour découvrir la science et la technologie. Parfait pour les curieux !', 0, 4, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(9, 'Fabriquer un aimant', 'Découvrez le magnétisme en fabriquant votre propre aimant.', 'https://www.youtube.com/watch?v=6q2Qvq5KvEs', 8, 1),
(9, 'Construire une lampe', 'Fabriquez une lampe qui s\'allume avec une pile.', 'https://www.youtube.com/watch?v=Q5nTWH6iNvo', 12, 2),
(9, 'Le moteur électrique', 'Comprenez comment fonctionne un moteur électrique.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 10, 3),
(9, 'Fabriquer une éolienne', 'Construisez une petite éolienne qui produit de l\'électricité.', 'https://www.youtube.com/watch?v=wKzGqR7Y8-M', 15, 4);

-- ============================================
-- COURS 10: Atelier Scientifique (GRATUIT)
-- Chaîne: Les Petits Débrouillards
-- ============================================
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`) VALUES
('Construisez Votre Premier Robot', 'Un guide pas à pas pour construire et programmer votre premier robot. Aucune expérience requise !', 250000, 15, 'debutant', 'actif');

INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(10, 'Le matériel nécessaire', 'Découvrez les composants dont vous aurez besoin.', 'https://www.youtube.com/watch?v=UvDmDvS1iik', 10, 1),
(10, 'Assembler le châssis', 'Montez la structure de votre robot.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 20, 2),
(10, 'Connecter les moteurs', 'Apprenez à brancher les moteurs à la carte de contrôle.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 15, 3),
(10, 'Ajouter les capteurs', 'Installez les capteurs ultrason pour détecter les obstacles.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 18, 4),
(10, 'Programmer le robot', 'Écrivez le code pour faire avancer votre robot.', 'https://www.youtube.com/watch?v=fJWR7dBuc18', 20, 5),
(10, 'Défi : Éviter les obstacles', 'Programmez votre robot pour qu\'il contourne les obstacles.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 15, 6);

-- ============================================
-- COURS EN ORDRE SUR YOUTUBE ARDUINO :
-- ============================================
-- COURS: Arduino pour Enfants (GRATUIT)
-- Playlist: https://www.youtube.com/watch?v=mPxzwTqFZio&list=PLCFKrBW1m6DNWo_zdF5RgosTCWw7P39GD
-- ============================================

-- Ajout du cours Arduino
INSERT INTO `cours` (`titre`, `description`, `prix`, `duree`, `niveau`, `statut`, `date_creation`) VALUES
('Arduino pour Enfants - GRATUIT', 'Apprenez l\'électronique et la programmation avec Arduino de façon ludique ! Ce cours est spécialement conçu pour les enfants à partir de 10 ans. Découvrez comment faire clignoter des LED, contrôler des moteurs, utiliser des capteurs et créer vos premiers projets électroniques.', 0, 20, 'debutant', 'actif', NOW());

-- Récupérer l'ID du cours inséré (à adapter selon votre méthode)
SET @cours_id = LAST_INSERT_ID();

-- ============================================
-- LECONS DU COURS ARDUINO (43 leçons)
-- ============================================

-- PARTIE 1: INTRODUCTION À ARDUINO (Leçons 1-10)
INSERT INTO `lecons` (`id_cours`, `titre`, `contenu`, `video_url`, `duree`, `ordre`) VALUES
(@cours_id, 'Présentation d\'Arduino', 'Découvrez ce qu\'est une carte Arduino, à quoi elle sert et comment elle peut vous aider à créer des projets électroniques amusants.', 'https://www.youtube.com/watch?v=mPxzwTqFZio', 12, 1),
(@cours_id, 'Les différents modèles Arduino', 'Apprenez à reconnaître les différentes cartes Arduino : Uno, Nano, Mega. Quelle carte choisir pour débuter ?', 'https://www.youtube.com/watch?v=3rbL_TwKHEg', 10, 2),
(@cours_id, 'Le matériel nécessaire pour commencer', 'Découvrez la liste du matériel dont vous aurez besoin : carte Arduino, breadboard, LED, résistances, câbles.', 'https://www.youtube.com/watch?v=fJWR7dBuc18', 15, 3),
(@cours_id, 'Installer le logiciel Arduino IDE', 'Apprenez à télécharger et installer le logiciel Arduino IDE sur votre ordinateur (Windows, Mac, Linux).', 'https://www.youtube.com/watch?v=YYXdXT2l-Gg', 10, 4),
(@cours_id, 'Découverte de l\'interface Arduino', 'Explorez l\'interface du logiciel Arduino : éditeur de code, zone de messages, console série.', 'https://www.youtube.com/watch?v=DPm2hI6k2uY', 8, 5),
(@cours_id, 'Connecter Arduino à l\'ordinateur', 'Apprenez à connecter votre carte Arduino à l\'ordinateur et à installer les pilotes nécessaires.', 'https://www.youtube.com/watch?v=DPm2hI6k2uY', 7, 6),
(@cours_id, 'Structure d\'un programme Arduino', 'Découvrez les deux fonctions indispensables : setup() et loop(). Comprenez comment fonctionne un programme Arduino.', 'https://www.youtube.com/watch?v=fJWR7dBuc18', 12, 7),
(@cours_id, 'Premier programme : Faire clignoter une LED', 'Créez votre premier programme ! Apprenez à faire clignoter une LED avec la fonction digitalWrite() et delay().', 'https://www.youtube.com/watch?v=fJWR7dBuc18', 15, 8),
(@cours_id, 'Comprendre la breadboard', 'Apprenez à utiliser une breadboard (plaque d\'essai) pour réaliser vos circuits sans soudure.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 10, 9),
(@cours_id, 'Les résistances et leur rôle', 'Pourquoi utilise-t-on des résistances avec les LED ? Apprenez à calculer la bonne résistance.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 12, 10),

-- PARTIE 2: PROGRAMMATION DE BASE (Leçons 11-20)
(@cours_id, 'Les variables en Arduino', 'Apprenez à stocker des informations dans des variables : int, float, char, boolean.', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 14, 11),
(@cours_id, 'Les constantes et la fonction pinMode()', 'Découvrez comment configurer les broches d\'Arduino en entrée ou en sortie.', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 10, 12),
(@cours_id, 'La fonction digitalWrite()', 'Apprenez à envoyer des signaux HIGH (allumé) ou LOW (éteint) sur les broches.', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 8, 13),
(@cours_id, 'La fonction delay()', 'Comprenez comment faire des pauses dans votre programme avec delay().', 'https://www.youtube.com/watch?v=Z1Yd7upQsXY', 7, 14),
(@cours_id, 'Lire un bouton poussoir', 'Apprenez à lire l\'état d\'un bouton avec digitalRead() et à allumer une LED quand on appuie.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 15, 15),
(@cours_id, 'La condition if()', 'Programmez des décisions avec if() et else. Exemple : si bouton pressé alors allumer LED.', 'https://www.youtube.com/watch?v=DLn3jOsNRVE', 12, 16),
(@cours_id, 'Projet : Feu tricolore avec Arduino', 'Créez un feu tricolore qui alterne rouge, orange, vert comme dans la rue.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 18, 17),
(@cours_id, 'La boucle for()', 'Apprenez à répéter des actions plusieurs fois avec la boucle for().', 'https://www.youtube.com/watch?v=DLn3jOsNRVE', 10, 18),
(@cours_id, 'La boucle while()', 'Découvrez la boucle while() pour répéter des actions tant qu\'une condition est vraie.', 'https://www.youtube.com/watch?v=DLn3jOsNRVE', 10, 19),
(@cours_id, 'Projet : Chenillard de LED', 'Créez un joli chenillard où les LED s\'allument une par une en se déplaçant.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 15, 20),

-- PARTIE 3: ANALOGIQUE ET CAPTEURS (Leçons 21-30)
(@cours_id, 'Entrées analogiques avec analogRead()', 'Apprenez à lire des valeurs analogiques (0 à 1023) avec les broches A0 à A5.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 12, 21),
(@cours_id, 'Le potentiomètre', 'Utilisez un potentiomètre pour contrôler la luminosité d\'une LED ou la vitesse d\'un moteur.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 10, 22),
(@cours_id, 'Sorties analogiques avec analogWrite()', 'Découvrez comment contrôler l\'intensité d\'une LED avec PWM.', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 12, 23),
(@cours_id, 'Projet : Lampe à intensité variable', 'Créez une lampe dont la luminosité est contrôlée par un potentiomètre.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 15, 24),
(@cours_id, 'Le capteur de température LM35', 'Apprenez à mesurer la température ambiante avec le capteur LM35.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 12, 25),
(@cours_id, 'Afficher la température sur le moniteur série', 'Utilisez Serial.begin() et Serial.print() pour afficher les mesures.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 10, 26),
(@cours_id, 'Le capteur ultrason HC-SR04', 'Découvrez comment mesurer une distance avec un capteur à ultrasons.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 15, 27),
(@cours_id, 'Projet : Radar à ultrasons', 'Créez un mini radar qui détecte les obstacles et calcule leur distance.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 20, 28),
(@cours_id, 'Le capteur de lumière (photoresistance)', 'Apprenez à mesurer la luminosité ambiante avec une photorésistance (LDR).', 'https://www.youtube.com/watch?v=OLHlZ_BdH_s', 10, 29),
(@cours_id, 'Projet : Lampe automatique', 'Créez une lampe qui s\'allume automatiquement quand il fait sombre.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 15, 30),

-- PARTIE 4: MOTEURS ET ACTIONNEURS (Leçons 31-40)
(@cours_id, 'Introduction aux moteurs', 'Découvrez les différents types de moteurs : DC, servomoteur, moteur pas à pas.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 12, 31),
(@cours_id, 'Contrôler un servomoteur', 'Apprenez à faire tourner un servomoteur à des angles précis avec la bibliothèque Servo.h.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 15, 32),
(@cours_id, 'Projet : Porte automatique', 'Créez une porte qui s\'ouvre automatiquement quand un capteur détecte une présence.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 18, 33),
(@cours_id, 'Contrôler un moteur DC', 'Apprenez à faire tourner un moteur DC dans les deux sens avec un pont en H (L298N).', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 20, 34),
(@cours_id, 'Contrôler la vitesse d\'un moteur DC', 'Utilisez PWM pour contrôler la vitesse de rotation d\'un moteur DC.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 15, 35),
(@cours_id, 'Projet : Robot roulant simple', 'Construisez un petit robot qui avance, recule et tourne.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 25, 36),
(@cours_id, 'Le buzzer piézoélectrique', 'Apprenez à faire sonner un buzzer et à jouer des notes de musique.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 10, 37),
(@cours_id, 'Projet : Piano électronique', 'Créez un petit piano avec des boutons et un buzzer.', 'https://www.youtube.com/watch?v=8gUljFhVWzo', 20, 38),
(@cours_id, 'Afficheur LCD 16x2', 'Apprenez à connecter et programmer un afficheur LCD pour afficher des textes.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 18, 39),
(@cours_id, 'Projet : Thermomètre avec afficheur LCD', 'Affichez la température mesurée par le LM35 sur l\'écran LCD.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 20, 40),

-- PARTIE 5: PROJETS FINAUX (Leçons 41-43)
(@cours_id, 'Projet final : Station météo', 'Créez une station météo qui mesure température, luminosité et affiche les données sur LCD.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 30, 41),
(@cours_id, 'Projet final : Robot suiveur de ligne', 'Programmez un robot qui suit automatiquement une ligne noire au sol.', 'https://www.youtube.com/watch?v=9F2dXQv-0zY', 35, 42),
(@cours_id, 'Projet final : Système d\'alarme', 'Créez un système d\'alarme avec capteur ultrason, buzzer et LED.', 'https://www.youtube.com/watch?v=4V3TZoUaP10', 25, 43);
-- ============================================

-- ============================================
-- Vérification
-- ============================================
SELECT c.id, c.titre, c.prix, c.niveau, COUNT(l.id) as nb_lecons 
FROM cours c 
LEFT JOIN lecons l ON c.id = l.id_cours 
GROUP BY c.id
ORDER BY c.id;