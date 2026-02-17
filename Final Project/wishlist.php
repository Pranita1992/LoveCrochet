<?php 
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ---------- HANDLE REMOVE ---------- */
if (isset($_GET['remove_id'])) {
    $save_id = intval($_GET['remove_id']);
    $conn->query("DELETE FROM saved_products WHERE id=$save_id AND user_id=$user_id");
    $message = "Item removed from wishlist!";
}

/* ---------- DATA ---------- */
// Query joins saved_products with products to get details
$wishlist_query = $conn->query("
    SELECT sp.id as save_id, p.id as prod_id, p.name, p.image, p.price 
    FROM saved_products sp
    JOIN products p ON sp.product_id = p.id
    WHERE sp.user_id = $user_id
    ORDER BY sp.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist | LoveCrochet</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --pink: #FFF0F5;
            --white: #fff;
            --red: #FF4D4D;
            --dark-red: #B22222;
            --light-pink: #FFE4E1;
        }

        body {
            font-family: 'Segoe UI';
            margin: 0;
            background: var(--pink);
            display: flex;
        }

        /* --- SIDEBAR (Matches your Profile) --- */
        .sidebar {
            width: 250px;
            background: #fff;
            height: 100vh;
            position: fixed;
            padding: 20px;
            border-right: 3px solid var(--light-pink);
            box-sizing: border-box;
        }

        .logo {
            font-family: 'Dancing Script';
            font-size: 2.2rem;
            color: var(--red);
            margin-bottom: 25px;
            display: block;
            text-decoration: none;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            color: #555;
            margin-bottom: 5px;
            transition: 0.3s;
        }

        .sidebar a:hover, .sidebar a.active {
            background: var(--red);
            color: #fff;
        }

        .shop-submenu {
            display: block; /* Keep open by default on this page or use JS */
            padding-left: 15px;
        }

        .shop-submenu a {
            font-size: 0.9rem;
            color: #777;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            box-sizing: border-box;
        }

        .section {
            background: #fff;
            padding: 30px;
            border-radius: 20px;
            min-height: 80vh;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .welcome-name {
            font-family: 'Dancing Script';
            font-size: 3rem;
            color: var(--dark-red);
            margin-top: 0;
        }

        /* --- WISHLIST ITEMS (Matches Mobile Reference) --- */
        .wishlist-item {
            display: flex;
            align-items: center;
            padding: 20px 0;
            border-bottom: 8px solid var(--pink); /* Thick separator */
            position: relative;
        }

        .wishlist-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            margin-right: 20px;
            border: 1px solid var(--light-pink);
        }

        .item-details { flex: 1; }
        .item-name { font-weight: 600; font-size: 1.1rem; color: #333; margin: 0; }
        .item-meta { color: #888; font-size: 0.85rem; margin: 5px 0; }
        .item-price { color: var(--red); font-weight: bold; font-size: 1.2rem; }

        .actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-buy {
            background: var(--red);
            color: #white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: bold;
            color: #fff;
        }

        .btn-remove {
            color: #ccc;
            font-size: 1.2rem;
            transition: 0.3s;
        }

        .btn-remove:hover { color: var(--red); }
    </style>
</head>

<body>

<div class="sidebar">
    <a class="logo">LoveCrochet</a>
    <a href="profile.php" class="nav-link">Dashboard</a>
    <a href="profile.php" class="nav-link">Saved Tutorials</a>
    <a href="profile.php" class="nav-link">Saved Patterns</a>
    <a href="profile.php" class="nav-link">Settings</a>

    <div>
        <a onclick="toggleShop()">🛒 Shop ▼</a>
        <div class="shop-submenu" id="shopSubmenu">
            <a href="cart.php">Cart</a>
            <a href="wishlist.php" class="active">Wishlist</a>
            <a href="orders.php">My Orders</a>
        </div>
    </div>
    
    <hr style="border: 0; border-top: 1px solid var(--light-pink); margin: 20px 0;">
    <a href="logout.php">Logout</a>
</div>

<div class="main-content">

    <?php if($message): ?>
        <p style="background:#e8f5e9;color:#2e7d32;padding:15px;border-radius:8px;"><?= $message ?></p>
    <?php endif; ?>

    <div class="section">
        <h1 class="welcome-name">My Wishlist</h1>
        <p style="color: #888; margin-bottom: 30px;">Items you've hearted from our shop.</p>

        <div class="wishlist-container">
            <?php if ($wishlist_query->num_rows > 0): ?>
                <?php while($row = $wishlist_query->fetch_assoc()): ?>
                    <div class="wishlist-item">
                        <img src="uploads/<?= $row['image'] ?>" onerror="this.src='https://via.placeholder.com/100'">
                        
                        <div class="item-details">
                            <p class="item-name"><?= htmlspecialchars($row['name']) ?></p>
                            <p class="item-meta">Size: Free Size • Qty: 1</p>
                            <p class="item-price">₹<?= number_format($row['price'], 2) ?></p>
                        </div>

                        <div class="actions">
                            <a href="product_details.php?id=<?= $row['prod_id'] ?>" class="btn-buy">Buy Now</a>
                            <a href="wishlist.php?remove_id=<?= $row['save_id'] ?>" 
                               class="btn-remove" 
                               onclick="return confirm('Remove this item?')">
                               <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align:center; padding:50px;">
                    <p style="color:#aaa;">Your wishlist is empty.</p>
                    <a href="index.php" class="btn-buy" style="display:inline-block; margin-top:10px;">Go Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleShop(){
    let s = document.getElementById("shopSubmenu");
    s.style.display = s.style.display === "block" ? "none" : "block";
}
</script>

</body>
</html>