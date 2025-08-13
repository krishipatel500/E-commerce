<?php
session_start();
require 'config.php';



if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit("Unauthorized");
}





// if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['index'], $_POST['action'])) {
//     $index = intval($_POST['index']);
//     $action = $_POST['action']; 

//     if (isset($_SESSION['cart'][$index])) {
//         $cartItem = &$_SESSION['cart'][$index];
//         $product_id = $cartItem['id'];



        
        



$cart_id = intval($_POST['cart_id']);
$new_qty = intval($_POST['quantity']);

if ($new_qty < 1) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    echo "removed";
} else {
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("iii", $new_qty, $cart_id, $_SESSION['user_id']);
    $stmt->execute();
    echo "updated";
}






        // Fetch live stock
        // $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        // $stmt->bind_param("i", $product_id);
        // $stmt->execute();
        // $result = $stmt->get_result();
        // $product = $result->fetch_assoc();

        
//         if ($product) {
//             $stock = $product['stock'];

//             if ($action === "increase" && $cartItem['quantity'] < $stock) {
//                 $cartItem['quantity']++;

//                 // Decrease stock in DB
//                 $update = $conn->prepare("UPDATE products SET stock = stock - 1 WHERE id = ?");
//                 $update->bind_param("i", $product_id);
//                 $update->execute();

                                  


//             } elseif ($action === "decrease" && $cartItem['quantity'] > 1) {
//                 $cartItem['quantity']--;
            
//                 // Increase stock in DB
//                 $update = $conn->prepare("UPDATE products SET stock = stock + 1 WHERE id = ?");
//                 $update->bind_param("i", $product_id);
//                 $update->execute();
//             }
//         }
//     }
// }

header("Location: view_cart.php");