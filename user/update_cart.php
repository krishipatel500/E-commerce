<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cart_id = $_POST['cart_id'];
    $new_quantity = $_POST['quantity'];

    // Get current cart quantity and product_id
    $stmt = $conn->prepare("SELECT quantity, product_id FROM cart WHERE id = ?");
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $stmt->bind_result($current_quantity, $product_id);
    if (!$stmt->fetch()) {
        echo json_encode(["success" => false, "message" => "Cart item not found."]);
        exit;
    }
    $stmt->close();

    $difference = $new_quantity - $current_quantity;

    // Check stock availability if increasing
    if ($difference > 0) {
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $stmt->bind_result($stock);
        $stmt->fetch();
        $stmt->close();

        if ($stock < $difference) {
            echo json_encode(["success" => false, "message" => "Not enough stock available."]);
            exit;
        }

        // Decrease stock
        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->bind_param("ii", $difference, $product_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Increase stock
        $increase = abs($difference);
        $stmt = $conn->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        $stmt->bind_param("ii", $increase, $product_id);
        $stmt->execute();
        $stmt->close();
    }

    // Update cart quantity
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_quantity, $cart_id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to update cart."]);
    }
    $stmt->close();
}
?>