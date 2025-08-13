<?php
// session_start();
include("config.php");

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Dashboard - Knotick</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    :root {
        --primary: #1e3a8a;
        --accent: #2563eb;
        --warning: #f59e0b;
        --danger: #dc2626;
        --text: #1f2937;
        --muted: #6b7280;
        --bg: #f9fafb;
        --card-bg: #ffffff;
        --sidebar-bg: #0f172a;
        --sidebar-hover: #1e293b;
    }

    body {
        margin: 0;
        font-family: 'Inter', sans-serif;
        background-color: var(--bg);
    }

    .sidebar {
        width: 240px;
        height: 100vh;
        position: fixed;
        background-color: var(--sidebar-bg);
        color: #fff;
        padding-top: 30px;
    }

    .sidebar h4 {
        font-weight: 700;
        margin-bottom: 30px;
    }

    .sidebar a {
        color: #cbd5e1;
        display: block;
        padding: 14px 24px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .sidebar a:hover {
        background-color: var(--sidebar-hover);
        color: #fff;
    }

    .main {
        margin-left: 240px;
        padding: 30px;
    }

    .navbar {
        background-color: #ffffff;
        padding: 1rem 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border-radius: 12px;
    }

    .product-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        background-color: var(--card-bg);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        height: 100%;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
    }

    .product-card img {
        height: 220px;
        width: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-card:hover img {
        transform: scale(1.05);
    }

    .card-body {
        padding: 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text);
        margin-bottom: 8px;
    }

    .card-text {
        font-size: 0.9rem;
        color: var(--muted);
        margin-bottom: 10px;
    }

    .price {
        color: var(--danger);
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 12px;
    }

    .input-group {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }

    .input-group input {
        text-align: center;
        max-width: 60px;
    }

    .btn-outline-secondary:hover {
        background-color: var(--sidebar-hover);
        color: white;
    }

    .btn-primary {
        background-color: var(--accent);
        border: none;
    }

    .btn-primary:hover {
        background-color: var(--primary);
    }

    .btn-outline-danger:disabled {
        background-color: #f3f4f6;
        color: var(--danger);
        font-weight: bold;
    }

    .ripple {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        animation: ripple 0.6s linear;
        background-color: rgba(255, 255, 255, 0.6);
        pointer-events: none;
        z-index: 10;
        top: 50%;
        left: 50%;
        width: 100px;
        height: 100px;
        margin-top: -50px;
        margin-left: -50px;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    button {
        position: relative;
        overflow: hidden;
    }

    .text-primary {
        color: var(--accent) !important;
    }
    </style>
</head>








<body>




    <div class="sidebar text-center">
        <h4>🛒 Knotick</h4>
        <a href="#"><strong>🏠 Dashboard</strong></a>
        <a href="#"><strong>📦 Products</strong></a>
        <a href="view_orders.php"><strong>🧾 View Orders</strong></a>
        <a href="user_logout.php" class="text-danger"><strong>🚪 Logout</strong></a>
    </div>






    <div class="main">
        <div class="navbar d-flex justify-content-between">
            <h5>Welcome, <span class="text-primary"><?= htmlspecialchars($_SESSION['username'] ?? 'Guest') ?></span> 👋
            </h5>
            <div>
                <a href="view_cart.php" class="btn btn-outline-primary me-2">🛍 View Cart</a>
                <a href="user_logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="mt-4">

            <h3 class="mb-4 text-dark">🛍 Available Products</h3>
            <div class="row g-4">

                <?php while ($row = $result->fetch_assoc()): ?>

                <div class="col-md-4 col-lg-3">
                    <div class="card product-card">
                        <img src="uploads/<?= htmlspecialchars($row['image']) ?>" class="card-img-top"
                            alt="Product Image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= htmlspecialchars($row['name']) ?></h5>
                            <p class="card-text text-muted"><?= htmlspecialchars($row['description']) ?></p>
                            <p class="fw-bold text-primary">$<?= number_format($row['price'], 2) ?></p>

                            <?php if ($row['stock'] > 0): ?>

                            <form action="add_to_cart.php" method="POST">
                                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                                <div class="input-group mb-2">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="changeQuantity(<?= $row['id'] ?>, -1)">−</button>
                                    <input type="number" name="quantity" id="quantity_<?= $row['id'] ?>" value="1"
                                        min="1" max="<?= $row['stock'] ?>" class="form-control text-center" readonly>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="changeQuantity(<?= $row['id'] ?>, 1)">+</button>
                                </div>
                                <small class="text-muted mb-2 d-block">Stock: <?= $row['stock'] ?></small>
                                <button class="btn btn-primary w-100 fw-bold">🛒 Add to Cart</button>
                            </form>
                            <?php else: ?>
                            <button class="btn btn-outline-danger w-100" disabled>Out of Stock</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <script>
    function changeQuantity(id, delta) {
        const input = document.getElementById('quantity_' + id);
        const max = parseInt(input.getAttribute('max'));
        let value = parseInt(input.value) + delta;
        if (value < 1) value = 1;
        if (value > max) value = max;
        input.value = value;
    }
    </script>




    <script>
    document.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });
    </script>

    <style>
    .ripple {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        animation: ripple 0.6s linear;
        background-color: rgba(255, 255, 255, 0.7);
        pointer-events: none;
        z-index: 10;
        top: 50%;
        left: 50%;
        width: 100px;
        height: 100px;
        margin-top: -50px;
        margin-left: -50px;
    }

    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }

    button {
        position: relative;
        overflow: hidden;
    }
    </style>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>