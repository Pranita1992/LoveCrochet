<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Login first'); window.location='login.php';</script>";
    exit;
}

$user_id = intval($_SESSION['user_id']);


// ============================
// FETCH CART ITEMS
// ============================

$cart_sql = mysqli_query($conn, "
SELECT p.id, p.name, p.price, p.image, c.quantity
FROM cart c
JOIN products p ON p.id = c.product_id
WHERE c.user_id = $user_id
");

$cart_items = [];
$subtotal = 0;

while ($row = mysqli_fetch_assoc($cart_sql)) {
    $row['item_total'] = $row['price'] * $row['quantity'];
    $subtotal += $row['item_total'];
    $cart_items[] = $row;
}

if (empty($cart_items)) {
    echo "<script>alert('Cart is empty'); window.location='cart.php';</script>";
    exit;
}

// ============================
// DELIVERY
// ============================

$delivery = ($subtotal >= 500) ? 0 : 50;
$grand_total = $subtotal + $delivery;


// ============================
// PLACE ORDER
// ============================

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    $payment = mysqli_real_escape_string($conn, $_POST['payment']);

    mysqli_query($conn, "
    INSERT INTO orders
    (user_id, name, phone, address, city, pincode, payment_method, total_amount, order_date, status)
    VALUES
    ($user_id, '$name', '$phone', '$address', '$city', '$pincode', '$payment', $grand_total, NOW(), 'Pending')
    ");

    $order_id = mysqli_insert_id($conn);

    foreach ($cart_items as $item) {
        mysqli_query($conn, "
        INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES
        ($order_id, {$item['id']}, {$item['quantity']}, {$item['price']})
        ");
    }

    mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");

    header("Location: bill.php?order_id=$order_id");
    exit;
}
?>

<?php include("header.php"); ?>

<style>
body{font-family:Segoe UI;background:#fff6f8;margin:0}
.container{max-width:1100px;margin:40px auto;display:grid;grid-template-columns:1.2fr 1fr;gap:30px;padding:20px}
.card{background:#fff;padding:25px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,.08)}
h2{color:#e91e63}
input,textarea,select{width:100%;padding:12px;margin:8px 0;border-radius:8px;border:1px solid #ddd}
.item{display:flex;gap:12px;margin-bottom:15px;align-items:center}
.item img{width:60px;height:60px;border-radius:8px;object-fit:cover}
.row{display:flex;justify-content:space-between;margin:8px 0}
.total{font-size:18px;font-weight:bold;color:#d81b60}
.btn{width:100%;background:linear-gradient(45deg,#ff4081,#e91e63);color:#fff;padding:14px;border:none;border-radius:10px;font-size:16px;cursor:pointer;margin-top:15px}
.free{color:green;font-weight:bold}
</style>


<!-- ========================= -->
<!-- IMPORTANT: FORM START -->
<!-- ========================= -->

<form method="POST">

<div class="container">

<div class="card">
<h2>Delivery Details</h2>

<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<textarea name="address" placeholder="Address" required></textarea>
<input type="text" name="city" placeholder="City" required>
<input type="text" name="pincode" placeholder="Pincode" required>

<h2>Payment</h2>

<select name="payment" required>
<option value="Cash on Delivery">Cash on Delivery</option>
<option value="UPI">UPI</option>
<option value="Card">Card</option>
</select>

</div>

<div class="card">

<h2>Order Summary</h2>

<?php foreach($cart_items as $item): ?>
<div class="item">
<img src="uploads/<?= htmlspecialchars($item['image']) ?>">
<div>
<strong><?= htmlspecialchars($item['name']) ?></strong><br>
₹<?= number_format($item['price'],2) ?> × <?= $item['quantity'] ?>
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
<span class="<?= $delivery==0?'free':'' ?>">
<?= $delivery==0?'FREE':'₹'.number_format($delivery,2) ?>
</span>
</div>

<div class="row total">
<span>Total</span>
<span>₹<?= number_format($grand_total,2) ?></span>
</div>

<button type="submit" class="btn">Place Order</button>

</div>

</div>

</form>

<!-- ========================= -->
<!-- FORM END -->
<!-- ========================= -->

<?php include("footer.php"); ?>