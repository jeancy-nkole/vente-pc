-- nkolemj_pc_bd.sql - Script de création de la base de données N'koléMJ-PC

-- Création de la base de données
CREATE DATABASE nkolemj_pc_bd;

-- Sélection de la base de données
USE nkolemj_pc_bd;

--
-- Structure de la table `administrateurs`
--

-- Suppression de la table si elle existe déjà
DROP TABLE IF EXISTS `administrateurs`;
-- Création de la table administrateurs
CREATE TABLE IF NOT EXISTS `administrateurs` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,                    -- ID unique auto-incrémenté
  `nom_utilisateur` varchar(50) NOT NULL,                       -- Nom d'utilisateur
  `mot_de_passe` varchar(255) NOT NULL,                         -- Mot de passe hashé
  `email` varchar(100) DEFAULT NULL,                            -- Email optionnel
  `date_creation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,    -- Date de création
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom_utilisateur` (`nom_utilisateur`)             -- Contrainte d'unicité
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `administrateurs`
--

-- Insertion des administrateurs existants / username Nkole et password 123456
INSERT INTO `administrateurs` (`id`, `nom_utilisateur`, `mot_de_passe`, `email`, `date_creation`) VALUES
(5, 'Nkole', '$2y$10$E/PtgH0YYQ0nykB5O/oG0uQ7pk83xMUGX3pUVr2/n8A7dcWQ5wpea', 'jmatalatalankole@gmail.com', '2026-12-11 01:59:19');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

-- Suppression de la table si elle existe déjà
DROP TABLE IF EXISTS `commandes`;
-- Création de la table commandes
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,                    -- ID unique auto-incrémenté
  `nom` varchar(100) NOT NULL,                                  -- Nom du client
  `email` varchar(100) NOT NULL,                                -- Email du client
  `telephone` varchar(20) NOT NULL,                             -- Téléphone du client
  `adresse` text NOT NULL,                                      -- Adresse complète
  `ville` varchar(50) NOT NULL,                                 -- Ville de livraison
  `date_livraison` date NOT NULL,                               -- Date souhaitée de livraison
  `mode_paiement` varchar(50) NOT NULL,                         -- Mode de paiement
  `produit` varchar(100) NOT NULL,                              -- Produit commandé
  `commentaires` text,                                          -- Commentaires optionnels
  `reg_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,         -- Date d'enregistrement
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
