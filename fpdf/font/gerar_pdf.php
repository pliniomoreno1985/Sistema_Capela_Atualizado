<?php
/**
 * ---------------------------------------------------------
 * Projeto: Sistema Web para Capela Mortuária dos Capuchinhos
 * Autor: Plínio Marinho de Oliveira
 * Cargo: Analista de Suporte em TI
 * Empresa: Associação Educadora São Francisco de Assis
 *
 * Tecnologias: PHP, MySQL, FPDF
 * ---------------------------------------------------------
 */

require("fpdf/fpdf.php");

/* ==========================
   CONEXÃO COM O BANCO
   ========================== */
$conn = new mysqli("localhost", "root", "", "falecidos");

if ($conn->connect_error) {
    die("Erro de conexão com o banco de dados.");
}

/* ==========================
   PARÂMETROS
   ========================== */
$tipo = $_GET["tipo"] ?? "";

$mes = isset($_GET["mes"]) ? intval($_GET["mes"]) : null;
$ano = isset($_GET["ano"]) ? intval($_GET["ano"]) : null;

/* ==========================
   FUNÇÃO BASE DO SQL
   ========================== */
function montarSQLBase($tipo, $mes, $ano) {

    switch ($tipo) {

        case "diario":
            return "
                FROM registros
                WHERE data = CURDATE()
                  AND pago <> 'Nao Pago'
                  AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";

        case "semanal":
            return "
                FROM registros
                WHERE YEARWEEK(data, 1) = YEARWEEK(CURDATE(), 1)
                  AND pago <> 'Nao Pago'
                  AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";

        case "mensal":
            if ($mes && $ano) {
                return "
                    FROM registros
                    WHERE MONTH(data) = $mes
                      AND YEAR(data) = $ano
                      AND pago <> 'Nao Pago'
                      AND situacao NOT IN ('Em Aberto', 'Cancelado')
                ";
            } else {
                return "
                    FROM registros
                    WHERE MONTH(data) = MONTH(CURDATE())
                      AND YEAR(data) = YEAR(CURDATE())
                      AND pago <> 'Nao Pago'
                      AND situacao NOT IN ('Em Aberto', 'Cancelado')
                ";
            }

        default:
            die("Tipo de relatório inválido.");
    }
}

/* ==========================
   FUNÇÃO PARA SOMAR VALORES
   ========================== */
function obterTotal($conn, $sqlBase, $formaPagamento) {

    $sql = "
        SELECT SUM(valor) AS total
        $sqlBase
        AND pago = '$formaPagamento'
    ";

    $res = $conn->query($sql);
    $row = $res->fetch_assoc();

    return $row["total"] ?? 0;
}

/* ==========================
   TÍTULO DO RELATÓRIO
   ========================== */
switch ($tipo) {
    case "diario":
        $tituloBase = "Relatorio Diario";
        break;

    case "semanal":
        $tituloBase = "Relatorio Semanal";
        break;

    case "mensal":
        $tituloBase = ($mes && $ano)
            ? "Relatorio Mensal - $mes/$ano"
            : "Relatorio Mensal (Atual)";
        break;

    default:
        die("Tipo inválido.");
}

/* ==========================
   FUNÇÃO PARA GERAR PÁGINA
   ========================== */
function gerarPagina($pdf, $conn, $sql, $tituloPagina, $formaPagamento, $total) {

    $pdf->AddPage();

    // Cabeçalho
    $pdf->Image('logo.png', 10, 10, 25);
    $pdf->SetFont("Arial", "B", 16);
    $pdf->Cell(190, 10, "Associacao Educadora Sao Francisco de Assis", 0, 1, "C");

    $pdf->SetFont("Arial", "", 11);
    $pdf->Cell(190, 7, "Endereco: Tv. Castelo Branco, 1541 - Sao Bras - Belem/PA", 0, 1, "C");
    $pdf->Cell(190, 7, "Contato: (91) 3073-1504 / (91) 99327-7164", 0, 1, "C");

    $pdf->Ln(5);

    $pdf->SetFont("Arial", "B", 14);
    $pdf->Cell(190, 10, $tituloPagina, 0, 1, "C");
    $pdf->Ln(5);

    // Consulta
    $res = $conn->query($sql);
    $pdf->SetFont("Arial", "", 11);

    if ($res->num_rows === 0) {
        $pdf->Cell(190, 10, "Nenhum registro encontrado.", 0, 1);
        return;
    }

    while ($row = $res->fetch_assoc()) {

        $linha =
            "Falecido: {$row['falecido']} | " .
            "Data: {$row['data']} | " .
            "Origem: {$row['pagamento']} | " .
            "Valor: R$ " . number_format($row['valor'], 2, ',', '.');

        $pdf->MultiCell(190, 7, $linha);
        $pdf->Ln(2);
    }

    // Total
    $pdf->Ln(5);
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(
        190,
        10,
        "TOTAL ($formaPagamento): R$ " . number_format($total, 2, ',', '.'),
        0,
        1,
        "R"
    );
}

/* ==========================
   INÍCIO DO PDF
   ========================== */
$pdf = new FPDF();

/* ==========================
   SQL BASE
   ========================== */
$sqlBase = montarSQLBase($tipo, $mes, $ano);

/* ==========================
   TOTAIS
   ========================== */
$totalPix = obterTotal($conn, $sqlBase, "Pix");
$totalEspecie = obterTotal($conn, $sqlBase, "Especie");

/* ==========================
   PÁGINA PIX
   ========================== */
$sqlPix = "SELECT * $sqlBase AND pago = 'Pix'";
gerarPagina(
    $pdf,
    $conn,
    $sqlPix,
    "$tituloBase - Pagamentos em PIX",
    "Pix",
    $totalPix
);

/* ==========================
   PÁGINA Especie
   ========================== */
$sqlEspecie = "SELECT * $sqlBase AND pago = 'Especie'";
gerarPagina(
    $pdf,
    $conn,
    $sqlEspecie,
    "$tituloBase - Pagamentos em Especie",
    "Especie",
    $totalEspecie
);

/* ==========================
   SAÍDA DO PDF
   ========================== */
$pdf->Output();
?>
