<?php

class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $cfg = require ROOT_PATH . '/app/config.php';

            self::$pdo = new PDO(
                "mysql:host={$cfg['host']};dbname={$cfg['banco']};charset=utf8mb4",
                $cfg['usuario'],
                $cfg['senha'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        return self::$pdo;
    }
}
