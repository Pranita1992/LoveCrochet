<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Query joining products to get the image and name
$orders_query = $conn->prepare("
    SELECT o.*, p.name as product_name, p.image, oi.quantity 
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN products p ON oi.product_id = p.id
    WHERE o.user_id = ? 
    GROUP BY o.id 
    ORDER BY o.order_date DESC
");
$orders_query->bind_param("i", $user_id);
$orders_query->execute();
$orders_result = $orders_query->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders | LoveCrochet</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
    <style>
        :root{ --pink:#FFF0F5; --white:#fff; --red:#FF4D4D; --dark-red:#B22222; --light-pink:#FFE4E1; }
        body{ font-family:'Segoe UI'; margin:0; background:var(--pink); display:flex; }
        
        .sidebar{ width:250px; background:#fff; height:100vh; position:fixed; padding:20px; border-right:3px solid var(--light-pink); }
        .logo{ font-family:'Dancing Script'; font-size:2.2rem; color:var(--red); margin-bottom:25px; display:block; text-decoration:none; }
        .sidebar a{ display:block; padding:12px; border-radius:8px; text-decoration:none; color:#555; margin-bottom:5px; }
        .sidebar a:hover, .sidebar a.active{ background:var(--red); color:#fff; }

        .main-content{ margin-left:280px; padding:40px; width:calc(100% - 280px); }
        .section{ background:#fff; padding:30px; border-radius:20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--light-pink); color: var(--dark-red); }
        td { padding: 15px; border-bottom: 1px solid var(--light-pink); vertical-align: middle; }

        .product-box { display: flex; align-items: center; gap: 15px; }
        .product-box img { width: 70px; height: 70px; object-fit: cover; border-radius: 10px; border: 1px solid var(--light-pink); }
        .product-name { font-weight: 600; color: #333; }
        .status-pill { background: #d4edda; color: #155724; padding: 5px 12px; border-radius: 15px; font-size: 0.85rem; font-weight: bold; }
        .btn-bill { background: var(--red); color: #fff; padding: 8px 18px; border-radius: 20px; text-decoration: none; font-size: 0.9rem; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="" class="logo">LoveCrochet</a>
    <a href="profile.php">Dashboard</a>
    <a onclick="showSection(event,'tutorials')" class="nav-link">Saved Tutorials</a>
    <a onclick="showSection(event,'patterns')" class="nav-link">Saved Patterns</a>
    <a onclick="showSection(event,'settings')" class="nav-link">Settings</a>

    <div>
    <a onclick="toggleShop()">🛒 Shop ▼</a>
    <div class="shop-submenu" id="shopSubmenu">
    <a href="cart.php">Cart</a>
    <a href="wishlist.php">Wishlist</a>
    <a href="orders.php">My Orders</a> </div>
    </div>
    </div>


<div class="main-content">
    <div class="section">
        <h1 style="font-family:'Dancing Script'; color: var(--dark-red); margin-top:0;">Order History</h1>
        
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $orders_result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="product-box">
                            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" onerror="this.src='https://via.placeholder.com/70'">
                            <div>
                                <div class="product-name"><?= htmlspecialchars($row['product_name']) ?></div>
                                <small>Qty: <?= $row['quantity'] ?></small>
                            </div>
                        </div>
                    </td>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= date('d M Y', strtotime($row['order_date'])) ?></td>
                    <td style="font-weight:bold;">₹<?= number_format($row['total_amount'], 2) ?></td>
                    <td><span class="status-pill"><?= htmlspecialchars($row['status']) ?></span></td>
                    <td>
                        <a href="bill.php?order_id=<?= $row['id'] ?>" class="btn-bill">View Bill</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>