<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "db.php";

// --- HELPER FUNCTION FOR IMAGES ---
function get_image_url($path) {
    if (empty($path)) return 'https://via.placeholder.com/280x240?text=No+Image';
    if (filter_var($path, FILTER_VALIDATE_URL)) return $path;
    if (strpos($path, 'uploads/') === false) {
        return 'uploads/' . $path;
    }
    return $path;
}

// --- SEARCH LOGIC ---
$search_term = "";
$search_prod_filter = "WHERE is_featured = 1";
$search_pat_filter = "WHERE is_featured = 1";

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = mysqli_real_escape_string($conn, $_GET['search']);
    // When searching, we ignore "is_featured" to show all relevant results
    $search_prod_filter = "WHERE name LIKE '%$search_term%' OR description LIKE '%$search_term%'";
    $search_pat_filter = "WHERE title LIKE '%$search_term%' OR description LIKE '%$search_term%'";
}

// Fetch Products
$prod_sql = "SELECT * FROM products $search_prod_filter ORDER BY id DESC";
$prod_result = $conn->query($prod_sql);

// Fetch Patterns
$pat_sql = "SELECT * FROM patterns $search_pat_filter ORDER BY id DESC";
$pat_result = $conn->query($pat_sql);

// Get user initial
$initial = "U";
if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
    $initial = strtoupper(substr($_SESSION['username'], 0, 1));
    $_SESSION['user_initial'] = $initial;
}

// Cart count
$cart_count = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += (isset($item['quantity']) ? $item['quantity'] : 0);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LoveCrochet | Your Creative Haven</title>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root {
    --accent-pink: #f994b9;
    --deep-pink: #fb6f92;
    --soft-white: #fffcfd;
    --text-gray: #4a4a4a;
}

body { margin: 0; font-family: 'Quicksand', sans-serif; background-color: var(--soft-white); color: var(--text-gray); overflow-x: hidden; }

header {
    background: rgba(255,255,255,0.95);
    padding: 12px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    position: sticky; top: 0; z-index: 1000;
}

.logo { font-family: 'Dancing Script', cursive; font-size: 2.2rem; color: var(--deep-pink); text-decoration: none; }

.nav-links { display: flex; gap: 25px; align-items: center; }
.nav-links a { text-decoration: none; color: var(--text-gray); font-weight: 600; transition: 0.3s; }
.nav-links a:hover { color: var(--deep-pink); }

/* --- SEARCH BAR CSS --- */
.search-box {
    display: flex;
    background: #f0f0f0;
    padding: 5px 15px;
    border-radius: 25px;
    align-items: center;
    margin: 0 20px;
}
.search-box input {
    border: none; background: transparent; outline: none; padding: 8px; font-size: 0.9rem; width: 180px;
}
.search-box button {
    border: none; background: transparent; cursor: pointer; color: var(--deep-pink); font-size: 1.1rem;
}

.user-actions { display: flex; gap: 20px; align-items: center; }

.cart-icon { position: relative; font-size: 1.6rem; text-decoration: none; }
.cart-badge {
    position: absolute; top: -8px; right: -10px; background: var(--deep-pink); color: white;
    font-size: 0.7rem; padding: 3px 7px; border-radius: 50%;
}

.profile-circle {
    width: 42px; height: 42px; background: var(--deep-pink); color: white; border-radius: 50%;
    display: flex; align-items: center; justify-content: center; font-weight: bold; text-decoration: none;
}

/* --- HERO & GRID --- */
.hero {
    background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
    url('https://images.unsplash.com/photo-1621345914101-9492167f2e13?q=80&w=1470&auto=format&fit=crop');
    background-size: cover; background-position: center; padding: 100px 20px; text-align: center; color: white;
}
.hero h1 { font-family: 'Dancing Script', cursive; font-size: 4.5rem; margin: 0; }

.main-content { max-width: 1200px; margin: 50px auto; padding: 0 20px; }
.section-title { text-align: center; font-family: 'Dancing Script', cursive; font-size: 3rem; color: var(--deep-pink); margin: 60px 0 40px; }

.grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 35px; }

.card { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06); transition: 0.3s; }
.card:hover { transform: translateY(-10px); }
.img-container { width: 100%; height: 250px; overflow: hidden; background: #f8f8f8; }
.card img { width: 100%; height: 100%; object-fit: cover; }
.card-body { padding: 25px; text-align: center; }
.card-body h3 { margin: 0 0 15px; font-size: 1.2rem; }

.btn-view {
    display: inline-block; background: var(--deep-pink); color: white; padding: 10px 25px;
    border-radius: 30px; text-decoration: none; font-weight: 600; border: 2px solid var(--deep-pink);
}
.btn-view:hover { background: transparent; color: var(--deep-pink); }

.search-msg { text-align: center; margin-bottom: 30px; font-size: 1.2rem; color: var(--text-gray); }

@media (max-width: 768px) {
    header { flex-direction: column; gap: 15px; }
    .search-box { width: 90%; margin: 10px 0; }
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
    </div>

    <form action="user_dashboard.php" method="GET" class="search-box">
        <input type="text" name="search" placeholder="Search patterns or products..." value="<?= htmlspecialchars($search_term) ?>">
        <button type="submit"><i class="fa fa-search"></i></button>
    </form>

    <div class="user-actions">
        <a href="cart.php" class="cart-icon">
            🛒<?php if ($cart_count > 0): ?><span class="cart-badge"><?= $cart_count ?></span><?php endif; ?>
        </a>

        <?php if (isset($_SESSION['user_initial'])): ?>
            <a href="profile.php" class="profile-circle"><?= htmlspecialchars($_SESSION['user_initial']) ?></a>
        <?php else: ?>
            <a href="login.php" style="color:var(--deep-pink);text-decoration:none;font-weight:600;">Login</a>
        <?php endif; ?>
    </div>
</header>

<section class="hero">
    <h1>Stitch Your Story</h1>
    <p>Premium handmade creations and digital patterns for every artisan.</p>
</section>

<div class="main-content">

    <?php if(!empty($search_term)): ?>
        <div class="search-msg">Showing results for: "<strong><?= htmlspecialchars($search_term) ?></strong>" | <a href="user_dashboard.php" style="color:var(--deep-pink)">Clear Search</a></div>
    <?php endif; ?>

    <h2 class="section-title">Products</h2>
    <div class="grid-container">
        <?php if ($prod_result && $prod_result->num_rows > 0): ?>
            <?php while ($prod = $prod_result->fetch_assoc()): ?>
            <div class="card">
                <div class="img-container">
                    <img src="<?= get_image_url($prod['image']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" onerror="this.src='https://via.placeholder.com/280x240?text=No+Image'">
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($prod['name']) ?></h3>
                    <a href="product_details.php?id=<?= $prod['id'] ?>" class="btn-view">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; grid-column: 1/-1;">No products found.</p>
        <?php endif; ?>
    </div>

    <h2 class="section-title">Patterns</h2>
    <div class="grid-container">
        <?php if ($pat_result && $pat_result->num_rows > 0): ?>
            <?php while ($pat = $pat_result->fetch_assoc()): ?>
            <div class="card">
                <div class="img-container">
                    <img src="<?= get_image_url($pat['image_path']) ?>" alt="<?= htmlspecialchars($pat['title']) ?>" onerror="this.src='https://via.placeholder.com/280x240?text=No+Image'">
                </div>
                <div class="card-body">
                    <h3><?= htmlspecialchars($pat['title']) ?></h3>
                    <a href="view_pattern.php?id=<?= $pat['id'] ?>" class="btn-view">View Details</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; grid-column: 1/-1;">No patterns found.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>