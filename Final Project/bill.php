<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include("db.php");

// ==========================
// VALIDATE ORDER ID
// ==========================

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "<script>alert('Invalid order'); window.location='user_dashboard.php';</script>";
    exit;
}

$order_id = intval($_GET['order_id']);


// ==========================
// FETCH ORDER DETAILS
// ==========================

$order_sql = mysqli_query($conn, "
SELECT * FROM orders
WHERE id = $order_id
");

if (mysqli_num_rows($order_sql) == 0) {
    echo "<script>alert('Order not found'); window.location='user_dashboard.php';</script>";
    exit;
}

$order = mysqli_fetch_assoc($order_sql);


// ==========================
// FETCH ORDER ITEMS
// ==========================

$items_sql = mysqli_query($conn, "
SELECT p.name, p.image, oi.quantity, oi.price
FROM order_items oi
JOIN products p ON p.id = oi.product_id
WHERE oi.order_id = $order_id
");


// ==========================
// DELIVERY CALCULATION
// ==========================

$subtotal = 0;
$items = [];

while ($row = mysqli_fetch_assoc($items_sql)) {
    $row['total'] = $row['price'] * $row['quantity'];
    $subtotal += $row['total'];
    $items[] = $row;
}

$delivery = ($subtotal >= 500) ? 0 : 50;
$grand_total = $subtotal + $delivery;

?>

<?php include("header.php"); ?>

<style>
body{font-family:Segoe UI;background:#fff6f8;margin:0}
.bill{max-width:900px;margin:40px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,.08)}
h1{color:#e91e63;text-align:center}
.item{display:flex;gap:15px;margin:15px 0;align-items:center}
.item img{width:70px;height:70px;border-radius:8px;object-fit:cover}
.row{display:flex;justify-content:space-between;margin:8px 0}
.total{font-size:20px;font-weight:bold;color:#d81b60}
.success{background:#e8f5e9;color:#2e7d32;padding:12px;border-radius:8px;margin-bottom:20px;text-align:center}
</style>

<div class="bill">

<div class="success">
Order placed successfully! Your order ID is <b>#<?= $order_id ?></b>
</div>

<h1>Invoice</h1>

<h3>Customer Details</h3>
<p>
<b>Name:</b> <?= htmlspecialchars($order['name']) ?><br>
<b>Phone:</b> <?= htmlspecialchars($order['phone']) ?><br>
<b>Address:</b> <?= htmlspecialchars($order['address']) ?>,
<?= htmlspecialchars($order['city']) ?> - <?= htmlspecialchars($order['pincode']) ?><br>
<b>Payment:</b> <?= htmlspecialchars($order['payment_method']) ?>
</p>

<hr>

<h3>Order Items</h3>

<?php foreach($items as $item): ?>
<div class="item">
<img src="uploads/<?= htmlspecialchars($item['image']) ?>">
<div style="flex:1">
<b><?= htmlspecialchars($item['name']) ?></b><br>
₹<?= number_format($item['price'],2) ?> × <?= $item['quantity'] ?>
</div>
<div>
₹<?= number_format($item['total'],2) ?>
</div>
</div>
<?php endforeach; ?>

<hr>

<div class="row">
<span>Subtotal</span>
<span>₹<?= number_format($subtotal,2) ?></span>
</div>

<div class="row">
<span>Delivery</span>
<span><?= $delivery==0 ? "FREE" : "₹".number_format($delivery,2) ?></span>
</div>

<div class="row total">
<span>Total</span>
<span>₹<?= number_format($grand_total,2) ?></span>
</div>

</div>

<?php include("footer.php"); ?>