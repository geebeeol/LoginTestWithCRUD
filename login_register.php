<?php

ob_start();
session_start();
require_once "config.php";

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $checkEmail = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['register_error'] = "Email already exists!";
        $_SESSION['active_form'] = 'register-form';
    } else {
        $insert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $insert->bind_param("ssss", $name, $email, $password, $role);
        
        if ($insert->execute()) {
            $_SESSION['register_error'] = "Registration successful! Please login.";
            $_SESSION['active_form'] = 'login-form';
        } else {
            $_SESSION['register_error'] = "Error: " . $conn->error;
            $_SESSION['active_form'] = 'register-form';
        }
        $insert->close();
    }
    $checkEmail->close();

    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            $stmt->close();

            if ($user['role'] == 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        } else {
            $_SESSION['login_error'] = "Invalid password!";
            $_SESSION['active_form'] = 'login-form';
        }
    } else {
        $_SESSION['login_error'] = "No user found with that email!";
        $_SESSION['active_form'] = 'login-form';
    }

    $stmt->close();
    header("Location: index.php");
    ob_end_flush();
    exit();
}

ob_end_clean();
?>