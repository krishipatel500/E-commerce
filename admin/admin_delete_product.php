<?php
session_start();
require_once 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Optional: Delete image from uploads folder

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: admin_products.php");
exit;
?>