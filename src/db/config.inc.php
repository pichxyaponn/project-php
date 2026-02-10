<?php
require_once __DIR__ . '/../Infrastructure/DatabaseConnection.php';

use App\Infrastructure\DatabaseConnection;

$conn_hr = DatabaseConnection::getHRConnection();
$conn_company = DatabaseConnection::getCompanyConnection();
?>
