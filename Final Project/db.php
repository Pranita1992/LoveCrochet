<?php
$servername = "localhost";  // phpMyAdmin/MySQL host
$username = "root";         // phpMyAdmin default user
$password = "";             // phpMyAdmin default password (usually empty in XAMPP)
$dbname = "love_crochet";     // Your database name
$port = 3307;
// Connect to MySQL
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
  //echo "Connected successfully"; // optional
?>
