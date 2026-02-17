<?php
// Start session safely (ONLY once)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db.php";

// Get first letter of username
$initial = "U";
if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    $initial = strtoupper(substr($_SESSION['username'], 0, 1));
    $_SESSION['user_initial'] = $initial;
}

// ✅ Cart item count
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>LoveCrochet</title>

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">

<style>
:root {
    --accent-pink: #ffafcc;
    --deep-pink: #fb6f92;
    --soft-white: #fffcfd;
    --text-gray: #4a4a4a;
    --card-shadow: 0 10px 20px rgba(251, 111, 146, 0.12);
}

body {
    margin: 0;
    font-family: 'Quicksand', sans-serif;
    background-color: var(--soft-white);
    color: var(--text-gray);
}

/* Header */
header {
    background: #fff;
    padding: 15px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Logo */
.logo {
    font-family: 'Dancing Script', cursive;
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--deep-pink);
    text-decoration: none;
}

/* Navigation */
.nav-links {
    display: flex;
    gap: 25px;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    color: var(--text-gray);
    font-weight: 600;
}

/* Search */
.search-container input {
    padding: 10px 20px;
    border-radius: 25px;
    border: 1.5px solid var(--accent-pink);
    outline: none;
}

/* User actions */
.user-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* Cart icon */
.cart-icon {
    position: relative;
    font-size: 1.6rem;
    text-decoration: none;
}

.cart-badge {
    position: absolute;
    top: -8px;
    right: -10px;
    background: var(--deep-pink);
    color: white;
    font-size: 0.7rem;
    padding: 3px 7px;
    border-radius: 50%;
    font-weight: bold;
}

/* Profile circle */
.profile-circle {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--deep-pink), var(--accent-pink));
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    text-decoration: none;
}

/* Shared grid styles */
.main-content {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.grid-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
}

.card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: var(--card-shadow);
    transition: 0.3s;
    border: 1px solid rgba(255, 175, 204, 0.2);
}

.card:hover {
    transform: translateY(-5px);
}

.img-container {
    width: 100%;
    height: 230px;
    overflow: hidden;
}

.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.card-body {
    padding: 20px;
}

.price {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--deep-pink);
}
</style>
</head>

<body>

<header>

<a href="user_dashboard.php" class="logo">LoveCrochet</a>

<div class="nav-links">
    <a href="user_dashboard.php">Home</a>
    <a href="patterns.php">Patterns</a>
    <a href="tutorials.php">Tutorials</a>
    <a href="user_products.php">Shop</a>

    <div class="search-container">
        <input type="text" placeholder="Search...">
    </div>
</div>

<div class="user-actions">

<!-- ✅ Cart icon -->
<a href="cart.php" class="cart-icon">
🛒
<?php if ($cart_count > 0): ?>
<span class="cart-badge"><?= $cart_count ?></span>
<?php endif; ?>
</a>

<?php if (isset($_SESSION['user_initial'])): ?>

<a href="profile.php" class="profile-circle">
<?= htmlspecialchars($_SESSION['user_initial']) ?>
</a>

<?php else: ?>

<a href="register.php" style="color: var(--deep-pink); text-decoration:none; font-weight:bold;">
Sign Up
</a>

<?php endif; ?>

</div>

</header>