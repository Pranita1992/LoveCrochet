<?php
include('../db.php');

$id = intval($_GET['id']);

$res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$item = mysqli_fetch_assoc($res);

if (isset($_POST['update'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']); // numeric stock
    $materials = mysqli_real_escape_string($conn, $_POST['materials']);

    // prevent negative stock
    if ($stock < 0) $stock = 0;

    // Image upload
    if (!empty($_FILES['image']['name'])) {
        $image = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
        $img_query = ", image='$image'";
    } else {
        $img_query = "";
    }

    $update = "UPDATE products SET 
               name='$name',
               price='$price',
               stock='$stock',
               materials='$materials'
               $img_query
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        header("Location: manage_product.php?msg=updated");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f6f2f4;
    padding: 40px;
}

.form-box {
    background: white;
    max-width: 500px;
    margin: auto;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #b22222;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ddd;
}

.price-box {
    display: flex;
    align-items: center;
}

.price-box span {
    background: #ff4d6d;
    color: white;
    padding: 10px;
    border-radius: 8px 0 0 8px;
}

.price-box input {
    border-radius: 0 8px 8px 0;
    border-left: none;
}

button {
    background: #ff4d6d;
    color: white;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #e63950;
}

img {
    width: 120px;
    border-radius: 10px;
    margin: 10px 0;
}
</style>
</head>

<body>

<div class="form-box">

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>
<input type="text" name="name" value="<?= $item['name'] ?>" required>

<label>Price</label>
<div class="price-box">
    <span>₹</span>
    <input type="number" step="0.01" name="price"
           value="<?= $item['price'] ?>" required>
</div>

<label>Materials</label>
<input type="text" name="materials"
       value="<?= $item['materials'] ?>">

<label>Stock Quantity</label>
<input type="number" name="stock"
       value="<?= $item['stock'] ?>"
       min="0" required>

<label>Current Image</label><br>
<img src="../uploads/<?= $item['image'] ?>">

<label>Change Image</label>
<input type="file" name="image">

<button type="submit" name="update">
Update Product
</button>

</form>

</div>

</body>
</html>