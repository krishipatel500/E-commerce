<?php
session_start();
require_once('config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM tbl_users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    // Check if user exists
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id']; // Store unique user ID
            $_SESSION['username'] = $user['username'];
            header("Location: user_dashboard.php");
            exit();
        } else {
            echo "<script>
                alert('Incorrect password');
                window.location.href = 'user_login.html';
            </script>";
        }
    } else {
        echo "<script>
            alert('User not found');
            window.location.href = 'user_login.html';
        </script>";
    }

    $stmt->close();
    $conn->close();
}
?>