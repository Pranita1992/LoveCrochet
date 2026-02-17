<?php
include('../db.php');

// 1. Handle Deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id = $id");
    $data = mysqli_fetch_assoc($res);
    
    if (mysqli_query($conn, "DELETE FROM products WHERE id = $id")) {
        if(!empty($data['image'])) @unlink("../uploads/".$data['image']);
        header("Location: manage_products.php?msg=deleted");
        exit();
    }
}

// 2. Fetch Products with Search
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$query = "SELECT * FROM products WHERE name LIKE '%$search%' OR materials LIKE '%$search%' ORDER BY id DESC";
$products = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products | LoveCrochet</title>
    <style>
        :root { --sidebar-width: 250px; --primary-red: #ff5252; --bg-light: #fff9f9; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--bg-light); }
        .sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; border-right: 1px solid #f0e4e4; padding: 30px 15px; }
        .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; margin-bottom: 30px; display:block; }
        .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; display: block; font-weight: 500; }
        .nav-item.active { background: var(--primary-red); color: #fff; }
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .page-header h1 { font-family: 'Brush Script MT', cursive; font-size: 40px; color: #4a0e0e; margin: 0; }
        .controls { display: flex; gap: 15px; align-items: center; }
        .search-bar { padding: 10px 15px; border: 1px solid #ddd; border-radius: 8px; width: 250px; }
        .add-btn { background: var(--primary-red); color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: 600; }
        .table-container { background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .prod-table { width: 100%; border-collapse: collapse; }
        .prod-table th { text-align: left; padding: 15px; color: #aaa; text-transform: uppercase; border-bottom: 2px solid #fdf2f2; font-size: 12px; letter-spacing: 1px; }
        .prod-table td { padding: 15px; border-bottom: 1px solid #f9f9f9; font-size: 14px; }
        .prod-img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; border: 1px solid #eee; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .in-stock { background: #ebfbee; color: #2b8a3e; }
        .low-stock { background: #fff5f5; color: #e03131; }
        .price { color: #2ecc71; font-weight: bold; }
        .action-links a { text-decoration: none; font-weight: 600; margin-right: 10px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
            <a href="manage_product.php" class="nav-item active">Products</a>
            <a href="manage_tutorials.php" class="nav-item">Tutorials</a>
              <a href="manage_patterns.php" class="nav-item">Patterns</a>
            <a href="manage_users.php" class="nav-item">Users</a>
            <a href="manage_orders.php" class="nav-item">Orders & Bills</a>
            <a href="admin_logout.php"class="nav-item">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Product Inventory</h1>
            <div class="controls">
                <form method="GET">
                    <input type="text" name="search" class="search-bar" placeholder="Search by name or materials..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                <a href="add_product.php" class="add-btn">+ Add New</a>
            </div>
        </div>

        <div class="table-container">
            <table class="prod-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product Details</th>
                        <th>Materials</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($products) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><img src="../uploads/<?php echo $row['image']; ?>" class="prod-img" onerror="this.src='https://via.placeholder.com/50'"></td>
                            <td>
                                <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                                <small style="color:#999"><?php echo htmlspecialchars(substr($row['description'], 0, 35)); ?>...</small>
                            </td>
                            <td><em style="color:#777; font-size: 13px;"><?php echo htmlspecialchars($row['materials']); ?></em></td>
                            <td class="price">₹<?php echo number_format($row['price'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo ($row['stock'] > 5) ? 'in-stock' : 'low-stock'; ?>">
                                    <?php echo $row['stock']; ?> <?php echo ($row['stock'] > 5) ? 'In Stock' : 'Low Stock'; ?>
                                </span>
                            </td>
                            <td class="action-links">
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" style="color:#339af0;">Edit</a>
                                <a href="manage_product.php?delete=<?php echo $row['id']; ?>" style="color:#ff5252;" onclick="return confirm('Permanently delete this item?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center; padding:50px; color:#999;">No matching products found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>