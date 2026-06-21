<?php
header("Content-Type: application/json; charset=UTF-8");
$conn = new mysqli("localhost", "root", "", "falecidos");

if ($conn->connect_error) {
    echo json_encode(["erro" => "Erro de conexão"]);
    exit;
}

$sql = "SELECT id, falecido, capela, data, entrada, saida, telefone, responsavel, pago, situacao
        FROM registros
        WHERE 1=1";

$params = [];
$types = "";

// 🔎 Filtros
if (!empty($_GET["data"])) {
    $sql .= " AND data = ?";
    $params[] = $_GET["data"];
    $types .= "s";
}

if (!empty($_GET["capela"])) {
    $sql .= " AND capela = ?";
    $params[] = $_GET["capela"];
    $types .= "s";
}

if (!empty($_GET["falecido"])) {
    $sql .= " AND falecido LIKE ?";
    $params[] = "%" . $_GET["falecido"] . "%";
    $types .= "s";
}

if (!empty($_GET["ano"])) {
    $sql .= " AND data BETWEEN ? AND ?";
    $params[] = $_GET["ano"] . "-01-01";
    $params[] = $_GET["ano"] . "-12-31";
    $types .= "ss";
}

// Paginação
$pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
$limite = 20;
$offset = ($pagina - 1) * $limite;

$sql .= " ORDER BY data DESC, id DESC LIMIT ? OFFSET ?";
$params[] = $limite;
$params[] = $offset;
$types .= "ii";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

$res = $stmt->get_result();
$dados = [];

while ($row = $res->fetch_assoc()) {
    $dados[] = $row;
}

echo json_encode($dados);
?>
