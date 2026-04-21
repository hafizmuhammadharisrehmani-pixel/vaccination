<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotParent();
require_once __DIR__ . '/../config/db.php';

$user_id = $_SESSION['user_id'];

// Handle profile update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
    $stmt->execute([$_POST['name'], $_POST['phone'], $_POST['address'], $user_id]);
    $_SESSION['name'] = $_POST['name'];
    $success = "Profile updated successfully!";
}

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Parent Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; }
        .sidebar {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .brand { padding: 25px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand i { font-size: 40px; margin-bottom: 10px; }
        .sidebar .brand h4 { font-weight: 700; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar .nav-link.active { background: linear-gradient(135deg, #00b4db, #0083b0); }
        .sidebar .nav-link i { margin-right: 10px; }
        .main-content { padding: 20px; }
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .page-title { font-weight: 700; color: #0f3460; }
        .btn-logout {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            text-decoration: none;
        }
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #00b4db, #0083b0);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .profile-avatar i { font-size: 60px; color: white; }
        .form-group { margin-bottom: 20px; }
        .form-group label { font-weight: 600; margin-bottom: 8px; }
        .form-group input, .form-group textarea { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 10px; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #00b4db; }
        .btn-update {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar p-0">
                <div class="brand">
                    <i class="fas fa-syringe"></i>
                    <h4>VaxiCare</h4>
                    <small>Parent Portal</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="child_details.php" class="nav-link"><i class="fas fa-child"></i> Child Details</a>
                    <a href="book_hospital.php" class="nav-link"><i class="fas fa-calendar-plus"></i> Book Hospital</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="profile.php" class="nav-link active"><i class="fas fa-user"></i> My Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-user me-2"></i>My Profile</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="profile-card text-center">
                            <div class="profile-avatar">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4><?php echo $user['name']; ?></h4>
                            <p class="text-muted">Parent Account</p>
                            <hr>
                            <p><i class="fas fa-envelope"></i> <?php echo $user['email']; ?></p>
                            <p><i class="fas fa-phone"></i> <?php echo $user['phone'] ?: 'Not provided'; ?></p>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="profile-card">
                            <h5><i class="fas fa-edit me-2"></i>Edit Profile</h5>
                            <form method="POST">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                                    <small class="text-muted">Email cannot be changed</small>
                                </div>
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                                </div>
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" rows="3"><?php echo $user['address']; ?></textarea>
                                </div>
                                <button type="submit" class="btn-update">Update Profile</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>