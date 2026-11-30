<?php
/** @var Router $router comentário do PHPDoc pro vscode entender que a $router já existe*/

$router->add('GET', '/', 'HomeController', 'index');

$entidades = [
    '/clientes'     => 'ClienteController',
    '/funcionarios' => 'FuncionarioController',
    '/animais'      => 'AnimalController',
    '/atendimentos' => 'AtendimentoController',
];

foreach ($entidades as $rota => $controller) {
    $router->add('GET',  $rota, $controller, 'index'); // endpoint da home
    $router->add('GET',  "$rota/{id}", $controller, 'show');
    $router->add('POST', $rota, $controller, 'store');
    $router->add('POST', "$rota/{id}/atualizar", $controller, 'update');    
    $router->add('POST', "$rota/{id}/remover", $controller, 'destroy');   
}
