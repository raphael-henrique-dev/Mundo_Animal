(function () {
    // Os campos de cada entidade vêm do PHP em data-campos (definidos no controller)
    const rotulosOperacoes = { cadastro: "Cadastrar", consulta: "Consultar", "alteração": "Alterar", "remoção": "Remover" };
    const linhaSelecionada = new WeakMap(); // seção -> <tr> selecionada

    const esc = (t) => String(t ?? "").replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

    function campoHTML(c) {
        const obrigatorio = c.required !== false;
        const rotulo = `<label class="form-label" for="${c.name}">${esc(c.label)}${obrigatorio ? " *" : ""}</label>`;

        if (c.type === "select") {
            const opcoes = '<option value="">Selecione...</option>'
                + c.opcoes.map((o) => `<option value="${esc(o.valor)}">${esc(o.rotulo)}</option>`).join("");
            return `<div class="col-12 col-md-6">${rotulo}<select class="form-select" id="${c.name}" name="${c.name}" ${obrigatorio ? "required" : ""}>${opcoes}</select></div>`;
        }
        const extra = c.type === "number" ? ' step="any" min="0"' : "";
        return `<div class="col-12 col-md-6">${rotulo}<input class="form-control" id="${c.name}" name="${c.name}" type="${c.type}"${extra} ${obrigatorio ? "required" : ""}></div>`;
    }

    function prepararSecao(secao) {
        const botoes = ["consulta", "alteração", "remoção"]
            .map((op) => secao.querySelector(`[data-operation="${op}"]`)).filter(Boolean);
        botoes.forEach((b) => (b.disabled = true));

        secao.querySelectorAll("tbody tr[data-id]").forEach((linha) => {
            linha.tabIndex = 0;
            linha.setAttribute("role", "button");

            const selecionar = () => {
                secao.querySelectorAll("tbody tr").forEach((tr) => tr.classList.remove("linhaSelecionada"));
                linha.classList.add("linhaSelecionada");
                linhaSelecionada.set(secao, linha);
                botoes.forEach((b) => (b.disabled = false));
            };

            linha.addEventListener("click", selecionar);
            linha.addEventListener("keydown", (e) => {
                if (e.key === "Enter" || e.key === " ") { e.preventDefault(); selecionar(); }
            });
        });
    }

    async function abrirOperacao(secao, operacao) {
        const rotuloOperacao = rotulosOperacoes[operacao];
        if (!rotuloOperacao) return;

        const campos = JSON.parse(secao.dataset.campos);
        const base = secao.dataset.url;
        const rotuloEntidade = secao.dataset.rotulo;
        const linha = linhaSelecionada.get(secao);
        const usaLinha = operacao !== "cadastro";
        if (usaLinha && !linha) return;

        const id = linha?.dataset.id;
        const somenteLeitura = operacao === "consulta" || operacao === "remoção";

        const host = document.getElementById("aplicativoOperacao") || document.body.appendChild(Object.assign(document.createElement("div"), { id: "aplicativoOperacao" }));
        host.innerHTML = `
            <div class="modal fade" tabindex="-1" aria-labelledby="rotuloModalOperacao" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content modal-operacoes">
                        <div class="modal-header">
                            <div>
                                <span class="operacao-kicker">${rotuloOperacao}</span>
                                <h2 class="modal-title" id="rotuloModalOperacao">${rotuloOperacao} ${esc(rotuloEntidade)}</h2>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>
                        <form id="formularioOperacao" novalidate>
                            <div class="modal-body">
                                ${operacao === "remoção" ? '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>Esta ação não poderá ser desfeita.</div>' : ""}
                                <div data-erros></div>
                                <div class="row g-3">${campos.map(campoHTML).join("")}</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">${operacao === "consulta" ? "Fechar" : "Cancelar"}</button>
                                ${operacao === "consulta" ? "" : `<button type="submit" class="btn btn-danger rounded-pill px-4">${rotuloOperacao}</button>`}
                            </div>
                        </form>
                    </div>
                </div>
            </div>`;

        const elemento = host.querySelector(".modal");
        const form = host.querySelector("#formularioOperacao");
        const areaErros = host.querySelector("[data-erros]");

        if (usaLinha) {
            let valores = JSON.parse(linha.dataset.valores);
            if (operacao === "consulta") { // consulta vai buscar o registro no servidor
                try {
                    const r = await fetch(`${base}/${id}`);
                    const j = await r.json();
                    if (j.ok) valores = j.dados;
                } catch (_) { /* mantém os valores da linha */ }
            }
            campos.forEach((c) => {
                const el = form.querySelector(`#${c.name}`);
                el.value = valores[c.name] ?? "";
                if (somenteLeitura) el.disabled = true;
            });
        }

        function mostrarErro(mensagem) {
            areaErros.innerHTML = `<div class="alert alert-danger">${esc(mensagem)}</div>`;
        }

        form.addEventListener("submit", async (evento) => {
            evento.preventDefault();
            if (operacao === "cadastro" || operacao === "alteração") {
                if (!form.checkValidity()) { form.reportValidity(); return; }
            }

            const url = operacao === "cadastro" ? base
                : `${base}/${id}/${operacao === "alteração" ? "atualizar" : "remover"}`;

            try {
                const resposta = await fetch(url, { method: "POST", body: new FormData(form) });
                const json = await resposta.json();

                if (json.ok) { location.reload(); return; }

                if (json.erros) {
                    const rotulos = Object.fromEntries(campos.map((c) => [c.name, c.label]));
                    mostrarErro(Object.entries(json.erros).map(([k, m]) => `${rotulos[k] ?? k}: ${m}`).join(" | "));
                } else {
                    mostrarErro(json.mensagem || "Não foi possível concluir a operação.");
                }
            } catch (_) {
                mostrarErro("Falha de comunicação com o servidor.");
            }
        });

        const modal = new bootstrap.Modal(elemento);
        elemento.addEventListener("hidden.bs.modal", () => { modal.dispose(); host.innerHTML = ""; });
        modal.show();
    }

    document.addEventListener("click", (evento) => {
        const acionador = evento.target.closest("[data-operation]");
        if (!acionador) return;
        const secao = acionador.closest(".operacoesEntidade[data-entity]");
        if (secao) abrirOperacao(secao, acionador.dataset.operation);
    });

    document.querySelectorAll(".operacoesEntidade[data-entity]").forEach(prepararSecao);
})();
