<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "college_account";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enable exceptions

try {
    $conn = new mysqli($host, $user, $password, $dbname);
    $conn->set_charset("utf8");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
