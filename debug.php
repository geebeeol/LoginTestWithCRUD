<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Info</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .debug-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
        }
        .debug-box h1 {
            color: #1a1a1a;
            margin-bottom: 20px;
        }
        .debug-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-family: monospace;
            white-space: pre-wrap;
        }
        .success {
            color: #28a745;
        }
        .error {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="debug-box">
        <h1>Session Debug Info</h1>
        
        <h2>Session Data:</h2>
        <div class="debug-info">
            <?php
            if (!empty($_SESSION)) {
                echo "✓ Session is active\n\n";
                foreach ($_SESSION as $key => $value) {
                    echo "$key: $value\n";
                }
            } else {
                echo "✗ Session is empty - User not logged in";
            }
            ?>
        </div>

        <h2>Database Connection Test:</h2>
        <div class="debug-info">
            <?php
            require_once "config.php";
            
            if ($conn->connect_error) {
                echo "<span class='error'>✗ Connection failed: " . $conn->connect_error . "</span>";
            } else {
                echo "<span class='success'>✓ Connected to database successfully</span>\n\n";
                
                // Check if users table exists
                $result = $conn->query("SHOW TABLES LIKE 'users'");
                if ($result->num_rows > 0) {
                    echo "✓ 'users' table exists\n\n";
                    
                    // Count users
                    $count = $conn->query("SELECT COUNT(*) as count FROM users");
                    $row = $count->fetch_assoc();
                    echo "Total users in database: " . $row['count'];
                } else {
                    echo "✗ 'users' table does not exist";
                }
            }
            ?>
        </div>

        <div style="margin-top: 30px;">
            <a href="index.php" style="display: inline-block; padding: 12px 20px; background: #1a1a1a; color: white; text-decoration: none; border-radius: 6px;">Back to Login</a>
            <?php if (!empty($_SESSION['id'])): ?>
                <a href="<?= $_SESSION['role'] == 'admin' ? 'admin_page.php' : 'user_page.php' ?>" style="display: inline-block; padding: 12px 20px; background: #da6e09; color: white; text-decoration: none; border-radius: 6px; margin-left: 10px;">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>