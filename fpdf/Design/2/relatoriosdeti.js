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
                html = `<tr><td colspan="8">Nenhum registro encontrado</td></tr>`;
            } else {
                dados.forEach(r => {
                    html += `
                    <tr>
                        <td>${r.id}</td>
                        <td>${r.falecido}</td>
                        <td>${r.capela}</td>
                        <td>${r.data}</td>
                        <td>${r.entrada}</td>
                        <td>${r.saida}</td>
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
        ano: document.getElementById("filtroAno").value
    };

    if (!filtros.data && !filtros.capela && !filtros.falecido && !filtros.ano) {
        alert("Informe ao menos um filtro");
        return;
    }

    carregarDados(filtros, 1);
}

function limparFiltros() {
    document.getElementById("filtroData").value = "";
    document.getElementById("filtroCapela").value = "";
    document.getElementById("filtroFalecido").value = "";
    document.getElementById("filtroAno").value = "";
    document.getElementById("filtroMesAno").value = "";
    carregarDados({}, 1);
}

function getFiltrosAtuais() {
    return {
        data: document.getElementById("filtroData").value,
        capela: document.getElementById("filtroCapela").value,
        falecido: document.getElementById("filtroFalecido").value,
        ano: document.getElementById("filtroAno").value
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

carregarDados({}, 1);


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
