<?php
include('../db.php');

if(isset($_POST['add'])){

$title = mysqli_real_escape_string($conn,$_POST['title']);
$difficulty = $_POST['difficulty'];
$description = mysqli_real_escape_string($conn,$_POST['description']);
$requirements = mysqli_real_escape_string($conn,$_POST['requirements']);


/* Insert pattern */
mysqli_query($conn,"
INSERT INTO patterns
(title,difficulty,description,requirements,uploaded_at,created_at)
VALUES
('$title','$difficulty','$description','$requirements',NOW(),NOW())
");

$pattern_id = mysqli_insert_id($conn);

/* Upload multiple images */
foreach($_FILES['images']['tmp_name'] as $key => $tmp){

    if($_FILES['images']['name'][$key] != ""){

        $name = time().'_'.$key.'_'.$_FILES['images']['name'][$key];
        $path = "uploads/images/".$name;

        move_uploaded_file($tmp,"../".$path);

        mysqli_query($conn,"
        INSERT INTO pattern_images (pattern_id,image_path)
        VALUES ($pattern_id,'$path')
        ");
    }
}

header("Location: manage_patterns.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Pattern</title>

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
h2{font-family:'Brush Script MT';font-size:34px;color:#4a1d1d;}
</style>
</head>

<body>

<div class="container">

<h2>Add Pattern</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="title" placeholder="Title" required>

<select name="difficulty">
<option>Beginner</option>
<option>Intermediate</option>
<option>Advanced</option>
</select>

<textarea name="description" placeholder="Description"></textarea>

<textarea name="requirements" placeholder="Requirements"></textarea>



<label>Upload Images (multiple)</label>
<input type="file" name="images[]" multiple required>

<button name="add">Add Pattern</button>

</form>

</div>

</body>
</html>