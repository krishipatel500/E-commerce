<?php
session_start();

require_once 'config.php';



if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.html");
    exit();
}



// Fetch user's orders or data based on their ID
$user_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
// $result = $conn->query("SELECT * FROM orders WHERE user_id = $user_id");



// Include the frontend template
include 'user_dashboard_view.php';
?>