<?php
include('../db.php');

// Check if form was submitted
if(isset($_POST['update_status'])){
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    // Sanitize inputs (optional but recommended)
    $order_id = mysqli_real_escape_string($conn, $order_id);
    $status = mysqli_real_escape_string($conn, $status);

    // Update the order status
    $update = mysqli_query($conn, "
        UPDATE orders
        SET status='$status'
        WHERE id=$order_id
    ");

    if($update){
        // Successfully updated, redirect back to manage_orders
        header("Location: admin/manage_orders.php");
        exit;
    } else {
        echo "Error updating order: " . mysqli_error($conn);
    }
} else {
    // If accessed directly without POST
    header("Location: admin/manage_orders.php");
    exit;
}
?>