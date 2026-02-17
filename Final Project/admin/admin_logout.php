<?php
// Start the session to access it
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. Unset all session variables related to admin
unset($_SESSION['admin']);
unset($_SESSION['admin_id']);

// 2. Destroy the session entirely
session_destroy();

// 3. Clear the session cookie (optional but recommended for extra security)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Redirect to the admin login page
header("Location: admin_login.php");
exit();
?>