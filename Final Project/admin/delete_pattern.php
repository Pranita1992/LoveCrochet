<?php
include('../db.php');

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM pattern_images WHERE pattern_id=$id");

mysqli_query($conn,
"DELETE FROM patterns WHERE id=$id");

header("Location: manage_patterns.php");
?>