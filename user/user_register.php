<?php
$host = 'localhost';
$dbname = 'ecommerce';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection Failed: " . $e->getMessage());
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['username']);
    $user_email = trim($_POST['email']);
    $user_password = trim($_POST['password']);

    if (empty($user_name) || empty($user_email) || empty($user_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($user_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (!preg_match('/^[A-Za-z]+$/', $user_name)) {
        $error = 'Username must contain only letters.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tbl_users WHERE username = :username OR email = :email");
        $stmt->execute(['username' => $user_name, 'email' => $user_email]);
        $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_user) {
            $error = 'Username or email already taken.';
        } else {
            $hashed_password = password_hash($user_password, PASSWORD_DEFAULT);
            // $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

            

            $stmt = $pdo->prepare("INSERT INTO tbl_users (username, email, password) VALUES (:username, :email, :password)");
            $stmt->execute([
                'username' => $user_name,
                'email' => $user_email,
                'password' => $hashed_password
            ]);

            // Show success message with login link
            $success = "🎉 Welcome <strong>" . htmlspecialchars($user_name) . "</strong>! Your account has been created.<br>
                        <a href='user_login.html' class='btn btn-sm btn-success mt-3'>Click here to Login</a>";
        }
    }
}
?>





<!-- 
HTML to show messages -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Registration Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center" style="height: 100vh; background-color: #f8f9fa;">
    <div class="text-center p-4 bg-white shadow rounded" style="max-width: 500px;">
        <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
        <a href="javascript:history.back()" class="btn btn-secondary mt-3">Go Back</a>
        <?php elseif ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
    </div>
</body>

</html>