<?php
include("config.php");

if (!isset($_GET['order_id'])) {
    echo "Order ID missing.";
    exit();
}

$order_id = $_GET['order_id'];

// Fetch the main order info
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    echo "Order not found.";
    exit();
}

$order = $order_result->fetch_assoc();
$user_id = $order['user_id'];
$order_id = $order['order_id'];
$user_name = $order['user_name'];
$order_date = $order['order_date'];
$payment_mode = $order['payment_mode'];

// Fetch products in the order
// $item_stmt = $conn->prepare("
//     SELECT p.name AS product_name, oi.quantity, oi.price, (oi.quantity * oi.price) AS subtotal
//     FROM order_items oi
//     JOIN products p ON oi.product_id = p.id
//     WHERE oi.order_id = ?


$stmt = $conn->prepare("
    SELECT p.name, p.price, o.quantity, o.subtotal
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.order_id = ?
");

$stmt->bind_param("s", $order_id); // Use the correct variable name
$stmt->execute();
$result = $stmt->get_result();

$order_items = [];
$total = 0;
while ($item = $result->fetch_assoc()) {
    $order_items[] = $item;
    $total += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded">
        <h2 class="mb-3">Order Details</h2>
        <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id) ?></p>
        <p><strong>User ID:</strong> <?= htmlspecialchars($user_id) ?></p>
        <p><strong>User Name:</strong> <?= htmlspecialchars($user_name) ?></p>
        <p><strong>Date:</strong> <?= $order_date ?></p>
        <!-- <p><strong>Payment Mode:</strong> <?= htmlspecialchars($payment_mode) ?></p> -->

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price (₹)</th>
                    <th>Qty</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['subtotal'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h5 class="mt-3">Total: ₹<?= number_format($total, 2) ?></h5>
        <a href="view_orders.php" class="btn btn-secondary mt-3">← Back to Orders</a>
    </div>
</body>

</html>