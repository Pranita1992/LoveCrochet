<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include("../db.php"); 

// 1. ADMIN SECURITY
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$order_id = intval($_GET['id']);

// HANDLE STATUS UPDATE
if (isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['order_status']);
    mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    header("Location: view_bill.php?id=$order_id");
    exit();
}

$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id");
$order = mysqli_fetch_assoc($order_query);
$items_query = mysqli_query($conn, "SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | View Invoice</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #fdf7f7;
            display: flex;
            color: #444;
        }

        /* --- SIDEBAR STYLE (MATCHED) --- */
        .sidebar {
            width: 260px;
            background: white;
            height: 100vh;
            padding: 40px 0;
            position: sticky;
            top: 0;
            flex-shrink: 0;
        }

        .logo {
            font-family: 'Brush Script MT', cursive, sans-serif;
            font-size: 32px;
            color: #e55e5e;
            padding: 0 30px;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            padding: 15px 30px;
            text-decoration: none;
            color: #555;
            font-weight: 500;
            font-size: 16px;
            transition: 0.3s;
        }

        .sidebar a.active {
            background: #ff5c5c;
            color: white;
            margin-right: 20px;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        .sidebar a:hover:not(.active) {
            color: #ff5c5c;
        }

        /* --- CONTENT AREA --- */
        .main {
            flex: 1;
            padding: 40px;
        }

        h1 {
            font-family: 'Brush Script MT', cursive, sans-serif;
            font-size: 36px;
            color: #4a1d1d;
            margin: 0 0 30px 0;
        }

        /* --- BILL CARD --- */
        .bill-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .status-badge {
            position: absolute;
            top: 40px;
            right: 40px;
            background: #fff0f0;
            color: #ff5c5c;
            padding: 8px 18px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 13px;
            border: 1px solid #ffcece;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .info-section h3 {
            color: #e55e5e;
            margin-bottom: 10px;
            font-size: 18px;
        }

        /* --- ITEMS TABLE --- */
        .item-row {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f9f9f9;
        }

        .item-row img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 12px;
            background: #fff0f0;
            margin-right: 20px;
        }

        .item-details { flex: 1; }
        .item-details b { font-size: 16px; color: #333; }
        
        .price-col {
            text-align: right;
            font-weight: 600;
            color: #444;
        }

        .total-box {
            margin-top: 30px;
            text-align: right;
            padding-top: 20px;
            border-top: 2px solid #fdf7f7;
        }

        .grand-total {
            font-size: 28px;
            color: #e55e5e;
            font-weight: bold;
        }

        /* --- CONTROLS --- */
        .controls {
            margin-top: 40px;
            padding: 25px;
            background: #fdf7f7;
            border-radius: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        select {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #eee;
            outline: none;
            background: white;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-update { background: #4a1d1d; color: white; }
        .btn-print { background: #ff5c5c; color: white; }
        .btn:hover { opacity: 0.9; transform: translateY(-2px); }

        @media print {
            .sidebar, .controls { display: none !important; }
            .main { padding: 0; }
            .bill-card { box-shadow: none; border: none; width: 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="logo">LoveCrochet</div>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_product.php">Products</a>
    <a href="manage_tutorials.php">Tutorials</a>
    <a href="manage_patterns.php">Patterns</a>
    <a href="manage_users.php">Users</a>
    <a href="manage_orders.php" class="active">Orders and Bills</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">
    <h1>Order Invoice</h1>

    <div class="bill-card">
        <div class="status-badge"><?= strtoupper($order['status']) ?></div>
        
        <div class="info-section">
            <div>
                <h3>Customer Information</h3>
                <b>Name:</b> <?= htmlspecialchars($order['name']) ?><br>
                <b>Phone:</b> <?= htmlspecialchars($order['phone']) ?><br>
                <b>Email:</b> <?= htmlspecialchars($order['user_id']) ?>
            </div>
            <div style="text-align: right;">
                <h3>Shipping Address</h3>
                <?= htmlspecialchars($order['address']) ?><br>
                <?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
                <b>Payment:</b> <?= strtoupper($order['payment_method']) ?>
            </div>
        </div>

        <h3 style="color: #bbb; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Items Ordered</h3>

        <?php while($item = mysqli_fetch_assoc($items_query)): ?>
        <div class="item-row">
            <img src="../uploads/<?= htmlspecialchars($item['image']) ?>">
            <div class="item-details">
                <b><?= htmlspecialchars($item['name']) ?></b><br>
                <span style="color: #888;">Unit Price: ₹<?= number_format($item['price'], 2) ?></span>
            </div>
            <div class="price-col">
                Qty: <?= $item['quantity'] ?><br>
                ₹<?= number_format($item['price'] * $item['quantity'], 2) ?>
            </div>
        </div>
        <?php endwhile; ?>

        <div class="total-box">
            <div style="color: #888; margin-bottom: 5px;">Grand Total</div>
            <div class="grand-total">₹<?= number_format($order['total_amount'], 2) ?></div>
        </div>

        <div class="controls">
            <form method="POST" style="display:flex; gap:15px; align-items:center;">
                <b style="font-size: 14px;">Update Status:</b>
                <select name="order_status">
                    <option value="Pending" <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                    <option value="Confirmed" <?= $order['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                    <option value="Shipped" <?= $order['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                    <option value="Delivered" <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                    <option value="Cancelled" <?= $order['status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
                </select>
                <button type="submit" name="update_status" class="btn btn-update">Save Changes</button>
            </form>
            <button onclick="window.print()" class="btn btn-print">🖨️ Print Invoice</button>
        </div>
    </div>
</div>

</body>
</html>