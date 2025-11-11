<?php
// db.php - include this in all scripts
$host = 'localhost';
$user = 'root';
$pass = '';   // change if needed
$dbname = 'payroll';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset('utf8mb4');
?>
