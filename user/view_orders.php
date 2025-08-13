<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if 'created_at' exists in orders table
$check_column = $conn->query("SHOW COLUMNS FROM orders LIKE 'created_at'");
$has_created_at = $check_column && $check_column->num_rows > 0;

$order_by = $has_created_at ? "created_at" : "id";
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY $order_by DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #f8f9fa;
        padding: 30px;
    }

    .order-card {
        background: #fff;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
    }
    </style>
</head>

<body>

    <div class="container">
        <h2 class="mb-4">🧾 Your Orders</h2>

        <?php if ($orders->num_rows === 0): ?>
        <p class="text-muted">You have not placed any orders yet.</p>
        <?php else: ?>
        <?php while ($order = $orders->fetch_assoc()): ?>
        <div class="order-card">
            <h5>Order #<?= $order['id'] ?>
                <span class="text-success float-end">$<?= number_format($order['subtotal'], 2) ?></span>
            </h5>
            <?php if ($has_created_at): ?>
            <p class="text-muted mb-2">Date: <?= date("d M Y, h:i A", strtotime($order['created_at'])) ?></p>
            <?php endif; ?>

            <ul class="list-group mb-3">
                <?php
                    $oi_stmt = $conn->prepare("SELECT product_name, quantity, price 
                                               FROM orders 
                                               WHERE order_id = ?");
                    $oi_stmt->bind_param("i", $order['id']);
                    $oi_stmt->execute();
                    $items = $oi_stmt->get_result();

                    while ($item = $items->fetch_assoc()):
                    ?>
                <li class="list-group-item d-flex justify-content-between">
                    <?= htmlspecialchars($item['product_name']) ?> x <?= $item['quantity'] ?>
                    <span>$<?= number_format($item['price'], 2) ?></span>
                </li>
                <?php endwhile; ?>
            </ul>

            <a href="order_details.php?order_id=<?= urlencode($order['id']) ?>" class="btn btn-primary">
                View Details
            </a>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>

        <a href="user_dashboard.php" class="btn btn-secondary mt-4">← Back to Dashboard</a>
    </div>

</body>

</html>