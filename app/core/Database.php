<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $caminho = getenv('DB_PATH') ?: ROOT_PATH . '/database/petshop.sqlite';

            self::$pdo = new PDO('sqlite:' . $caminho, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$pdo->exec('PRAGMA foreign_keys = ON');
            // schema usa CREATE TABLE IF NOT EXISTS: o banco se cria sozinho no primeiro acesso
            self::$pdo->exec(file_get_contents(ROOT_PATH . '/database/schema.sql'));
        }
        return self::$pdo;
    }
}
