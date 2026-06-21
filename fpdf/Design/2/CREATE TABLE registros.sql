CREATE TABLE registros (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_cadastrou VARCHAR(100) NOT NULL,
    falecido VARCHAR(150) NOT NULL,
    endereco VARCHAR(150),
    bairro VARCHAR(100),
    responsavel VARCHAR(150),
    telefone VARCHAR(30),
    capela VARCHAR(50) NOT NULL,
    funeraria VARCHAR(50),
    cemiterio VARCHAR(100),
    entrada TIME,
    saida TIME,
    pagamento VARCHAR(50),
    pago VARCHAR(50),
    situacao VARCHAR(50),
    data DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;