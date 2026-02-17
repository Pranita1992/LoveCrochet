<?php
include('../db.php');

/* ===== SEARCH ===== */
$search = "";
$where = "";

if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE title LIKE '%$search%' 
              OR description LIKE '%$search%' 
              OR difficulty LIKE '%$search%'";
}

/* ===== MAIN QUERY ===== */
$patterns = mysqli_query($conn, "
SELECT p.*,
(SELECT COUNT(*) FROM saved_patterns s 
 WHERE s.pattern_id = p.id) AS saved_count
FROM patterns p
$where
ORDER BY p.created_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Patterns</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    background-color: #fdf7f7;
    display: flex;
    color: #444;
}

.sidebar {
    width: 260px;
    background: white;
    height: 100vh;
    padding: 40px 0;
    position: sticky;
    top: 0;
}

.logo {
    font-family: 'Brush Script MT', cursive, sans-serif;
    font-size: 32px;
    color: #e55e5e;
    padding: 0 30px;
    margin-bottom: 40px;
}

.sidebar a {
    display: block;
    padding: 15px 30px;
    text-decoration: none;
    color: #555;
    font-weight: 500;
    font-size: 16px;
    transition: 0.3s;
}

.sidebar a.active {
    background: #ff5c5c;
    color: white;
    margin-right: 20px;
    border-top-right-radius: 15px;
    border-bottom-right-radius: 15px;
}

.sidebar a:hover:not(.active) {
    color: #ff5c5c;
}

.main {
    flex: 1;
    padding: 40px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

h1 {
    font-family: 'Brush Script MT', cursive, sans-serif;
    font-size: 36px;
    color: #4a1d1d;
    margin: 0;
}

.search-box {
    display: flex;
    gap: 10px;
}

.search-box input {
    padding: 12px 20px;
    width: 300px;
    border-radius: 10px;
    border: 1px solid #eee;
    outline: none;
    font-size: 14px;
}

.add-btn {
    background: #ff5c5c;
    color: white;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
}

.table-box {
    background: white;
    padding: 20px;
    border-radius: 30px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-transform: uppercase;
    font-size: 12px;
    letter-spacing: 1px;
    color: #bbb;
    padding: 20px 15px;
    text-align: left;
    border-bottom: 1px solid #f9f9f9;
}

td {
    padding: 20px 15px;
    vertical-align: middle;
    font-size: 14px;
    color: #333;
    border-bottom: 1px solid #f9f9f9;
}

.images img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 12px;
    background: #fff0f0;
}



.saved-badge {
    background: #e9f7ef;
    color: #27ae60;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 12px;
    display: inline-block;
}

.action a {
    text-decoration: none;
    font-weight: 600;
    margin-right: 15px;
}

.edit { color: #3498db; }
.delete { color: #e74c3c; }

</style>
</head>

<body>

<div class="sidebar">
<div class="logo">LoveCrochet</div>
<a href="admin_dashboard.php">Dashboard</a>
<a href="manage_product.php">Products</a>
<a href="manage_tutorials.php">Tutorials</a>
<a href="manage_patterns.php" class="active">Patterns</a>
<a href="manage_users.php">Users</a>
<a href="manage_orders.php">Orders and Bills</a>
<a href="admin_logout.php">Logout</a>
</div>

<div class="main">

<div class="header">
<h1>Pattern Management</h1>

<form method="GET" class="search-box">
<input type="text" name="search"
       placeholder="Search patterns..."
       value="<?= $search ?>">
<button class="add-btn">Search</button>
<a href="add_pattern.php" class="add-btn">+ Add Pattern</a>
</form>

</div>

<div class="table-box">

<table>

<tr>
<th>ID</th>
<th>Images</th>
<th>Title</th>
<th>Difficulty</th>
<th>Description</th>
<th>Requirements</th>

<th>Uploaded</th>
<th>Created</th>
<th>Saved</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($patterns)) { ?>

<tr>

<td><?= $row['id'] ?></td>

<td class="images">
<?php
$imgs = mysqli_query($conn,
"SELECT image_path FROM pattern_images
 WHERE pattern_id = ".$row['id']);

while($img = mysqli_fetch_assoc($imgs)) {
echo '<img src="../'.$img['image_path'].'">';
}
?>
</td>

<td><?= $row['title'] ?></td>

<td><?= $row['difficulty'] ?></td>

<td><?= substr($row['description'],0,60) ?>...</td>

<td><?= $row['requirements'] ?></td>



<td><?= $row['uploaded_at'] ?></td>

<td><?= $row['created_at'] ?></td>

<td><?= $row['saved_count'] ?></td>

<td class="action">
<a class="edit"
   href="edit_pattern.php?id=<?= $row['id'] ?>">
Edit
</a>

<a class="delete"
   href="delete_pattern.php?id=<?= $row['id'] ?>"
   onclick="return confirm('Delete pattern?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>