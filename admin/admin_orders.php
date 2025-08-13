<?php
// session_start();
include 'config.php'; // Database connection

// Optional: Check if admin is logged in
// if (!isset($_SESSION['admin_logged_in'])) {
//     header("Location: admin_login.php");
//     exit();
// }

// Fetch all orders with user and product info


// $sql = "SELECT
//             o.order_id,
//             o.total_amount,
//             o.order_date,
//             u.username,
//             GROUP_CONCAT(CONCAT(p.name, ' (Qty: ', oi.quantity, ')') SEPARATOR '<br>') AS products
//         FROM orders o
//         JOIN tbl_users u ON o.tbl_user_id = u.users_id
//         JOIN order_items oi ON o.order_id = oi.order_id
//         JOIN products p ON oi.product_id = p.id
//         GROUP BY o.order_id, o.total_amount, o.order_date, u.username
//         ORDER BY o.order_date DESC";

      

// $result = $conn->query($sql);
// ?>












<!DOCTYPE html>
<html>

<head>
    <title>Admin - User Orders</title>
    <style>
    body {
        font-family: Arial;
        background: #f8f9fa;
    }

    .container {
        width: 90%;
        margin: auto;
        margin-top: 50px;
    }

    h2 {
        text-align: center;
        color: #333;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        background-color: white;
    }

    th,
    td {
        border: 1px solid #dee2e6;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #343a40;
        color: white;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    .status {
        padding: 5px 10px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
    }

    .pending {
        background-color: orange;
    }

    .completed {
        background-color: green;
    }

    .cancelled {
        background-color: red;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>All User Orders</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Products</th>
                <th>Total Amount</th>
                <th>Order Date</th>
                <th>Status</th>
            </tr>
            <!-- 
            <?php if ($result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?> -->
            <tr>
                <td>#<?php echo $row['order_id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo $row['products']; ?></td>
                <td>$<?php echo number_format($row['total_amount'], 2); ?></td>
                <td><?php echo $row['order_date']; ?></td>
                <td>
                    <span class="status <?php echo strtolower($row['status']); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="6">No orders found.</td>
            </tr>
            <?php endif; ?>

        </table>
    </div>
</body>

</html>