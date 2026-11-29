<?php

abstract class Controller
{
    // Renderiza layout/header + view + layout/footer. As chaves de $dados viram variáveis na view.
    protected function view(string $nome, array $dados = []): void
    {
        extract($dados);
        require APP_PATH . '/views/layout/header.php';
        require APP_PATH . "/views/$nome.php";
        require APP_PATH . '/views/layout/footer.php';
    }

    protected function json(array $dados, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
