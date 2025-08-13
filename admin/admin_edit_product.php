<?php
// session_start();
require_once 'config.php';


if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit;
}




$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];


    if ($_FILES['image']['name']) {
        $imageName = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$imageName");
    } else {
        $imageName = $product['image'];
    }







    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, stock=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssidsi", $name, $desc, $stock, $price, $imageName, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");

    include 'admin_header.php'; 





    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>



    <?php include 'admin_header.php'; ?>





    <div class="container mt-5">
        <h2>Edit Product</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="form-control mb-3">
            <textarea name="description"
                class="form-control mb-3"><?= htmlspecialchars($product['description']) ?></textarea>


            <label for="stock">Stock</label>
            <input type="number" name="stock" min="0" class="form-control" required>

            <label for="price">price</label>
            <input type="number" name="price" value="<?= $product['price'] ?>" class="form-control mb-3" step="0.01">
            <input type="file" name="image" class="form-control mb-3">
            <img src="uploads/<?= $product['image'] ?>" width="100"><br>
            <button class="btn btn-primary mt-2">Update</button>






        </form>
    </div>
</body>

</html>