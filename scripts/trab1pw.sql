-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06-Dez-2021 às 17:14
-- Versão do servidor: 10.4.18-MariaDB
-- versão do PHP: 8.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `trab1pw`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL COMMENT 'primary key',
  `genre` varchar(255) DEFAULT NULL COMMENT 'Genre'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Genres table';

--
-- Extraindo dados da tabela `genres`
--

INSERT INTO `genres` (`id`, `genre`) VALUES
(1, 'Comedy'),
(2, 'Fantasy'),
(3, 'Crime'),
(4, 'Drama'),
(5, 'Music'),
(6, 'Adventure'),
(7, 'History'),
(8, 'Thriller'),
(9, 'Animation'),
(10, 'Family'),
(11, 'Mystery'),
(12, 'Biography'),
(13, 'Action'),
(14, 'Film-Noir'),
(15, 'Romance'),
(16, 'Sci-Fi'),
(17, 'War'),
(18, 'Western'),
(19, 'Horror'),
(20, 'Musical'),
(21, 'Sport');

-- --------------------------------------------------------

--
-- Estrutura da tabela `movies`
--

CREATE TABLE `movies` (
  `id` int(11) NOT NULL COMMENT 'primary key',
  `title` varchar(255) DEFAULT NULL COMMENT 'Title',
  `imdb_rating` varchar(255) DEFAULT NULL COMMENT 'IMDb rating',
  `release_year` varchar(255) DEFAULT NULL COMMENT 'Release Info: year',
  `genres_id` int(11) DEFAULT NULL COMMENT 'FK to genres',
  `imagem` varchar(400) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COMMENT='Movie table';

--
-- Extraindo dados da tabela `movies`
--

INSERT INTO `movies` (`id`, `title`, `imdb_rating`, `release_year`, `genres_id`, `imagem`) VALUES
(1, 'Jumanji', '7.0', '1995', 6, '20474449.jpg'),
(2, 'Jumanji: Welcome to the Jungle', '6.9', '2017', 13, 'Jumanji_Welcome_to_the_Jungle.jpg'),
(3, 'The Maze Runner', '6.8', '2014', 13, 'mz.jpg'),
(4, 'The Martian', '8.0', '2015', 6, 'themar.jpg'),
(5, 'Coco', '8.4', '2017', 9, 'Coco-286070381-large.jpg'),
(6, 'Knowing', '6.2', '2009', 13, 'knowing.jpg'),
(7, 'The Village', '6.5', '2004', 4, 'village.jpg'),
(8, 'Alien', '8.4', '1979', 19, 'allien.jpg'),
(9, 'Harry Potter: Talismãs da morte', '7', '2007', 2, 'hp.jpg'),
(123213125, 'Codigo Da Vinci', '7', '2006', 7, 'CDV.jpg');

-- --------------------------------------------------------

--
-- Estrutura da tabela `user`
--

CREATE TABLE `user` (
  `iduser` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `admin` char(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Extraindo dados da tabela `user`
--

INSERT INTO `user` (`iduser`, `password`, `nome`, `admin`) VALUES
('joao', '123', '', ''),
('leonardo', '123', '', ''),
('tppw', '123', 'Admin', '1'),
('utilizador', '123', '', '');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `genres_id` (`genres_id`);

--
-- Índices para tabela `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`iduser`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'primary key', AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `movies`
--
ALTER TABLE `movies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'primary key', AUTO_INCREMENT=2147483648;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_ibfk_1` FOREIGN KEY (`genres_id`) REFERENCES `genres` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
