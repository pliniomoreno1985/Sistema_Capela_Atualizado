<?php
require("fpdf/fpdf.php");

/* ==========================
   CONEXÃO COM O BANCO
   ========================== */
$conn = new mysqli("localhost", "root", "", "falecidos");

if ($conn->connect_error) {
    die("Erro de conexão");
}

/* ==========================
   PARÂMETROS
   ========================== */
$tipo = $_GET["tipo"] ?? "";

// Receber mês/ano (mensal)
$mes = isset($_GET["mes"]) ? intval($_GET["mes"]) : null;
$ano = isset($_GET["ano"]) ? intval($_GET["ano"]) : null;

/* ==========================
   DEFINIÇÃO DO SQL
   REGRAS FIXAS DO PDF:
   - NÃO mostrar: Pago = 'Nao Pago'
   - NÃO mostrar: Situacao = 'Em Aberto' ou 'Cancelado'
   ========================== */
switch ($tipo) {

    case "diario":
        $sql = "
            SELECT * FROM registros
            WHERE data = CURDATE()
              AND pago <> 'Nao Pago'
              AND situacao NOT IN ('Em Aberto', 'Cancelado')
        ";
        $titulo = "Relatorio Diario";
        break;

    case "semanal":
        $sql = "
            SELECT * FROM registros
            WHERE YEARWEEK(data) = YEARWEEK(CURDATE())
              AND pago <> 'Nao Pago'
              AND situacao NOT IN ('Em Aberto', 'Cancelado')
        ";
        $titulo = "Relatorio Semanal";
        break;

    case "mensal":
        if ($mes && $ano) {
            $sql = "
                SELECT * FROM registros
                WHERE MONTH(data) = $mes
                  AND YEAR(data) = $ano
                  AND pago <> 'Nao Pago'
                  AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";
            $titulo = "Relatorio Mensal - $mes/$ano";
        } else {
            $sql = "
                SELECT * FROM registros
                WHERE MONTH(data) = MONTH(CURDATE())
                  AND YEAR(data) = YEAR(CURDATE())
                  AND pago <> 'Nao Pago'
                  AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";
            $titulo = "Relatorio Mensal (Atual)";
        }
        break;

    default:
        die("Tipo inválido");
}

/* ==========================
   EXECUÇÃO DA QUERY
   ========================== */
$res = $conn->query($sql);

/* ==========================
   INÍCIO DO PDF
   ========================== */
$pdf = new FPDF();
$pdf->AddPage();

/* ==========================
   CABEÇALHO
   ========================== */
$pdf->Image('logo.png', 10, 10, 25);

$pdf->SetFont("Arial", "B", 16);
$pdf->Cell(190, 10, "Associacao Educadora Sao Francisco de Assis", 0, 1, "C");

$pdf->SetFont("Arial", "", 12);
$pdf->Cell(190, 7, "Endereco: Tv. Castelo Branco, 1541", 0, 1, "C");
$pdf->Cell(190, 7, "Bairro: Sao Bras - Belem/PA", 0, 1, "C");
$pdf->Cell(190, 7, "Contato: (91) 3073-1504 / (91) 99327-7164", 0, 1, "C");

$pdf->Ln(5);

$pdf->SetFont("Arial", "B", 14);
$pdf->Cell(190, 10, $titulo, 0, 1, "C");
$pdf->Ln(5);

/* ==========================
   CONTEÚDO
   ========================== */
$pdf->SetFont("Arial", "", 11);

if ($res->num_rows === 0) {

    $pdf->Cell(190, 10, "Nenhum registro encontrado.", 0, 1);

} else {

    while ($row = $res->fetch_assoc()) {

        $linha =
            "Falecido: " . $row["falecido"] . " | " .
            "Data: " . $row["data"] . " | " .
            "Capela: " . $row["capela"] . " | " .
            "Pagamento: " . $row["pago"] . " | " .
            "Situacao: " . $row["situacao"];

        $pdf->MultiCell(190, 7, $linha, 0, "L");
        $pdf->Ln(2);
    }
}

/* ==========================
   SAÍDA DO PDF
   ========================== */
$pdf->Output();
?>
