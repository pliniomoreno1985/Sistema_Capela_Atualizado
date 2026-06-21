1 - BANCO DE DADOS

CREATE DATABASE IF NOT EXISTS falecidos;
USE falecidos;

2 - TABELA DE DADOS
CREATE TABLE registros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_cadastrou VARCHAR(100) NOT NULL,
    falecido VARCHAR(150) NOT NULL,
    endereco VARCHAR(150),
    bairro VARCHAR(100),
    responsavel VARCHAR(150),
    telefone VARCHAR(20),
    capela VARCHAR(50) NOT NULL,
    funeraria VARCHAR(50),
    cemiterio VARCHAR(100),
    entrada TIME,
    saida TIME,
    pagamento ENUM('Pix','Dinheiro'),
    pago ENUM('Pix','Dinheiro','Nao Pago'),
    situacao ENUM('Em Aberto','Pago','Cancelado') NOT NULL DEFAULT 'Em Aberto',
    data DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_data (data),
    INDEX idx_capela (capela),
    INDEX idx_situacao (situacao),
    FULLTEXT INDEX idx_falecido_ft (falecido)
) ENGINE=InnoDB;
