<?php
$servername = getenv('MYSQL_HOST') ?: 'db';
$username = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

$db_hr = getenv('MYSQL_HR_DATABASE');
$db_company = getenv('MYSQL_COMPANY_DATABASE');

try {
    $conn_hr = new PDO("mysql:host=$servername;dbname=$db_hr;charset=utf8", $username, $password);
    $conn_hr->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $conn_company = new PDO("mysql:host=$servername;dbname=$db_company;charset=utf8", $username, $password);
    $conn_company->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die("Database connection failed. Please check the logs for details.");
}
?>