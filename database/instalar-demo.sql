-- Instalador para avaliacao local. Execute no cliente mariadb a partir da raiz do projeto.
-- A senha publica do administrador de demonstracao esta no README_DEMONSTRACAO.md.
CREATE DATABASE IF NOT EXISTS maison_rosee_demo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE maison_rosee_demo;

SOURCE database/schema.sql
SOURCE database/seed.sql

INSERT INTO usuarios (nome, email, password_hash, perfil)
VALUES ('Administrador Demo', 'admin@maison.test', '$2y$12$6Z1ab6iBKT7XxyQ1m0C/MudwC9AHuPdFZg0G/1QxksytMJ8sl1NEG', 'admin')
ON DUPLICATE KEY UPDATE id = id;
