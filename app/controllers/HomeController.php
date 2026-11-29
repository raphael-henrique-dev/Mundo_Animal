<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'titulo'  => 'Início',
            'totais'  => [
                'Clientes'     => ['qtd' => Cliente::contar(),     'rota' => '/clientes',     'icone' => 'bi-people'],
                'Funcionários' => ['qtd' => Funcionario::contar(), 'rota' => '/funcionarios', 'icone' => 'bi-person-badge'],
                'Animais'      => ['qtd' => Animal::contar(),      'rota' => '/animais',      'icone' => 'bi-bug'],
                'Atendimentos' => ['qtd' => Atendimento::contar(), 'rota' => '/atendimentos', 'icone' => 'bi-clipboard2-pulse'],
            ],
        ]);
    }
}
