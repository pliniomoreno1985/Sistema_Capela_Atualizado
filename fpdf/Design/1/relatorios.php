<?php
require("fpdf/fpdf.php");

$conn = new mysqli("localhost", "root", "", "falecidos");

$tipo = $_GET["tipo"];

switch ($tipo) {

    case "diario":
        $sql = "SELECT * FROM registros WHERE data = CURDATE()";
        $titulo = "Relatorio Diario";
        break;

    case "semanal":
        $sql = "SELECT * FROM registros WHERE YEARWEEK(data) = YEARWEEK(CURDATE())";
        $titulo = "Relatorio Semanal";
        break;

    case "mensal":
        $sql = "SELECT * FROM registros WHERE MONTH(data) = MONTH(CURDATE())
                AND YEAR(data)=YEAR(CURDATE())";
        $titulo = "Relatorio Mensal";
        break;

    case "periodo":
        $dataInicio = $_GET["inicio"];
        $dataFim = $_GET["fim"];

        if (empty($dataInicio) || empty($dataFim)) {
            die("Datas inválidas.");
        }

        $sql = "SELECT * FROM registros 
                WHERE data BETWEEN '$dataInicio' AND '$dataFim'
                ORDER BY data ASC";

        $titulo = "Relatorio por Periodo ($dataInicio a $dataFim)";
        break;
}

$res = $conn->query($sql);

$pdf = new FPDF();
$pdf->AddPage();

// Cabeçalho
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(190, 10, "Associacao Educadora Sao Francisco de Assis", 0, 1, "C");
$pdf->SetFont("Arial", "", 12);
$pdf->Cell(190, 7, "Endereco: Tv. Castelo Branco, 1541 - Sao Bras - Belem/Pa - Contato: (91) 3037-1504", 0, 1, "C");

$pdf->Ln(5);
$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(190, 10, $titulo, 0, 1, "C");
$pdf->Ln(5);

$pdf->SetFont("Arial", "", 12);

if ($res->num_rows === 0) {
    $pdf->Cell(190, 10, "Nenhum registro encontrado.", 0, 1);
} else {
    while ($row = $res->fetch_assoc()) {

        $pdf->Cell(190, 8, "Falecido: " . $row["falecido"], 0, 1);
        $pdf->Cell(190, 8, "Capela: " . $row["capela"] . " | Data: " . $row["data"], 0, 1);
        $pdf->Cell(190, 8, "Pago: " . $row["pago"] . " | Pagamento: " . $row["pagamento"], 0, 1);
        $pdf->Cell(190, 8, "Responsavel: " . $row["responsavel"] . " | Telefone: " . $row["telefone"], 0, 1);

        $pdf->Ln(4);
    }
}

$pdf->Output();
