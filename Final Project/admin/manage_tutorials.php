<?php
include '../db.php';
session_start();

$message = "";
// --- HANDLE ADD TUTORIAL ---
if(isset($_POST['add_tutorial'])){
    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $level = mysqli_real_escape_string($conn,$_POST['level']);

    if(!is_dir("../uploads/videos")) mkdir("../uploads/videos", 0777, true);
    if(!is_dir("../uploads/thumbnails")) mkdir("../uploads/thumbnails", 0777, true);

    $video_name = time().'_'.basename($_FILES['video']['name']);
    $video_path = "../uploads/videos/".$video_name; 
    $video_url = move_uploaded_file($_FILES['video']['tmp_name'], $video_path) ? "uploads/videos/".$video_name : "";

    $thumb_name = time().'_'.basename($_FILES['thumbnail']['name']);
    $thumb_path = "../uploads/thumbnails/".$thumb_name;
    $thumb_url = move_uploaded_file($_FILES['thumbnail']['tmp_name'], $thumb_path) ? "uploads/thumbnails/".$thumb_name : "";

    if($video_url && $thumb_url){
        $conn->query("INSERT INTO tutorials(title,description,video_url,thumbnail_url,level,created_at) VALUES('$title','$description','$video_url','$thumb_url','$level',NOW())");
        $message = "Tutorial added successfully!";
    }
}

// --- HANDLE DELETE ---
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $res = $conn->query("SELECT video_url, thumbnail_url FROM tutorials WHERE id=$id")->fetch_assoc();
    if($res){
        if(!empty($res['video_url']) && file_exists("../".$res['video_url'])) unlink("../".$res['video_url']);
        if(!empty($res['thumbnail_url']) && file_exists("../".$res['thumbnail_url'])) unlink("../".$res['thumbnail_url']);
    }
    $conn->query("DELETE FROM tutorials WHERE id=$id");
    header("Location: manage_tutorials.php?msg=deleted");
    exit;
}

$tutorials = $conn->query("SELECT * FROM tutorials ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Tutorials | LoveCrochet</title>
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-red: #ff5252;
            --bg-light: #fff9f9;
            --text-dark: #4a0e0e;
        }

        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: var(--bg-light); }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width); background: #fff; height: 100vh; position: fixed;
            border-right: 1px solid #f0e4e4; padding: 30px 15px; display: flex; flex-direction: column; box-sizing: border-box;
        }
        .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; margin-bottom: 30px; }
        .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; display: block; font-weight: 500; transition: 0.3s; }
        .nav-item.active { background: var(--primary-red); color: #fff; box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2); }
        .nav-item:hover:not(.active) { background: #fff0f0; color: var(--primary-red); }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; width: calc(100% - var(--sidebar-width)); }
        .header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-area h1 { font-family: 'Brush Script MT', cursive; font-size: 40px; color: var(--text-dark); margin: 0; }

        .btn-add { background: var(--primary-red); color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; border: none; cursor: pointer; }

        /* --- Table --- */
        .card { background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-bottom: 30px; overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; min-width: 800px; }
        .table th { text-align: left; font-size: 11px; color: #aaa; padding: 15px; border-bottom: 1px solid #eee; text-transform: uppercase; letter-spacing: 1px; }
        .table td { padding: 15px; border-bottom: 1px solid #fafafa; font-size: 13px; color: #444; vertical-align: middle; }
        
        .thumb-img { width: 70px; height: 45px; object-fit: cover; border-radius: 6px; border: 1px solid #eee; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; background: #fff0f0; color: var(--primary-red); white-space: nowrap; }
        
        /* Truncate long descriptions */
        .desc-text { 
            max-width: 250px; 
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            font-size: 12px;
            color: #777;
        }

        .url-text { font-family: monospace; font-size: 11px; color: #74b9ff; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        
        .action-links a { text-decoration: none; font-weight: bold; margin-right: 12px; font-size: 12px; }
        .edit { color: #74b9ff; }
        .delete { color: #ff7675; }

        /* --- Form Styling --- */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .full { grid-column: span 2; }
        input, textarea, select { width: 100%; padding: 10px; border: 1px solid #eee; border-radius: 8px; box-sizing: border-box; background: #fafafa; margin-top: 5px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
            <a href="manage_product.php" class="nav-item">Products</a>
            <a href="manage_tutorials.php" class="nav-item active">Tutorials</a>
            <a href="manage_patterns.php" class="nav-item">Patterns</a>
            <a href="manage_users.php" class="nav-item">Users</a>
            <a href="manage_orders.php" class="nav-item">Orders & Bills</a>
            <a href="admin_logout.php"class="nav-item">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header-area">
            <h1>Tutorial Inventory</h1>
            <button class="btn-add" onclick="document.getElementById('addForm').style.display='block'">+ Add New Tutorial</button>
        </div>

        <div class="card" id="addForm" style="display:none;">
            <h3>Add New Tutorial</h3>
            <form method="POST" enctype="multipart/form-data" class="form-grid">
                <div class="full"><label>Title</label><input type="text" name="title" required></div>
                <div class="full"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
                <div><label>Level</label>
                    <select name="level"><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select>
                </div>
                <div><label>Thumbnail</label><input type="file" name="thumbnail" accept="image/*" required></div>
                <div class="full"><label>Video (MP4)</label><input type="file" name="video" accept="video/mp4" required></div>
                <div class="full">
                    <button type="submit" name="add_tutorial" class="btn-add">Save Tutorial</button>
                    <button type="button" class="btn-add" style="background:#ccc" onclick="document.getElementById('addForm').style.display='none'">Cancel</button>
                </div>
            </form>
        </div>

        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thumb</th>
                        <th>Title & Description</th>
                        <th>Level</th>
                        <th>Video Path</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($tutorials->num_rows > 0): ?>
                        <?php while($t = $tutorials->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $t['id'] ?></td>
                            <td><img src="../<?= $t['thumbnail_url'] ?>" class="thumb-img" onerror="this.src='https://via.placeholder.com/70x45?text=Error'"></td>
                            <td>
                                <strong><?= htmlspecialchars($t['title']) ?></strong>
                                <div class="desc-text"><?= htmlspecialchars($t['description']) ?></div>
                            </td>
                            <td><span class="badge"><?= $t['level'] ?></span></td>
                            <td><div class="url-text" title="<?= $t['video_url'] ?>"><?= $t['video_url'] ?></div></td>
                            <td style="color:#999"><?= date('M d, Y', strtotime($t['created_at'])) ?></td>
                            <td class="action-links">
                                <a href="edit_tutorial.php?id=<?= $t['id'] ?>" class="edit">Edit</a>
                                <a href="?delete=<?= $t['id'] ?>" class="delete" onclick="return confirm('Permanent delete this tutorial?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" style="text-align:center; padding:30px; color:#999;">No tutorials found in database.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>