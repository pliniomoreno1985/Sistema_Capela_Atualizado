<?php
header("Content-Type: application/json; charset=UTF-8");


$conn = new mysqli("localhost", "root", "", "entrada");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    echo json_encode(["erro" => "Erro de conexão"]);
    exit;
}

$sql = "SELECT 
            id, 
            falecido, 
            capela, 
            data, 
            entrada, 
            saida, 
            telefone, 
            responsavel, 
            pago, 
            situacao, 
            valor_pix,
            valor_especie
        FROM registros
        WHERE 1=1";

$params = [];
$types  = "";

/* =========================
   FILTRO POR DATA
   ========================= */
if (!empty($_GET["data"])) {
    $sql .= " AND data = ?";
    $params[] = $_GET["data"];
    $types .= "s";
}

/* =========================
   FILTRO POR CAPELA
   ========================= */
if (!empty($_GET["capela"])) {
    $sql .= " AND capela = ?";
    $params[] = $_GET["capela"];
    $types .= "s";
}

/* =========================
   FILTRO POR FALECIDO (LIKE)
   ========================= */
if (!empty($_GET["falecido"])) {
    $sql .= " AND falecido LIKE ?";
    $params[] = "%" . $_GET["falecido"] . "%";
    $types .= "s";
}

/* =========================
   FILTRO POR SITUAÇÃO
   ========================= */
if (!empty($_GET["situacao"])) {
    $sql .= " AND situacao = ?";
    $params[] = $_GET["situacao"];
    $types .= "s";
}

/* =========================
   PAGINAÇÃO
   ========================= */
$pagina = isset($_GET["pagina"]) ? (int)$_GET["pagina"] : 1;
$limite = 20;
$offset = ($pagina - 1) * $limite;

$sql .= " ORDER BY data DESC, id DESC LIMIT ? OFFSET ?";
$params[] = $limite;
$params[] = $offset;
$types .= "ii";

/* =========================
   EXECUÇÃO
   ========================= */
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();

$res = $stmt->get_result();
$dados = [];

while ($row = $res->fetch_assoc()) {
    $dados[] = $row;
}

echo json_encode($dados);
