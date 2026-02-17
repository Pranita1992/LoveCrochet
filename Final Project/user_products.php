<?php
// user_products.php

include("db.php");

// Start session only if not started already
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include header (make sure header.php does NOT call session_start() again)
include("header.php");

// Fetch all products, newest first
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<style>
:root {
    --primary-pink: #fb6f92;
    --secondary-pink: #ffafcc;
    --bg-color: #fffcfd;
    --text-dark: #4a4a4a;
    --stock-green: #2ecc71;
    --out-red: #e74c3c;
}

body {
    background-color: var(--bg-color);
    font-family: 'Quicksand', sans-serif;
    margin: 0;
    padding: 0;
}

.shop-container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.shop-title {
    text-align: center;
    font-family: 'Dancing Script', cursive;
    font-size: 3rem;
    color: var(--primary-pink);
    margin-bottom: 40px;
}

/* Grid Layout */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
}

/* Product Card */
.card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    border: 1px solid #f0f0f0;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(251, 111, 146, 0.2);
}

.card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: 0.5s;
}

.card:hover img {
    transform: scale(1.05);
}

.card-content {
    padding: 20px;
    text-align: center;
    flex-grow: 1;
}

.card h3 {
    margin: 10px 0;
    font-size: 1.2rem;
    color: var(--text-dark);
}

.price {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--primary-pink);
    margin-bottom: 10px;
}

/* Stock Tags */
.status-tag {
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    margin-bottom: 15px;
}
.stock { color: var(--stock-green); }
.out { color: var(--out-red); }

/* Button */
.btn {
    display: block;
    background-color: var(--primary-pink);
    color: white;
    text-decoration: none;
    padding: 12px;
    border-radius: 0 0 20px 20px;
    font-weight: 600;
    transition: background 0.3s;
    text-align: center;
}

.btn:hover {
    background-color: #e05a7b;
}

/* Responsive adjustments */
@media (max-width: 600px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="shop-container">
    <h1 class="shop-title">Love Crochet Shop</h1>

    <div class="product-grid">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="card">
                <a href="product_details.php?id=<?= $row['id'] ?>">
                    <img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
                         onerror="this.src='https://via.placeholder.com/300x250?text=Crochet+Item'">
                </a>

                <div class="card-content">
                    <h3><?= htmlspecialchars($row['name']) ?></h3>
                    <p class="price">₹<?= number_format($row['price'], 2) ?></p>

                    <!-- Stock status -->
                    <p class="status-tag <?= (intval($row['stock']) > 0) ? "stock" : "out" ?>">
                        ● <?= (intval($row['stock']) > 0) ? "In Stock" : "Out of Stock" ?>
                    </p>
                </div>

                <a class="btn" href="product_details.php?id=<?= $row['id'] ?>">
                    View Details
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include("footer.php"); ?>