<?php
session_start();
if (!isset($_SESSION['name']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #c1b09d">
    <div class="box">
        <h1>Welcome, <?php echo $_SESSION['name']; ?>!</h1>
        <p>This is the <span>admin</span> page</p>
        <button><a href="manage_users.php">Manage Users</a></button>
        <button><a href="logout.php">Logout</a></button>
    </div>
</body>
</html>