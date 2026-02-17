<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// ---------- Save Tutorial ----------
if(isset($_POST['save_tutorial'])){
    $tutorial_id = intval($_POST['tutorial_id']);
    $exists = $conn->query("SELECT * FROM saved_tutorials WHERE user_id=$user_id AND tutorial_id=$tutorial_id")->num_rows;
    if($exists == 0){
        $conn->query("INSERT INTO saved_tutorials(user_id,tutorial_id,created_at) VALUES($user_id,$tutorial_id,NOW())");
        $message = "Tutorial saved!";
    }
}

// ---------- Remove Tutorial ----------
if(isset($_POST['remove_tutorial'])){
    $tutorial_id = intval($_POST['tutorial_id']);
    $conn->query("DELETE FROM saved_tutorials WHERE user_id=$user_id AND tutorial_id=$tutorial_id");
    $message = "Tutorial removed!";
}

// ---------- Fetch Tutorials ----------
$tutorials = $conn->query("SELECT * FROM tutorials ORDER BY created_at DESC");

// ---------- Fetch Saved Tutorials IDs ----------
$saved_ids = [];
$result = $conn->query("SELECT tutorial_id FROM saved_tutorials WHERE user_id=$user_id");
while($row = $result->fetch_assoc()){
    $saved_ids[] = $row['tutorial_id'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>LoveCrochet Tutorials</title>
    <?php include 'header.php'; ?>
    <style>
        body{
            margin:0;
            background:#FFF0F5;
            font-family:'Segoe UI', sans-serif;
        }
        .container{
            padding:30px;
            display:grid;
            grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
            gap:20px;
        }
        .card{
            background:#fff;
            border-radius:15px;
            overflow:hidden;
            box-shadow:0 4px 8px rgba(0,0,0,0.1);
            cursor:pointer;
            transition:0.3s;
        }
        .card:hover{
            transform:scale(1.02);
        }
        .card img{
            width:100%;
            height:160px;
            object-fit:cover;
        }
        .card-content{
            padding:15px;
            text-align:center;
        }
        .card-content h4{
            margin:10px 0 5px;
            color:#B22222;
        }
        .card-content p{
            font-size:0.9rem;
            color:#555;
        }
        .card-content form button{
            margin-top:10px;
            background:#FF4D4D;
            color:#fff;
            border:none;
            padding:8px 15px;
            border-radius:25px;
            cursor:pointer;
        }
        .modal{
            display:none;
            position:fixed;
            z-index:100;
            left:0;
            top:0;
            width:100%;
            height:100%;
            background:rgba(0,0,0,0.7);
            justify-content:center;
            align-items:center;
        }
        .modal-content{
            background:#fff;
            padding:20px;
            border-radius:15px;
            width:90%;
            max-width:700px;
            position:relative;
        }
        .modal-content h3{
            margin-top:0;
            color:#B22222;
        }
        .modal-content video{
            width:100%;
            max-height:400px;
        }
        .close{
            position:absolute;
            top:10px;
            right:15px;
            font-size:25px;
            cursor:pointer;
            color:#B22222;
        }
        .message{
            text-align:center;
            margin:15px 0;
            color:#B22222;
        }
    </style>
</head>
<body>

<?php if($message): ?>
    <div class="message"><?= $message ?></div>
<?php endif; ?>

<div class="container">
<?php while($t = $tutorials->fetch_assoc()): ?>
    <div class="card" onclick="openModal('modal<?= $t['id'] ?>')">
        <img src="<?= $t['thumbnail_url'] ?>" alt="<?= htmlspecialchars($t['title']) ?>">
        <div class="card-content">
            <h4><?= htmlspecialchars($t['title']) ?></h4>
            <p><?= htmlspecialchars(substr($t['description'],0,50)) ?>...</p>
            <form method="POST" style="display:inline;">
                <input type="hidden" name="tutorial_id" value="<?= $t['id'] ?>">
                <?php if(in_array($t['id'],$saved_ids)): ?>
                    <button type="submit" name="remove_tutorial">Remove</button>
                <?php else: ?>
                    <button type="submit" name="save_tutorial">Save</button>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal" id="modal<?= $t['id'] ?>">
        <div class="modal-content">
            <span class="close" onclick="closeModal('modal<?= $t['id'] ?>')">&times;</span>
            <h3><?= htmlspecialchars($t['title']) ?></h3>
            <video controls>
                <source src="<?= $t['video_url'] ?>" type="video/mp4">
                Your browser does not support HTML5 video.
            </video>
            <p><?= htmlspecialchars($t['description']) ?></p>
        </div>
    </div>
<?php endwhile; ?>
</div>


<script>
function openModal(id){
    document.getElementById(id).style.display='flex';
}
function closeModal(id){
    document.getElementById(id).style.display='none';
}
window.onclick = function(event){
    let modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if(event.target == modal){
            modal.style.display='none';
        }
    });
}

</script>

</body>
</html>