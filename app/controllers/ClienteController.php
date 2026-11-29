<?php

class ClienteController extends CrudController
{
    protected string $model = Cliente::class;
    protected string $rota = '/clientes';
    protected string $entidade = 'cliente';
    protected string $titulo = 'Clientes';
    protected string $rotuloSingular = 'Cliente';

    protected function campos(): array
    {
        return [
            ['name' => 'nome',     'label' => 'Nome',     'type' => 'text'],
            ['name' => 'telefone', 'label' => 'Telefone', 'type' => 'tel'],
            ['name' => 'email',    'label' => 'E-mail',   'type' => 'email'],
            ['name' => 'rg',       'label' => 'RG',       'type' => 'text'],
            ['name' => 'cpf',      'label' => 'CPF',      'type' => 'text'],
        ];
    }

    protected function filtros(): array
    {
        return [
            ['id' => 'relNome', 'rotulo' => 'Nome', 'tipo' => 'texto', 'coluna' => 0],
        ];
    }
}
