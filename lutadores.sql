-- Banco de dados de instalação do projeto LutadoresUFC
-- Contém dados de exemplo de lutadores públicos do UFC.
CREATE DATABASE IF NOT EXISTS `lutadores` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `lutadores`;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01-Dez-2026 às 18:14
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `lutadores`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `lutadores`
--

CREATE TABLE `lutadores` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `apelido` varchar(100) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `idade` int(11) DEFAULT NULL,
  `altura` float DEFAULT NULL,
  `peso` float DEFAULT NULL,
  `categoria` varchar(50) DEFAULT NULL,
  `vitorias` int(11) DEFAULT 0,
  `derrotas` int(11) DEFAULT 0,
  `empates` int(11) DEFAULT 0,
  `campeao` tinyint(1) DEFAULT 0,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Extraindo dados da tabela `lutadores`
--

INSERT INTO `lutadores` (`id`, `nome`, `apelido`, `pais`, `idade`, `altura`, `peso`, `categoria`, `vitorias`, `derrotas`, `empates`, `campeao`, `foto`) VALUES
(2, 'Alexandre Pantoja', 'The Cannibal', 'Brasil', 35, 1.65, 57, 'Peso Mosca', 30, 5, 0, 1, 'uploads/692cd476db4c5.png'),
(3, 'Alex Pereira', 'Poatan', 'Brasil', 38, 1.93, 93, 'Peso Meio-Pesado', 13, 3, 0, 1, 'uploads/692cd466168df.png'),
(4, 'Ilia Topuria', 'El matador', 'Espanha', 28, 1.7, 70, 'Peso Leve', 17, 0, 0, 1, 'uploads/692cd45761039.png'),
(5, 'Charles Oliveira', 'Do Bronx', 'Brasil', 36, 1.78, 70, 'Peso Leve', 36, 11, 1, 0, 'uploads/692d7ee5b100d.png'),
(7, 'Carlos Prates', 'The Nightmare', 'Brasil', 32, 1.85, 77, 'Peso Meio-Médio', 23, 7, 0, 0, 'uploads/692cd9d73c2cc.png'),
(8, 'Merab Dvalishvili', 'The Machine', 'Geórgia', 34, 1.68, 61, 'Peso Galo', 21, 4, 0, 1, 'uploads/692d7fbe0d592.png'),
(9, 'Jean Silva', 'Lord', 'Brasil', 28, 1.7, 66, 'Peso Pena', 16, 3, 0, 0, 'uploads/692d803f92568.png'),
(10, 'Israel Adesanya', 'The Last Stylebender', 'Nigéria', 36, 1.93, 83, 'Peso Médio', 24, 5, 0, 0, 'uploads/692d80cf59e9a.png'),
(11, 'Ciryl Gane', 'Bon Gamin', 'França', 35, 1.93, 112, 'Peso Pesado', 13, 2, 1, 0, 'uploads/692d81dc6df98.png');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `lutadores`
--
ALTER TABLE `lutadores`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `lutadores`
--
ALTER TABLE `lutadores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
