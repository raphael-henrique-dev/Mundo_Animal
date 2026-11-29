<?php

class Funcionario extends Model
{
    protected static string $tabela = 'funcionario';
    protected static array $colunas = ['nome', 'matricula', 'qualificacao', 'descricao_funcao', 'carga_horaria'];
}
