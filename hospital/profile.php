<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotHospital();
require_once __DIR__ . '/../config/db.php';

$hospital_name = $_SESSION['name'];

// Get or create hospital record
$stmt = $pdo->prepare("SELECT * FROM hospitals WHERE name = ?");
$stmt->execute([$hospital_name]);
$hospital = $stmt->fetch();

if(!$hospital) {
    // If hospital not in hospitals table, allow registration
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register_hospital'])) {
        $stmt = $pdo->prepare("INSERT INTO hospitals (name, address, city, contact) VALUES (?, ?, ?, ?)");
        $stmt->execute([$hospital_name, $_POST['address'], $_POST['city'], $_POST['contact']]);
        header("Location: profile.php");
        exit();
    }
} else {
    // Update existing hospital
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_hospital'])) {
        $stmt = $pdo->prepare("UPDATE hospitals SET address=?, city=?, contact=? WHERE id=?");
        $stmt->execute([$_POST['address'], $_POST['city'], $_POST['contact'], $hospital['id']]);
        $success = "Hospital details updated!";
        // Refresh hospital data
        $stmt = $pdo->prepare("SELECT * FROM hospitals WHERE id = ?");
        $stmt->execute([$hospital['id']]);
        $hospital = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Profile</title>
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
        .info-box {
            background: #e8f4f8;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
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
                    <small>Hospital Portal</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="update_vaccine_status.php" class="nav-link"><i class="fas fa-syringe"></i> Update Status</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="profile.php" class="nav-link active"><i class="fas fa-hospital"></i> Hospital Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-hospital me-2"></i>Hospital Profile</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <div class="profile-card">
                    <?php if(!$hospital): ?>
                        <div class="info-box">
                            <i class="fas fa-info-circle"></i> Please complete your hospital registration details.
                        </div>
                        <form method="POST">
                            <div class="form-group">
                                <label>Hospital Name</label>
                                <input type="text" class="form-control" value="<?php echo $hospital_name; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" class="form-control" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Contact Number</label>
                                <input type="text" name="contact" class="form-control" required>
                            </div>
                            <button type="submit" name="register_hospital" class="btn-update">Register Hospital</button>
                        </form>
                    <?php else: ?>
                        <form method="POST">
                            <div class="form-group">
                                <label>Hospital Name</label>
                                <input type="text" class="form-control" value="<?php echo $hospital['name']; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label>Address</label>
                                <textarea name="address" class="form-control" required><?php echo $hospital['address']; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo $hospital['city']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Contact Number</label>
                                <input type="text" name="contact" class="form-control" value="<?php echo $hospital['contact']; ?>" required>
                            </div>
                            <button type="submit" name="update_hospital" class="btn-update">Update Details</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>