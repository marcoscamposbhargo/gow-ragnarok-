-- Banco do fa-site. Rode uma vez.
CREATE DATABASE IF NOT EXISTS gow_ragnarok
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gow_ragnarok;

CREATE TABLE IF NOT EXISTS usuarios (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(120) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  ddd         CHAR(2)      NOT NULL,
  celular     VARCHAR(9)   NOT NULL,
  estado      CHAR(2)      NOT NULL,
  cidade      VARCHAR(80)  NOT NULL,
  plataforma  ENUM('PS5','PS4','PC','NENHUMA') NOT NULL,
  criado_em   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  -- O banco e a ultima linha de defesa contra cadastro duplicado.
  UNIQUE KEY uniq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario da aplicacao: so o que precisa, nada de root.
-- CREATE USER 'app_gow'@'localhost' IDENTIFIED BY 'senha-forte';
-- GRANT SELECT, INSERT ON gow_ragnarok.usuarios TO 'app_gow'@'localhost';
