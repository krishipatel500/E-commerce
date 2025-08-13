<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = 'ORD' . strtoupper(uniqid());
$order_date = date("Y-m-d H:i:s");

// Get user name
$user_stmt = $conn->prepare("SELECT username FROM tbl_users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user = $user_result->fetch_assoc();
$user_name = $user['username'];

// Get cart items
$sql = "SELECT c.id AS cart_id, p.name, p.price, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total_subtotal = 0;

while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total_subtotal += $row['subtotal'];
    $cart_items[] = $row;
}

// Handle confirm order POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // $payment_mode = $_POST['payment_mode'];

    foreach ($cart_items as $item) {
        $product_name = $item['name'];
        $price = $item['price'];
        $quantity = $item['quantity'];
        $subtotal = $item['subtotal'];

        $insert = $conn->prepare("INSERT INTO orders 
            (order_id, user_id, user_name, product_name, price, quantity, subtotal, payment_mode, order_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insert->bind_param("sissdidss", $order_id, $user_id, $user_name, $product_name, $price, $quantity, $subtotal, $payment_mode, $order_date);
        $insert->execute();
    }

    // Clear cart
    $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear->bind_param("i", $user_id);
    $clear->execute();

    // Redirect to success page
    header("Location: order_success.php?order_id=$order_id");
    exit();
}
?>

<!-- HTML to show order preview and confirm -->
<!DOCTYPE html>
<html>

<head>
    <title>Confirm Your Order</title>
    <style>
    body {
        font-family: Arial;
        background: #f4f4f4;
        padding: 20px;
    }

    .container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        max-width: 800px;
        margin: auto;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: left;
    }

    .total {
        font-weight: bold;
        font-size: 18px;
        text-align: right;
        margin-top: 20px;
    }

    .form-group {
        margin-top: 20px;
    }

    button {
        padding: 10px 20px;
        background: green;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    select {
        padding: 5px;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Confirm Your Order</h2>
        <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id) ?></p>
        <p><strong>User Name:</strong> <?= htmlspecialchars($user_name) ?></p>
        <p><strong>Order Date:</strong> <?= $order_date ?></p>

        <table>
            <tr>
                <th>Product</th>
                <th>Price (₹)</th>
                <th>Qty</th>
                <th>Subtotal (₹)</th>
            </tr>
            <?php foreach ($cart_items as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 2) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['subtotal'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <p class="total">Total: ₹<?= number_format($total_subtotal, 2) ?></p>

        <form method="POST">
            <div class="form-group">
                <label for="payment_mode">Select Payment Mode:</label>


                <select name="payment_mode" id="payment_mode" required>
                    <option value="">-- Select --</option>
                    <option value="COD">Cash on Delivery</option>
                    <!-- <option value="card">Cash on Delivery</option> -->
                    <option value="Online">Online Payment</option>
                </select>
            </div>
            <br>
            <button type="submit">Confirm Order</button>
        </form>
    </div>
</body>

</html>