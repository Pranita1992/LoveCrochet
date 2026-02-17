<?php
include '../db.php';
session_start();

/* ===== Initialize Message ===== */
$message = "";

/* ===== Handle Status Update ===== */
if(isset($_POST['update_status'])){
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // Update order status in 'orders' table
    mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$order_id");
    $message = "Order #$order_id status updated to '$status'.";
}

/* ===== Handle Delete Order ===== */
if(isset($_GET['delete'])){
    $delete_id = (int)$_GET['delete'];

    // Delete child items first to maintain integrity
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id=$delete_id");
    // Delete the parent order
    mysqli_query($conn, "DELETE FROM orders WHERE id=$delete_id");

    header("Location: manage_orders.php?msg=deleted");
    exit;
}

if(isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    $message = "Order successfully removed from records.";
}

/* ===== SEARCH FEATURE ===== */
$search = "";
$where = "";
if(isset($_GET['search']) && $_GET['search'] != ""){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    // Matching against 'name' (from your DB image) and 'status'
    $where = "WHERE name LIKE '%$search%' 
              OR status LIKE '%$search%'
              OR id LIKE '%$search%'";
}

/* ===== Fetch Orders ===== */
// Using 'order_date' as per your database structure image
$orders = mysqli_query($conn, "SELECT * FROM orders $where ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | LoveCrochet</title>
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-red: #ff5252;
            --bg-light: #fff9f9;
            --text-dark: #4a0e0e;
        }

        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--bg-light); }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed;
            border-right: 1px solid #f0e4e4; padding: 30px 15px; display: flex; flex-direction: column; box-sizing: border-box;
        }
        .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; margin-bottom: 30px; }
        .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; display: block; font-weight: 500; transition: 0.3s; }
        .nav-item.active { background: var(--primary-red); color: #fff; box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2); }
        .nav-item:hover:not(.active) { background: #fff0f0; color: var(--primary-red); }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; width: calc(100% - var(--sidebar-width)); }
        .header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-area h1 { font-family: 'Brush Script MT', cursive; font-size: 40px; color: var(--text-dark); margin: 0; }

        /* --- Search & Message --- */
        .message { background: #e9f7ef; color: #27ae60; padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; font-size: 14px; }
        .search-container { margin-bottom: 25px; }
        .search-container input { padding: 10px 15px; width: 300px; border-radius: 8px; border: 1px solid #eee; outline: none; }
        .btn-search { background: var(--primary-red); color: #fff; padding: 10px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: bold; }

        /* --- Table Styling --- */
        .card { background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .table { width: 100%; border-collapse: collapse; }
        .table th { text-align: left; font-size: 11px; color: #aaa; padding: 15px; border-bottom: 1px solid #eee; text-transform: uppercase; letter-spacing: 1px; }
        .table td { padding: 15px; border-bottom: 1px solid #fafafa; font-size: 14px; color: #444; }
        
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; background: #fff0f0; color: var(--primary-red); }
        .amount { font-weight: bold; color: #2d3436; }
        
        /* Action UI */
        select { padding: 6px; border-radius: 5px; border: 1px solid #eee; font-size: 13px; }
        .btn-update { background: #74b9ff; color: white; border: none; padding: 6px 10px; border-radius: 5px; cursor: pointer; }
        .view-link { color: #0984e3; text-decoration: none; font-weight: 600; font-size: 13px; margin-right: 10px; }
        .delete-link { color: #ff7675; text-decoration: none; font-weight: 600; font-size: 13px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
            <a href="manage_product.php" class="nav-item">Products</a>
            <a href="manage_tutorials.php" class="nav-item">Tutorials</a>
            <a href="manage_patterns.php" class="nav-item">Patterns</a>
            <a href="manage_users.php" class="nav-item">Users</a>
            <a href="manage_orders.php" class="nav-item active">Orders & Bills</a>
            <a href="admin_logout.php"class="nav-item">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-area">
            <h1>Order Management</h1>
        </div>

        <?php if($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <div class="search-container">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by Order ID or Name..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn-search">Search</button>
            </form>
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer Name</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?= $o['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($o['name']) ?></strong><br>
                            <small style="color:#aaa"><?= htmlspecialchars($o['phone']) ?></small>
                        </td>
                        <td class="amount">₹<?= number_format($o['total_amount'], 2) ?></td>
                        <td><span class="badge"><?= $o['status'] ?></span></td>
                        <td style="color:#999; font-size: 12px;"><?= date('M d, Y h:i A', strtotime($o['order_date'])) ?></td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <a href="view_bill.php?id=<?= $o['id'] ?>" target="_blank" class="view-link">View Bill</a>
                                
                                <form method="POST" style="display:flex; gap:5px;">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <select name="status">
                                        <option value="Pending" <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                                        <option value="Confirmed" <?= $o['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                                        <option value="Shipped" <?= $o['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                                        <option value="Delivered" <?= $o['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn-update">Update</button>
                                </form>

                                <a href="?delete=<?= $o['id'] ?>" class="delete-link" onclick="return confirm('Delete this order record?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($orders) == 0): ?>
                        <tr><td colspan="6" style="text-align:center; padding:40px; color:#999;">No orders found matching your search.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>