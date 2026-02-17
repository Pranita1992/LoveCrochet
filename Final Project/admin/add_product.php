<?php
// Enable error reporting to see what is wrong if it stays blank
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('../db.php');

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $materials = mysqli_real_escape_string($conn, $_POST['materials']);

    // Image Upload Logic
    $image = time() . '_' . $_FILES['image']['name'];
    $target = "../uploads/" . $image;

    // Based on your table structure: id, name, price, description, image, stock, materials
    $query = "INSERT INTO products (name, price, description, image, stock, materials) 
              VALUES ('$name', '$price', '$description', '$image', '$stock', '$materials')";

    if (mysqli_query($conn, $query)) {
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            header("Location: manage_product.php?msg=added");
            exit();
        } else {
            $error = "Product saved, but image upload failed. Check your 'uploads' folder permissions.";
        }
    } else {
        $error = "Database Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | LoveCrochet</title>
    <style>
        :root { --sidebar-width: 250px; --primary-red: #ff5252; --bg-light: #fff9f9; }
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--bg-light); }
        
        /* Sidebar Styles */
        .sidebar { width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed; border-right: 1px solid #f0e4e4; padding: 30px 15px; }
        .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; display: block; margin-bottom: 30px; }
        .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; display: block; font-weight: 500; margin-bottom: 5px; }
        .active { background: var(--primary-red); color: #fff; }

        /* Main Content & Form */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; }
        .form-card { background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); max-width: 700px; }
        h1 { font-family: 'Brush Script MT', cursive; font-size: 38px; color: #4a0e0e; margin-top: 0; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        .full-width { grid-column: span 2; }
        
        label { font-size: 13px; font-weight: 600; color: #666; margin-bottom: 8px; }
        input, textarea { padding: 12px; border: 1px solid #eee; border-radius: 10px; font-family: inherit; }
        textarea { height: 80px; }
        
        .submit-btn { background: var(--primary-red); color: white; border: none; padding: 15px; border-radius: 10px; font-weight: 600; cursor: pointer; margin-top: 10px; }
        .submit-btn:hover { background: #e04444; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
            <a href="manage_products.php" class="nav-item active">Products</a>
            <a href="manage_tutorials.php" class="nav-item">Tutorials</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Add New Product</h1>
        
        <div class="form-card">
            <?php if(isset($error)): ?>
                <div style="background: #fff5f5; color: #e03131; padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Product Name</label>
                        <input type="text" name="name" placeholder="e.g. Handmade Red Beret" required>
                    </div>

                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" placeholder="25.00" required>
                    </div>

                    <div class="form-group">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock" placeholder="10" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Materials Used</label>
                        <input type="text" name="materials" placeholder="e.g. Milk Cotton Yarn, 3.5mm Hook" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description" placeholder="Write something about this product..."></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Product Image</label>
                        <input type="file" name="image" accept="image/*" required>
                    </div>
                </div>

                <button type="submit" name="submit" class="submit-btn">Save Product</button>
            </form>
        </div>
    </div>

</body>
</html>