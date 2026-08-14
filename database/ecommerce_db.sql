SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `ecommerce_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ecommerce_db`;

CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `tipo_utilizador` ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  `morada` VARCHAR(255) DEFAULT NULL,
  `telefone` VARCHAR(30) DEFAULT NULL,
  `data_registo` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nome` VARCHAR(150) NOT NULL,
  `descricao` TEXT,
  `preco` DECIMAL(10,2) NOT NULL,
  `imagem` VARCHAR(255) DEFAULT NULL,
  `stock` INT NOT NULL DEFAULT 0,
  `categoria_id` INT DEFAULT NULL,
  FOREIGN KEY (`categoria_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `data` DATETIME NOT NULL,
  `estado` ENUM('pendente','processamento','enviado','entregue','cancelado') NOT NULL DEFAULT 'pendente',
  `morada_envio` VARCHAR(255) NOT NULL,
  `telefone_envio` VARCHAR(30) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantidade` INT NOT NULL,
  `preco_unitario` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`nome`) VALUES
('Eletrónica'),
('Vestuário'),
('Casa e Jardim'),
('Desporto');

INSERT INTO `products` (`nome`, `descricao`, `preco`, `imagem`, `stock`, `categoria_id`) VALUES
('Auscultadores Bluetooth', 'Auscultadores sem fios com cancelamento de ruído.', 49.99, 'assets/img/auscultadores.png', 25, 1),
('Smartwatch Fit', 'Relógio inteligente com monitor de atividade física.', 89.90, 'assets/img/smartwatch.png', 15, 1),
('T-shirt Algodão', 'T-shirt básica 100% algodão, várias cores.', 14.50, 'assets/img/tshirt.png', 50, 2),
('Casaco Impermeável', 'Casaco corta-vento e impermeável para exterior.', 59.90, 'assets/img/casaco.png', 20, 2),
('Conjunto de Panelas', 'Conjunto de 5 panelas antiaderentes.', 74.99, 'assets/img/panelas.png', 10, 3),
('Luminária de Mesa LED', 'Luminária LED regulável para escritório.', 22.90, 'assets/img/luminaria.png', 30, 3),
('Bola de Futebol', 'Bola de futebol tamanho oficial.', 19.99, 'assets/img/bola_futebol.png', 40, 4),
('Tapete de Yoga', 'Tapete antiderrapante para yoga e fitness.', 17.50, 'assets/img/tapete_yoga.png', 35, 4);

INSERT INTO `users` (`nome`, `email`, `password`, `tipo_utilizador`) VALUES
('Administrador', 'admin@lojaonline.pt', '$2b$10$2BbyqVVPuswhZ4UnHNwY5ujGgYEVGfbDdUDofU0PeQV5g9HbR/WSq', 'admin');

COMMIT;
