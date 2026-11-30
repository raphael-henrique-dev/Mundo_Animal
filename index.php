<?php

if (PHP_SAPI === 'cli-server') {
    $caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($caminho !== '/' && is_file(__DIR__ . $caminho)) {
        return false;
    }
}

require __DIR__ . '/app/init.php';

$router = new Router();
require APP_PATH . '/routes.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
