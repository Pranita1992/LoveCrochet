<?php
include('../db.php');
session_start();

// --- 1. HANDLE FEATURE TOGGLE ACTIONS WITH LIMITS ---

// Toggle Product Featured Status (Limit 10)
if(isset($_GET['feature_id'])){
    $id = intval($_GET['feature_id']);
    $current = intval($_GET['current']);
    
    if($current == 0) { // If trying to FEATURE
        $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM products WHERE is_featured=1"));
        if($check['total'] >= 10) {
            header("Location: admin_dashboard.php?msg=limit_reached");
            exit;
        }
    }
    
    $new_status = $current ? 0 : 1;
    mysqli_query($conn, "UPDATE products SET is_featured=$new_status WHERE id=$id");
    header("Location: admin_dashboard.php?msg=product_updated");
    exit;
}

// Toggle Pattern Featured Status (Limit 10)
if(isset($_GET['feature_pattern_id'])){
    $id = intval($_GET['feature_pattern_id']);
    $current = intval($_GET['current']);
    
    if($current == 0) { // If trying to FEATURE
        $check = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM patterns WHERE is_featured=1"));
        if($check['total'] >= 10) {
            header("Location: admin_dashboard.php?msg=limit_reached");
            exit;
        }
    }
    
    $new_status = $current ? 0 : 1;
    mysqli_query($conn, "UPDATE patterns SET is_featured=$new_status WHERE id=$id");
    header("Location: admin_dashboard.php?msg=pattern_updated");
    exit;
}

// --- 2. FETCH COUNTS FOR STAT CARDS ---
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM users"))['total'] ?? 0;
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM orders"))['total'] ?? 0;
$tutorial_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM tutorials"))['total'] ?? 0;
$pattern_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as total FROM patterns"))['total'] ?? 0;

// Calculate featured counts
$feat_prod = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products WHERE is_featured=1"));
$feat_pat = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM patterns WHERE is_featured=1"));
$total_featured = $feat_prod + $feat_pat;

// --- 3. FETCH DATA FOR GRIDS ---
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 10");
$patterns = mysqli_query($conn, "SELECT * FROM patterns ORDER BY id DESC LIMIT 10");

