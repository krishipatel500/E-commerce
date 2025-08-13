<?php
session_start();
include 'db_connection.php'; // 🔁 Connect to DB (use mysqli)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_SESSION['cart'])) {
        die("Cart is empty.");
    }

    $cart = $_SESSION['cart'];
    $customer_name = $_POST['name'];
    $payment_method = $_POST['payment_method'];
    $grand_total = 0;

    // Calculate total
    foreach ($cart as $item) {
        $grand_total += $item['price'] * $item['quantity'];
    }

    // 1. Insert into orders table
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, payment_method, total_amount) VALUES (?, ?, ?)");
    $stmt->bind_param("ssd", $customer_name, $payment_method, $grand_total);
    $stmt->execute();
    $order_id = $stmt->insert_id; // 🔥 This will be 1, 2, 3, etc.

    // 2. Insert each product into order_items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)");
    foreach ($cart as $item) {
        $stmt_item->bind_param("isdi", $order_id, $item['name'], $item['price'], $item['quantity']);
        $stmt_item->execute();
    }




    // 3. Clear cart
    unset($_SESSION['cart']);

    // Redirect or show success
    echo "<h2>Order Placed Successfully!</h2>";
    echo "<p>Your Order ID: <strong>" . $order_id . "</strong></p>";
    echo "<p>Total Paid: $" . number_format($grand_total, 2) . "</p>";








  

}
?>