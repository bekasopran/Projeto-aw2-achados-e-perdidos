CREATE DATABASE IF NOT EXISTS achados_perdidos;

USE achados_perdidos;

CREATE TABLE IF NOT EXISTS objetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objeto VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    local VARCHAR(100) NOT NULL,
    data DATE NOT NULL,
    foto VARCHAR(255),
    situacao VARCHAR(20) NOT NULL DEFAULT 'Encontrado'
);
