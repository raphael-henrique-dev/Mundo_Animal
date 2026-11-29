<?php

class FuncionarioController extends CrudController
{
    protected string $model = Funcionario::class;
    protected string $rota = '/funcionarios';
    protected string $entidade = 'funcionario';
    protected string $titulo = 'Funcionários';
    protected string $rotuloSingular = 'Funcionário';

    protected function campos(): array
    {
        return [
            ['name' => 'nome',             'label' => 'Nome',                'type' => 'text'],
            ['name' => 'matricula',        'label' => 'Matrícula',           'type' => 'text'],
            ['name' => 'qualificacao',     'label' => 'Qualificação',        'type' => 'text'],
            ['name' => 'descricao_funcao', 'label' => 'Descrição da função', 'type' => 'text'],
            ['name' => 'carga_horaria',    'label' => 'Carga horária (h/semana)', 'type' => 'number'],
        ];
    }

    protected function filtros(): array
    {
        return [
            ['id' => 'relNome',         'rotulo' => 'Nome',         'tipo' => 'texto', 'coluna' => 0],
            ['id' => 'relQualificacao', 'rotulo' => 'Qualificação', 'tipo' => 'igual', 'coluna' => 2],
        ];
    }
}
