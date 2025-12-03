<?php
$host = 'localhost';
$user = 'root';
$pass = 'rootedexe143///';
$dbname = 'amazon_lite';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
