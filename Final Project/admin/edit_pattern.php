<?php
include('../db.php');

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT * FROM patterns WHERE id=$id")
);

/* Update pattern */
if(isset($_POST['update'])){

$title = mysqli_real_escape_string($conn,$_POST['title']);
$difficulty = $_POST['difficulty'];
$description = mysqli_real_escape_string($conn,$_POST['description']);
$requirements = mysqli_real_escape_string($conn,$_POST['requirements']);


mysqli_query($conn,"
UPDATE patterns SET
title='$title',
difficulty='$difficulty',
description='$description',
requirements='$requirements',

WHERE id=$id
");

/* Upload new images */
foreach($_FILES['images']['tmp_name'] as $key => $tmp){

    if($_FILES['images']['name'][$key] != ""){

        $name = time().'_'.$key.'_'.$_FILES['images']['name'][$key];
        $path = "uploads/images/".$name;

        move_uploaded_file($tmp,"../".$path);

        mysqli_query($conn,"
        INSERT INTO pattern_images (pattern_id,image_path)
        VALUES ($id,'$path')
        ");
    }
}

header("Location: manage_patterns.php");
}

/* Delete image */
if(isset($_GET['delete_img'])){

$img_id = $_GET['delete_img'];

$img = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT image_path FROM pattern_images WHERE id=$img_id")
);

unlink("../".$img['image_path']);

mysqli_query($conn,"DELETE FROM pattern_images WHERE id=$img_id");

header("Location: edit_pattern.php?id=$id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pattern</title>

<style>
body{margin:0;font-family:'Segoe UI';background:#fdf7f7;padding:40px;}
.container{background:white;padding:30px;border-radius:25px;width:600px;}
input,textarea,select{
width:100%;padding:12px;margin:10px 0;border:1px solid #eee;border-radius:10px;
}
button{
background:#ff5c5c;color:white;padding:14px;border:none;border-radius:10px;width:100%;
font-weight:bold;
}
img{width:80px;height:80px;border-radius:10px;margin:5px;}
a.del{color:red;font-size:12px;display:block;}
h2{font-family:'Brush Script MT';font-size:34px;color:#4a1d1d;}
</style>
</head>

<body>

<div class="container">

<h2>Edit Pattern</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" value="<?= $data['title'] ?>">

<select name="difficulty">
<option <?= $data['difficulty']=="Beginner"?"selected":"" ?>>Beginner</option>
<option <?= $data['difficulty']=="Intermediate"?"selected":"" ?>>Intermediate</option>
<option <?= $data['difficulty']=="Advanced"?"selected":"" ?>>Advanced</option>
</select>

<textarea name="description"><?= $data['description'] ?></textarea>

<textarea name="requirements"><?= $data['requirements'] ?></textarea>



<h3>Existing Images</h3>

<?php
$imgs = mysqli_query($conn,"
SELECT * FROM pattern_images WHERE pattern_id=$id
");

while($img=mysqli_fetch_assoc($imgs)){
echo '<div style="display:inline-block;text-align:center">';
echo '<img src="../'.$img['image_path'].'">';
echo '<a class="del" href="?id='.$id.'&delete_img='.$img['id'].'">Delete</a>';
echo '</div>';
}
?>

<label>Add More Images</label>
<input type="file" name="images[]" multiple>

<button name="update">Update Pattern</button>

</form>

</div>

</body>
</html>