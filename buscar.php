<?php
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost","root","","entrada");
$conn->set_charset("utf8mb4");

$id = intval($_GET["id"]);

$stmt = $conn->prepare("SELECT * FROM registros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode(["erro"=>"Registro não encontrado"]);
    exit;
}

echo json_encode($result->fetch_assoc());
