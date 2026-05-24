-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 24 mai 2026 à 15:20
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_parc_it`
--

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id` int(11) NOT NULL,
  `employe_id` int(11) NOT NULL,
  `materiel_type` varchar(50) DEFAULT NULL,
  `justification` text DEFAULT NULL,
  `statut` enum('en_attente','validee','annulee') DEFAULT 'en_attente',
  `date_demande` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_traitement` timestamp NULL DEFAULT NULL,
  `traite_par` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `employe_id`, `materiel_type`, `justification`, `statut`, `date_demande`, `date_traitement`, `traite_par`) VALUES
(1, 3, 'pc_fixe', 'Pour la realisation de certaines taches tres complexes', 'validee', '2026-05-18 13:44:01', '2026-05-18 13:45:14', 2);

-- --------------------------------------------------------

--
-- Structure de la table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `action` varchar(255) DEFAULT NULL,
  `equipement_id` int(11) DEFAULT NULL,
  `utilisateur` varchar(100) DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `logs`
--

INSERT INTO `logs` (`id`, `action`, `equipement_id`, `utilisateur`, `date_action`) VALUES
(1, 'Demande validée', 1, 'Technicien IT', '2026-05-18 13:45:14');

-- --------------------------------------------------------

--
-- Structure de la table `materiel`
--

CREATE TABLE `materiel` (
  `id` int(11) NOT NULL,
  `asset_id` varchar(50) NOT NULL,
  `type` enum('pc_fixe','portable','ecran','clavier','souris','serveur','autre') DEFAULT 'pc_fixe',
  `marque` varchar(50) DEFAULT NULL,
  `modele` varchar(100) DEFAULT NULL,
  `numero_serie` varchar(100) DEFAULT NULL,
  `date_achat` date DEFAULT NULL,
  `fin_garantie` date DEFAULT NULL,
  `statut` enum('disponible','attribue','en_panne','maintenance','reforme') DEFAULT 'disponible',
  `utilisateur_id` int(11) DEFAULT NULL,
  `localisation` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `materiel`
--

INSERT INTO `materiel` (`id`, `asset_id`, `type`, `marque`, `modele`, `numero_serie`, `date_achat`, `fin_garantie`, `statut`, `utilisateur_id`, `localisation`, `notes`, `created_at`) VALUES
(2, 'PORT-001', 'portable', 'Lenovo', 'ThinkPad X1', 'SN345678', NULL, NULL, 'disponible', NULL, 'Service Commercial', '', '2026-05-18 13:07:45'),
(3, 'ECR-001', 'ecran', 'Dell', 'P2722H', 'SN901234', NULL, NULL, 'disponible', NULL, 'Stock', NULL, '2026-05-18 13:07:45'),
(4, 'EQ-0004', 'pc_fixe', 'HP', 'ELITEBOOCK', '', '2026-05-18', '2026-08-18', 'disponible', 3, 'Salle serveur', '', '2026-05-18 13:37:50');

-- --------------------------------------------------------

--
-- Structure de la table `pannes`
--

CREATE TABLE `pannes` (
  `id` int(11) NOT NULL,
  `materiel_id` int(11) NOT NULL,
  `employe_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `urgence` enum('basse','moyenne','haute','critique') DEFAULT 'moyenne',
  `statut` enum('en_attente','en_cours','resolue') DEFAULT 'en_attente',
  `date_declaration` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_resolution` timestamp NULL DEFAULT NULL,
  `notes_technicien` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pannes`
--

INSERT INTO `pannes` (`id`, `materiel_id`, `employe_id`, `description`, `urgence`, `statut`, `date_declaration`, `date_resolution`, `notes_technicien`) VALUES
(1, 4, 3, 'Ne demarre pas', 'critique', 'en_attente', '2026-05-18 13:48:30', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

CREATE TABLE `utilisateurs` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','it','employe') DEFAULT 'employe',
  `service` varchar(100) DEFAULT NULL,
  `telephone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id`, `nom`, `email`, `password`, `role`, `service`, `telephone`, `created_at`) VALUES
(1, 'Administrateur', 'admin@entreprise.com', '$2y$10$152A4JwJJXww0ReorfxtXOfWcxxOUGxMGzkUBh8tqd6QTkYiOuhE6', 'admin', NULL, NULL, '2026-05-18 13:07:45'),
(2, 'Technicien IT', 'it@entreprise.com', '$2y$10$11hGAaghe/Z.eM5Nb381XeSg7CI8/pJtpsroXfsWENEBGHHkhqvQy', 'it', NULL, NULL, '2026-05-18 13:07:45'),
(3, 'Jean Dupont', 'employe@entreprise.com', '$2y$10$qnJx86ckFMPkpUgvDNSTh.QrYaeZKsv8ggsik2d0D13w8bOxhnzSC', 'employe', 'Commercial', NULL, '2026-05-18 13:07:45');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employe_id` (`employe_id`),
  ADD KEY `traite_par` (`traite_par`);

--
-- Index pour la table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `asset_id` (`asset_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `pannes`
--
ALTER TABLE `pannes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `materiel_id` (`materiel_id`),
  ADD KEY `employe_id` (`employe_id`);

--
-- Index pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `materiel`
--
ALTER TABLE `materiel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `pannes`
--
ALTER TABLE `pannes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `utilisateurs`
--
ALTER TABLE `utilisateurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_1` FOREIGN KEY (`employe_id`) REFERENCES `utilisateurs` (`id`),
  ADD CONSTRAINT `demandes_ibfk_2` FOREIGN KEY (`traite_par`) REFERENCES `utilisateurs` (`id`);

--
-- Contraintes pour la table `materiel`
--
ALTER TABLE `materiel`
  ADD CONSTRAINT `materiel_ibfk_1` FOREIGN KEY (`utilisateur_id`) REFERENCES `utilisateurs` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `pannes`
--
ALTER TABLE `pannes`
  ADD CONSTRAINT `pannes_ibfk_1` FOREIGN KEY (`materiel_id`) REFERENCES `materiel` (`id`),
  ADD CONSTRAINT `pannes_ibfk_2` FOREIGN KEY (`employe_id`) REFERENCES `utilisateurs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
