-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 18, 2025 at 08:36 AM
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
-- Database: `mini_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) NOT NULL,
  `title_book` varchar(255) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `year` int(10) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category_book` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title_book`, `author_name`, `year`, `description`, `category_book`) VALUES
(76, 'The Psychology of Money', 'Morgan Housel', 2020, 'Timeless lessons on wealth, greed, and happiness.', 'Non-Fiction (Finance)'),
(77, 'Harry Potter and the Sorcerer\'s Stone', 'J.K. Rowling', 1997, 'The initial journey of Harry Potter into the wizarding world.', 'Fantasy (Young Adult)'),
(78, 'The Great Gatsby', 'F. Scott Fitzgerald', 1925, 'A tale of wealth, love, and loss on the American East Coast in the 1920s.', 'Classic Fiction'),
(79, 'To Kill a Mockingbird', 'Harper Lee', 1960, 'A profound story of justice and prejudice in the American South.', 'Classic Fiction'),
(80, '1984', 'George Orwell', 1949, 'A chilling vision of a totalitarian future and the loss of individualism.', 'Dystopian'),
(81, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 2011, 'An exploration of the history of Homo Sapiens from the Stone Age to the 21st century.', 'Non-Fiction (History)'),
(82, 'Educated', 'Tara Westover', 2018, 'The inspiring story of a girl who overcame her survivalist family to attend college.', 'Memoir'),
(83, 'Where the Crawdads Sing', 'Delia Owens', 2018, 'A haunting coming-of-age story and a murder mystery set in the marshes of North Carolina.', 'Mystery / Literary Fiction'),
(84, 'The Hobbit', 'J.R.R. Tolkien', 1937, 'The adventure of Bilbo Baggins who sets out to win a share of treasure guarded by a dragon.', 'Fantasy'),
(85, 'The Secret History', 'Donna Tartt', 1992, 'A group of eccentric classics students at an elite New England college become entangled in a murder.', 'Literary Fiction'),
(86, 'Becoming', 'Michelle Obama', 2018, 'The intimate and powerful memoir by the former First Lady of the United States.', 'Memoir'),
(87, 'The Da Vinci Code', 'Dan Brown', 2003, 'A symbologist and a cryptologist solve a murder at the Louvre and uncover a historical conspiracy.', 'Thriller / Mystery'),
(88, 'The Lord of the Rings: The Fellowship of the Ring', 'J.R.R. Tolkien', 1954, 'The first book in the epic fantasy saga of Middle-earth.', 'Fantasy (Epic)'),
(89, 'Little Fires Everywhere', 'Celeste Ng', 2017, 'The intertwined fates of the picture-perfect Richardson family and an enigmatic mother and daughter.', 'Literary Fiction'),
(90, 'Good Omens', 'Terry Pratchett & Neil Gaiman', 1990, 'A humorous tale about an angel and a demon who team up to prevent the Apocalypse.', 'Fantasy / Humor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
