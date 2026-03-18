<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Add User</h1>
            <form method="POST" action="manage_action.php">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="tel" name="phone" placeholder="Phone" required>
                <input type="text" name="address" placeholder="Address" required>
                <div class="btn-box">
                    <button type="submit" name="add">Submit</button>
                    <a href="manage_users.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>