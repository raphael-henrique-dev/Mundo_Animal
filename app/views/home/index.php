<?php /** @var array $totais */ ?>
<main class="container-fluid py-3">
    <h3 class="display-6 px-3 py-2"><strong>Menu de operações</strong></h3>
    <div class="row g-3">
        <?php foreach ($totais as $nome => $t): ?>
        <div class="col-12 col-sm-6 col-lg-3">
            <a href="<?= e($t['rota']) ?>" class="text-decoration-none text-dark">
                <section class="border border-dark rounded p-3 h-100 text-center d-flex flex-column justify-content-center align-items-center ">
                    <h2 class="h5 mt-2"><?= e($nome) ?></h2>
                    <p class="display-6 fw-bold mb-1"><?= (int) $t['qtd'] ?></p>
                    <p class="small text-muted mb-0">Clique aqui para ver as opções</p>
                </section>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</main>
