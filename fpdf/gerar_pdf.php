<?php
require("fpdf/fpdf.php");

$conn = new mysqli("localhost", "root", "", "falecidos");
$tipo = $_GET["tipo"];

// Receber mês/ano
$mes = isset($_GET["mes"]) ? intval($_GET["mes"]) : null;
$ano = isset($_GET["ano"]) ? intval($_GET["ano"]) : null;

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
        if ($mes && $ano) {
            $sql = "SELECT * FROM registros WHERE MONTH(data) = $mes AND YEAR(data) = $ano";
            $titulo = "Relatorio Mensal - $mes/$ano";
        } else {
            $sql = "SELECT * FROM registros WHERE MONTH(data) = MONTH(CURDATE()) AND YEAR(data)=YEAR(CURDATE())";
            $titulo = "Relatorio Mensal (Atual)";
        }
        break;

    default:
        die("Tipo inválido");
}

$res = $conn->query($sql);
$pdf = new FPDF();
$pdf->AddPage();

// Imagem e cabeçalho
$pdf->Image('logo.png', 10, 10, 25);
$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(190, 10, "Associacao Educadora Sao Francisco de Assis", 0, 1, "C");
$pdf->SetFont("Arial", "", 12);
$pdf->Cell(190, 7, "Endereco: Tv. Castelo Branco, 1541", 0, 1, "C");
$pdf->Cell(190, 7, "Bairro: Sao Bras - Belem/PA", 0, 1, "C");
$pdf->Cell(190, 7, "Contato: (91) 3073-1504 / (91)99327-7164", 0, 1, "C");
$pdf->Ln(5);

$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(190, 10, $titulo, 0, 1, "C");
$pdf->Ln(5);

$pdf->SetFont("Arial", "", 11);

if ($res->num_rows === 0) {
    $pdf->Cell(190, 10, "Nenhum registro encontrado.", 0, 1);
} else {
    while ($row = $res->fetch_assoc()) {
        $linha = 
            "Falecido: " . $row["falecido"] . " | " .
            "Data: " . $row["data"] . " | " .
            "Pagamento: " . $row["pagamento"] . " | " .
            "Situacao: " . $row["situacao"] . " | " .
            "Pago: " . $row["pago"];
        

        $pdf->MultiCell(190, 7, $linha, 0, "L");
        $pdf->Ln(2);
    }
}

$pdf->Output();
?>
