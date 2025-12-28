<?php
require_once 'db.php';

// SQL para criar a tabela suporte_tickets
$sql = "CREATE TABLE IF NOT EXISTS `suporte_tickets` (
  `id_ticket` INT NOT NULL AUTO_INCREMENT,
  `id_utilizador` INT NOT NULL,
  `assunto` VARCHAR(255) NOT NULL,
  `mensagem` TEXT NOT NULL,
  `status` ENUM('aberto','em andamento','fechado') DEFAULT 'aberto',
  `data_criacao` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_ticket`),
  FOREIGN KEY (`id_utilizador`) REFERENCES `utilizadores`(`id_utilizador`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if ($conn->query($sql) === TRUE) {
    echo "Tabela 'suporte_tickets' criada com sucesso!";
} else {
    echo "Erro ao criar tabela: " . $conn->error;
}

$conn->close();
