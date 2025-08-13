<?php

require_once 'config.php';




if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit;
}

// Fetch products
$result = $conn->query("SELECT * FROM products");

$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");



include 'admin_dashboard.html';
?>