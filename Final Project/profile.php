<?php 
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

/* ---------- DELETE ACTIONS ---------- */
// Remove Saved Tutorial
if (isset($_GET['remove_tutorial'])) {
    $tid = intval($_GET['remove_tutorial']);
    $conn->query("DELETE FROM saved_tutorials WHERE user_id=$user_id AND tutorial_id=$tid");
    header("Location: profile.php?msg=Tutorial removed successfully");
    exit();
}

// Remove Saved Pattern
if (isset($_GET['remove_pattern'])) {
    $pid = intval($_GET['remove_pattern']);
    $conn->query("DELETE FROM saved_patterns WHERE user_id=$user_id AND pattern_id=$pid");
    header("Location: profile.php?msg=Pattern removed successfully");
    exit();
}

if(isset($_GET['msg'])) $message = $_GET['msg'];

/* ---------- DATA FETCHING ---------- */
// Get User Info
$user_res = $conn->query("SELECT name, email FROM users WHERE id=$user_id");
$user = $user_res->fetch_assoc();

// Counts for Dashboard Cards
$tut_count = $conn->query("SELECT COUNT(*) total FROM saved_tutorials WHERE user_id=$user_id")->fetch_assoc()['total'];
$pat_count = $conn->query("SELECT COUNT(*) total FROM saved_patterns WHERE user_id=$user_id")->fetch_assoc()['total'];

// Fetch Order Count (Checks if orders table exists, else defaults to 0)
$order_res = $conn->query("SELECT COUNT(*) total FROM orders WHERE user_id=$user_id");
$order_count = ($order_res) ? $order_res->fetch_assoc()['total'] : 0;

