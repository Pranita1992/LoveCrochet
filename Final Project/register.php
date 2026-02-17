<?php
include "db.php";

$msg = "";

if (isset($_POST['register'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $pass);

    if (mysqli_stmt_execute($stmt)) {
        $msg = "✅ Registration successful!";
    } else {
        $msg = "❌ Email already exists";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register | Love Crochet</title>
<style>
body{
    background:#fde4ea;
    font-family:Arial;
}
.box{
    width:350px;
    margin:80px auto;
    background:white;
    padding:25px;
    border-radius:8px;
}
h2{text-align:center;color:#b23a6f;}
input,button{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    background:#f6a5c0;
    border:none;
    color:white;
}
a{color:#b23a6f;}
.msg{text-align:center;}
</style>
</head>
<body>

<div class="box">
<h2>Register</h2>
<form method="post">
<input name="name" placeholder="Full Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>
<button name="register">Register</button>
</form>
<p class="msg"><?= $msg ?></p>
<p style="text-align:center">
Already have an account? <a href="login.php">Login</a>
</p>
</div>

</body>
</html>
