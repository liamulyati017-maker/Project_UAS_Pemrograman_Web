<?php

class Database
{
    private static ?PDO $pdo = null;

    // Satu koneksi PDO dipakai bersama (singleton).
    public static function connect(): PDO
    {
        if (self::$pdo === null) {
            $c = require ROOT . '/config/config.php';
            self::$pdo = new PDO(
                "mysql:host={$c['host']};dbname={$c['database']};charset=utf8mb4",
                $c['username'],
                $c['password'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        }
        return self::$pdo;
    }
}
