<?php

class AtendimentoController extends CrudController
{
    protected string $model = Atendimento::class;
    protected string $rota = '/atendimentos';
    protected string $entidade = 'atendimento';
    protected string $titulo = 'Atendimentos';
    protected string $rotuloSingular = 'Atendimento';

    protected function campos(): array
    {
        return [
            ['name' => 'codigo', 'label' => 'Código', 'type' => 'text'],
            ['name' => 'data',   'label' => 'Data',   'type' => 'date'],
            // 'exibir' = coluna do JOIN mostrada na tabela (o valor enviado/gravado continua sendo o id)
            ['name' => 'cliente_id',     'label' => 'Cliente',     'type' => 'select', 'opcoes' => Cliente::opcoes(),     'exibir' => 'cliente_nome'],
            ['name' => 'animal_id',      'label' => 'Animal',      'type' => 'select', 'opcoes' => Animal::opcoes(),      'exibir' => 'animal_nome'],
            ['name' => 'funcionario_id', 'label' => 'Funcionário', 'type' => 'select', 'opcoes' => Funcionario::opcoes(), 'exibir' => 'funcionario_nome'],
        ];
    }

    protected function filtros(): array
    {
        return [
            ['id' => 'relCliente',     'rotulo' => 'Cliente',     'tipo' => 'igual',    'coluna' => 2],
            ['id' => 'relAnimal',      'rotulo' => 'Animal',      'tipo' => 'igual',    'coluna' => 3],
            ['id' => 'relFuncionario', 'rotulo' => 'Funcionário', 'tipo' => 'igual',    'coluna' => 4],
            ['id' => 'relDataDe',      'rotulo' => 'Data de',     'tipo' => 'data-de',  'coluna' => 1],
            ['id' => 'relDataAte',     'rotulo' => 'Data até',    'tipo' => 'data-ate', 'coluna' => 1],
        ];
    }
}
