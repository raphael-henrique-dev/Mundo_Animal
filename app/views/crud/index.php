<?php
/** @var string $entidade @var string $rota @var string $titulo @var string $rotuloSingular
 *  @var array $campos @var array $filtros @var array $linhas */
?>
<main class="container-fluid py-1">
    <div class="secoesEntidade">

        <!-- tabela + operações -->
        <section class="operacoesEntidade"
                 data-entity="<?= e($entidade) ?>"
                 data-url="<?= e($rota) ?>"
                 data-rotulo="<?= e($rotuloSingular) ?>"
                 data-campos="<?= e(json_encode($campos, JSON_UNESCAPED_UNICODE)) ?>">
            <div class="cabecalhoEntidade">
                <div>
                    <h2><?= e($titulo) ?></h2>
                    <p class="dicaSelecao mb-0">Selecione uma linha para consultar, alterar ou remover.</p>
                </div>
                <div class="acoesEntidade">
                    <button class="btn btn-danger rounded-pill" data-operation="cadastro"><i class="bi bi-plus-lg"></i> Cadastrar <?= e($rotuloSingular) ?></button>
                    <button class="btn btn-outline-danger rounded-pill" data-operation="consulta">Consultar</button>
                    <button class="btn btn-outline-danger rounded-pill" data-operation="alteração">Alterar</button>
                    <button class="btn btn-outline-danger rounded-pill" data-operation="remoção">Remover</button>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table tabelaEntidade align-middle">
                    <thead>
                        <tr><?php foreach ($campos as $c): ?><th><?= e($c['label']) ?></th><?php endforeach; ?></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($linhas as $l):
                            $valores = [];
                            foreach ($campos as $c) { $valores[$c['name']] = $l[$c['name']]; }
                        ?>
                        <tr data-id="<?= (int) $l['id'] ?>" data-valores="<?= e(json_encode($valores, JSON_UNESCAPED_UNICODE)) ?>">
                            <?php foreach ($campos as $c):
                                $bruto = $l[$c['exibir'] ?? $c['name']];
                                $texto = $c['type'] === 'date' ? dataBR($bruto) : $bruto;
                            ?>
                            <td><?= e($texto) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!$linhas): ?>
                <p class="text-muted mt-3 mb-0">Nenhum registro cadastrado.</p>
            <?php endif; ?>
        </section>

        <!-- relatório reaproveita o relatorio.js da parte 1 do trabalho, lendo as linhas da tabela acima) -->
        <section class="operacoesEntidade"
                 data-relatorio-entidade="<?= e($entidade) ?>"
                 data-relatorio-titulo="Relatório de <?= e(mb_strtolower($titulo)) ?>"
                 data-rotulo-total="registro(s)"
                 aria-labelledby="tituloRelatorio">
            <div class="cabecalhoEntidade">
                <div>
                    <h2 id="tituloRelatorio">Relatório de <?= e($titulo) ?></h2>
                    <p class="dicaSelecao mb-0">Aplique os filtros desejados e gere o relatório com base nos registros da tabela acima.</p>
                </div>
            </div>
            <form data-relatorio-form novalidate>
                <div class="row g-3">
                    <?php foreach ($filtros as $f): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="form-label small fw-semibold" for="<?= e($f['id']) ?>"><?= e($f['rotulo']) ?></label>
                        <?php if ($f['tipo'] === 'igual'): ?>
                            <select class="form-select" id="<?= e($f['id']) ?>" data-filtro="igual" data-coluna="<?= (int) $f['coluna'] ?>" data-opcao-todos="Todos">
                                <option value="">Todos</option>
                            </select>
                        <?php elseif ($f['tipo'] === 'texto'): ?>
                            <input type="text" class="form-control" id="<?= e($f['id']) ?>" placeholder="Parte do texto" data-filtro="texto" data-coluna="<?= (int) $f['coluna'] ?>">
                        <?php else: ?>
                            <input type="date" class="form-control" id="<?= e($f['id']) ?>" data-filtro="<?= e($f['tipo']) ?>" data-coluna="<?= (int) $f['coluna'] ?>">
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button type="submit" class="btn btn-danger rounded-pill"><i class="bi bi-file-earmark-bar-graph"></i> Gerar relatório</button>
                    <button type="button" class="btn btn-outline-danger rounded-pill d-none" data-relatorio-pdf><i class="bi bi-file-earmark-pdf"></i> Gerar PDF</button>
                </div>
            </form>
            <div class="mt-3" data-relatorio-aviso></div>
            <div class="mt-4 d-none" data-relatorio-resultado aria-live="polite">
                <div data-relatorio-tabela></div>
                <p class="fw-semibold mt-3 mb-0" data-relatorio-total></p>
            </div>
        </section>

    </div>
</main>
