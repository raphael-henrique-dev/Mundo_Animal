<?php

class Atendimento extends Model
{
    protected static string $tabela = 'atendimento';
    protected static array $colunas = ['codigo', 'data', 'cliente_id', 'animal_id', 'funcionario_id'];

    // JOIN para exibir nomes (e não ids) na tabela
    public static function todos(): array
    {
        return Database::pdo()->query(
            'SELECT a.*, c.nome AS cliente_nome, an.nome AS animal_nome, f.nome AS funcionario_nome
               FROM atendimento a
               JOIN cliente c      ON c.id  = a.cliente_id
               JOIN animal an      ON an.id = a.animal_id
               JOIN funcionario f  ON f.id  = a.funcionario_id
              ORDER BY a.data DESC, a.id DESC'
        )->fetchAll();
    }
}
