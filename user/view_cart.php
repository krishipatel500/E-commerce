<?php
session_start();
include("config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.html");
    exit();
}




$user_id = $_SESSION['user_id'];

$sql = "SELECT c.id AS cart_id, p.name, p.price, p.image, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id); // Use the correct variable here
$stmt->execute();
$result = $stmt->get_result();
?>























<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
    body {
        font-family: 'Inter', sans-serif;
        margin: 0;
        padding: 20px;
        background-color: #f0f2f5;
    }

    h3 {
        text-align: center;
        color: #222;
        font-size: 28px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        background-color: #ffffff;
        box-shadow: 0 0 12px rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        overflow: hidden;
    }

    th,
    td {
        padding: 16px;
        text-align: center;
        border-bottom: 1px solid #eaeaea;
    }

    th {
        background-color: #007bff;
        color: white;
        font-size: 16px;
    }

    img {
        width: 70px;
        border-radius: 6px;
    }

    .qty-btn {
        padding: 6px 12px;
        background-color: #f1f1f1;
        border: 1px solid #ccc;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .qty-btn:hover {
        background-color: #ddd;
    }

    .delete-btn {
        padding: 6px 12px;
        background-color: #dc3545;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .delete-btn:hover {
        background-color: #c82333;
    }

    .total {
        text-align: right;
        margin-top: 20px;
        font-size: 20px;
        font-weight: 600;
        color: #333;
    }

    .checkout-btn {
        background-color: #28a745;
        color: white;
        padding: 14px 28px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        margin: 30px auto;
        display: block;
    }

    .checkout-btn:hover {
        background-color: #218838;
    }

    @media (max-width: 768px) {

        table,
        thead,
        tbody,
        th,
        td,
        tr {
            display: block;
        }

        thead tr {
            display: none;
        }

        td {
            padding-left: 50%;
            position: relative;
            text-align: right;
        }

        td::before {
            content: attr(data-label);
            position: absolute;
            left: 15px;
            font-weight: bold;
            text-align: left;
        }

        img {
            width: 50px;
        }
    }
    </style>

    <script>
    function updateQuantity(cartId, newQty) {
        if (newQty < 1) {
            alert("Quantity must be at least 1.");
            return;
        }

        fetch('update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `cart_id=${cartId}&quantity=${newQty}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert("Update failed: " + data.message);
                }
            })
            .catch(error => console.error("Error:", error));
    }

    function deleteCartItem(cartId) {
        if (confirm("Are you sure you want to remove this item from your cart?")) {
            fetch('delete_cart_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `cart_id=${cartId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert("Delete failed: " + data.message);
                    }
                })
                .catch(error => console.error("Error:", error));
        }
    }
    </script>
</head>






<body>
    <h3>Your Shopping Cart</h3>

    <form method="POST" action="checkout.php">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                while ($row = $result->fetch_assoc()):
                    $subtotal = $row['price'] * $row['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td data-label="Image"><img src="uploads/<?= htmlspecialchars($row['image']) ?>"></td>
                    <td data-label="Product"><?= htmlspecialchars($row['name']) ?></td>
                    <td data-label="Price">$<?= number_format($row['price'], 2) ?></td>
                    <td data-label="Quantity">
                        <button type="button" class="qty-btn"
                            onclick="updateQuantity(<?= $row['cart_id'] ?>, <?= $row['quantity'] - 1 ?>)">−</button>
                        <span id="qty-<?= $row['cart_id'] ?>"><?= $row['quantity'] ?></span>
                        <button type="button" class="qty-btn"
                            onclick="updateQuantity(<?= $row['cart_id'] ?>, <?= $row['quantity'] + 1 ?>)">+</button>
                    </td>
                    <td data-label="Subtotal">$<?= number_format($subtotal, 2) ?></td>
                    <td data-label="Action">
                        <button type="button" class="delete-btn"
                            onclick="deleteCartItem(<?= $row['cart_id'] ?>)">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="total">
            Total: $<?= number_format($total, 2) ?>
        </div>

        <button type="submit" class="checkout-btn">checkout</button>
    </form>
</body>

</html>