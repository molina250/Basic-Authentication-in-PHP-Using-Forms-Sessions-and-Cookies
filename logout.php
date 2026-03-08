<?php
session_start();

// 1. Clear session variables
session_unset();

// 2. Destroy the session
session_destroy();

// 3. Delete the cookie (set expiration to 1 hour ago)
if (isset($_COOKIE['user_name'])) {
    setcookie("user_name", "", time() - 3600, "/");
}

// 4. Redirect back to login
header("Location: form.php");
exit();
?>