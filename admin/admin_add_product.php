<?php
// session_start();
require_once 'config.php';



if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit;
}





if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];


    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($imageTmp, "uploads/$imageName");




 $stmt = $conn->prepare("INSERT INTO products (name, description, stock, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssids", $name, $desc, $stock, $price, $imageName);
    $stmt->execute();

    header("Location: admin_products.php");

    
exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>







<body>



    <?php include 'admin_header.php'; ?>


    <div class="container mt-5">
        <h2>Add Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" class="form-control mb-3" required>
            <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

            <label for="stock">Stock</label>
            <input type="number" name="stock" min="0" class="form-control" required>



            <label for="price">price</label>
            <input type="number" name="price" class="form-control mb-3" step="0.01" required>
            <input type="file" name="image" class="form-control mb-3" required>
            <button class="btn btn-success">Add Product</button>
        </form>
    </div>
</body>

</html>