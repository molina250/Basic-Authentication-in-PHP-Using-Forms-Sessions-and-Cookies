<?php
session_start();

// PROTECTION RULE: If session is missing, redirect to form
if (!isset($_SESSION['name']) || !isset($_SESSION['email'])) {
    header("Location: form.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Protected Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Welcome Back!</h2>
        <p>You are successfully authenticated.</p>

        <div class="info-box">
            <p><strong>Session Name:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
            <p><strong>Session Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
            
            <?php if(isset($_COOKIE['user_name'])): ?>
                <hr style="margin: 10px 0; border: 0; border-top: 1px solid #ddd;">
                <p><strong>Cookie Value:</strong> <?php echo htmlspecialchars($_COOKIE['user_name']); ?></p>
            <?php endif; ?>
        </div>

        <a href="logout.php" class="logout-link">Click here to Logout</a>
    </div>
</body>
</html>