<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $uid = $_SESSION['user_id'];
    $pid = intval($_GET['id']);
    // Use INSERT IGNORE to handle the UNIQUE constraint gracefully
    $conn->query("INSERT IGNORE INTO saved_patterns (user_id, pattern_id) VALUES ($uid, $pid)");
    header("Location: profile.php?msg=Pattern saved!");
}
?>