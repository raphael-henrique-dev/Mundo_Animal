<?php

class Cliente extends Model
{
    protected static string $tabela = 'cliente';
    protected static array $colunas = ['nome', 'telefone', 'email', 'rg', 'cpf'];
}