// Fetch Saved Tutorials Data
$saved_query = $conn->query("SELECT t.* FROM tutorials t
JOIN saved_tutorials s ON t.id=s.tutorial_id
WHERE s.user_id=$user_id");

// Fetch Saved Patterns Data
$patterns_query = $conn->query("SELECT p.* FROM patterns p
JOIN saved_patterns sp ON p.id=sp.pattern_id
WHERE sp.user_id=$user_id");

?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile | LoveCrochet</title>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
:root{
--pink:#FFF0F5;
--white:#fff;
--red:#FF4D4D;
--dark-red:#B22222;
--light-pink:#FFE4E1;
--green: #4CAF50;
--blue: #3498db;
}

body{
font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
margin:0;
background:var(--pink);
display:flex;
}

/* Sidebar */
.sidebar{
width:250px;
background:#fff;
height:100vh;
position:fixed;
padding:20px;
border-right:3px solid var(--light-pink);
box-sizing: border-box;
}

.logo{
font-family:'Dancing Script';
font-size:2.2rem;
color:var(--red);
margin-bottom:25px;
display:block;
text-decoration: none;
}

.sidebar a{
display:block;
padding:12px;
border-radius:8px;
cursor:pointer;
text-decoration:none;
color:#555;
margin-bottom: 5px;
transition: 0.3s;
}

.sidebar a:hover, .sidebar a.active{
background:var(--red);
color:#fff;
}

.shop-submenu{ display:none; padding-left:15px; }

/* Main Content */
.main-content{
margin-left:250px;
padding:40px;
width:calc(100% - 250px);
box-sizing: border-box;
}

.section{
display:none;
background:#fff;
padding:30px;
border-radius:20px;
min-height: 450px;
box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

.section.active{ display:block; }

.welcome-name{
font-family:'Dancing Script';
font-size:3.5rem;
color:var(--dark-red);
margin: 0 0 20px 0;
}

/* Dashboard Stats */
.stats-container{ display:flex; gap:20px; margin-bottom:30px; }
.stat-card{ flex:1; padding:20px; border-radius:15px; text-align:center; color:#fff; }
.stat-tut{background:var(--red);}
.stat-pat{background:var(--green);}
.stat-ord{background:var(--blue);}

/* Grid & Cards */
.grid{
display:grid;
grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));
gap:25px;
}

.card{
background: #fff;
border:1px solid var(--light-pink);
border-radius:15px;
overflow:hidden;
transition: 0.3s;
display: flex;
flex-direction: column;
}

.card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

.card-link {
    text-decoration: none;
    color: inherit;
    flex-grow: 1;
}

.card img{
width:100%;
height:170px;
object-fit:cover;
}

.card-info { padding: 15px; text-align: center; }
.card-info h4 { margin: 0; color: #333; font-size: 1.1rem; }

/* Buttons */
.remove-btn-footer {
    background: #fff1f1;
    color: var(--red);
    text-align: center;
    padding: 12px;
    text-decoration: none;
    font-weight: bold;
    font-size: 0.9rem;
    border-top: 1px solid var(--light-pink);
    transition: 0.3s;
}

.remove-btn-footer:hover { background: var(--red); color: #fff; }

.btn-primary{
background:var(--red);
color:#fff;
border:none;
padding:12px 25px;
border-radius:25px;
cursor:pointer;
font-weight: bold;
margin-top: 15px;
}
</style>
</head>

<body>

<div class="sidebar">
    <a class="logo">LoveCrochet</a>
    <a onclick="showSection(event,'dashboard')" class="nav-link active">Dashboard</a>
    <a onclick="showSection(event,'tutorials')" class="nav-link">Saved Tutorials</a>
    <a onclick="showSection(event,'patterns')" class="nav-link">Saved Patterns</a>
    <a onclick="showSection(event,'settings')" class="nav-link">Settings</a>

    <div>
        <a onclick="toggleShop()">🛒 Shop ▼</a>
        <div class="shop-submenu" id="shopSubmenu">
            <a href="cart.php">Cart</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="orders.php">My Orders</a> 
        </div>
    </div>
    <hr style="border:0; border-top:1px solid var(--light-pink); margin: 20px 0;">
    <a href="logout.php" style="color:var(--dark-red)">Logout</a>
</div>

<div class="main-content">

    <?php if($message): ?>
        <div style="background:#e8f5e9; color:#2e7d32; padding:15px; border-radius:10px; margin-bottom:20px; border-left: 5px solid var(--green);">
            <i class="fa fa-info-circle"></i> <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div id="dashboard" class="section active">
        <h1 class="welcome-name">Hello, <?= htmlspecialchars($user['name'] ?? 'User') ?></h1>
        <div class="stats-container">
            <div class="stat-card stat-tut"><h3><?= $tut_count ?></h3><p>Saved Tutorials</p></div>
            <div class="stat-card stat-pat"><h3><?= $pat_count ?></h3><p>Saved Patterns</p></div>
            <div class="stat-card stat-ord"><h3><?= $order_count ?></h3><p>Total Orders</p></div>
        </div>

        <div style="background:#fff9c4; padding:20px; border-radius:15px; border: 1px dashed #fbc02d;">
            <h3>📝 Personal Notes</h3>
            <textarea id="notes" rows="4" style="width:100%; border:none; background:transparent; outline:none; font-family:inherit; font-size: 16px;"></textarea>
            <button onclick="saveNotes()" class="btn-primary">Save Notes</button>
        </div>
    </div>

    <div id="tutorials" class="section">
        <h2 style="color: var(--dark-red); margin-bottom:20px;">Saved Tutorials</h2>
        <div class="grid">
            <?php while($row = $saved_query->fetch_assoc()): ?>
            <div class="card">
                <a href="tutorials.php?id=<?= $row['id'] ?>" class="card-link">
                    <img src="<?= $row['thumbnail_url'] ?>" onerror="this.src='https://via.placeholder.com/240x170?text=Tutorial'">
                    <div class="card-info">
                        <h4><?= htmlspecialchars($row['title']) ?></h4>
                    </div>
                </a>
                <a href="profile.php?remove_tutorial=<?= $row['id'] ?>" class="remove-btn-footer" onclick="return confirm('Remove tutorial?')">
                    <i class="fa fa-heart-crack"></i> Remove Saved
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="patterns" class="section">
        <h2 style="color: var(--dark-red); margin-bottom:20px;">Saved Patterns</h2>
        <div class="grid">
            <?php while($p = $patterns_query->fetch_assoc()): ?>
            <div class="card">
                <a href="view_pattern.php?id=<?= $p['id'] ?>" class="card-link">
                    <img src="<?= $p['image_path'] ?>" onerror="this.src='https://via.placeholder.com/240x170?text=Pattern'">
                    <div class="card-info">
                        <h4><?= htmlspecialchars($p['title']) ?></h4>
                    </div>
                </a>
                <a href="profile.php?remove_pattern=<?= $p['id'] ?>" class="remove-btn-footer" onclick="return confirm('Remove pattern?')">
                    <i class="fa fa-heart-crack"></i> Remove Saved
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="settings" class="section">
        <h2 style="color: var(--dark-red);">Account Settings</h2>
        <form method="POST">
            <label>Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" style="width:100%; padding:12px; border:1px solid var(--light-pink); border-radius:10px; margin-top:5px;">
            <label style="display:block; margin-top:15px;">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" style="width:100%; padding:12px; border:1px solid var(--light-pink); border-radius:10px; margin-top:5px;">
            <button class="btn-primary" name="update_profile">Update Profile</button>
        </form>
    </div>

</div>

<script>
function toggleShop(){
    let s=document.getElementById("shopSubmenu");
    s.style.display=s.style.display==="block"?"none":"block";
}

function showSection(e,id){
    document.querySelectorAll(".section").forEach(x=>x.classList.remove("active"));
    document.getElementById(id).classList.add("active");
    document.querySelectorAll(".nav-link").forEach(x=>x.classList.remove("active"));
    e.currentTarget.classList.add("active");
}

function saveNotes(){
    localStorage.setItem("notes_<?= $user_id ?>", document.getElementById("notes").value);
    alert("Personal Notes Saved!");
}

window.onload=function(){
    document.getElementById("notes").value = localStorage.getItem("notes_<?= $user_id ?>") || "";
}
</script>
</body>
</html>