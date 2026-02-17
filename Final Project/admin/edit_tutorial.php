<?php
include '../db.php';
session_start();

// Redirect if not logged in (Basic security)
if (!isset($_SESSION['user_id'])) {
    // header("Location: login.php"); 
}

$id = intval($_GET['id']);
$tut_query = $conn->query("SELECT * FROM tutorials WHERE id=$id");
$tut = $tut_query->fetch_assoc();
$message = "";

if (!$tut) {
    die("Tutorial not found.");
}

// ---------- UPDATE TUTORIAL ----------
if(isset($_POST['update_tutorial'])){
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);

    $video_url = $tut['video_url'];
    $thumb_url = $tut['thumbnail_url'];

    // Video upload logic
    if(isset($_FILES['video']) && $_FILES['video']['name']){
        $video_name = time().'_'.basename($_FILES['video']['name']);
        $video_tmp = $_FILES['video']['tmp_name'];
        $video_path = "../uploads/videos/".$video_name;
        if(move_uploaded_file($video_tmp, $video_path)){
            if(!empty($tut['video_url']) && file_exists("../".$tut['video_url'])) unlink("../".$tut['video_url']);
            $video_url = "uploads/videos/".$video_name;
        }
    }

    // Thumbnail upload logic
    if(isset($_FILES['thumbnail']) && $_FILES['thumbnail']['name']){
        $thumb_name = time().'_'.basename($_FILES['thumbnail']['name']);
        $thumb_tmp = $_FILES['thumbnail']['tmp_name'];
        $thumb_path = "../uploads/thumbnails/".$thumb_name;
        if(move_uploaded_file($thumb_tmp, $thumb_path)){
            if(!empty($tut['thumbnail_url']) && file_exists("../".$tut['thumbnail_url'])) unlink("../".$tut['thumbnail_url']);
            $thumb_url = "uploads/thumbnails/".$thumb_name;
        }
    }

    $conn->query("UPDATE tutorials SET title='$title', description='$description', level='$level', video_url='$video_url', thumbnail_url='$thumb_url' WHERE id=$id");
    $message = "Tutorial updated successfully!";
    $tut = $conn->query("SELECT * FROM tutorials WHERE id=$id")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Love Crochet | Edit Tutorial</title>
    <style>
        :root {
            --primary-pink: #FF5E5E;
            --light-bg: #FCF8F8;
            --sidebar-width: 240px;
            --text-dark: #4A4A4A;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            background-color: var(--light-bg);
            color: var(--text-dark);
        }

        /* --- SIDEBAR STYLES --- */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            height: 100vh;
            position: fixed;
            border-right: 1px solid #eee;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
        }

        .logo {
            font-family: 'Brush Script MT', cursive;
            color: var(--primary-pink);
            font-size: 28px;
            padding: 0 25px 30px;
            text-decoration: none;
        }

        .nav-links {
            flex-grow: 1;
        }

        .nav-links a {
            display: block;
            padding: 12px 25px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: #fff0f0;
            color: var(--primary-pink);
        }

        .nav-links a.active {
            background: var(--primary-pink);
            color: white;
            border-radius: 0 25px 25px 0;
            margin-right: 15px;
        }

        .logout-btn {
            padding: 12px 25px;
            color: #d9534f;
            text-decoration: none;
            font-weight: bold;
            border-top: 1px solid #eee;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 40px;
        }

        .header-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-family: 'Brush Script MT', cursive;
            font-size: 32px;
            color: #432;
            margin: 0;
        }

        /* --- FORM CARD --- */
        .card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            max-width: 800px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #f1f1f1;
            border-radius: 10px;
            background: #fdfdfd;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea { resize: vertical; }

        .full-width { grid-column: span 2; }

        .btn-update {
            background: var(--primary-pink);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
            transition: opacity 0.2s;
        }

        .btn-update:hover { opacity: 0.9; }

        .message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .preview-box {
            margin-top: 10px;
            border: 1px dashed #ddd;
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="logo">Love Crochet</a>
        <nav class="nav-links">
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="manage_product.php">Products</a>
            <a href="manage_tutorials.php" class="active">Tutorials</a>
            <a href="manage_patterns.php">Patterns</a>
            <a href="manage_users.php">Users</a>
            <a href="manage_orders.php">Orders & Bills</a>
        </nav>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="main-content">
        <div class="header-area">
            <h1 class="page-title">Edit Tutorial</h1>
        </div>

        <?php if($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <div class="card">
            <form method="POST" enctype="multipart/form-data" class="form-grid">
                
                <div class="full-width">
                    <label>Tutorial Title</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($tut['title']) ?>" required>
                </div>

                <div class="full-width">
                    <label>Description</label>
                    <textarea name="description" rows="3" required><?= htmlspecialchars($tut['description']) ?></textarea>
                </div>

                <div>
                    <label>Difficulty Level</label>
                    <select name="level" required>
                        <option value="Beginner" <?= $tut['level']=='Beginner'?'selected':'' ?>>Beginner</option>
                        <option value="Intermediate" <?= $tut['level']=='Intermediate'?'selected':'' ?>>Intermediate</option>
                        <option value="Advanced" <?= $tut['level']=='Advanced'?'selected':'' ?>>Advanced</option>
                    </select>
                </div>

                <div>
                    </div>

                <div>
                    <label>Update Video (MP4)</label>
                    <input type="file" name="video" accept="video/mp4">
                    <div class="preview-box">
                        <small>Current Video:</small>
                        <video width="100%" controls style="margin-top:5px; border-radius: 5px;">
                            <source src="../<?= $tut['video_url'] ?>" type="video/mp4">
                        </video>
                    </div>
                </div>

                <div>
                    <label>Update Thumbnail</label>
                    <input type="file" name="thumbnail" accept="image/*">
                    <div class="preview-box">
                        <small>Current Thumbnail:</small>
                        <img src="../<?= $tut['thumbnail_url'] ?>" width="100%" style="margin-top:5px; border-radius: 5px; object-fit: cover;">
                    </div>
                </div>

                <div class="full-width">
                    <button type="submit" name="update_tutorial" class="btn-update">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>