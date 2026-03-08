<?php
session_start();

// If user is already logged in, skip the form and go to dashboard
if (isset($_SESSION['name'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if (!empty($name) && !empty($email)) {
        // Set Session variables
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;

        // Set Cookie for 1 hour
        setcookie("user_name", $name, time() + 3600, "/");

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | PHP Auth Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Login</h2>
        
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="form.php">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="John Doe">
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="john@example.com">
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>