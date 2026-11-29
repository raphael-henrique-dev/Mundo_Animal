<?php
/** @var Router $router */

$router->add('GET', '/', 'HomeController', 'index');

$entidades = [
    '/clientes'     => 'ClienteController',
    '/funcionarios' => 'FuncionarioController',
    '/animais'      => 'AnimalController',
    '/atendimentos' => 'AtendimentoController',
];

foreach ($entidades as $rota => $controller) {
    $router->add('GET',  $rota,                  $controller, 'index');     // lista + relatório
    $router->add('GET',  "$rota/{id}",           $controller, 'show');      // consulta (JSON)
    $router->add('POST', $rota,                  $controller, 'store');     // cadastro
    $router->add('POST', "$rota/{id}/atualizar", $controller, 'update');    // alteração
    $router->add('POST', "$rota/{id}/remover",   $controller, 'destroy');   // remoção
}
