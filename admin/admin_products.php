<?php
// session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit;
}

// Fetch all products
$result = $conn->query("SELECT * FROM products");
 
?>




<!DOCTYPE html>
<html>

<head>
    <title>Admin - Manage Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>


    <?php include 'admin_header.php'; ?>



    <div class="container mt-5">
        <h2>Manage Products</h2>
        <a href="admin_add_product.php" class="btn btn-success mb-3">+ Add Product</a>
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td>$<?= $row['price'] ?></td>
                    <td><img src="uploads/<?= $row['image'] ?>" width="50"></td>
                    <td>
                        <a href="admin_edit_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="admin_delete_product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>

</html>