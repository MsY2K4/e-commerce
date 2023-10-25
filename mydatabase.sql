-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 25, 2023 at 05:23 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydatabase`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `user_id`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `blocked_client`
--

CREATE TABLE `blocked_client` (
  `id` int(11) NOT NULL,
  `u_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blocked_client`
--

INSERT INTO `blocked_client` (`id`, `u_id`) VALUES
(6, 13);

-- --------------------------------------------------------

--
-- Table structure for table `blocked_employee`
--

CREATE TABLE `blocked_employee` (
  `id` int(11) NOT NULL,
  `u_id` int(11) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blocked_employee`
--

INSERT INTO `blocked_employee` (`id`, `u_id`, `type`) VALUES
(6, 6, 'Staff'),
(8, 15, 'Manager');

-- --------------------------------------------------------

--
-- Table structure for table `checkout`
--

CREATE TABLE `checkout` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `operation_id` varchar(255) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'on progress',
  `added_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checkout`
--

INSERT INTO `checkout` (`id`, `full_name`, `email`, `address1`, `address2`, `date`, `operation_id`, `total_price`, `status`, `added_by`) VALUES
(11, 'younes moustaquim', 'moustaquimy@gmail.com', 'el jadida ezzohour 14', 'none', '2023-06-06 14:47:26', '647f46fe5436f', 12000.00, 'Completed', 7),
(12, 'younes moustaquim', 'moustaquimy@gmail.com', 'el jadida ezzohour 14', '', '2023-06-08 11:01:41', '6481b515b702a', 7890.00, 'Cancelled', 7),
(13, 'younes moustaquim', 'moustaquimy@gmail.com', 'el jadida ezzohour 14', '', '2023-06-08 18:20:39', '64821bf778b9e', 10990.00, 'Cancelled', 7),
(14, 'Younes mst', 'moustaquim.younes@ucd.ma', 'el jadida', '', '2023-06-14 09:33:55', '648989832c4cc', 40680.00, 'Completed', 6),
(15, 'Younes mst', 'moustaquim.younes@ucd.ma', 'el jadida', '', '2023-06-15 09:00:57', '648ad34982ec5', 10000.00, 'on progress', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `checkout_items`
--

CREATE TABLE `checkout_items` (
  `id` int(11) NOT NULL,
  `checkout_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `checkout_items`
--

INSERT INTO `checkout_items` (`id`, `checkout_id`, `product_id`, `quantity`) VALUES
(12, 11, 9, 1),
(13, 12, 14, 1),
(14, 13, 17, 1),
(15, 14, 18, 2),
(16, 14, 14, 4),
(17, 15, 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`client_id`, `user_id`) VALUES
(5, 7);

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `employee_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `image_url`, `name`, `price`, `quantity`, `description`) VALUES
(8, 'product_images/Stock de phosphate.jpg', 'Roche phosphatée', 10000.00, 1000000, 'La roche phosphatée est la source de tous les produits phosphatés. Elle est utilisée dans les engrais, l\'alimentation animale et les utilisations industrielles.'),
(9, 'product_images/Screenshot 2023-06-03 133206.png', 'ACIDE PHOSPHORIQUE PURIFIÉ', 12000.00, 1000, 'Utilisé dans l’industrie alimentaire\r\n (huiles, limonades, fromages, conserves, levures, sucre, eau alimentaire...) et autres industries \r\n(pharmacie, détergents, alimentation animale, traitement des métaux, textile, pigments ...)'),
(10, 'product_images/Screenshot 2023-06-03 133509.png', 'ACIDE PHOSPHORIQUE MARCHAND', 8900.00, 5500, 'L’Acide Phosphorique Marchand est un produit intermédiaire de la chaîne de valeur du phosphate. Il est utilisé pour la production d’engrais, de \r\ncompléments alimentaires pour animaux et pour des besoins industriels. Il peut aussi être appliqué directemen'),
(11, 'product_images/MAP 12-52v2_0.jpg', 'Mono-ammonium phosphate', 7000.00, 6000, 'Le Mono-Ammonium Phosphate (MAP) est un engrais binaire sous forme de complexe granulé. Soluble dans l\'eau, il se dissout rapidement pour libérer de l\'azote et du phosphate. Il a un pH de 5 et est composé de 11% d\'azote et 52% de phosphore.'),
(12, 'product_images/DAP STANDARDv2.jpg', 'Di-ammonium Phosphate', 12000.00, 5300, 'Grâce à sa teneur élevée en nutriments, le Di-Ammonium Phosphate (DAP) est notre engrais le plus populaire dans le monde. Il a un pH de 7,5 et est composé de 18% d\'azote et 46% de phosphore.'),
(13, 'product_images/TSP (1)_0.jpg', 'Triple super Phosphate', 7899.00, 45000, 'Avec une teneur en phosphate qui est la plus élevée de tous les engrais granulés sans azote, le Triple Super Phosphate (TSP) se dissout rapidement pour aider à une croissance rapide des plantes, surtout celles à besoins élevés en soufre. Il a un pH de 3 e'),
(14, 'product_images/Nutridrop lineup_0.png', 'NUTRIDROP® 12.61', 7890.00, 45120, 'Poudre cristalline fluide d’une blancheur pure, NUTRIDROP® 12.61 :\r\n\r\n*s’utilise pour la culture des légumes, fruits et fleurs sur les sols fertigués, serres, champs ouverts et vergers;\r\n*Est compatible avec tout système de fertigation (micro-irrigation, '),
(16, 'product_images/MS 1000kg 3_0.png', 'PHOSFEED®18', 15000.00, 58600, 'PHOSFEED®18 (ou phosphate bicalcique) est une source équilibrée de phosphore et de calcium. La texture micro-granulaire de PHOSFEED®18 lui permet de mieux se mélanger aux autres ingrédients, ce qui est très important dans la fabrication des aliments compo'),
(17, 'product_images/MS Packs PHOSFEED-21.png', 'PHOSFEED® 21', 10990.00, 9500, 'PHOSFEED®21 détient un niveau de digestibilité de 90,3%. C’est le plus haut niveau de digestibilité jamais enregistré pour un phosphate mono bicalcique.*'),
(18, 'product_images/MS Packs PHOSFEED-03_0.jpg', 'PHOSFEED® 22', 4560.00, 45036, 'PHOSFEED®22 est le nouveau phosphate monocalcique 22, développé pour répondre à la demande croissante de nos clients pour des formules plus concentrées en phosphore.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`) VALUES
(1, 'admin', 'admin'),
(6, 'yo', 'wxc'),
(7, 'azer123', '1230'),
(13, 'younes', 'yyy'),
(15, 'qsdf', 'qsdf');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `blocked_client`
--
ALTER TABLE `blocked_client`
  ADD PRIMARY KEY (`id`),
  ADD KEY `u_id` (`u_id`);

--
-- Indexes for table `blocked_employee`
--
ALTER TABLE `blocked_employee`
  ADD PRIMARY KEY (`id`),
  ADD KEY `u_id` (`u_id`);

--
-- Indexes for table `checkout`
--
ALTER TABLE `checkout`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `checkout_items`
--
ALTER TABLE `checkout_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `checkout_items_ibfk_1` (`checkout_id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`employee_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `checkout`
--
ALTER TABLE `checkout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `checkout_items`
--
ALTER TABLE `checkout_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `employee_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `blocked_client`
--
ALTER TABLE `blocked_client`
  ADD CONSTRAINT `blocked_client_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `blocked_employee`
--
ALTER TABLE `blocked_employee`
  ADD CONSTRAINT `blocked_employee_ibfk_1` FOREIGN KEY (`u_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `checkout_items`
--
ALTER TABLE `checkout_items`
  ADD CONSTRAINT `checkout_items_ibfk_1` FOREIGN KEY (`checkout_id`) REFERENCES `checkout` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `checkout_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`product_id`);

--
-- Constraints for table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `client_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
