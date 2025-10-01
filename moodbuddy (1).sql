-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2025 at 01:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moodbuddy`
--

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `mood` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `link` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `mood`, `title`, `link`, `created_at`) VALUES
(1, 'happy', 'Bubble Pop', 'games/bubblepop.html', '2025-08-04 14:12:20');

-- --------------------------------------------------------

--
-- Table structure for table `memes`
--

CREATE TABLE `memes` (
  `id` int(11) NOT NULL,
  `mood` varchar(20) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `memes`
--

INSERT INTO `memes` (`id`, `mood`, `image`, `created_at`) VALUES
(1, 'happy', 'memes/happy1.jpg', '2025-08-04 14:12:01');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `mood` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `description` varchar(250) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` int(11) DEFAULT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Uncategorized'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `mood`, `title`, `image`, `link`, `description`, `created_at`, `price`, `category`) VALUES
(13, 'happy', 'Color Splash Mug', '1758321822_mugs.jpg', '', 'A funky ceramic mug that changes color when hot drinks are poured. Perfect for making mornings fun and cheerful.', '2025-09-19 22:43:42', 10, 'Energy'),
(14, 'happy', 'Emoji Cushion', '1758321874_cushion.jpg', '', 'A soft and comfy smiley face cushion that brightens up any room and gives instant happy vibes when hugged.', '2025-09-19 22:44:34', 12, 'Relaxation'),
(15, 'happy', 'Mini Bluetooth Speaker', '1758321943_mini-speaker.jpg', '', 'A pocket-sized but powerful speaker that plays upbeat music and turns any place into a party.', '2025-09-19 22:45:43', 20, 'Relaxation'),
(16, 'happy', 'Happy Quotes Journal', '1758322034_notebook.jpg', '', 'A cute journal filled with motivational and positive quotes — perfect for keeping your mood uplifted.', '2025-09-19 22:47:14', 5, 'Mindfulness'),
(17, 'happy', 'Customize Neon Light', '1758322209_neon-light.jpg', '', 'A personalized neon light that you can customize with your favorite word, name, or quote. Perfect for adding a glowing touch of happiness to your room, events, or workspace. Creates a fun, vibrant, and positive vibe that makes every corner shine with', '2025-09-19 22:50:09', 30, 'Decor'),
(18, 'happy', 'Candy Jar', '1758323415_candy-jar.jpg', '', 'A glass jar filled with colorful candies and lollipops — bringing back childhood happiness.', '2025-09-19 23:10:15', 20, 'Energy'),
(19, 'happy', 'Funny Faces T-shirts', '1758323500_t-shirt.jpg', '', 'A stylish funny cotton T-shirt printed with “Funny Faces” — perfect for casual wear.', '2025-09-19 23:11:40', 10, 'Self-Care'),
(20, 'happy', 'Cute Water Bottle', '1758324726_water-bottle.jpg', '', 'A gradient rainbow stainless steel water bottle that makes hydration fun and colorful.', '2025-09-19 23:32:06', 5, 'Self-Care'),
(21, 'happy', 'Mini Indoor Plant', '1758324780_indoor-plant.jpg', '', 'A cute little succulent plant in a decorative pot that adds freshness and positive energy to your space.', '2025-09-19 23:33:00', 10, 'Decor'),
(22, 'happy', 'Funny Keychains', '1758324864_keychains.jpg', '', 'A set of 3 smiley keychains to make your keys and bags look fun and cheerful.', '2025-09-19 23:34:24', 3, 'Mindfulness');

-- --------------------------------------------------------

--
-- Table structure for table `quotes`
--

