<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_id = $_POST['cart_id'];

    // Get product ID and quantity
    $stmt = $conn->prepare("SELECT product_id, quantity FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $stmt->bind_result($product_id, $quantity);
    if (!$stmt->fetch()) {
        echo json_encode(["success" => false, "message" => "Item not found."]);
        exit;
    }
    $stmt->close();

    // Update product stock
    $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
    $stmt->bind_param("ii", $quantity, $product_id);
    $stmt->execute();
    $stmt->close();

    // Delete cart item
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to delete item."]);
    }
    $stmt->close();
}
?>