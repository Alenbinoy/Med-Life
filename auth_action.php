<?php
session_start();
include 'config.php';

$action = $_POST['action'];

if ($action == 'register') {
    $name = trim($_POST['name']);
    $city = trim($_POST['city']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, city, email, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $city, $email, $password]);
        header("Location: login.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: register.php?error=Email already exists");
        exit();
    }
}

if ($action == 'login') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_city'] = $user['city'];
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
}
?>
