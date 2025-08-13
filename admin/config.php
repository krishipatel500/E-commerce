<?php
$host = 'localhost';
$dbname = 'ecommerce';
$username = 'root';
$password = 'root';

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start(); // Always start session in config for consistency
?>