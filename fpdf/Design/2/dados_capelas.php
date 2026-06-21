<?php
header("Content-Type: application/json; charset=UTF-8");
$conn = new mysqli("localhost","root","","falecidos");
if ($conn->connect_error) {
    echo json_encode(["error"=>"Conexão falhou"]); exit;
}

$sql = "
SELECT capela, COUNT(*) as total
FROM registros
WHERE data = CURDATE()
GROUP BY capela
";

$res = $conn->query($sql);

$labels = [];
$values = [];

while ($row = $res->fetch_assoc()) {
    $labels[] = $row["capela"];
    $values[] = intval($row["total"]);
}

echo json_encode([
    "labels"=>$labels,
    "values"=>$values
]);
?>
