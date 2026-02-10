<?php
namespace App\Infrastructure;

use PDO;
use PDOException;

class DatabaseConnection {
    private static $pdo;

    public static function getHRConnection(): PDO {
        if (self::$pdo === null) {
            $servername = getenv('MYSQL_HOST') ?: 'db';
            $username = getenv('MYSQL_USER');
            $password = getenv('MYSQL_PASSWORD');
            $db_hr = getenv('MYSQL_HR_DATABASE');

            try {
                $dsn = "mysql:host=$servername;dbname=$db_hr;charset=utf8";
                self::$pdo = new PDO($dsn, $username, $password);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                error_log("Database Connection Error: " . $e->getMessage());
                die("Database connection failed.");
            }
        }
        return self::$pdo;
    }
}
?>
