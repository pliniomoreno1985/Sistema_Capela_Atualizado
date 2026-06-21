<?php
header("Content-Type: application/json; charset=UTF-8");

$dados = json_decode(file_get_contents("php://input"), true);

if (!$dados || !isset($dados["id"], $dados["pago"], $dados["situacao"])) {
    echo json_encode(["sucesso" => false, "erro" => "Dados inválidos"]);
    exit;
}

$conn = new mysqli("localhost", "root", "", "falecidos");

if ($conn->connect_error) {
    echo json_encode(["sucesso" => false, "erro" => $conn->connect_error]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE registros 
    SET pago = ?, situacao = ?
    WHERE id = ?
");

$stmt->bind_param(
    "ssi",
    $dados["pago"],
    $dados["situacao"],
    $dados["id"]
);

if ($stmt->execute()) {
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["sucesso" => false, "erro" => $stmt->error]);
}

$stmt->close();
$conn->close();
