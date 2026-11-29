<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="icon" href="/assets/favicon.ico" type="image/x-icon">
    <title><?= e($titulo ?? 'Mundo Animal') ?> - Mundo Animal</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-u1OknCvxWvY5kfmNBILK2hRnQC3Pr17a+RTT6rIHI7NnikvbZlHgTPOOmMi466C8" crossorigin="anonymous"></script>
    <script defer src="/assets/modal.js"></script>
    <script defer src="/assets/relatorio.js"></script>

    <!-- card header / titulo -->
    <div class="container-fluid p-0">
        <div class="card w-full bg-danger border border-dark border-0 rounded-0 text-light my-0">
            <div class="card-body d-flex justify-content-between align-items-center position-relative">
                <div class="text-center w-100">
                    <a href="/" class="text-decoration-none text-light">
                        <h1 class="card-title">Mundo Animal</h1>
                        <p class="card-text mb-0">O melhor lugar para cuidar do seu pet!</p>
                    </a>
                </div>
                <div id="logo" class="position-absolute top-50 start-0 translate-middle-y px-5">
                    <a href="/" class="text-decoration-none text-light" aria-label="Logo Mundo Animal">
                        <img src="/assets/logo.webp" alt="Logo Mundo Animal" class="img-fluid" style="max-height: 80px;">
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- menu de navegacao -->
    <nav class="navbar navbar-light fundoPersonalizado border-end border-bottom border-0" aria-label="Navegacao principal">
        <div class="container-fluid flex-column">
            <button class="navbar-toggler mx-auto border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuNavegacao" aria-controls="menuNavegacao" aria-expanded="false" aria-label="Expandir ou ocultar menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse w-100" id="menuNavegacao">
                <ul class="navbar-nav flex-column align-items-stretch gap-2">
                    <?php foreach (['/' => 'Início', '/clientes' => 'Clientes', '/funcionarios' => 'Funcionários', '/animais' => 'Animais', '/atendimentos' => 'Atendimentos'] as $href => $texto): ?>
                    <li class="nav-item">
                        <a class="nav-link botaoPersonalizado text-dark px-3 bg-transparent border-0 rounded-pill" href="<?= e($href) ?>"><?= e($texto) ?></a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>
