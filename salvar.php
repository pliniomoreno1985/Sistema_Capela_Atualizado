<?php

header("Content-Type: text/plain; charset=UTF-8");

/* LER JSON */

$dadosRecebidos = file_get_contents("php://input");
$data = json_decode($dadosRecebidos, true);

if(!$data){
die("Erro: JSON inválido.");
}

/* TRATAMENTO DOS VALORES */

$valor_pix = floatval(str_replace(",",".",$data["valor_pix"]));
$valor_especie = floatval(str_replace(",",".",$data["valor_especie"]));

$valor_total = $valor_pix + $valor_especie;

/* BANCO */

$host="localhost";
$user="root";
$pass="";
$dbname="entrada";

$conn = new mysqli($host,$user,$pass);

$conn->set_charset("utf8mb4");

if($conn->connect_error){
die("Erro de conexão: ".$conn->connect_error);
}

/* CRIA BANCO */

$conn->query("
CREATE DATABASE IF NOT EXISTS $dbname
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci
");

$conn->select_db($dbname);

/* CRIA TABELA */

$sqlTabela="

CREATE TABLE IF NOT EXISTS registros(

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

usuario_cadastrou VARCHAR(100),
falecido VARCHAR(150),

endereco VARCHAR(150),
bairro VARCHAR(100),

responsavel VARCHAR(150),
telefone VARCHAR(30),

capela VARCHAR(50),
funeraria VARCHAR(100),
cemiterio VARCHAR(100),

entrada TIME,
saida TIME,

pagamento VARCHAR(50),
pago VARCHAR(50),
situacao VARCHAR(50),

valor_pix DECIMAL(10,2),
valor_especie DECIMAL(10,2),
valor_total DECIMAL(10,2),

data DATE,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB;

";

if(!$conn->query($sqlTabela)){
die("Erro ao criar tabela: ".$conn->error);
}

/* INSERT */

$stmt = $conn->prepare("

INSERT INTO registros(

usuario_cadastrou,
falecido,
endereco,
bairro,
responsavel,
telefone,
capela,
funeraria,
cemiterio,
entrada,
saida,
pagamento,
pago,
situacao,
valor_pix,
valor_especie,
valor_total,
data

)

VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)

");

$stmt->bind_param(

"ssssssssssssssddds",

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

$valor_pix,
$valor_especie,
$valor_total,

$data["data"]

);

if($stmt->execute()){

echo "Registro salvo com sucesso!\n";

echo "Pix: R$ ".number_format($valor_pix,2,",",".")."\n";

echo "Espécie: R$ ".number_format($valor_especie,2,",",".")."\n";

echo "Total: R$ ".number_format($valor_total,2,",",".");

}else{

echo "Erro ao salvar: ".$stmt->error;

}

$stmt->close();
$conn->close();

?>