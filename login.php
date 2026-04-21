<?php
session_start();
if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') header("Location: admin/dashboard.php");
    elseif($_SESSION['role'] == 'parent') header("Location: parent/dashboard.php");
    elseif($_SESSION['role'] == 'hospital') header("Location: hospital/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VaxiCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f3460 0%, #16213e 50%, #1a1a2e 100%);
            min-height: 100vh;
        }
        .login-card {
            background: rgba(255,255,255,0.95);
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            padding: 40px;
            text-align: center;
            color: white;
        }
        .login-header i {
            font-size: 60px;
            margin-bottom: 15px;
        }
        .login-body {
            padding: 40px;
        }
        .input-group-custom {
            position: relative;
            margin-bottom: 25px;
        }
        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #00b4db;
        }
        .input-group-custom input {
            width: 100%;
            padding: 14px 20px 14px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            transition: all 0.3s;
        }
        .input-group-custom input:focus {
            outline: none;
            border-color: #00b4db;
        }
        .btn-login {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            font-weight: 600;
            width: 100%;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        .register-link a {
            color: #00b4db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center">
            <div class="col-md-5 mx-auto">
                <div class="login-card">
                    <div class="login-header">
                        <i class="fas fa-syringe"></i>
                        <h3>Welcome Back!</h3>
                        <p>Login to your account</p>
                    </div>
                    <div class="login-body">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger">Invalid credentials!</div>
                        <?php endif; ?>
                        <?php if(isset($_GET['registered'])): ?>
                            <div class="alert alert-success">Registration successful! Please login.</div>
                        <?php endif; ?>
                        <form action="login_process.php" method="POST">
                            <div class="input-group-custom">
                                <i class="fas fa-envelope"></i>
                                <input type="email" name="email" placeholder="Email Address" required>
                            </div>
                            <div class="input-group-custom">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Password" required>
                            </div>
                            <button type="submit" class="btn-login">Login</button>
                            <div class="register-link">
                                <a href="register.php">Don't have an account? Register</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>