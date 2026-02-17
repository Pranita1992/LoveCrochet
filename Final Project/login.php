<?php
session_start();
include "db.php";

$msg = "";

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: user_dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    // We select the ID and the Name along with the password
    $sql = "SELECT id, name, password FROM users WHERE email=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($res)) {
        // password_verify checks the plain text input against the hashed DB string
        if (password_verify($pass, $user['password'])) {
            
            // SETTING THE SESSION VARIABLES FOR THE DASHBOARD
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            // ✅ ADDED: store user initial for profile circle
            $_SESSION['user_initial'] = strtoupper(substr($user['name'], 0, 1));
            
            header("Location: user_dashboard.php");
            exit;
        } else {
            $msg = "❌ Invalid email or password";
        }
    } else {
        $msg = "❌ User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | LoveCrochet</title>
    <style>
        :root {
            --love-pink: #ff4d6d;
            --soft-blush: #fff0f3;
            --dark-pink: #c9184a;
        }
        body {
            background: var(--soft-blush);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            width: 380px;
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(255, 77, 109, 0.1);
            text-align: center;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            color: var(--love-pink);
            margin-bottom: 20px;
        }
        h2 { color: #333; margin-bottom: 30px; }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ffccd5;
            border-radius: 8px;
            box-sizing: border-box;
            outline: none;
        }
        input:focus { border-color: var(--love-pink); }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: var(--love-pink);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
        }
        button:hover { background: var(--dark-pink); }
        .msg { color: #e63946; font-size: 14px; margin-top: 15px; height: 20px; }
        a { color: var(--love-pink); text-decoration: none; font-weight: 500; }
        .footer-text { margin-top: 25px; font-size: 14px; color: #666; }
    </style>
</head>
<body>

<div class="login-box">
    <div class="logo">💖 LoveCrochet</div>
    <h2>Welcome Back</h2>
    
    <form method="POST">
        <input name="email" type="email" placeholder="Email Address" required>
        <input name="password" type="password" placeholder="Password" required>
        <button name="login" type="submit">Login to Dashboard</button>
    </form>

    <div class="msg"><?php echo $msg; ?></div>

    <p class="footer-text">
        New to the club? <a href="register.php">Create an Account</a>
    </p>
</div>

</body>
</html>