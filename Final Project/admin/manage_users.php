<?php
include('../db.php');

// --- HANDLE ACTIONS ---
if(isset($_GET['action'], $_GET['id'])){
    $id = intval($_GET['id']);

    if($_GET['action'] === 'activate'){
        mysqli_query($conn, "UPDATE users SET status='active' WHERE id=$id");
    } elseif($_GET['action'] === 'deactivate'){
        mysqli_query($conn, "UPDATE users SET status='inactive' WHERE id=$id");
    } elseif($_GET['action'] === 'delete'){
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    }

    header("Location: admin/manage_users.php");
    exit;
}

// --- FETCH USERS ---
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users | LoveCrochet</title>
<style>
    :root {
        --sidebar-width: 250px;
        --primary-red: #ff5252;
        --bg-active: #ebfbee;
        --bg-inactive: #fff4e6;
        --clr-active: #2b8a3e;
        --clr-inactive: #d9480f;
    }

    body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; background: #fff9f9; }

    /* --- SIDEBAR --- */
    .sidebar {
        width: var(--sidebar-width);
        background: #fff;
        height: 100vh;
        position: fixed;
        border-right: 1px solid #f0e4e4;
        padding: 30px 15px;
        display: flex;
        flex-direction: column;
    }
    .logo { font-family: 'Brush Script MT', cursive; font-size: 32px; color: var(--primary-red); text-decoration: none; margin-bottom: 30px; }
    .nav-item { text-decoration: none; color: #555; padding: 12px 15px; border-radius: 10px; margin-bottom: 5px; display: block; font-weight: 500; transition: 0.3s; }
    .nav-item.active { background: var(--primary-red); color: #fff; box-shadow: 0 4px 10px rgba(255, 82, 82, 0.2); }
    .nav-item:hover:not(.active) { background: #fff0f0; color: var(--primary-red); }

    /* --- MAIN CONTENT --- */
    .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px; }
    .welcome-header h1 { font-family: 'Brush Script MT', cursive; font-size: 45px; color: #4a0e0e; margin: 0; }
    .welcome-header p { margin: 5px 0 20px; color: #555; }

    /* --- USERS TABLE --- */
    .users-section { background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
    .users-section h3 { margin-top: 0; color: #333; font-size: 20px; margin-bottom: 15px; }
    .users-table { width: 100%; border-collapse: collapse; }
    .users-table th, .users-table td { text-align: left; font-size: 14px; padding: 12px; border-bottom: 1px solid #eee; }
    .users-table th { color: #aaa; text-transform: uppercase; font-size: 12px; }

    .status { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
    .status-active { background: var(--bg-active); color: var(--clr-active); }
    .status-inactive { background: var(--bg-inactive); color: var(--clr-inactive); }

    .action-btn { text-decoration: none; padding: 5px 10px; border-radius: 8px; font-size: 12px; margin-right: 5px; transition: 0.3s; }
    .btn-activate { background: var(--clr-active); color: #fff; }
    .btn-deactivate { background: var(--clr-inactive); color: #fff; }
    .btn-delete { background: var(--primary-red); color: #fff; }
    .action-btn:hover { opacity: 0.8; }
</style>
</head>
<body>
    <div class="sidebar">
        <a href="#" class="logo">LoveCrochet</a>
        <nav>
            <a href="admin_dashboard.php" class="nav-item">Dashboard</a>
            <a href="manage_product.php" class="nav-item">Products</a>
            <a href="manage_tutorials.php" class="nav-item">Tutorials</a>
            <a href="manage_patterns.php" class="nav-item">Patterns</a>
            <a href="manage_users.php" class="nav-item active">Users</a>
            <a href="manage_orders.php" class="nav-item">Orders & Bills</a>
            <a href="admin_logout.php"class="nav-item">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="welcome-header">
            <h1>Manage Users</h1>
            <p>Activate, deactivate, or remove user accounts</p>
        </div>

        <div class="users-section">
            <h3>Registered Users</h3>
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($users) > 0): ?>
                        <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="status <?php echo $user['status'] === 'active' ? 'status-active' : 'status-inactive'; ?>">
                                        <?php echo ucfirst($user['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($user['status'] === 'inactive'): ?>
                                        <a href="?action=activate&id=<?php echo $user['id']; ?>" class="action-btn btn-activate">Activate</a>
                                    <?php else: ?>
                                        <a href="?action=deactivate&id=<?php echo $user['id']; ?>" class="action-btn btn-deactivate">Deactivate</a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?php echo $user['id']; ?>" class="action-btn btn-delete" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No users found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>