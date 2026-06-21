<?php
header("Content-Type: text/plain; charset=UTF-8");

// Receber JSON enviado
$dadosRecebidos = file_get_contents("php://input");
$data = json_decode($dadosRecebidos, true);

if (!$data) {
    die("Erro: JSON inválido.");
}

// CONFIGURAÇÃO BANCO
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "falecidos";

// Conectar ao MySQL
$conn = new mysqli($host, $user, $pass);

// Criar banco se não existir
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// Selecionar banco
$conn->select_db($dbname);

// Criar tabela se não existir
$sqlTabela = "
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
    data DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
$conn->query($sqlTabela);

$stmt = $conn->prepare("
INSERT INTO registros 
(id, usuario_cadastrou, falecido, endereco, bairro, responsavel, telefone, capela, funeraria, cemiterio, entrada, saida, pagamento, pago, data)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issssssssssssss",
    $data["id"],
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
    $data["data"]
);

if ($stmt->execute()) {
    echo "Registro salvo no MySQL com sucesso!";
} else {
    echo "Erro ao salvar: " . $stmt->error;
}

$stmt->close();
$conn->close();
