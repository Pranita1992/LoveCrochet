<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include("db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = intval($_SESSION['user_id']);


// ================= REMOVE ITEM =================
if (isset($_POST['remove'])) {
    $cart_id = intval($_POST['cart_id']);

    mysqli_query($conn,
        "DELETE FROM cart
         WHERE id=$cart_id AND user_id=$user_id");

    header("Location: cart.php");
    exit;
}


// ================= UPDATE QUANTITY =================
if (isset($_POST['update_qty'])) {
    $cart_id = intval($_POST['cart_id']);
    $qty = intval($_POST['quantity']);

    if ($qty > 0) {
        mysqli_query($conn,
            "UPDATE cart
             SET quantity=$qty
             WHERE id=$cart_id AND user_id=$user_id");
    }

    header("Location: cart.php");
    exit;
}


// ================= FETCH CART =================
$result = mysqli_query($conn, "
SELECT c.id cart_id, c.quantity,
       p.id product_id,
       p.name, p.price, p.image
FROM cart c
JOIN products p ON p.id = c.product_id
WHERE c.user_id = $user_id
");

include("header.php");
?>

<style>
body{
font-family:'Segoe UI',sans-serif;
background:#fff4f8;
margin:0;
}

.cart-wrapper{
max-width:1200px;
margin:50px auto;
padding:0 20px;
display:grid;
grid-template-columns:2fr 1fr;
gap:30px;
}

.cart-box,.summary-box{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 6px 20px rgba(0,0,0,0.07);
}

.cart-header{
font-size:24px;
font-weight:bold;
margin-bottom:20px;
color:#c2185b;
}

.cart-item{
display:flex;
gap:20px;
padding:20px 0;
border-bottom:1px solid #eee;
align-items:center;
}

.cart-item img{
width:120px;
height:120px;
object-fit:cover;
border-radius:12px;
cursor:pointer;
}

.item-info{ flex:1; }

.item-name{
font-size:20px;
font-weight:700;
color:#c2185b;
cursor:pointer;
margin-bottom:6px;
}

.price{
font-size:16px;
color:#444;
margin-bottom:10px;
}

.qty-form{
display:flex;
gap:10px;
align-items:center;
}

.qty{
width:70px;
padding:8px;
border-radius:8px;
border:1px solid #ddd;
font-size:16px;
}

.remove{
background:#e53935;
color:white;
padding:8px 14px;
border:none;
border-radius:8px;
cursor:pointer;
font-weight:600;
}

.summary-title{
font-size:20px;
font-weight:bold;
margin-bottom:20px;
color:#c2185b;
}

.summary-row{
display:flex;
justify-content:space-between;
margin-bottom:12px;
font-size:16px;
}

.delivery{
color:#555;
font-size:14px;
}

.total{
font-weight:bold;
font-size:20px;
border-top:1px solid #eee;
padding-top:12px;
}

.checkout{
width:100%;
margin-top:20px;
background:#d63384;
color:white;
padding:14px;
border:none;
border-radius:10px;
font-size:16px;
cursor:pointer;
}

.checkout:hover{ background:#ad1457; }

.empty{
text-align:center;
padding:40px;
font-size:18px;
}

@media(max-width:900px){
.cart-wrapper{ grid-template-columns:1fr; }
}
</style>

<script>
function autoUpdate(form){
form.submit();
}
</script>

<div class="cart-wrapper">

<!-- LEFT SIDE -->
<div class="cart-box">

<div class="cart-header">Shopping Cart</div>

<?php
$subtotal = 0;

if(mysqli_num_rows($result) > 0):

while($row = mysqli_fetch_assoc($result)):

$total = $row['price'] * $row['quantity'];
$subtotal += $total;
?>

<div class="cart-item">

<img src="uploads/<?= htmlspecialchars($row['image']) ?>"
onclick="window.location='product_details.php?id=<?= $row['product_id'] ?>'"
onerror="this.src='https://via.placeholder.com/120'">

<div class="item-info">

<div class="item-name"
onclick="window.location='product_details.php?id=<?= $row['product_id'] ?>'">
<?= htmlspecialchars($row['name']) ?>
</div>

<div class="price">
₹<?= number_format($row['price'],2) ?>
</div>

<!-- UPDATE FORM -->
<form method="POST" class="qty-form">
<input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">

<input type="number"
name="quantity"
value="<?= $row['quantity'] ?>"
min="1"
class="qty"
onchange="autoUpdate(this.form)">

<input type="hidden" name="update_qty" value="1">
</form>

</div>

<!-- REMOVE FORM (SEPARATE) -->
<form method="POST">
<input type="hidden" name="cart_id" value="<?= $row['cart_id'] ?>">
<button name="remove" class="remove">Remove</button>
</form>

<div style="font-weight:bold;font-size:18px;">
₹<?= number_format($total,2) ?>
</div>

</div>

<?php endwhile; ?>

<?php else: ?>
<div class="empty">Your cart is empty 🛒</div>
<?php endif; ?>

</div>

<!-- RIGHT SUMMARY -->
<?php
$delivery = 0;
if ($subtotal > 0 && $subtotal < 500) $delivery = 50;

$grand_total = $subtotal + $delivery;
?>

<div class="summary-box">

<div class="summary-title">Order Summary</div>

<div class="summary-row">
<span>Subtotal</span>
<span>₹<?= number_format($subtotal,2) ?></span>
</div>

<div class="summary-row">
<span>Delivery</span>
<span class="delivery">
<?= $delivery == 0 ? "FREE" : "₹".number_format($delivery,2) ?>
</span>
</div>

<?php if($subtotal < 500 && $subtotal > 0): ?>
<p class="delivery">
Add ₹<?= number_format(500 - $subtotal,2) ?> more for FREE delivery
</p>
<?php endif; ?>

<div class="summary-row total">
<span>Total</span>
<span>₹<?= number_format($grand_total,2) ?></span>
</div>

<?php if($grand_total > 0): ?>
<a href="checkout.php">
<button class="checkout">Proceed to Checkout</button>
</a>
<?php endif; ?>

</div>

</div>

<?php include("footer.php"); ?>