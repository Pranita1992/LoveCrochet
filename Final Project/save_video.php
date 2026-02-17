<?php
session_start();
// Replace with actual user session check
$user_id = $_SESSION['user_id'] ?? 1; 

if (isset($_POST['tutorial_id'])) {
    $tutorial_id = $_POST['tutorial_id'];
    
    // Database connection
    $conn = new mysqli("localhost", "root", "", "crochet_db");
    
    // Check if already saved
    $check = "SELECT id FROM saved_tutorials WHERE user_id = ? AND tutorial_id = ?";
    $stmt = $conn->prepare($check);
    $stmt->bind_param("ii", $user_id, $tutorial_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows == 0) {
        $insert = "INSERT INTO saved_tutorials (user_id, tutorial_id) VALUES (?, ?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("ii", $user_id, $tutorial_id);
        $stmt->execute();
        echo "Saved!";
    } else {
        echo "Already saved.";
    }
}
?>