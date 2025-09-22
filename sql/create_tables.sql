-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : database
-- Généré le : lun. 08 juil. 2024 à 13:48
-- Version du serveur : 10.6.15-MariaDB-1:10.6.15+maria~ubu2004
-- Version de PHP : 8.2.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `php`
--

-- --------------------------------------------------------

--
-- Structure de la table `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `authorId` int(11) NOT NULL,
  `message` text NOT NULL,
  `state` enum('TO_MODERATE','ACCEPTED','REJECTED','') NOT NULL DEFAULT 'TO_MODERATE',
  `createAt` datetime NOT NULL,
  `postId` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `experiencepro`
--

CREATE TABLE `experiencepro` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `period` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `experiencepro`
--

INSERT INTO `experiencepro` (`id`, `title`, `company`, `period`, `description`) VALUES
(1, 'Apprenti informatique', 'Walter Pool', 'Septembre 2023 - Maintenant', 'Gestion de parc informatique et developpement en mode projet de solutions d\'automatisation des processus métiers.'),
(2, 'Stagiaire', 'Exxelia', '15 Décembre 2019 - 22 Décembre 2029', 'Observation de tâches managériales, application de protocoles afin d\'apprendre les bases de la vie en entreprise.');

-- --------------------------------------------------------

--
-- Structure de la table `file`
--

CREATE TABLE `file` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `type` varchar(100) NOT NULL,
  `size` int(50) NOT NULL,
  `createAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `file`
--

INSERT INTO `file` (`id`, `name`, `link`, `type`, `size`, `createAt`) VALUES
(5, 'Rendu_5.pdf', '/file-manager/1acb947fbb1ebcb4fa9d4a7486551455.pdf', 'pdf', 48406, '2024-07-07 00:52:07'),
(6, 'Rendu_1.md', '/file-manager/021e6b59ed93b05c78a9de17453c950c.md', 'md', 4762, '2024-07-07 00:53:13');

-- --------------------------------------------------------

--
-- Structure de la table `post`
--

