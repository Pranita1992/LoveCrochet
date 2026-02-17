<?php
session_start();
include("../db.php");

if (isset($_POST['login'])) {
    // Sanitize inputs to prevent SQL Injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Query the admin table
    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // IMPORTANT: Set the session variables used by your bill.php
        $_SESSION['admin_id'] = $row['id']; 
        $_SESSION['admin'] = $row['username'];
        
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Admin Credentials!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Portal | LoveCrochet</title>
    <style>
        :root {
            --primary-red: #ff5252;
            --bg-pink: #fff9f9;
            --text-dark: #4a0e0e;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--bg-pink);
            background-image: radial-gradient(var(--primary-red) 0.5px, transparent 0.5px);
            background-size: 20px 20px; /* Subtle pattern matching admin panel */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(255, 82, 82, 0.1);
            text-align: center;
            border: 1px solid #fee2e2;
        }

        .logo {
            font-family: 'Brush Script MT', cursive;
            font-size: 40px;
            color: var(--primary-red);
            margin-bottom: 10px;
        }

        h3 {
            color: var(--text-dark);
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-size: 14px;
        }

        .input-group {
            margin-bottom: 15px;
            text-align: left;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin-top: 5px;
            border: 1px solid #f0e4e4;
            border-radius: 10px;
            box-sizing: border-box;
            background: #fffafa;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-red);
            background: #fff;
        }

        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background: var(--primary-red);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(255, 82, 82, 0.3);
        }

        input[type="submit"]:hover {
            background: #e04444;
            transform: translateY(-2px);
        }

        .error-msg {
            background: #fff1f0;
            color: #d85c5c;
            padding: 10px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            border: 1px solid #ffdada;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo">LoveCrochet</div>
    <h3>Secure Admin Access</h3>

    <form method="post">
        <div class="input-group">
            <input type="text" name="username" placeholder="Admin Username" required>
        </div>
        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <input type="submit" name="login" value="Sign In to Dashboard">
    </form>

    <?php if(isset($error)): ?>
        <div class="error-msg">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>
</div>

</body>
</html>