// Corrected JOIN to match your 'orders' table (using 'name' and 'order_date')
$recent_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | LoveCrochet</title>
    <style>
        :root {
            --sidebar-width: 250px;
            --clr-tuts: #ff7675;
            --clr-pats: #a29bfe;
            --clr-orders: #74b9ff;
            --clr-users: #55efc4;
            --clr-featured: #fab1a0;
            --primary-red: #ff5252;
            --bg-light: #fff9f9;
        }

        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; background: var(--bg-light); }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed;
            border-right: 1px solid #f0e4e4; padding: 30px 15px; display: flex; flex-direction: column;
            box-sizing: border-box;
        }
        .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; margin-bottom: 30px; }
        .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; display: block; font-weight: 500; transition: 0.3s; }
        .nav-item.active { background: var(--primary-red); color: #fff; box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2); }
        .nav-item:hover:not(.active) { background: #fff0f0; color: var(--primary-red); }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; width: calc(100% - var(--sidebar-width)); box-sizing: border-box; }
        .welcome-header h1 { font-family: 'Brush Script MT', cursive; font-size: 45px; color: #4a0e0e; margin: 0; }
        
        /* --- Alert Msg --- */
        .msg-box { padding: 10px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; text-align: center; }
        .msg-err { background: #ffe3e3; color: #e03131; }

        /* --- Stats Row --- */
        .stats-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 20px; margin-top: 30px; }
        .small-card { padding: 20px; border-radius: 15px; color: #fff; text-align: center; transition: 0.3s; }
        .small-card .num { font-size: 32px; font-weight: 800; }
        .small-card .label { font-size: 11px; text-transform: uppercase; font-weight: 700; margin-top: 5px; opacity: 0.9; }
        .bg-tuts { background: var(--clr-tuts); }
        .bg-pats { background: var(--clr-pats); }
        .bg-orders { background: var(--clr-orders); }
        .bg-users { background: var(--clr-users); }
        .bg-featured { background: var(--clr-featured); }

        /* --- Featured Grids --- */
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-top: 40px; }
        .featured-grid { display: flex; gap: 20px; overflow-x: auto; padding: 10px 0 20px; scrollbar-width: thin; }
        .featured-card { 
            min-width: 200px; background: #fff; border-radius: 15px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; text-align: center;
        }
        .featured-card img { width: 100%; height: 130px; object-fit: cover; }
        .featured-card-body { padding: 15px; }
        .featured-card .title { font-weight: 600; font-size: 14px; margin-bottom: 10px; height: 34px; overflow: hidden; }
        .btn-feature { 
            text-decoration: none; padding: 6px 12px; border-radius: 8px; 
            color: #fff; font-size: 11px; font-weight: bold; display: inline-block;
        }

        /* --- Table --- */
        .recent-section { margin-top: 40px; background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .recent-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .recent-table th { text-align: left; font-size: 12px; color: #aaa; padding: 12px; border-bottom: 1px solid #eee; text-transform: uppercase; }
        .recent-table td { padding: 15px 12px; font-size: 14px; border-bottom: 1px solid #fafafa; }
        .status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; background: #ebfbee; color: #2b8a3e; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item active">Dashboard</a>
            <a href="manage_product.php" class="nav-item">Products</a>
            <a href="manage_tutorials.php" class="nav-item">Tutorials</a>
            <a href="manage_patterns.php" class="nav-item">Patterns</a>
            <a href="manage_users.php" class="nav-item">Users</a>
            <a href="manage_orders.php" class="nav-item">Orders & Bills</a>
            <a href="admin_logout.php"class="nav-item">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-header">
            <h1>Hello, Admin</h1>
            <p>Managing the heart of handmade crochet.</p>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'limit_reached'): ?>
            <div class="msg-box msg-err">⚠️ You have reached the limit of 10 featured items in this category.</div>
        <?php endif; ?>

        <div class="stats-row">
            <div class="small-card bg-tuts"><div class="num"><?php echo $tutorial_count; ?></div><div class="label">Tutorials</div></div>
            <div class="small-card bg-pats"><div class="num"><?php echo $pattern_count; ?></div><div class="label">Patterns</div></div>
            <div class="small-card bg-orders"><div class="num"><?php echo $order_count; ?></div><div class="label">Orders</div></div>
            <div class="small-card bg-users"><div class="num"><?php echo $user_count; ?></div><div class="label">Users</div></div>
            <div class="small-card bg-featured"><div class="num"><?php echo $total_featured; ?></div><div class="label">Total Featured</div></div>
        </div>

        <div class="section-header">
            <h3>Manage Recent Products (Max 10) <span style="font-size:12px; color:var(--clr-tuts);"><?php echo $feat_prod; ?>/10 Featured</span></h3>
        </div>
        <div class="featured-grid">
            <?php while($prod = mysqli_fetch_assoc($products)): ?>
                <div class="featured-card">
                    <img src="../<?php echo $prod['image']; ?>" onerror="this.src='https://via.placeholder.com/200x130?text=No+Image'">
                    <div class="featured-card-body">
                        <div class="title"><?php echo htmlspecialchars($prod['name']); ?></div>
                        <a href="?feature_id=<?php echo $prod['id']; ?>&current=<?php echo $prod['is_featured']; ?>" 
                           class="btn-feature" 
                           style="background: <?php echo $prod['is_featured'] ? '#d9480f' : '#2b8a3e'; ?>">
                            <?php echo $prod['is_featured'] ? 'Remove Featured' : 'Set Featured'; ?>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="section-header">
            <h3>Manage Recent Patterns (Max 10) <span style="font-size:12px; color:var(--clr-pats);"><?php echo $feat_pat; ?>/10 Featured</span></h3>
        </div>
        <div class="featured-grid">
            <?php while($pat = mysqli_fetch_assoc($patterns)): ?>
                <div class="featured-card">
                    <img src="../<?php echo $pat['image_path']; ?>" onerror="this.src='https://via.placeholder.com/200x130?text=No+Image'">
                    <div class="featured-card-body">
                        <div class="title"><?php echo htmlspecialchars($pat['title']); ?></div>
                        <a href="?feature_pattern_id=<?php echo $pat['id']; ?>&current=<?php echo $pat['is_featured']; ?>" 
                           class="btn-feature" 
                           style="background: <?php echo $pat['is_featured'] ? '#d9480f' : '#2b8a3e'; ?>">
                            <?php echo $pat['is_featured'] ? 'Remove Featured' : 'Set Featured'; ?>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div class="recent-section">
            <h3>Recent Orders</h3>
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($recent_orders) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($recent_orders)): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><b>₹<?php echo number_format($row['total_amount'], 2); ?></b></td>
                                <td><span class="status"><?php echo $row['status']; ?></span></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;">No recent orders.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>