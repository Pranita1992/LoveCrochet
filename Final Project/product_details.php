<?php
session_start(); // start session
include("db.php");

// 1. Get Product Data
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($query);

    if (!$product) {
        die("Product not found.");
    }
} else {
    header("Location: user_products.php");
    exit;
}

// 2. Handle Button Actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please login first!'); window.location='login.php';</script>";
        exit;
    }

    $user_id = intval($_SESSION['user_id']);
    $prod_id = intval($product['id']);
    $stock_qty = intval($product['stock']); // Convert stock to integer

    // ADD TO CART
    if (isset($_POST['add_to_cart'])) {
        if ($stock_qty <= 0) {
            echo "<script>alert('Product is out of stock!');</script>";
        } else {
            $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id=$user_id AND product_id=$prod_id");
            if (mysqli_num_rows($check) == 0) {
                mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $prod_id, 1)");
                echo "<script>alert('Added to Cart! 🛒'); window.location='cart.php';</script>";
            } else {
                echo "<script>alert('Already in your cart!');</script>";
            }
        }
    }

    // SAVE TO PROFILE
    if (isset($_POST['save_to_profile'])) {
        $check = mysqli_query($conn, "SELECT * FROM saved_products WHERE user_id=$user_id AND product_id=$prod_id");
        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn, "INSERT INTO saved_products (user_id, product_id) VALUES ($user_id, $prod_id)");
            echo "<script>alert('Saved to Profile! ❤️');</script>";
        } else {
            echo "<script>alert('Already saved!');</script>";
        }
    }
}

// 3. Stock display (without showing quantity)
$stock_qty = intval($product['stock']);
$stock_status = ($stock_qty > 0) ? "in-stock" : "out-stock";
$stock_text = ($stock_qty > 0) ? "In Stock" : "Out of Stock";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($product['name']) ?> | LoveCrochet</title>
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
    --primary: #fb6f92;
    --secondary: #6a4c93;
    --bg: #fffcfd;
    --text: #4a4a4a;
    --success: #2ecc71;
    --danger: #e74c3c;
}

body { font-family: 'Quicksand', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 0; }
.wrapper { max-width: 1100px; margin: 50px auto; padding: 20px; }

.product-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    background: white;
    padding: 40px;
    border-radius: 30px;
    box-shadow: 0 15px 40px rgba(251, 111, 146, 0.1);
}

.image-box { position: sticky; top: 100px; }
.image-box img { width: 100%; border-radius: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); transition: transform 0.3s ease; }
.image-box img:hover { transform: scale(1.02); }

.details h2 { font-size: 2.5rem; color: var(--primary); margin-top: 0; }
.price { font-size: 1.8rem; font-weight: 700; color: var(--text); margin: 10px 0; }

.availability { display: inline-block; padding: 6px 15px; border-radius: 50px; font-size: 14px; font-weight: bold; margin-bottom: 20px; }
.in-stock { background: #e8fcf1; color: var(--success); }
.out-stock { background: #fdeaea; color: var(--danger); }

.description { line-height: 1.6; color: #666; margin-bottom: 30px; }

.materials-box { background: #fef0f4; padding: 20px; border-left: 5px solid var(--primary); border-radius: 10px; margin: 20px 0; }

.btn-group { display: flex; gap: 15px; }
.btn { flex: 1; padding: 15px 25px; border: none; border-radius: 15px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 10px; }
.btn-cart { background: var(--primary); color: white; }
.btn-cart:hover { background: #e05a7b; transform: translateY(-3px); }
.btn-save { background: var(--secondary); color: white; }
.btn-save:hover { background: #563d7a; transform: translateY(-3px); }
.btn:disabled { background: #ccc; cursor: not-allowed; transform: none; }

@media (max-width: 800px) { .product-container { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="wrapper">
    <div class="product-container">
        <div class="image-box">
            <img src="uploads/<?= htmlspecialchars($product['image']) ?>" 
                 onerror="this.src='https://via.placeholder.com/500x500?text=Product+Image'">
        </div>

        <div class="details">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p class="price">₹<?= number_format($product['price'], 2) ?></p>
            <span class="availability <?= $stock_status ?>">● <?= $stock_text ?></span>

            <p class="description"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

            <h3>Materials Used</h3>
            <div class="materials-box"><?= htmlspecialchars($product['materials']) ?></div>

            <form method="POST" class="btn-group">
                <button type="submit" name="add_to_cart" class="btn btn-cart" 
                    <?= ($stock_qty <= 0) ? 'disabled' : '' ?>>
                    Add to Cart 🛒
                </button>
                <button type="submit" name="save_to_profile" class="btn btn-save">
                    Save to Profile ❤️
                </button>
            </form>
        </div>
    </div>
</div>

</body>
</html>