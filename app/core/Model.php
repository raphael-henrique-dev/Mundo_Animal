<?php

/**
 * Model base: CRUD genérico com PDO e prepared statements.
 * Cada model filho define $tabela e $colunas (colunas graváveis).
 */
abstract class Model
{
    protected static string $tabela;
    protected static array $colunas = [];
    protected static string $colunaRotulo = 'nome'; // usada em opcoes() para <select>

    public static function todos(): array
    {
        return Database::pdo()->query('SELECT * FROM ' . static::$tabela . ' ORDER BY id')->fetchAll();
    }

    public static function achar(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM ' . static::$tabela . ' WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function criar(array $dados): int
    {
        $cols = static::$colunas;
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)',
            static::$tabela,
            implode(', ', $cols),
            implode(', ', array_fill(0, count($cols), '?'))
        );
        $st = Database::pdo()->prepare($sql);
        $st->execute(array_map(fn($c) => $dados[$c] ?? null, $cols));
        return (int) Database::pdo()->lastInsertId();
    }

    public static function atualizar(int $id, array $dados): bool
    {
        $sets = implode(', ', array_map(fn($c) => "$c = ?", static::$colunas));
        $st = Database::pdo()->prepare('UPDATE ' . static::$tabela . " SET $sets WHERE id = ?");
        $valores = array_map(fn($c) => $dados[$c] ?? null, static::$colunas);
        $valores[] = $id;
        return $st->execute($valores);
    }

    public static function remover(int $id): bool
    {
        $st = Database::pdo()->prepare('DELETE FROM ' . static::$tabela . ' WHERE id = ?');
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }

    public static function contar(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM ' . static::$tabela)->fetchColumn();
    }

    // [['valor' => 1, 'rotulo' => 'Mariana'], ...] para preencher <select>
    public static function opcoes(): array
    {
        $col = static::$colunaRotulo;
        $linhas = Database::pdo()->query("SELECT id, $col FROM " . static::$tabela . " ORDER BY $col")->fetchAll();
        return array_map(fn($l) => ['valor' => $l['id'], 'rotulo' => $l[$col]], $linhas);
    }
}