CREATE TABLE `post` (
  `id` int(11) NOT NULL,
  `title` varchar(128) NOT NULL,
  `content` text NOT NULL,
  `summary` varchar(500) NOT NULL,
  `createAt` datetime NOT NULL DEFAULT current_timestamp(),
  `tag` varchar(20) NOT NULL DEFAULT '',
  `authorId` int(11) NOT NULL DEFAULT 1,
  `viewCount` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `post`
--

INSERT INTO `post` (`id`, `title`, `content`, `summary`, `createAt`, `tag`, `authorId`, `viewCount`) VALUES
(1, 'Hello World', '# Pallorem reiectura dabant fertur gratulor finem datis\r\n\r\n[![App Platorm](https://doimages.nyc3.cdn.digitaloceanspaces.com/002Blog/0-BLOG-BANNERS/app_platform.png)](https://www.digitalocean.com/products/app-platform)\r\n\r\n## Sic fugant omne esse salignis suarum da\r\n\r\nLorem markdownum vultus vultus; viam plumbo: finem ira! Laborem deos saetis\r\nproxima Zetesque habemus conpellat aliter? Cum et corpusque verba, ne aurea\r\nDulichiae brevis tellus ignescere voce. **Caecisque acer virgineo** tingui\r\ncupidine, visa officio iphis mihi defenditur opem penatis erat duplicataque.\r\n\r\nEodem omnes pelagi, illa raptam area vale colores, ibi. Inter aut Mutinae adiit.\r\n\r\n## Minis salutet conplevit prosiluit campus Aeolidis at\r\n\r\nEt [via qua matrem](http://crines.org/nullo). Fortunaque femina, pervenientia\r\nquia et, inde coercet. Anguibus tum denum luce, ora, caestibus aristas at\r\nlaniarat pectus Argos erat pondere [reddere](http://deditvidet.net/dixit)\r\nEuphrates quid. Iuvencae haerent quam, libidine et Phoebo edidit. Est nisi enim\r\nomnibus et tacito, etiam terga tenuisse resonat, paene.\r\n\r\n1. Dolores dolentem atque est passim ut posses\r\n2. Laudibus in generis simul\r\n3. Tela lasso ebiberant\r\n4. Motu atque\r\n5. Nec sit barbam\r\n\r\n## Esse admotumque eatque despectus praeter parte\r\n\r\nMixtos et metu parvi quaedam fuerant colitur sinit potentum servatos; et, tam\r\nferuntur omnia caput. Procul commissaque gentis. Inde magna et ullus, postulat\r\nignes gravet laetos.\r\n\r\nMore sub audis interius morsu prima columnae bimari, postquam conplexi vidit.\r\nVeluti ex latitavimus nubila templa dextera nulloque putat: enim texit devexo!\r\nNunc coniunx velamina **vellera tuos ventoque** tenebit, veneris frena\r\n*exemplumque* audet fervoribus atque doleo, urbs. Decus ubi est canes munere,\r\nper albus scopulo tanti levarit falcata frondibus quod obmutuit, fluviumque\r\ncapillis super huc.\r\n\r\n## Tales populum flores hoc continuo meum solent\r\n\r\nIlle iuga ut cum fulminis sequens aetas diverso paene ex saltus. Contempto dique\r\nnarrat flammas abdidit tenet vocor voces cum singultantem, et longa. Tauri natis\r\norbem sic urbes linguaque *timentia viridi indicat*, vana tempora, sibi.\r\n\r\nEt longo requiem narrat humumque et atria nec Diomede notam hastile in. Iuvenes\r\ncontendisse manibus pericula iubent, vixque ora, hoc! Rasa nobis bellum\r\nrecingitur rura essent habebant summas servatae matertera neque sustinet\r\nsurrexere, Cinyra coniugis patulis rapit pro ultima.', 'Hello World', '2024-06-24 10:00:00', 'Hello World', 1, 1);

-- --------------------------------------------------------

--
-- Structure de la table `project`
--

CREATE TABLE `project` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `imagePath` varchar(255) NOT NULL,
  `comment` text NOT NULL,
  `projectLink` varchar(255) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `project`
--

INSERT INTO `project` (`id`, `name`, `imagePath`, `comment`, `projectLink`) VALUES
(1, 'CryptoManager', '/assets/img/btc.jpg', 'Dans ce projet, je me suis donné la tâche de faire un site au complet permettant de gérer son portefeuille de cryptomonnaies et de monnaies de façon fictive. Dans cet objectif, j\'ai instauré un système de connexion afin que chaque utilisateur puisse avoir et gérer son propre portefeuille. Une fois connecté au compte créé, la valeur des monnaies se met à jour toute seule grâce à une API permettant d\'obtenir les valeurs des cryptomonnaies et des monnaies et indique combien on a gagné ou perdu par rapport au dollar. ', 'https://gitlab.com/DamienReichhart/zyracryptomanager'),
(3, 'ZyraSync', '/assets/img/zyrasync.jpg', 'Ce projet partait d\'une besoin chez de nombreux particulier qu\'est la lecture medias à distance sur tous les appareils possibles. En partant de cela, j\'ai réalisé une application Flask qui m\'a permis de régler ce problème et d\'apprndre de nombreuses choses en tant que premier projet conséquent mis en place', 'https://gitlab.com/DamienReichhart/zyrasync'),
(4, 'Portfolio-V1', '/assets/img/portfoliov1.jpg', 'L\'objectif de ce projet était de réaliser un portfolio entièrement en ligne, uniquement avec du HTML, du CSS et du JavaScript sans utiliser aucun Framework ni aucune aide. Dans ce projet, j\'ai commencé par créer une charte graphique, puis le contenu que je mettrai dans le portfolio dans un fichier markdown (.md), ensuite j\'ai réalisé la maquette de ce site dans le logiciel Figma. Et j\'ai fini par réaliser le code de ce portfolio.', 'https://gitlab.com/Damien-Reic/cci-sio23-portfolio-reichhartdamien'),
(5, 'Portfolio-V3', '/assets/img/portfoliov3.jpg', 'Ce projet avait pour objectif de renforcer nos compétences en gestion de projet, en utilisant GitLab pour la planification et le suivi de version. Nous avons également mis en place un environnement de développement professionnel pour PHP, et réécrit notre portfolio en y intégrant un outil de veille technologique. Ce projet m\'a permis de développer une autonomie accrue et une maîtrise approfondie des outils de développement et de documentation.', 'https://gitlab.com/Damien-Reic/cci-sio23-portfolio-reichhartdamien'),
(10, 'MicroblogFlask', '/assets/img/blog.jpg', 'L\'objectif de ce projet est surtout de créer un site proposant des systèmes d\'authentification et d\'algorithmie permettant de générer un fil d\'actualité pour plusieurs utilisateurs', 'https://gitlab.com/DamienReichhart/zyramicroblogflask'),
(11, 'ZyraSecurity', '/assets/img/zyrasecurity.jpg', 'Ce projet partait d\'une besoin chez de nombreux entreprises de petite taille, qui n\'ont pas les moyens de se payer un service de sécurité informatique conséquent. Cet outil que j\'ai développé automatise des tests de sécurité sur le réseau local, et permet de détecter des failles de sécurité, et de les corriger.', 'https://gitlab.com/DamienReichhart/zyrasecurity');

-- --------------------------------------------------------

--
-- Structure de la table `share`
--

CREATE TABLE `share` (
  `id` int(11) NOT NULL,
  `postId` int(11) NOT NULL,
  `imageLink` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `share`
--

INSERT INTO `share` (`id`, `postId`, `imageLink`) VALUES
(1, 1, 'https://hcti.io/v1/image/d6428244-5013-4f68-9a49-29ac86e44429'),
(2, 1, 'https://hcti.io/v1/image/d6428244-5013-4f68-9a49-29ac86e44429'),
(3, 1, 'https://hcti.io/v1/image/d6428244-5013-4f68-9a49-29ac86e44429'),
(4, 1, 'https://hcti.io/v1/image/d6428244-5013-4f68-9a49-29ac86e44429'),
(5, 1, 'https://hcti.io/v1/image/d6428244-5013-4f68-9a49-29ac86e44429'),
(6, 1, 'https://hcti.io/v1/image/cfe6dbdb-fc32-4819-a0cf-9334f7121ed4'),
(7, 7, 'https://hcti.io/v1/image/9cc05d5c-f090-4714-a147-7b5411664ca3'),
(8, 7, 'https://hcti.io/v1/image/cfe6dbdb-fc32-4819-a0cf-9334f7121ed4');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `pseudo` varchar(50) NOT NULL,
  `email` varchar(1024) NOT NULL,
  `password` varchar(128) NOT NULL,
  `lastConnection` datetime DEFAULT NULL,
  `role` enum('ROLE_VISITOR','ROLE_MODERATOR','ROLE_EDITOR','ROLE_ADMIN') NOT NULL DEFAULT 'ROLE_VISITOR'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `pseudo`, `email`, `password`, `lastConnection`, `role`) VALUES
(1, 'REICHHART Damien', 'damien5.reichh@gmail.com', '$2y$10$8/R.DzK.PfbPUFXrKzPwK.0JJy95ZjaL3rJeXg4uxfI8x3QYBlB.K', NULL, 'ROLE_ADMIN');

-- --------------------------------------------------------

--
-- Structure de la table `view`
--

CREATE TABLE `view` (
  `id` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sessionId` varchar(255) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `agent` text NOT NULL,
  `createAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `view`
--

INSERT INTO `view` (`id`, `url`, `sessionId`, `ip`, `agent`, `createAt`) VALUES
(215, '/filemanager', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:09'),
(216, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:10'),
(217, '/file-manager/021e6b59ed93b05c78a9de17453c950c.md', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:11'),
(218, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:12'),
(219, '/user/login', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:16'),
(220, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:17'),
(221, '/user/login', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:33'),
(222, '/Post', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:34'),
(223, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:34'),
(224, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:34'),
(225, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:10:35'),
(226, '/Post', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:16:34'),
(227, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:16:35'),
(228, '/Post', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:30'),
(229, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:31'),
(230, '/admi', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:37'),
(231, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:37'),
(232, '/admin', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:46'),
(233, '/favicon.ico', '8ef645948f9223a08d6f560e4e053140', '172.18.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:21:46'),
(234, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:45:41'),
(235, '/admin', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:45:54'),
(236, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:45:55'),
(237, '/admin', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:46:04'),
(238, '/Post', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:46:05'),
(239, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:46:05'),
(240, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:46:05'),
(241, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:46:06'),
(242, '/admin', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:00'),
(243, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:01'),
(244, '/post/show/1', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:02'),
(245, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:03'),
(246, '/admin', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:03'),
(247, '/favicon.ico', '1c04b54b62691f3b4e2ca168114bcfdf', '172.21.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36', '2024-07-08 13:48:04');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `authorIndex` (`authorId`);

--
-- Index pour la table `experiencepro`
--
ALTER TABLE `experiencepro`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `file`
--
ALTER TABLE `file`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `post`
--
ALTER TABLE `post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `authorId` (`authorId`);

--
-- Index pour la table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `share`
--
ALTER TABLE `share`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `view`
--
ALTER TABLE `view`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `experiencepro`
--
ALTER TABLE `experiencepro`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `file`
--
ALTER TABLE `file`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `post`
--
ALTER TABLE `post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `project`
--
ALTER TABLE `project`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `share`
--
ALTER TABLE `share`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `view`
--
ALTER TABLE `view`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=248;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `post`
--
ALTER TABLE `post`
  ADD CONSTRAINT `post_ibfk_1` FOREIGN KEY (`authorId`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
