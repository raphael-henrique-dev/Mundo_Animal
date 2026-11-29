<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', __DIR__);

// Autoload simples: procura a classe em core/, models/ e controllers/
spl_autoload_register(function (string $classe): void {
    foreach (['core', 'models', 'controllers'] as $pasta) {
        $arquivo = APP_PATH . "/$pasta/$classe.php";
        if (is_file($arquivo)) {
            require $arquivo;
            return;
        }
    }
});

// Escapa texto para HTML (proteção contra XSS)
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// 2026-11-30 -> 30/11/2026 (formato esperado pelo relatorio.js)
function dataBR(?string $iso): string
{
    return $iso ? implode('/', array_reverse(explode('-', $iso))) : '';
}
