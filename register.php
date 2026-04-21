<?php
session_start();
if(isset($_SESSION['user_id'])) header("Location: index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - VaxiCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f3460 0%, #16213e 50%, #1a1a2e 100%);
            min-height: 100vh;
        }
        .register-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
            overflow: hidden;
            margin: 50px auto;
        }
        .register-header {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            padding: 30px;
            text-align: center;
            color: white;
        }
        .register-header i {
            font-size: 50px;
        }
        .register-body {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #00b4db;
        }
        .btn-register {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #00b4db;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="register-card">
                    <div class="register-header">
                        <i class="fas fa-user-plus"></i>
                        <h3>Create Account</h3>
                        <p>Join VaxiCare Vaccination System</p>
                    </div>
                    <div class="register-body">
                        <?php if(isset($_GET['error']) && $_GET['error'] == 'password_mismatch'): ?>
                            <div class="alert alert-danger">Passwords do not match!</div>
                        <?php endif; ?>
                        <?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
                            <div class="alert alert-danger">Email already exists!</div>
                        <?php endif; ?>
                        <form action="register_process.php" method="POST">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="name" required>
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" required>
                            </div>
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="confirm_password" required>
                            </div>
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone">
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" rows="2"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Register As</label>
                                <select name="role" required>
                                    <option value="parent">Parent</option>
                                    <option value="hospital">Hospital</option>
                                </select>
                            </div>
                            <button type="submit" class="btn-register">Register</button>
                            <div class="login-link">
                                <a href="login.php">Already have an account? Login</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>