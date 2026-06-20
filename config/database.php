<?php

class DatabaseConnection
{
    private static ?PDO $pdo = null;

    public static function getConnection(): ?PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $host = defined('DB_HOST') ? DB_HOST : '127.0.0.1';
        $port = defined('DB_PORT') ? DB_PORT : '3306';
        $name = defined('DB_NAME') ? DB_NAME : 'sepatu_bunut';
        $user = defined('DB_USER') ? DB_USER : 'root';
        $pass = defined('DB_PASS') ? DB_PASS : '';

        try {
            self::$pdo = new PDO(
                "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (Throwable $exception) {
            // INI BAGIAN YANG DIPERBAIKI
            // Sekarang Anda akan melihat error sebenarnya di layar
            die("<strong>Koneksi Database Gagal:</strong> " . $exception->getMessage());
        }

        return self::$pdo;
    }
}