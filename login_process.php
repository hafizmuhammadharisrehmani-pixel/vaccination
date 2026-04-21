<?php
require_once __DIR__ . '/config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();
    
    if($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['email'] = $user['email'];
        
        if($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } elseif($user['role'] == 'parent') {
            header("Location: parent/dashboard.php");
        } else {
            header("Location: hospital/dashboard.php");
        }
    } else {
        header("Location: login.php?error=1");
    }
}
?>