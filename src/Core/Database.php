<?php

namespace Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $conn_hr = null;
    private static ?PDO $conn_company = null;

    private static function connectHr()
    {
        $servername = getenv('MYSQL_HOST') ?: 'db';
        $username = getenv('MYSQL_USER');
        $password = getenv('MYSQL_PASSWORD');
        $db_hr = getenv('MYSQL_HR_DATABASE');

        try {
            self::$conn_hr = new PDO("mysql:host=$servername;dbname=$db_hr;charset=utf8mb4", $username, $password);
            self::$conn_hr->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Database Connection Error (HR): " . $e->getMessage());
            die("Database connection failed. Please check the logs for details.");
        }
    }

    private static function connectCompany()
    {
        $servername = getenv('MYSQL_HOST') ?: 'db';
        $username = getenv('MYSQL_USER');
        $password = getenv('MYSQL_PASSWORD');
        $db_company = getenv('MYSQL_COMPANY_DATABASE');

        try {
            self::$conn_company = new PDO("mysql:host=$servername;dbname=$db_company;charset=utf8mb4", $username, $password);
            self::$conn_company->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Database Connection Error (Company): " . $e->getMessage());
            die("Database connection failed. Please check the logs for details.");
        }
    }

    public static function getHrConnection(): PDO
    {
        if (self::$conn_hr === null) {
            self::connectHr();
        }
        return self::$conn_hr;
    }

    public static function getCompanyConnection(): PDO
    {
        if (self::$conn_company === null) {
            self::connectCompany();
        }
        return self::$conn_company;
    }
}
