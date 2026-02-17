<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ---------- ADD TO CART ---------- */
if (isset($_POST['add_to_cart'])) {

    $product_id = intval($_POST['product_id']);
    $quantity = max(1, intval($_POST['quantity']));

    $q = $conn->query("SELECT * FROM products WHERE id=$product_id");

    if ($q && $q->num_rows > 0) {

        $p = $q->fetch_assoc();

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                "id" => $p['id'],
                "title" => $p['title'],
                "price" => $p['price_inr'],
                "image" => $p['thumbnail_url'],
                "quantity" => $quantity
            ];
        }

        $message = "Product added to cart!";
    }
}

/* ---------- REMOVE FROM CART ---------- */
if (isset($_GET['remove'])) {
    $rid = intval($_GET['remove']);
    unset($_SESSION['cart'][$rid]);
}

/* ---------- SEARCH ---------- */
$search = $_GET['search'] ?? "";
$search_sql = $search ? "WHERE title LIKE '%$search%'" : "";

$products_q = $conn->query("
SELECT * FROM products
$search_sql
ORDER BY id DESC
");

/* ---------- ORDERS ---------- */
$orders_q = $conn->query("
SELECT * FROM orders
WHERE user_id=$user_id
ORDER BY id DESC
");

/* ---------- CART TOTAL ---------- */
$cart_total = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $i) {
        $cart_total += $i['price'] * $i['quantity'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Shop | LoveCrochet</title>

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

<style>
:root{
--pink:#FFF0F5;
--red:#FF4D4D;
--dark-red:#B22222;
--light-pink:#FFE4E1;
}

body{
font-family:'Segoe UI';
margin:0;
background:var(--pink);
display:flex;
}

/* ===== SIDEBAR (same as profile) ===== */

.sidebar{
width:250px;
background:#fff;
height:100vh;
position:fixed;
padding:20px;
border-right:3px solid var(--light-pink);
}

.logo{
font-family:'Dancing Script';
font-size:2.2rem;
color:var(--red);
margin-bottom:25px;
display:block;
}

.sidebar a{
display:block;
padding:12px;
border-radius:8px;
cursor:pointer;
text-decoration:none;
color:#555;
}

.sidebar a:hover,
.sidebar a.active{
background:var(--red);
color:#fff;
}

/* ===== MAIN ===== */

.main{
margin-left:280px;
padding:40px;
width:calc(100% - 280px);
}

.section{
display:none;
background:#fff;
padding:30px;
border-radius:20px;
}

.section.active{display:block;}

.grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
gap:20px;
margin-top:20px;
}

.card{
border:1px solid var(--light-pink);
border-radius:15px;
overflow:hidden;
padding:10px;
text-align:center;
}

.card img{
width:100%;
height:160px;
object-fit:cover;
border-radius:10px;
}

input,button{
padding:8px;
border-radius:8px;
border:1px solid var(--light-pink);
}

.btn{
background:var(--red);
color:white;
border:none;
cursor:pointer;
}

.alert{
background:#d4edda;
padding:10px;
border-radius:10px;
margin-bottom:10px;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR (profile style) ===== -->

<div class="sidebar">

<a class="logo">LoveCrochet</a>

<a onclick="show('shop')" class="nav active">Shop</a>
<a onclick="show('cart')" class="nav">Cart</a>
<a onclick="show('orders')" class="nav">Orders</a>
<a href="profile.php">Profile</a>

<hr>
<a href="logout.php">Logout</a>

</div>

<!-- ===== MAIN ===== -->

<div class="main">

<?php if($message): ?>
<div class="alert"><?= $message ?></div>
<?php endif; ?>

<!-- SHOP -->

<div id="shop" class="section active">

<h2>Shop Products</h2>

<form method="GET">
<input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
<button class="btn">Search</button>
</form>

<div class="grid">

<?php if($products_q && $products_q->num_rows>0): ?>
<?php while($p=$products_q->fetch_assoc()): ?>

<div class="card">

<img src="<?= $p['thumbnail_url'] ?>">

<h4><?= $p['title'] ?></h4>

<p>₹<?= number_format($p['price_inr'],2) ?></p>

<form method="POST">
<input type="hidden" name="product_id" value="<?= $p['id'] ?>">
<input type="number" name="quantity" value="1" min="1" style="width:60px">
<br><br>
<button class="btn" name="add_to_cart">Add to Cart</button>
</form>

</div>

<?php endwhile; ?>
<?php else: ?>
<p>No products found.</p>
<?php endif; ?>

</div>

</div>

<!-- CART -->

<div id="cart" class="section">

<h2>My Cart</h2>

<?php if(isset($_SESSION['cart']) && count($_SESSION['cart'])>0): ?>

<table width="100%">
<tr>
<th>Product</th>
<th>Qty</th>
<th>Total</th>
<th>Action</th>
</tr>

<?php foreach($_SESSION['cart'] as $i): ?>
<tr>
<td><?= $i['title'] ?></td>
<td><?= $i['quantity'] ?></td>
<td>₹<?= number_format($i['price']*$i['quantity'],2) ?></td>
<td><a href="?remove=<?= $i['id'] ?>">Remove</a></td>
</tr>
<?php endforeach; ?>

<tr>
<td colspan="2"><b>Subtotal</b></td>
<td colspan="2"><b>₹<?= number_format($cart_total,2) ?></b></td>
</tr>

</table>

<?php else: ?>
<p>Your cart is empty.</p>
<?php endif; ?>

</div>

<!-- ORDERS -->

<div id="orders" class="section">

<h2>Orders</h2>

<?php if($orders_q && $orders_q->num_rows>0): ?>

<table width="100%">
<tr>
<th>ID</th>
<th>Total</th>
<th>Status</th>
</tr>

<?php while($o=$orders_q->fetch_assoc()): ?>
<tr>
<td>#<?= $o['id'] ?></td>
<td>₹<?= number_format($o['total_amount'],2) ?></td>
<td><?= $o['status'] ?></td>
</tr>
<?php endwhile; ?>

</table>

<?php else: ?>
<p>No orders yet.</p>
<?php endif; ?>

</div>

</div>

<script>
function show(id){
document.querySelectorAll(".section").forEach(s=>s.classList.remove("active"));
document.getElementById(id).classList.add("active");

document.querySelectorAll(".nav").forEach(n=>n.classList.remove("active"));
event.target.classList.add("active");
}
</script>

</body>
</html>