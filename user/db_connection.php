<?php

$host = 'localhost';
$user = 'root';
$password = '';
$db = 'ecommerce';



$conn = new mysqli("localhost", "root", "root", "ecommerce");


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>