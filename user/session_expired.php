<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Session Expired</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
        margin: 0;
    }

    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 0 30px rgba(0, 0, 0, 0.05);
        padding: 40px;
        max-width: 480px;
        text-align: center;
    }

    .emoji {
        font-size: 64px;
        margin-bottom: 20px;
    }

    .btn-primary {
        border-radius: 25px;
        padding: 10px 30px;
        font-size: 1rem;
    }
    </style>
</head>

<body>

    <div class="card bg-white">
        <div class="emoji">⏳</div>
        <h3 class="mb-3">Session Expired</h3>
        <p class="text-muted mb-4">Your session has timed out due to inactivity. Please try again.</p>
        <a href="user_dashboard.php" class="btn btn-primary">Go Back & Try Again</a>
    </div>

</body>

</html>