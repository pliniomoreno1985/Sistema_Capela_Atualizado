/**
 * ---------------------------------------------------------
 * Projeto: Sistema Web para Capela Mortuária dos Capuchinhos
 * Autor: Plínio Marinho de Oliveira
 * Cargo: Analista de Suporte em TI
 * Empresa: Associação Educadora São Francisco de Assis
 *
 * Descrição:
 * Sistema desenvolvido para gestão de velórios, controle
 * de pagamentos, relatórios e monitoramento de saídas.
 *
 * Tecnologias: PHP, MySQL, HTML, CSS, JavaScript
 *
 * Data de criação: 18/01/2026
 * Última modificação: 28/01/2026
 *
 * © 2026 Plínio Marinho de Oliveira. Todos os direitos reservados.
 * ---------------------------------------------------------
 */

let paginaAtual = 1;

function voltarMenu() {
    window.location.href = "entrada.html";
}

function carregarDados(filtros = {}, pagina = 1) {
    paginaAtual = pagina;
    filtros.pagina = pagina;

    const params = new URLSearchParams(filtros);

    fetch("listar.php?" + params.toString())
        .then(res => res.json())
        .then(dados => {
            let html = "";

            if (dados.length === 0) {
                html = `<tr><td colspan="10">Nenhum registro encontrado</td></tr>`;
            } else {
                dados.forEach(r => {
                    html += `
                    <tr>
                        <td>${r.id}</td>
                        <td>${r.falecido}</td>
                        <td>${r.capela}</td>
                        <td>${r.data}</td>
                        <td>${r.entrada}</td>

                        <!-- SAÍDA EDITÁVEL -->
                        <td>
                            <input 
                                type="time"
                                id="saida_${r.id}"
                                value="${r.saida ?? ''}"
                                onchange="editarSaida(${r.id})"
                            >
                        </td>

                        <td>${r.telefone}</td>
                        <td>${r.responsavel}</td>

                        <td>
                            <select onchange="editarStatus(${r.id})" id="pago_${r.id}">
                                <option value="Pix" ${r.pago === "Pix" ? "selected" : ""}>Pix</option>
                                <option value="Dinheiro" ${r.pago === "Dinheiro" ? "selected" : ""}>Dinheiro</option>
                                <option value="Nao Pago" ${r.pago === "Nao Pago" ? "selected" : ""}>Não Pago</option>
                            </select>
                        </td>

                        <td>
                            <select onchange="editarStatus(${r.id})" id="situacao_${r.id}">
                                <option value="Em Aberto" ${r.situacao === "Em Aberto" ? "selected" : ""}>Em Aberto</option>
                                <option value="Pago" ${r.situacao === "Pago" ? "selected" : ""}>Pago</option>
                                <option value="Cancelado" ${r.situacao === "Cancelado" ? "selected" : ""}>Cancelado</option>
                            </select>
                        </td>
                    </tr>`;
                });
            }

            document.getElementById("conteudoTabela").innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            alert("Erro ao carregar os dados");
        });
}

function filtrar() {
    const filtros = {
        data: document.getElementById("filtroData").value,
        capela: document.getElementById("filtroCapela").value,
        falecido: document.getElementById("filtroFalecido").value,
        situacao: document.getElementById("filtroSituacao").value
    };

    // ✅ CORREÇÃO: inclui o filtro SITUAÇÃO
    if (
        !filtros.data &&
        !filtros.capela &&
        !filtros.falecido &&
        !filtros.situacao
    ) {
        alert("Informe ao menos um filtro");
        return;
    }

    carregarDados(filtros, 1);
}

function limparFiltros() {
    document.getElementById("filtroData").value = "";
    document.getElementById("filtroCapela").value = "";
    document.getElementById("filtroFalecido").value = "";
    document.getElementById("filtroSituacao").value = "";
    document.getElementById("filtroMesAno").value = "";

    carregarDados({}, 1);
}

function getFiltrosAtuais() {
    return {
        data: document.getElementById("filtroData").value,
        capela: document.getElementById("filtroCapela").value,
        falecido: document.getElementById("filtroFalecido").value,
        situacao: document.getElementById("filtroSituacao").value
    };
}

function gerarPDF(tipo) {
    let url = "gerar_pdf.php?tipo=" + tipo;

    if (tipo === "mensal") {
        const mesAno = document.getElementById("filtroMesAno").value;
        if (!mesAno) {
            alert("Selecione mês e ano para relatório mensal.");
            return;
        }
        const [ano, mes] = mesAno.split("-");
        url += `&mes=${mes}&ano=${ano}`;
    }

    window.open(url, "_blank");
}

// 🔹 Carrega dados ao abrir a página
carregarDados({}, 1);

/* ===========================
   FUNÇÃO EXISTENTE (INALTERADA)
   =========================== */
function editarStatus(id) {
    const pago = document.getElementById(`pago_${id}`).value;
    const situacao = document.getElementById(`situacao_${id}`).value;

    fetch("editar_status.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            pago: pago,
            situacao: situacao
        })
    })
    .then(res => res.json())
    .then(resp => {
        if (!resp.sucesso) {
            alert("Erro ao atualizar registro");
            console.error(resp.erro);
        }
    })
    .catch(err => {
        alert("Erro de comunicação com o servidor");
        console.error(err);
    });
}

/* ===========================
   FUNÇÃO: EDITAR SAÍDA
   =========================== */
function editarSaida(id) {
    const saida = document.getElementById(`saida_${id}`).value;

    fetch("editar_saida.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            id: id,
            saida: saida
        })
    })
    .then(res => res.json())
    .then(resp => {
        if (!resp.sucesso) {
            alert("Erro ao atualizar saída");
            console.error(resp.erro);
        }
    })
    .catch(err => {
        alert("Erro de comunicação com o servidor");
        console.error(err);
    });
}
