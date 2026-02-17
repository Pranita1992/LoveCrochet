<?php
include 'header.php';
include 'db.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pattern_id = intval($_GET['id'] ?? 0);

// Fetch pattern info
$pattern_q = $conn->query("SELECT * FROM patterns WHERE id = $pattern_id");
if (!$pattern_q || $pattern_q->num_rows == 0) die("Pattern not found.");
$pattern = $pattern_q->fetch_assoc();

// Fetch additional images
$images_q = $conn->query("SELECT * FROM pattern_images WHERE pattern_id = $pattern_id ORDER BY id ASC");

// Handle save to profile
$message = "";
if (isset($_POST['save_pattern'])) {
    $conn->query("INSERT INTO saved_patterns (user_id, pattern_id) VALUES ($user_id, $pattern_id)");
    $message = "Pattern saved to your profile!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($pattern['title']) ?> | LoveCrochet</title>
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

.container {
    max-width: 900px;
    margin: auto;
    background: var(--white);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 6px 15px var(--shadow);
}

h1 {
    font-family: 'Dancing Script', cursive;
    color: var(--dark-red);
    margin-top: 0;
    text-align: center;
}

.info {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    margin: 20px 0;
    gap: 15px;
}

.info div {
    flex: 1 1 200px;
    background: var(--light-pink);
    padding: 15px;
    border-radius: 15px;
    text-align: center;
    font-weight: bold;
    color: var(--dark-red);
}

.description {
    margin: 20px 0;
    line-height: 1.6;
}

.gallery {
    display: grid;
    grid-template-columns: repeat(auto-fill,minmax(200px,1fr));
    gap: 15px;
    margin-top: 20px;
}

.gallery img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid var(--light-pink);
    cursor: pointer;
    transition: transform 0.3s;
}

.gallery img:hover {
    transform: scale(1.05);
    border-color: var(--red);
}

.btn-red {
    display: inline-block;
    background: var(--red);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
    margin-top: 15px;
}

.btn-red:hover { background: var(--dark-red); }

.alert {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
    text-align: center;
}

/* Fullscreen Lightbox */
#lightbox {
    display: none;
    position: fixed;
    z-index: 999;
    left: 0; top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.85);
    justify-content: center;
    align-items: center;
    overflow: auto;
}

#lightbox img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    transition: transform 0.3s;
}

#lightbox img:hover {
    transform: scale(1.02);
}

#lightbox:active { display: none; }

@media(max-width:600px){
    .info { flex-direction: column; }
    .info div { text-align: center; }
}
</style>
</head>
<body>

<div class="container">

<?php if($message): ?>
<div class="alert"><?= $message ?></div>
<?php endif; ?>

<h1><?= htmlspecialchars($pattern['title']) ?></h1>

<div class="info">
    <div>Difficulty: <?= htmlspecialchars($pattern['difficulty']) ?></div>
    <div>Uploaded: <?= date("M d, Y", strtotime($pattern['uploaded_at'] ?? 'now')) ?></div>
    <div>Requirements: <?= htmlspecialchars($pattern['requirements']) ?></div>
</div>

<div class="description">
    <?= nl2br(htmlspecialchars($pattern['description'])) ?>
</div>

<?php if($images_q && $images_q->num_rows>0): ?>
<h3 style="color: var(--dark-red);">More Images</h3>
<div class="gallery">
    <?php while($img=$images_q->fetch_assoc()): ?>
        <img src="<?= $img['image_path'] ?>" onclick="openLightbox(this.src)" onerror="this.src='https://via.placeholder.com/150'">
    <?php endwhile; ?>
</div>
<?php endif; ?>

<form method="POST">
    <button type="submit" name="save_pattern" class="btn-red">Save to Profile</button>
</form>

</div>

<!-- Lightbox -->
<div id="lightbox" onclick="this.style.display='none'">
    <img id="lightbox-img" src="">
</div>

<script>
function openLightbox(src){
    const lb = document.getElementById('lightbox');
    const lbImg = document.getElementById('lightbox-img');
    lbImg.src = src;
    lb.style.display = 'flex';
}
</script>

</body>
</html>