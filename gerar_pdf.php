<?php
require("fpdf/fpdf.php");

/* ==========================
   CONEXÃO
   ========================== */
$conn = new mysqli("localhost", "root", "", "entrada");

if ($conn->connect_error) {
    die("Erro de conexão com banco.");
}

/* ==========================
   PARÂMETROS
   ========================== */
$tipo = $_GET["tipo"] ?? "";
$mes = isset($_GET["mes"]) ? intval($_GET["mes"]) : null;
$ano = isset($_GET["ano"]) ? intval($_GET["ano"]) : null;

/* ==========================
   SQL
   ========================== */
function montarSQL($tipo,$mes,$ano){

switch ($tipo){

case "diario":

return "SELECT * FROM registros
WHERE data = CURDATE()
AND pago <> 'Nao Pago'
AND situacao NOT IN ('Em Aberto','Cancelado')";

case "semanal":

return "SELECT * FROM registros
WHERE YEARWEEK(data,1)=YEARWEEK(CURDATE(),1)
AND pago <> 'Nao Pago'
AND situacao NOT IN ('Em Aberto','Cancelado')";

case "mensal":

if($mes && $ano){

return "SELECT * FROM registros
WHERE MONTH(data)=$mes
AND YEAR(data)=$ano
AND pago <> 'Nao Pago'
AND situacao NOT IN ('Em Aberto','Cancelado')";

}else{

return "SELECT * FROM registros
WHERE MONTH(data)=MONTH(CURDATE())
AND YEAR(data)=YEAR(CURDATE())
AND pago <> 'Nao Pago'
AND situacao NOT IN ('Em Aberto','Cancelado')";
}

default:
die("Tipo inválido");

}
}

$sql = montarSQL($tipo,$mes,$ano);
$result = $conn->query($sql);

/* ==========================
   TITULO DO RELATORIO
   ========================== */

$tituloRelatorio = "";

if($tipo == "diario"){

$dataHoje = date("d/m/Y");
$tituloRelatorio = "RELATORIO DIARIO DO DIA $dataHoje";

}
elseif($tipo == "semanal"){

$inicioSemana = date("d/m/Y", strtotime("monday this week"));
$fimSemana = date("d/m/Y", strtotime("sunday this week"));

$tituloRelatorio = "RELATORIO SEMANAL DO PERIODO $inicioSemana ATE $fimSemana";

}
elseif($tipo == "mensal"){

if($mes && $ano){

$inicioMes = date("d/m/Y", strtotime("$ano-$mes-01"));
$fimMes = date("d/m/Y", strtotime("last day of $ano-$mes"));

}else{

$inicioMes = date("d/m/Y", strtotime("first day of this month"));
$fimMes = date("d/m/Y", strtotime("last day of this month"));

}

$tituloRelatorio = "RELATORIO MENSAL DO PERIODO $inicioMes ATE $fimMes";

}

/* ==========================
   CLASSE PDF
   ========================== */

class PDF extends FPDF{

public $titulo;

function Header(){

/* LINHA LOGO + TITULO */

$this->SetFont("Arial","B",15);

/* LOGO */
$this->Cell(30,15,"",0,0);
$this->Image("logo.png",$this->GetX()-28,8,20);

/* TITULO */
$this->Cell(0,8,"Associacao Educadora Sao Francisco de Assis",0,1,"L");

/* ENDEREÇO */
$this->SetFont("Arial","",10);
$this->Cell(30,6,"",0,0);
$this->Cell(0,6,"Tv. Castelo Branco, 1541 - Sao Bras - Belem/PA",0,1,"L");

$this->Cell(30,6,"",0,0);
$this->Cell(0,6,"Contato: (91) 3073-1504 / (91) 99327-7164",0,1,"L");

$this->Ln(4);

/* TITULO RELATORIO */
$this->SetFont("Arial","B",12);
$this->Cell(0,8,$this->titulo,0,1,"C");

$this->Ln(3);

$this->cabecalhoTabela();

}

function cabecalhoTabela(){

$this->SetFont("Arial","B",9);

$this->Cell(15,8,"Num.",1,0,"C");
$this->Cell(60,8,"Responsavel",1,0,"C");
$this->Cell(30,8,"Data",1,0,"C");
$this->Cell(50,8,"Origem",1,0,"C");
$this->Cell(25,8,"Pix",1,0,"C");
$this->Cell(25,8,"Especie",1,0,"C");
$this->Cell(35,8,"Valor",1,1,"C");

}

function Footer(){

$this->SetY(-15);
$this->SetFont("Arial","I",8);
$this->Cell(0,10,"Pagina ".$this->PageNo()."/{nb}",0,0,"C");

}

}

/* ==========================
   PDF
   ========================== */

$pdf = new PDF("L","mm","A4");
$pdf->titulo = $tituloRelatorio;
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont("Arial","",9);

/* ==========================
   TOTAIS
   ========================== */

$totalPix = 0;
$totalEsp = 0;
$totalGeral = 0;

/* ==========================
   CONTADOR
   ========================== */

$numero = 1;

/* ==========================
   CORES ZEBRA
   ========================== */

$fill = false;

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

$pix = floatval($row["valor_pix"]);
$esp = floatval($row["valor_especie"]);

$totalPix += $pix;
$totalEsp += $esp;

$totalLinha = $pix + $esp;
$totalGeral += $totalLinha;

$pdf->SetFillColor(240,240,240);

$pdf->Cell(15,8,$numero,1,0,"C",$fill);
$pdf->Cell(60,8,$row["responsavel"],1,0,"L",$fill);
$pdf->Cell(30,8,date("d/m/Y",strtotime($row["data"])),1,0,"C",$fill);
$pdf->Cell(50,8,$row["pagamento"],1,0,"L",$fill);
$pdf->Cell(25,8,"R$ ".number_format($pix,2,",","."),1,0,"R",$fill);
$pdf->Cell(25,8,"R$ ".number_format($esp,2,",","."),1,0,"R",$fill);
$pdf->Cell(35,8,"R$ ".number_format($totalLinha,2,",","."),1,1,"R",$fill);

$numero++;
$fill = !$fill;

}

/* ==========================
   RESUMO GERAL
   ========================== */

$pdf->SetFont("Arial","B",10);
$pdf->SetFillColor(220,220,220);

$pdf->Cell(155,10,"RESUMO GERAL",1,0,"R",true);
$pdf->Cell(25,10,"R$ ".number_format($totalPix,2,",","."),1,0,"R",true);
$pdf->Cell(25,10,"R$ ".number_format($totalEsp,2,",","."),1,0,"R",true);
$pdf->Cell(35,10,"R$ ".number_format($totalGeral,2,",","."),1,1,"R",true);

}else{

$pdf->Cell(240,10,"Nenhum registro encontrado",1,1,"C");

}

$pdf->Output();

?>