<?php
namespace Config;

use PDO;
use PDOException;

class Database{
    private static $pdo;
    private static $host = 'localhost';
    private static $db = 'wallet_db';
    private static $user = 'root';
    private static $pass = '';
    private static $charset = 'utf8mb4';

    public static function getInstance() {
        if (self::$pdo === null) {
            $dsn = "mysql:host=" . self::$host . ";dbname=" . self::$db . ";charset=" . self::$charset;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$pdo = new PDO($dsn, self::$user, self::$pass, $options);
            } catch (PDOException $e) {
                throw new PDOException($e->getMessage());
            }
        }
        return self::$pdo;
    }
}