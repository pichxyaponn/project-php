<?php
    $servername = "localhost"; //ชื่อ Host ฐานข้อมูล
    $username = "company101"; //ชื่อผู้ใช้งานฐานข้อมูล
    $password = "abc123"; //รหัสผ่านเข้าฐานข้อมูล
    $dbname = 'company101'; //ชื่อฐานข้อมูล
    // Create connection
    $conn = mysqli_connect($servername, $username, $password ,$dbname);
    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error()); }

?>