<?php
require_once __DIR__ . '/connect.php';

class DatabaseConnectionSingleton
{
    private static $instance = null;

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function getInstance()
    {
        if (self::$instance == null) {
            try {
                self::$instance = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
            } catch (mysqli_sql_exception $e) {
                exit('Database connection failed. Check your XAMPP MySQL service and connect.php settings.');
            }
            self::$instance->set_charset('utf8mb4');
        }
        return self::$instance;
    }
}
?>
