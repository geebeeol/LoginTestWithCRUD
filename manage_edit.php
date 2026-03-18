<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include "config.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$user = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="wrapper">
        <div class="form-wrapper">
            <h1>Edit User</h1>
            <form method="POST" action="manage_action.php?id=<?= $id ?>">
                <input type="text" name="name" placeholder="Name"value="<?= htmlspecialchars($user['name']) ?>" required>
                <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required>
                <input type="tel" name="phone" placeholder="Phone" value="<?= htmlspecialchars($user['phone']) ?>" required>
                <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($user['address']) ?>" required>
                <div class="btn-box">
                    <button type="submit" name="update">Update</button>
                    <a href="manage_users.php" class="btn">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>