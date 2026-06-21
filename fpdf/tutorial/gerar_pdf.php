<?php
header("Content-Type: text/plain; charset=UTF-8");
require("fpdf/fpdf.php");

/* ==========================
   FUNÇÃO PARA TEXTO (FPDF)
   ========================== */
function txt($texto) {
    return utf8_decode($texto);
}

/* ==========================
   CONEXÃO COM O BANCO
   ========================== */
$conn = new mysqli("localhost", "root", "", "falecidos");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Erro de conexão com o banco de dados.");
}

/* ==========================
   PARÂMETROS
   ========================== */
$tipo = $_GET["tipo"] ?? "";
$mes  = isset($_GET["mes"]) ? intval($_GET["mes"]) : null;
$ano  = isset($_GET["ano"]) ? intval($_GET["ano"]) : null;

/* ==========================
   SQL BASE
   ========================== */
function montarSQLBase($tipo, $mes, $ano) {

    switch ($tipo) {

        case "diario":
            return "
                FROM registros
                WHERE data = CURDATE()
                AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";

        case "semanal":
            return "
                FROM registros
                WHERE YEARWEEK(data, 1) = YEARWEEK(CURDATE(), 1)
                AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";

        case "mensal":
            if ($mes && $ano) {
                return "
                    FROM registros
                    WHERE MONTH(data) = $mes
                    AND YEAR(data) = $ano
                    AND situacao NOT IN ('Em Aberto', 'Cancelado')
                ";
            }
            return "
                FROM registros
                WHERE MONTH(data) = MONTH(CURDATE())
                AND YEAR(data) = YEAR(CURDATE())
                AND situacao NOT IN ('Em Aberto', 'Cancelado')
            ";

        default:
            die("Tipo inválido.");
    }
}

/* ==========================
   TOTAL
   ========================== */
function obterTotal($conn, $sqlBase, $pago) {

    $sql = "
        SELECT SUM(valor) AS total
        $sqlBase
        AND pago = '$pago'
    ";

    $res = $conn->query($sql);
    $row = $res->fetch_assoc();

    return $row["total"] ?? 0;
}

/* ==========================
   TÍTULO
   ========================== */
switch ($tipo) {
    case "diario":
        $tituloBase = "Relatório Diário";
        break;
    case "semanal":
        $tituloBase = "Relatório Semanal";
        break;
    case "mensal":
        $tituloBase = ($mes && $ano)
            ? "Relatório Mensal - $mes/$ano"
            : "Relatório Mensal (Atual)";
        break;
    default:
        die("Tipo inválido.");
}

/* ==========================
   GERAR PÁGINA
   ========================== */
function gerarPagina($pdf, $conn, $sql, $titulo, $total, $comEspecificacao = false) {

    $pdf->AddPage();

    // Cabeçalho
    $pdf->Image('logo.png', 10, 10, 25);
    $pdf->SetFont("Arial", "B", 16);
    $pdf->Cell(190, 10, txt("Associação Educadora São Francisco de Assis"), 0, 1, "C");

    $pdf->SetFont("Arial", "", 11);
    $pdf->Cell(190, 7, txt("Tv. Castelo Branco, 1541 - São Brás - Belém/PA"), 0, 1, "C");
    $pdf->Cell(190, 7, txt("Contato: (91) 3073-1504 / (91) 99327-7164"), 0, 1, "C");

    $pdf->Ln(5);
    $pdf->SetFont("Arial", "B", 14);
    $pdf->Cell(190, 10, txt($titulo), 0, 1, "C");
    $pdf->Ln(5);

    $res = $conn->query($sql);
    $pdf->SetFont("Arial", "", 11);

    if ($res->num_rows == 0) {
        $pdf->Cell(190, 10, txt("Nenhum registro encontrado."), 0, 1);
        return;
    }

    while ($row = $res->fetch_assoc()) {

        $linha =
            "Falecido: " . $row['falecido'] . " | " .
            "Data: {$row['data']} | " .
            "Origem: " . $row['pagamento'] . " | " .
            "Valor: R$ " . number_format($row['valor'], 2, ',', '.');

        $pdf->MultiCell(190, 7, txt($linha));

        // Linha de especificação (somente Espécie + PIX)
        if ($comEspecificacao) {
            $pdf->Ln(2);
            $pdf->SetFont("Arial", "I", 10);
            $pdf->Cell(40, 7, txt("Especificação:"), 0, 0);
            $pdf->Cell(150, 7, "______________________________________________", 0, 1);
            $pdf->SetFont("Arial", "", 11);
        }

        $pdf->Ln(2);
    }

    // Total
    $pdf->Ln(5);
    $pdf->SetFont("Arial", "B", 12);
    $pdf->Cell(
        190,
        10,
        txt("TOTAL: R$ ") . number_format($total, 2, ',', '.'),
        0,
        1,
        "R"
    );
}

/* ==========================
   PDF
   ========================== */
$pdf = new FPDF();
$sqlBase = montarSQLBase($tipo, $mes, $ano);

/* PIX */
$sqlPix   = "SELECT * $sqlBase AND pago = 'Pix'";
$totalPix = obterTotal($conn, $sqlBase, "Pix");
gerarPagina($pdf, $conn, $sqlPix, "$tituloBase - PIX", $totalPix);

/* ESPÉCIE */
$sqlEsp   = "SELECT * $sqlBase AND pago = 'Especie'";
$totalEsp = obterTotal($conn, $sqlBase, "Especie");
gerarPagina($pdf, $conn, $sqlEsp, "$tituloBase - Espécie", $totalEsp);

/* ESPÉCIE + PIX */
$sqlMisto   = "SELECT * $sqlBase AND pago = 'Combinado'";
$totalMisto = obterTotal($conn, $sqlBase, "Combinado");
gerarPagina(
    $pdf,
    $conn,
    $sqlMisto,
    "$tituloBase - Espécie + PIX",
    $totalMisto,
    true
);

/* SAÍDA */
$pdf->Output();
