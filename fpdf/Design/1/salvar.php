<?php
header("Content-Type: text/plain; charset=UTF-8");

/**
 * Lê o JSON enviado
 */
$dadosRecebidos = file_get_contents("php://input");
$data = json_decode($dadosRecebidos, true);

if (!$data) {
    die("Erro: JSON inválido.");
}

/**
 * CONFIGURAÇÃO DO BANCO
 */
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "falecidos";

/**
 * CONEXÃO COM O MYSQL
 */
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

/**
 * CRIA O BANCO SE NÃO EXISTIR
 */
$conn->query("
    CREATE DATABASE IF NOT EXISTS $dbname 
    CHARACTER SET utf8mb4 
    COLLATE utf8mb4_unicode_ci
");

/**
 * SELECIONA O BANCO
 */
$conn->select_db($dbname);

/**
 * CRIA A TABELA SE NÃO EXISTIR
 */
$sqlTabela = "
CREATE TABLE IF NOT EXISTS registros (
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
";

if (!$conn->query($sqlTabela)) {
    die("Erro ao criar tabela: " . $conn->error);
}

/**
 * PREPARE DO INSERT (SEM ID)
 */
$stmt = $conn->prepare("
    INSERT INTO registros
    (usuario_cadastrou, falecido, endereco, bairro, responsavel, telefone, capela, funeraria, cemiterio, entrada, saida, pagamento, pago, situacao, data)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    die("Erro no prepare: " . $conn->error);
}

/**
 * BIND DOS PARÂMETROS
 */
$stmt->bind_param(
    "ssssssssssssss",
    $data["usuario_cadastrou"],
    $data["falecido"],
    $data["endereco"],
    $data["bairro"],
    $data["responsavel"],
    $data["telefone"],
    $data["capela"],
    $data["funeraria"],
    $data["cemiterio"],
    $data["entrada"],
    $data["saida"],
    $data["pagamento"],
    $data["pago"],
    $data["situacao"],
    $data["data"]
);

/**
 * EXECUÇÃO
 */
if ($stmt->execute()) {
    echo "Registro salvo no MySQL com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

/**
 * FECHAMENTO
 */
$stmt->close();
$conn->close();
