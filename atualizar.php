<?php

header("Content-Type: text/plain; charset=UTF-8");

$data = json_decode(file_get_contents("php://input"), true);

/* TRATAMENTO DOS VALORES */

$valor_pix = floatval(str_replace(",",".",$data["valor_pix"]));
$valor_especie = floatval(str_replace(",",".",$data["valor_especie"]));

$valor_total = $valor_pix + $valor_especie;

/* CONEXÃO */

$conn = new mysqli("localhost","root","","entrada");

if($conn->connect_error){
die("Erro de conexão: ".$conn->connect_error);
}

$conn->set_charset("utf8mb4");

/* UPDATE */

$stmt = $conn->prepare("

UPDATE registros SET

falecido=?,
endereco=?,
bairro=?,
responsavel=?,
telefone=?,
capela=?,
funeraria=?,
cemiterio=?,
entrada=?,
saida=?,
pagamento=?,
pago=?,
situacao=?,

valor_pix=?,
valor_especie=?,
valor_total=?,

data=?

WHERE id=?

");

$stmt->bind_param(

"sssssssssssssdddsi",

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

$data["data"],
$data["id"]

);

if($stmt->execute()){

echo "Registro atualizado com sucesso!\n";

echo "Pix: R$ ".number_format($valor_pix,2,",",".")."\n";
echo "Espécie: R$ ".number_format($valor_especie,2,",",".")."\n";
echo "Total: R$ ".number_format($valor_total,2,",",".");

}else{

echo "Erro ao atualizar: ".$stmt->error;

}

$stmt->close();
$conn->close();

?>b