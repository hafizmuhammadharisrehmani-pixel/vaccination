<?php
require_once __DIR__ . '/config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $confirm_password = md5($_POST['confirm_password']);
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];
    
    if($password != $confirm_password) {
        header("Location: register.php?error=password_mismatch");
        exit();
    }
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if($stmt->rowCount() > 0) {
        header("Location: register.php?error=email_exists");
        exit();
    }
    
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)");
    if($stmt->execute([$name, $email, $password, $phone, $address, $role])) {
        header("Location: login.php?registered=1");
    } else {
        header("Location: register.php?error=1");
    }
}
?>