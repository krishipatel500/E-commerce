<?php
include("config.php");

if (!isset($_GET['order_id'])) {
    echo "No order found.";
    exit();
}

$order_id = $_GET['order_id'];

// Fetch all orders under the same order ID
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Order not found.";
    exit();
}

$order_items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $user_name = $row['user_name'];
    $order_date = $row['order_date'];
    // $product_id = $row['product_id'];
    $payment_mode = $row['payment_mode'];
    $order_items[] = $row;
    $total += $row['subtotal'];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Order Success</title>
    <style>
    body {
        font-family: Arial;
        padding: 30px;
        background: #f9f9f9;
    }

    .container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        max-width: 700px;
        margin: auto;
    }

    h2 {
        color: green;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table,
    th,
    td {
        border: 1px solid #ccc;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
    }

    .summary {
        margin-top: 20px;
        font-weight: bold;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Order Successful!</h2>
        <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id) ?></p>
        <p><strong>User:</strong> <?= htmlspecialchars($user_name) ?></p>
        <p><strong>Order Date:</strong> <?= $order_date ?></p>


        <h3>Product Details:</h3>
        <table>
            <tr>
                <th>Product</th>
                <th>Price (₹)</th>
                <th>Qty</th>
                <th>Subtotal (₹)</th>
            </tr>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['product_name']) ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['subtotal'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>







        <p class="summary">Total: ₹<?= number_format($total, 2) ?></p>

        <!-- Back to Dashboard Button -->
        <div style="margin-top: 20px;">
            <a href="user_dashboard.php" style="
        display: inline-block;
        padding: 10px 20px;
        background-color: #28a745;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
    ">Back to Dashboard</a>
        </div>



</body>

</html>