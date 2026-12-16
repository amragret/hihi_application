-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: mariadb:3306
-- Generation Time: Dec 16, 2026 at 07:17 AM
-- Server version: 12.3.3-MariaDB-ubu2404
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `my_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `calcul`
--

DROP TABLE IF EXISTS `calcul`;
CREATE TABLE `calcul` (
  `id_calcul` int(11) NOT NULL,
  `point` int(11) NOT NULL DEFAULT 0 CHECK (`point` >= 0),
  `id_hihi` int(11) NOT NULL,
  `id_choix` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `calcul`
--

INSERT INTO `calcul` (`id_calcul`, `point`, `id_hihi`, `id_choix`) VALUES
(1, 1, 3, 1),
(2, 1, 1, 2),
(3, 1, 4, 3),
(4, 1, 2, 4),
(5, 1, 2, 5),
(6, 1, 1, 6),
(7, 1, 4, 7),
(8, 1, 3, 8),
(9, 1, 4, 9),
(10, 1, 1, 10),
(11, 1, 2, 11),
(12, 1, 3, 12),
(13, 1, 2, 13),
(14, 1, 4, 14),
(15, 1, 1, 15),
(16, 1, 3, 16),
(17, 1, 4, 17),
(18, 1, 2, 18),
(19, 1, 3, 19),
(20, 1, 1, 20),
(21, 1, 4, 21),
(22, 1, 2, 22),
(23, 1, 3, 23),
(24, 1, 1, 24),
(25, 1, 4, 25),
(26, 1, 3, 26),
(27, 1, 1, 27),
(28, 1, 2, 28),
(29, 1, 4, 29),
(30, 1, 1, 30),
(31, 1, 3, 31),
(32, 1, 2, 32),
(33, 1, 2, 33),
(34, 1, 1, 34),
(35, 1, 3, 35),
(36, 1, 4, 36);

-- --------------------------------------------------------

--
-- Table structure for table `choix`
--

DROP TABLE IF EXISTS `choix`;
CREATE TABLE `choix` (
  `id_choix` int(11) NOT NULL,
  `ordre` int(11) NOT NULL CHECK (`ordre` > 0),
  `libelle` varchar(255) NOT NULL,
  `libelle_en` varchar(255) DEFAULT NULL,
  `id_question` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `choix`
--

INSERT INTO `choix` (`id_choix`, `ordre`, `libelle`, `libelle_en`, `id_question`) VALUES
(1, 1, 'Sors (sans ton parapluie)', 'Go out (without your umbrella)', 1),
(2, 2, 'En profites pour travailler', 'Use the time to work', 1),
(3, 3, 'Doomscrolles et regardes des séries sans modération', 'Doomscroll and binge-watch series', 1),
(4, 4, 'Écris à quelqu\'un à qui tu n\'as pas parlé depuis longtemps', 'Text someone you haven\'t talked to in ages', 1),
(5, 1, 'Tu cherches à qui elle pourrait manquer', 'You try to find out who might be missing it', 2),
(6, 2, 'Tu la laisses là, au cas où quelqu\'un la chercherait', 'You leave it there in case someone comes looking for it', 2),
(7, 3, 'Tu sens que ça veut dire quelque chose', 'You feel like it means something', 2),
(8, 4, 'Tu l\'essaies sur toutes les serrures que tu croises', 'You try it on every lock you come across', 2),
(9, 1, 'En train de danser', 'Dancing', 3),
(10, 2, 'Au milieu d\'une conversation sur le monde avec quelqu\'un', 'Deep in a conversation about the world with someone', 3),
(11, 3, 'En train de remplir les verres vides', 'Refilling the empty glasses', 3),
(12, 4, 'En pleine quête secondaire', 'On a side quest', 3),
(13, 1, 'Tu fonces à la banque prendre le plus d\'argent possible, pour le réinvestir pour toi et tes proches', 'You rush to the bank to grab as much money as possible and invest it for you and your loved ones', 4),
(14, 2, 'Tu entres dans toutes les boutiques sur ton chemin et prends tout ce qui te fait envie sur le moment', 'You walk into every shop on your way and take whatever you want in the moment', 4),
(15, 3, 'Tu sors ta wishlist et pars chercher ce qu\'il y a dessus', 'You pull out your wishlist and go find everything on it', 4),
(16, 4, 'Tu te perds, te laisses distraire par les arcades et repars sans rien', 'You get lost, get distracted by the arcades and leave with nothing', 4),
(17, 1, 'Ne plus avoir goût à la vie', 'Losing your zest for life', 5),
(18, 2, 'Que le monde sombre dans le conflit et l\'égoïsme', 'The world sinking into conflict and selfishness', 5),
(19, 3, 'La monotonie', 'Monotony', 5),
(20, 4, 'Te perdre toi-même', 'Losing yourself', 5),
(21, 1, 'Tu le supplies de te laisser la dernière part', 'You beg them to let you have the last slice', 6),
(22, 2, 'Tu lui donnes la part, sans négocier', 'You give it to them, no negotiation', 6),
(23, 3, 'Tu attends qu\'il détourne le regard et tu avales la part d\'un coup', 'You wait until they look away and wolf it down', 6),
(24, 4, 'Tu lui proposes de couper la part en deux', 'You suggest cutting it in half', 6),
(25, 1, 'Les films épiques et grandioses', 'Epic, grandiose films', 7),
(26, 2, 'Les films à scénario qui te retournent le cerveau', 'Mind-bending films', 7),
(27, 3, 'Les films profonds, peu importe le genre', 'Deep films, whatever the genre', 7),
(28, 4, 'Les films feel good (on n\'est pas là pour souffrir)', 'Feel-good films (we\'re not here to suffer)', 7),
(29, 1, 'Le phénix', 'The phoenix', 8),
(30, 2, 'Le griffon', 'The griffin', 8),
(31, 3, 'Le kitsune', 'The kitsune', 8),
(32, 4, 'La sirène', 'The mermaid', 8),
(33, 1, 'Gay / Ordre', 'Gay / Order', 9),
(34, 2, 'Hétéro / Ordre', 'Straight / Order', 9),
(35, 3, 'Gay / Chaos', 'Gay / Chaos', 9),
(36, 4, 'Hétéro / Chaos', 'Straight / Chaos', 9);

-- --------------------------------------------------------

--
-- Table structure for table `hihi`
--

DROP TABLE IF EXISTS `hihi`;
CREATE TABLE `hihi` (
  `id_hihi` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `mythologie` text DEFAULT NULL,
  `mythologie_en` text DEFAULT NULL,
  `traits` text DEFAULT NULL,
  `traits_en` text DEFAULT NULL,
  `symbolique` text DEFAULT NULL,
  `symbolique_en` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `carte` varchar(255) DEFAULT NULL,
  `chiffre` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hihi`
