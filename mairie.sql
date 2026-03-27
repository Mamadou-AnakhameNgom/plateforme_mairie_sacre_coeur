-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 27 mars 2026 à 20:36
-- Version du serveur : 10.4.28-MariaDB
-- Version de PHP : 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mairie`
--

-- --------------------------------------------------------

--
-- Structure de la table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------

--
-- Structure de la table `declarations`
--

CREATE TABLE `declarations` (
  `id` int(11) NOT NULL,
  `num_registre` varchar(50) DEFAULT NULL,
  `id_utilisateur` int(11) DEFAULT NULL,
  `nom_enfant` text NOT NULL,
  `date_naissance` date NOT NULL,
  `heure_naissance` time NOT NULL,
  `lieu_naissance` text DEFAULT NULL,
  `sexe` enum('Masculin','Féminin') NOT NULL,
  `nom_pere` text DEFAULT NULL,
  `profession_pere` text DEFAULT NULL,
  `nom_mere` text DEFAULT NULL,
  `profession_mere` text DEFAULT NULL,
  `domicile_parents` text DEFAULT NULL,
  `nom_declarant` text DEFAULT NULL,
  `lien_parente` text DEFAULT NULL,
  `date_enregistrement` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `declarations`
--

INSERT INTO `declarations` (`id`, `num_registre`, `id_utilisateur`, `nom_enfant`, `date_naissance`, `heure_naissance`, `lieu_naissance`, `sexe`, `nom_pere`, `profession_pere`, `nom_mere`, `profession_mere`, `domicile_parents`, `nom_declarant`, `lien_parente`, `date_enregistrement`) VALUES
(9, '223/1999', NULL, 'Mansour ngom', '2001-12-11', '00:00:00', 'Centre de Santé Sacré Cœur', 'Masculin', 'modou ngom', 'professeur', 'yacine', 'pharmacienne', 'pere', 'modou ngom', 'pere', '2026-03-24 23:09:40'),
(11, '222/1988', NULL, 'abdou dieng', '1988-02-11', '00:00:00', 'Centre de Santé Sacré Cœur', 'Masculin', 'mansour dieng', 'professeur', 'yacine', 'pharmacienne', 'sacre coeur', 'mansour dieng', 'pere', '2026-03-25 21:03:11'),
(12, '011', NULL, 'ANA', '2000-12-10', '00:00:00', 'Centre de Santé Sacré Cœur', 'Masculin', '', '', '', '', '', '', '', '2026-03-25 21:57:14'),
(13, '333/2000', NULL, 'mbaye ndiogue', '2010-11-12', '00:00:00', 'Centre de Santé Sacré Cœur', 'Masculin', 'bass ndiongue', '', 'fatou', '', '', 'bass ndiongue', '', '2026-03-25 22:23:01'),
(14, '221/2009', NULL, 'zeynabou niang', '2001-12-11', '00:00:00', 'Centre de Santé Sacré Cœur', 'Féminin', 'modou niang', 'professeur', 'yacine', 'pharmacienne', '', 'modou ngom', 'pere', '2026-03-26 16:33:09');

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `nom_extrait` text NOT NULL,
  `date_naiss` date NOT NULL,
  `lieu_naiss` text DEFAULT NULL,
  `num_registre` text DEFAULT NULL,
  `mode_reception` enum('Email','WhatsApp') NOT NULL,
  `contact_reception` text NOT NULL,
  `statut` enum('En attente','Envoyé') DEFAULT 'En attente',
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `id_utilisateur`, `nom_extrait`, `date_naiss`, `lieu_naiss`, `num_registre`, `mode_reception`, `contact_reception`, `statut`, `date_demande`) VALUES
(14, 1, 'mansour ngom', '2000-01-01', 'sacre coeur', '111/2000', 'WhatsApp', '784743125', 'Envoyé', '2026-03-24 23:25:47'),
(18, 12, 'abdou dieng', '1988-02-11', 'sacre coeur', '222/1988', 'WhatsApp', '784743125', 'Envoyé', '2026-03-25 21:52:11'),
(19, 12, 'mbaye ndiogue', '2010-11-12', 'sacre coeur', '333/2000', 'WhatsApp', '778789890', 'En attente', '2026-03-25 22:23:45'),
(20, 13, 'zeynabou niang', '2001-12-11', 'Dakar', '221/2009', 'WhatsApp', '784743125', 'Envoyé', '2026-03-26 16:34:54');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` text NOT NULL,
  `email` text NOT NULL,
  `password` text NOT NULL,
  `date_inscription` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `password`, `date_inscription`) VALUES
(1, 'mamadou ngom', 'mamadou82200@gmail.com', 'admin', '2026-03-21 11:56:28'),
(12, 'mansour dieng', 'dieng@gmail.com', '123', '2026-03-25 21:00:02'),
(13, 'fatou dione', 'fatou@gmail.com', '123', '2026-03-26 16:30:53');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `declarations`
--
ALTER TABLE `declarations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `declarations`
--
ALTER TABLE `declarations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
