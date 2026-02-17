<?php
include 'header.php';
include 'db.php';


// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
    
}

$patterns_q = $conn->query("SELECT * FROM patterns ORDER BY created_at DESC");

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Patterns | LoveCrochet</title>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Pacifico&display=swap" rel="stylesheet">
<style>
:root {
    --pink: #FFF0F5;
    --white: #FFFFFF;
    --red: #FF4D4D;
    --dark-red: #B22222;
    --light-pink: #FFE4E1;
    --shadow: rgba(0,0,0,0.08);
}

body {
    font-family: 'Segoe UI', sans-serif;
    background: var(--pink);
    margin: 0;
    padding: 30px;
    color: #333;
}

h1 {
    font-family: 'Dancing Script', cursive;
    color: var(--dark-red);
    text-align: center;
    margin-bottom: 30px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(250px,1fr));
    gap: 25px;
}

.card {
    background: var(--white);
    border-radius: 15px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 6px 15px var(--shadow);
    transition: all 0.3s ease;
    cursor: pointer;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(255,77,77,0.15);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-bottom: 1px solid var(--light-pink);
}

.card h3 {
    margin: 15px 10px;
    color: var(--dark-red);
    font-size: 1.2rem;
    font-weight: 600;
}

.card a {
    display: inline-block;
    background: var(--red);
    color: white;
    padding: 10px 25px;
    border-radius: 25px;
    text-decoration: none;
    margin: 15px 0 20px 0;
    transition: 0.3s;
}

.card a:hover {
    background: var(--dark-red);
}

@media(max-width:600px){
    .grid {
        grid-template-columns: 1fr;
    }
    .card img {
        height: 220px;
    }
}
</style>
</head>
<body>

<h1>Available Crochet Patterns</h1>

<div class="grid">
<?php if($patterns_q && $patterns_q->num_rows>0): ?>
    <?php while($p=$patterns_q->fetch_assoc()): ?>
        <?php 
        $title = $p['title'] ?? "Pattern";
        $image = $p['image_path'] ?? "https://via.placeholder.com/150";
        ?>
        <div class="card">
            <img src="<?= $image ?>" onerror="this.src='https://via.placeholder.com/150'">
            <h3><?= $title ?></h3>
            <a href="view_pattern.php?id=<?= $p['id'] ?>">View Details</a>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center;">No patterns available.</p>
<?php endif; ?>
</div>
<?php include 'footer.php'; ?>

</body>
</html>