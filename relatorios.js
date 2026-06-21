let paginaAtual = 1;
let filtrosAtuais = {};

/* VOLTAR MENU */
function voltarMenu(){
window.location.href="entrada.html";
}

/* CLASSE DA SITUAÇÃO */
function classeSituacao(s){

if(!s) return "";

s=s.toLowerCase();

if(s==="pago") return "situacao-pago";
if(s==="em aberto") return "situacao-aberto";
if(s==="cancelado") return "situacao-cancelado";

return "";
}

/* ÍCONE DA SITUAÇÃO */
function iconeSituacao(s){

if(!s) return "";

s=s.toLowerCase();

if(s==="pago") return "✔ Pago";
if(s==="em aberto") return "⏳ Em Aberto";
if(s==="cancelado") return "✖ Cancelado";

return s;
}

/* CARREGAR DADOS */

function carregarDados(filtros={},pagina=1){

paginaAtual=pagina;
filtros.pagina=pagina;

const params=new URLSearchParams(filtros);

fetch("listar.php?"+params.toString())

.then(res=>res.json())

.then(dados=>{

let html="";

if(!dados||dados.length===0){

html=`<tr><td colspan="10">Nenhum registro encontrado</td></tr>`;

}else{

dados.forEach(r=>{

html+=`
<tr>

<td>${r.id}</td>

<td>${r.falecido}</td>

<td>${r.capela}</td>

<td>${r.data}</td>

<td>${r.entrada ?? ""}</td>

<td>${r.saida ?? ""}</td>

<td>${r.telefone ?? ""}</td>

<td>${r.responsavel ?? ""}</td>

<td>${r.pago ?? ""}</td>

<td class="${classeSituacao(r.situacao)}">
${iconeSituacao(r.situacao)}
</td>

</tr>`;
});

}

document.getElementById("conteudoTabela").innerHTML=html;

})

.catch(err=>{
console.error(err);
alert("Erro ao carregar dados");
});

}

/* FILTRAR */

function filtrar(){

filtrosAtuais={

data:document.getElementById("filtroData").value,

capela:document.getElementById("filtroCapela").value,

falecido:document.getElementById("filtroFalecido").value,

situacao:document.getElementById("filtroSituacao").value

};

carregarDados(filtrosAtuais,1);

}

/* LIMPAR */

function limparFiltros(){

document.getElementById("filtroData").value="";
document.getElementById("filtroCapela").value="";
document.getElementById("filtroFalecido").value="";
document.getElementById("filtroSituacao").value="";
document.getElementById("filtroMesAno").value="";

filtrosAtuais={};

carregarDados({},1);

}

/* PDF */

function gerarPDF(tipo){

let url="gerar_pdf.php?tipo="+tipo;

if(tipo==="mensal"){

const mesAno=document.getElementById("filtroMesAno").value;

if(!mesAno){

alert("Selecione mês e ano");

return;

}

const [ano,mes]=mesAno.split("-");

url+=`&mes=${mes}&ano=${ano}`;

}

window.open(url,"_blank");

}

/* LOAD INICIAL */

window.onload=()=>{

const hoje=new Date().toISOString().split("T")[0];

document.getElementById("filtroData").value=hoje;

filtrosAtuais={data:hoje};

carregarDados(filtrosAtuais,1);

};