CREATE TABLE `quotes` (
  `id` int(11) NOT NULL,
  `mood` varchar(20) NOT NULL,
  `quote_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quotes`
--

INSERT INTO `quotes` (`id`, `mood`, `quote_text`, `created_at`) VALUES
(1, 'happy', 'Smile, it makes people wonder what you’re up to.', '2025-08-04 14:11:29');

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL,
  `mood` varchar(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `singer` varchar(250) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`id`, `mood`, `title`, `singer`, `file_path`, `created_at`) VALUES
(2, 'anxious', 'Kahani Meri', 'Kaifi Khalil', '1756669078_Kahani Meri - Kaifi Khalil (pagalall.com).mp3', '2025-08-31 19:37:58'),
(3, 'happy', 'Soch Na Sake', 'Unknown', '1758357317_Soch Na Sake Airlift 128 Kbps.mp3', '2025-09-20 08:35:17'),
(4, 'happy', 'Meri Ashiqui', 'Maha Kanwal', '1758357350_Meri Aashiqui Aashiqui 2 128 Kbps (1).mp3', '2025-09-20 08:35:50'),
(5, 'happy', 'Tu Jhoom', 'Abida Parveen', '1758357382_Tu Jhoom Abida Parveen 128 Kbps.mp3', '2025-09-20 08:36:22'),
(6, 'happy', 'Jo Tum Mere Ho', 'Anuv Jain', '1758357427_Jo Tum Mere Ho Anuv Jain 128 Kbps.mp3', '2025-09-20 08:37:07'),
(7, 'sad', 'Lambiyaan Judaiyan', 'Bilal Saeed', '1758366178_Lambiya Judaiyan Bilal Saeed 128 Kbps.mp3', '2025-09-20 11:02:58'),
(8, 'sad', 'Tum Se Hi', 'Pritam, Mohit Chauhan', '1758366271_Tum Se Hi Jab We Met 128 Kbps (1).mp3', '2025-09-20 11:04:31'),
(9, 'sad', 'Karde Karam', 'Harish Verma', '1758366332_Karde Karam Harish Verma 128 Kbps.mp3', '2025-09-20 11:05:32'),
(10, 'happy', 'Malang Sajna', 'Sachet Tandon', '1758366406_Malang Sajna Sachet Tandon 128 Kbps.mp3', '2025-09-20 11:06:46'),
(11, 'happy', 'Oo Mahi ', 'Arijit Singh', '1758366466_O Maahi Dunki 128 Kbps (1).mp3', '2025-09-20 11:07:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `verify_token` varchar(64) NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `profile_photo`, `password`, `role`, `verify_token`, `is_verified`, `reset_token`, `reset_expires`, `created_at`) VALUES
(2, '', '', 'maha', 'maha@gmail.com', NULL, '$2y$10$7nXH7NOkUxa26lNREWzSU.c6NVMzGjeOGFUXc7OHJ/VGnMtlIWsZW', 'user', '', 0, NULL, NULL, '2025-08-26 03:32:58'),
(6, '', '', 'Mahi', 'mahi47@gmail.com', '1756415332_testimonial-3-3.jpg', '$2y$10$aw1J7MpTfRhKmgyPDwcZvemy1FBmEDBQMAMOHqN6d6gWgpQfUo6eq', 'admin', '', 0, NULL, NULL, '2025-08-26 03:32:58'),
(7, '', '', 'Mirha', 'mirha12@gmail.com', NULL, '$2y$10$y7G.x4v5EOgS3t6VM00OuuQ2jKqJVtQU7/LDsFkuska6kCS/jWY06', 'user', '', 0, NULL, NULL, '2025-08-28 01:16:37'),
(8, '', '', 'Umair Zaman', 'umair@gmail.com', '1756326019_avater-1-2.jpg', '$2y$10$fQSwvmFIw84bVxB2hzjXMuKmsgv5o999kEvxYKOhX4AVEaaCvVy46', 'user', '', 0, NULL, NULL, '2025-08-28 01:18:46'),
(10, 'Fatima', 'Amir', 'fatima', 'fatima@gmail.com', 'default.png', '$2y$10$TZnPNUCng4cHrL7jyrOmOuymDxOHS7k6vUupjvVU6CkPJrbtil6M6', 'user', '9fe267c6958e526c99abc09f238e8abfdcc22df9415b5ec3310264db465acb73', 0, NULL, NULL, '2025-09-17 10:39:38'),
(13, 'mood', 'buddy', 'moodbuddy', 'moodbuddy44@gmail.com', 'default.png', '$2y$10$vKqMMO8KDy/gjax.yNZqc.yEi7WDXTepOmBVz0/L65Fn9LkgCmZpe', 'user', '58a3433de0732001403dcd9fe0d66e1f44dab2a74ba2f9d1b84ed7c884fcc4a6', 0, NULL, NULL, '2025-09-17 17:07:40'),
(15, 'Maha', 'Kanwal', 'mahii', 'mskanwal47@gmail.com', '1758207972_team-img11.png', '$2y$10$PjPGfpc9etm56YpF6EiTR.PquwVOuMq.heJV03u.7XC/q4EbX7dqm', 'admin', '', 1, NULL, NULL, '2025-09-17 17:14:00'),
(16, 'Waniya', 'Mustafa', 'Waniya', 'waniya.mustafa75@gmail.com', '1758187425_team-img35.png', '$2y$10$hn539U5dv54wHvN/sJlBueI04ahOZbjkO0YtGxLuJISsB5ShLyeNC', 'user', '3fba7c965e34031bf1a59c01b86054704fb5fcb0449b42bdff567cb3f66a34fa', 0, NULL, NULL, '2025-09-18 14:23:45'),
(17, 'Sami', 'Malik', 'maliksami', 'maliksami6566@gmail.com', '1758187597_team-img9.png', '$2y$10$1hXpHRuxjjwmw7wCSWQjauWmXz6lbxvyTMNS.UoUt0kvoYiJoYmEy', 'user', '55cbf1ec073a66f3cc04184a70fa8fcb18cef074bac1ce9739f674a5ac495dfe', 0, NULL, NULL, '2025-09-18 14:26:37');

-- --------------------------------------------------------

--
-- Table structure for table `user_scores`
--

CREATE TABLE `user_scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `highscore` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `memes`
--
ALTER TABLE `memes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_scores`
--
ALTER TABLE `user_scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `memes`
--
ALTER TABLE `memes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_scores`
--
ALTER TABLE `user_scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_scores`
--
ALTER TABLE `user_scores`
  ADD CONSTRAINT `user_scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
