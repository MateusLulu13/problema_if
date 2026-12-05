CREATE DATABASE achados_perdidos;

USE achados_perdidos;

CREATE TABLE objetos (
    id INT NOT NULL AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    local VARCHAR(100) NOT NULL,
    data_encontrado DATE NOT NULL,
    situacao VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
);