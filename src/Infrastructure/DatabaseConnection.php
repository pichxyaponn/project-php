<?php
namespace App\Infrastructure;

use PDO;
use PDOException;

class DatabaseConnection {
    private static $hrPdo;
    private static $companyPdo;

    public static function getHRConnection(): PDO {
        if (self::$hrPdo === null) {
            self::$hrPdo = self::createConnection(getenv('MYSQL_HR_DATABASE'));
        }
        return self::$hrPdo;
    }

    public static function getCompanyConnection(): PDO {
        if (self::$companyPdo === null) {
            self::$companyPdo = self::createConnection(getenv('MYSQL_COMPANY_DATABASE'));
        }
        return self::$companyPdo;
    }

    private static function createConnection(string $dbname): PDO {
        $servername = getenv('MYSQL_HOST') ?: 'db';
        $username = getenv('MYSQL_USER');
        $password = getenv('MYSQL_PASSWORD');

        try {
            $dsn = "mysql:host=$servername;dbname=$dbname;charset=utf8";
            $pdo = new PDO($dsn, $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch(PDOException $e) {
            error_log("Database Connection Error for $dbname: " . $e->getMessage());
            die("Database connection failed.");
        }
    }
}
?>
