<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['index'])) {
    $index = intval($_POST['index']);

    if (isset($_SESSION['cart'][$index])) {
        $item = $_SESSION['cart'][$index];
        $product_id = $item['id'];
        $quantity_to_restore = $item['quantity'];

        // ✅ Restore stock to DB
        $update_stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        $update_stmt->bind_param("ii", $quantity_to_restore, $product_id);
        $update_stmt->execute();

        // ✅ Remove from session cart
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex the array
    }
}

header("Location: view_cart.php");
exit;
?>