-- SQL schema to recreate the `credit` database for this project
-- Generated from code analysis of the PHP files in the project

CREATE DATABASE IF NOT EXISTS `credit` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `credit`;

-- Users table (used for login/register)
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `store_name` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Clients table
CREATE TABLE IF NOT EXISTS `client` (
  `id_client` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(100) NOT NULL,
  `prenom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `adrese` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `id_user` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id_client`),
  KEY `idx_client_id_user` (`id_user`),
  CONSTRAINT `fk_client_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Credits table (named `cridit` in code)
CREATE TABLE IF NOT EXISTS `cridit` (
  `id_cridit` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `date` DATE DEFAULT NULL,
  `note` TEXT DEFAULT NULL,
  PRIMARY KEY (`id_cridit`),
  KEY `idx_cridit_id_client` (`id_client`),
  CONSTRAINT `fk_cridit_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payments table (paiement)
CREATE TABLE IF NOT EXISTS `paiement` (
  `id_paiement` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` INT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `date` DATE DEFAULT NULL,
  PRIMARY KEY (`id_paiement`),
  KEY `idx_paiement_id_client` (`id_client`),
  CONSTRAINT `fk_paiement_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Example admin user (passwords are stored plaintext in the project's PHP code)
INSERT INTO `users` (`username`, `email`, `password`, `store_name`) VALUES
('admin','admin@example.com','admin123','My Store');

-- You can add sample clients/payments here if you want
-- INSERT INTO `client` (nom, prenom, email, adrese, phone, id_user) VALUES ('Dupont','Jean','jean@example.com','Rue 1','0600000000', 1);
-- INSERT INTO `cridit` (id_client, amount, date, note) VALUES (1, 1500.00, '2025-01-01', 'Premier credit');
-- INSERT INTO `paiement` (id_client, amount, date) VALUES (1, 200.00, '2025-02-01');
