<?php

namespace ModelClasses;

use Exception;
use PDO;
use PDOException;

class ConnDb
{
    private array $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ];

    private(set) PDO $conn;

    private static ?ConnDb $instance = null;

    private function __construct()
    {
        $servername_db = getenv('DB_HOST');
        $name_db = getenv('DB_NAME');
        $username_db = getenv('DB_USER');
        $password_db = getenv('DB_PASS');
        $dsn = "mysql:host=$servername_db;dbname=$name_db;charset=utf8mb4";
        try{
            $this->conn = new PDO($dsn, $username_db, $password_db, $this->options);
        } catch (PDOException) {
            throw new Exception('Database connection failed');
        }
    }

//    public function setDb($servername_db, $name_db, $username_db, $password_db): void
//    {
//        $dsn = "mysql:host=$servername_db;dbname=$name_db;charset=utf8mb4";
//        try{
//            $this->conn = new PDO($dsn, $username_db, $password_db, $this->options);
//        } catch (PDOException) {
//            throw new Exception('Database connection failed');
//        }
//    }

    public static function getInstance(): ConnDb
    {
        return self::$instance ??= new self();
    }

    protected function __clone()
    {
    }

    public function __wakeup()
    {
        throw new Exception('Cannot unserialize a singleton.');
    }
}
