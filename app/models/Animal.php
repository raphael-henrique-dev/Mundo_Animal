<?php

class Animal extends Model
{
    protected static string $tabela = 'animal';
    protected static array $colunas = ['nome', 'peso', 'altura'];
}