--

INSERT INTO `hihi` (`id_hihi`, `nom`, `description`, `description_en`, `mythologie`, `mythologie_en`, `traits`, `traits_en`, `symbolique`, `symbolique_en`, `image`, `carte`, `chiffre`) VALUES
(1, 'Ulvoë', 'Description provisoire.', 'Provisional description.', NULL, NULL, 'Sagesse', 'Wisdom', NULL, NULL, 'img/hihi/ulvoe.png', 'img/cartes/ulvoe.png', 4),
(2, 'Ménaë', 'Description provisoire.', 'Provisional description.', NULL, NULL, 'Altruisme', 'Altruism', NULL, NULL, 'img/hihi/menae.png', 'img/cartes/menae.png', 2),
(3, 'Pizkë', 'Description provisoire.', 'Provisional description.', NULL, NULL, 'Espièglerie', 'Mischief', NULL, NULL, 'img/hihi/pizke.png', 'img/cartes/pizke.png', 3),
(4, 'Varrhë', 'Description provisoire.', 'Provisional description.', NULL, NULL, 'Passion', 'Passion', NULL, NULL, 'img/hihi/varrhe.png', 'img/cartes/varrhe.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

DROP TABLE IF EXISTS `question`;
CREATE TABLE `question` (
  `id_question` int(11) NOT NULL,
  `texte` text NOT NULL,
  `texte_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `ordre` int(11) NOT NULL CHECK (`ordre` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`id_question`, `texte`, `texte_en`, `image`, `ordre`) VALUES
(1, 'Il pleut à verse un dimanche après-midi. Tu…', 'It\'s pouring rain on a Sunday afternoon. You…', NULL, 1),
(2, 'Tu trouves une clé inconnue par terre dans la rue.', 'You find an unknown key on the ground in the street.', NULL, 2),
(3, 'Il est 2h du matin à une fête. On te trouve…', 'It\'s 2 a.m. at a party. You\'re found…', NULL, 3),
(4, 'Tu es transporté dans un centre commercial magique où tout est gratuit pendant 1 heure.', 'You\'re transported to a magical mall where everything is free for 1 hour.', NULL, 4),
(5, 'Ta plus grande peur ?', 'Your biggest fear?', NULL, 5),
(6, 'Tu manges une pizza avec ton ami. Il ne reste qu\'une part.', 'You\'re eating pizza with a friend. There\'s only one slice left.', NULL, 6),
(7, 'Quel est ton style de film préféré ?', 'What\'s your favourite kind of film?', NULL, 7),
(8, 'Si tu devais te réincarner en animal mythologique…', 'If you were reincarnated as a mythological creature…', NULL, 8),
(9, 'Place-toi dans la matrice.', 'Place yourself on the matrix.', NULL, 9);

-- --------------------------------------------------------

--
-- Table structure for table `reponse`
--

DROP TABLE IF EXISTS `reponse`;
CREATE TABLE `reponse` (
  `id_reponse` int(11) NOT NULL,
  `id_utilisateur` int(11) NOT NULL,
  `id_choix` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE `role` (
  `id_role` int(11) NOT NULL,
  `libelle` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id_role`, `libelle`) VALUES
(2, 'administrateur'),
(1, 'utilisateur');

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--

DROP TABLE IF EXISTS `utilisateur`;
CREATE TABLE `utilisateur` (
  `id_utilisateur` int(11) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL CHECK (`email` like '%_@_%._%'),
  `mot_de_passe` varchar(255) NOT NULL,
  `language` varchar(2) NOT NULL DEFAULT 'fr' CHECK (`language` in ('fr','en')),
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp(),
  `date_attribution` datetime DEFAULT NULL,
  `code_partage` varchar(32) DEFAULT NULL,
  `id_role` int(11) NOT NULL DEFAULT 1,
  `id_hihi` int(11) DEFAULT NULL,
  `revelation_vue` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `calcul`
--
ALTER TABLE `calcul`
  ADD PRIMARY KEY (`id_calcul`),
  ADD UNIQUE KEY `id_choix` (`id_choix`,`id_hihi`),
  ADD KEY `id_hihi` (`id_hihi`);

--
-- Indexes for table `choix`
--
ALTER TABLE `choix`
  ADD PRIMARY KEY (`id_choix`),
  ADD UNIQUE KEY `id_question` (`id_question`,`ordre`);

--
-- Indexes for table `hihi`
--
ALTER TABLE `hihi`
  ADD PRIMARY KEY (`id_hihi`),
  ADD UNIQUE KEY `nom` (`nom`),
  ADD UNIQUE KEY `chiffre` (`chiffre`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id_question`),
  ADD UNIQUE KEY `ordre` (`ordre`);

--
-- Indexes for table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`id_reponse`),
  ADD UNIQUE KEY `id_utilisateur` (`id_utilisateur`,`id_choix`),
  ADD KEY `id_choix` (`id_choix`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id_role`),
  ADD UNIQUE KEY `libelle` (`libelle`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id_utilisateur`),
  ADD UNIQUE KEY `pseudo` (`pseudo`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `code_partage` (`code_partage`),
  ADD KEY `id_role` (`id_role`),
  ADD KEY `id_hihi` (`id_hihi`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `calcul`
--
ALTER TABLE `calcul`
  MODIFY `id_calcul` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `choix`
--
ALTER TABLE `choix`
  MODIFY `id_choix` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hihi`
--
ALTER TABLE `hihi`
  MODIFY `id_hihi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `id_question` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reponse`
--
ALTER TABLE `reponse`
  MODIFY `id_reponse` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `calcul`
--
ALTER TABLE `calcul`
  ADD FOREIGN KEY (`id_hihi`) REFERENCES `hihi` (`id_hihi`) ON DELETE CASCADE,
  ADD FOREIGN KEY (`id_choix`) REFERENCES `choix` (`id_choix`) ON DELETE CASCADE;

--
-- Constraints for table `choix`
--
ALTER TABLE `choix`
  ADD FOREIGN KEY (`id_question`) REFERENCES `question` (`id_question`) ON DELETE CASCADE;

--
-- Constraints for table `reponse`
--
ALTER TABLE `reponse`
  ADD FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id_utilisateur`) ON DELETE CASCADE,
  ADD FOREIGN KEY (`id_choix`) REFERENCES `choix` (`id_choix`) ON DELETE CASCADE;

--
-- Constraints for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD FOREIGN KEY (`id_role`) REFERENCES `role` (`id_role`),
  ADD FOREIGN KEY (`id_hihi`) REFERENCES `hihi` (`id_hihi`) ON DELETE SET NULL;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
