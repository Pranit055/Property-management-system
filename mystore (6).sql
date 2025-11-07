-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2025 at 05:34 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mystore`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `product_id` int(100) NOT NULL,
  `ip_address` varchar(200) NOT NULL,
  `quantity` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`product_id`, `ip_address`, `quantity`) VALUES
(7, '::1', 6);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'CHIPS & SNACKS'),
(2, 'DAIRY PRODUCTS'),
(3, 'RICE and FLOURS'),
(4, 'PULSES/DALS'),
(5, 'OILS'),
(6, 'SPICES AND NUTS'),
(7, 'TOILETRIES'),
(8, 'POOJA ITEMS'),
(9, 'COLD DRINKS'),
(10, 'BUSCUITS'),
(11, 'OTHER INGREDIENTS');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(25) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `description` varchar(200) NOT NULL,
  `product_keywords` varchar(200) NOT NULL,
  `category_id` int(11) NOT NULL,
  `product_image` varchar(200) NOT NULL,
  `Product_price` varchar(200) NOT NULL,
  `Product_unit` varchar(200) NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `description`, `product_keywords`, `category_id`, `product_image`, `Product_price`, `Product_unit`, `date`, `status`) VALUES
(1, 'Sugar', 'Sugar is a sweet, crystalline substance derived mainly from sugarcane or sugar beets. It\'s commonly used to sweeten foods and beverages and also plays a role in food preservation and texture. ', 'Sugar', 3, 'Storing-Sugar.jpg', '40$', '1kg', '2025-04-16 14:17:51', 'true'),
(2, 'Tea', 'Discover the perfect blend of tradition and taste with our premium teas, offering bold black, calming green, and soothing herbal flavors—carefully sourced to bring warmth and wellness to every cup.', 'Premium tea  Organic tea leaves  Black tea  Green tea  Herbal tea  Loose leaf tea  Natural tea blends  Caffeine-free tea  Relaxing tea  Wellness tea  Gourmet tea', 6, 'parivar-family-blend-tea', '30$', '1kg', '2025-04-16 14:56:32', 'true'),
(3, 'Basmati rice', 'Fragrant and long-grained, our premium Basmati rice is naturally aged and perfect for biryanis, pilafs, and everyday meals', 'Basmati rice', 3, 'Basmati-rice.jpg', '80$', '1kg', '2025-04-16 19:01:18', 'true'),
(4, 'Coca-cola ', 'Coca-Cola is a classic, refreshing soft drink with a bold, bubbly taste loved worldwide', 'coca-cola ', 9, 'coca cola drink.jpg', '20$', '1pcs', '2025-04-17 03:44:57', 'true'),
(5, 'sting cold drinks', 'Sting is a bold, electrifying energy drink with a sharp, tangy bite that instantly powers you up', 'sting ', 9, 'sting cold drink.png', '20$', '1pcs', '2025-04-17 03:51:46', 'true'),
(6, 'Sprite', 'Sprite is a crisp, lemon-lime flavored soda that delivers a refreshing burst of cool, citrusy fizz.', 'sprite', 9, 'sprite-cold-drink.jpg', '20$', '1pcs', '2025-04-17 03:54:07', 'true'),
(7, 'Mazza', 'Maaza is a rich, smooth mango drink that captures the sweet, tropical taste of ripe mangoes in every sip.', 'Mazza', 9, 'maaza-cold drink.jpg', '20$', '1pcs', '2025-04-17 03:56:17', 'true'),
(8, 'bourbon', 'Bourbon is a classic chocolate cream-filled biscuit with a crunchy bite and a rich, indulgent cocoa flavor', 'bourbon', 10, 'Bourbon.jpeg', '10$', '1pcs', '2025-04-17 04:07:58', 'true'),
(9, 'Parle-g', 'Parle-G is a nostalgic, mildly sweet biscuit with a crisp texture and wholesome wheat flavor loved across generations.', ' parle-g', 10, 'Parle-g.jpg', '10$', '1 pcs', '2025-04-17 04:10:55', 'true'),
(10, 'Good Day', 'Good Day is a delightfully crunchy biscuit loaded with nuts and a buttery sweetness that brightens every bite.', 'good day', 10, 'Good Day.jpeg', '10$', '1pcs', '2025-04-17 04:20:19', 'true'),
(11, 'Kurkure', 'Kurkure is a crunchy, spicy snack with a burst of masaledar flavor that delivers a punch in every bite.', 'kurkure', 1, 'kurkure.jpg', '10$', '1pcs', '2025-04-17 04:25:55', 'true'),
(14, ' Kissan-mixed-fruit-jam', 'A sweet, thick spread made from fruit and sugar, typically used on bread or pastries.', 'jam', 11, 'kissan-mixed-fruit-jam.jpg', '40', '1 kg', '2025-04-18 11:52:27', 'true'),
(15, 'Clove', 'Clove is a warm, aromatic spice made from dried flower buds, known for its intense flavor and medicinal properties.', 'clove', 6, 'clove-(loung).webp', '30', '1 kg', '2025-04-18 11:56:23', 'true');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `user_ip` varchar(50) NOT NULL,
  `mobile_number` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `email`, `password`, `image`, `user_ip`, `mobile_number`, `address`) VALUES
(1, 'vedant', 'vedant123@gmail.com', '123456', 'customer1.png', '::1', '5432457689', 'satara'),
(3, 'Riddhi', 'riddhi54@gmail.com', 'plmnko', 'customer1.png', '::1', '5432457689', 'pune'),
(4, 'vinayak', 'vinayak32@gmail.com', '1234567', 'customer4.png', '::1', '5434695409', 'medha'),
(6, 'pratik', 'india123@gmail.com', 'pra1234', 'customer2.png', '::1', '9802457684', 'vai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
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
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(25) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
