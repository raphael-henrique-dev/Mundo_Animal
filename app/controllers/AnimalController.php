<?php

class AnimalController extends CrudController
{
    protected string $model = Animal::class;
    protected string $rota = '/animais';
    protected string $entidade = 'animal';
    protected string $titulo = 'Animais';
    protected string $rotuloSingular = 'Animal';

    protected function campos(): array
    {
        return [
            ['name' => 'nome',   'label' => 'Nome',         'type' => 'text'],
            ['name' => 'peso',   'label' => 'Peso (kg)',    'type' => 'number'],
            ['name' => 'altura', 'label' => 'Altura (cm)',  'type' => 'number'],
        ];
    }

    protected function filtros(): array
    {
        return [
            ['id' => 'relNome', 'rotulo' => 'Nome', 'tipo' => 'texto', 'coluna' => 0],
        ];
    }
}
