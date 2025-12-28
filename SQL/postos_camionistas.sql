-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 18-Dez-2025 às 14:24
-- Versão do servidor: 8.0.44
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `postos_camionistas`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacoes`
--

CREATE TABLE `avaliacoes` (
  `id_avaliacao` int NOT NULL,
  `id_posto` int DEFAULT NULL,
  `id_utilizador` int DEFAULT NULL,
  `pontuacao` int DEFAULT NULL,
  `comentario` text,
  `data` datetime DEFAULT CURRENT_TIMESTAMP
) ;

-- --------------------------------------------------------

--
-- Estrutura da tabela `postos`
--

CREATE TABLE `postos` (
  `id_posto` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `morada` varchar(255) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `horarios` varchar(100) NOT NULL,
  `contacto` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `servicos_postos`
--

CREATE TABLE `servicos_postos` (
  `id_servico` int NOT NULL,
  `id_posto` int NOT NULL,
  `tipo_servico` varchar(100) NOT NULL,
  `descricao_servico` mediumtext
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `suporte_tickets`
--

CREATE TABLE `suporte_tickets` (
  `id_ticket` int NOT NULL,
  `id_utilizador` int NOT NULL,
  `assunto` varchar(255) NOT NULL,
  `mensagem` text NOT NULL,
  `status` enum('aberto','em andamento','fechado') DEFAULT 'aberto',
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `suporte_tickets`
--

INSERT INTO `suporte_tickets` (`id_ticket`, `id_utilizador`, `assunto`, `mensagem`, `status`, `data_criacao`) VALUES
(1, 6, 'simao', 'simao', 'aberto', '2025-12-18 13:22:41');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

CREATE TABLE `utilizadores` (
  `id_utilizador` int NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id_utilizador`, `nome`, `email`, `telefone`, `password`) VALUES
(4, 'simao', 'simao@gmail.com', '123456789', '5994471ABB01112AFCC18159F6CC74B4F511B99806DA59B3CAF5A9C173CACFC5'),
(5, 'gil', 'gileu@gmail.com', '123987456', '25F9B3AB7E7D3634A79EAB88D59A0B4592D42384900DFC10ECC481AF5B8DFD3D'),
(6, 'e', 'a@a.a', '123', '$2y$10$bs/5xvVB6r5BGJ2oSp7RNOc3P5jP45aMT3cda8FQsIrsKCLNqVXsS'),
(7, 'simao', 'simaocasafo@gmail.com', '914272505', '$2y$10$SZmGkTxNxnOKEp8YGaguc.WaJPbnYnFmIzN8O5a7cdNZcNX1AvXEO');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD PRIMARY KEY (`id_avaliacao`),
  ADD KEY `id_posto` (`id_posto`),
  ADD KEY `id_utilizador` (`id_utilizador`);

--
-- Índices para tabela `postos`
--
ALTER TABLE `postos`
  ADD PRIMARY KEY (`id_posto`);

--
-- Índices para tabela `servicos_postos`
--
ALTER TABLE `servicos_postos`
  ADD PRIMARY KEY (`id_servico`),
  ADD KEY `servicos_postos_ibfk_1` (`id_posto`);

--
-- Índices para tabela `suporte_tickets`
--
ALTER TABLE `suporte_tickets`
  ADD PRIMARY KEY (`id_ticket`),
  ADD KEY `id_utilizador` (`id_utilizador`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id_utilizador`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  MODIFY `id_avaliacao` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `postos`
--
ALTER TABLE `postos`
  MODIFY `id_posto` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `servicos_postos`
--
ALTER TABLE `servicos_postos`
  MODIFY `id_servico` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `suporte_tickets`
--
ALTER TABLE `suporte_tickets`
  MODIFY `id_ticket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id_utilizador` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `avaliacoes`
--
ALTER TABLE `avaliacoes`
  ADD CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`id_posto`) REFERENCES `postos` (`id_posto`),
  ADD CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`id_utilizador`) REFERENCES `utilizadores` (`id_utilizador`);

--
-- Limitadores para a tabela `servicos_postos`
--
ALTER TABLE `servicos_postos`
  ADD CONSTRAINT `servicos_postos_ibfk_1` FOREIGN KEY (`id_posto`) REFERENCES `postos` (`id_posto`);

--
-- Limitadores para a tabela `suporte_tickets`
--
ALTER TABLE `suporte_tickets`
  ADD CONSTRAINT `suporte_tickets_ibfk_1` FOREIGN KEY (`id_utilizador`) REFERENCES `utilizadores` (`id_utilizador`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
