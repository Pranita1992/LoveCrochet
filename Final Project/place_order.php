<?php
// ==============================
// PLACE ORDER LOGIC
// ==============================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include("db.php");

// Check login
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

$user_id = intval($_SESSION['user_id']);


// ==============================
// FETCH CART ITEMS
// ==============================

$cart_query = mysqli_query($conn, "
SELECT p.id AS product_id, p.price, c.quantity
FROM cart c
JOIN products p ON p.id = c.product_id
WHERE c.user_id = $user_id
");

$cart_items = [];
$subtotal = 0;

while ($row = mysqli_fetch_assoc($cart_query)) {
    $item_total = $row['price'] * $row['quantity'];
    $subtotal += $item_total;
    $cart_items[] = $row;
}

// Stop if cart empty
if (empty($cart_items)) {
    echo "<script>alert('Your cart is empty'); window.location='cart.php';</script>";
    exit;
}


// ==============================
// DELIVERY CALCULATION
// ==============================

$delivery = ($subtotal >= 500) ? 0 : 50;
$total_amount = $subtotal + $delivery;


// ==============================
// GET USER DETAILS FROM FORM
// ==============================

$name = mysqli_real_escape_string($conn, $_POST['name']);
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$city = mysqli_real_escape_string($conn, $_POST['city']);
$pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
$payment_method = mysqli_real_escape_string($conn, $_POST['payment']);


// ==============================
// INSERT ORDER
// ==============================

mysqli_query($conn, "
INSERT INTO orders 
(user_id, name, phone, address, city, pincode, payment_method, total_amount, order_date, status)
VALUES 
($user_id, '$name', '$phone', '$address', '$city', '$pincode', '$payment_method', $total_amount, NOW(), 'Pending')
");

$order_id = mysqli_insert_id($conn);


// ==============================
// INSERT ORDER ITEMS
// ==============================

foreach ($cart_items as $item) {

    $pid = intval($item['product_id']);
    $qty = intval($item['quantity']);
    $price = floatval($item['price']);

    mysqli_query($conn, "
    INSERT INTO order_items 
    (order_id, product_id, quantity, price)
    VALUES 
    ($order_id, $pid, $qty, $price)
    ");
}


// ==============================
// CLEAR CART
// ==============================

mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");


// ==============================
// REDIRECT TO BILL
// ==============================

header("Location: bill.php?order_id=$order_id");
exit;

?>