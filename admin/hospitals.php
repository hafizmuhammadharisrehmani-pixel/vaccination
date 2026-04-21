<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Handle add/edit/delete
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO hospitals (name, address, city, contact) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['address'], $_POST['city'], $_POST['contact']]);
        $success = "Hospital added successfully!";
    } elseif(isset($_POST['edit'])) {
        $stmt = $pdo->prepare("UPDATE hospitals SET name=?, address=?, city=?, contact=? WHERE id=?");
        $stmt->execute([$_POST['name'], $_POST['address'], $_POST['city'], $_POST['contact'], $_POST['id']]);
        $success = "Hospital updated successfully!";
    }
}

if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM hospitals WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: hospitals.php");
    exit();
}

$hospitals = $pdo->query("SELECT * FROM hospitals ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Hospitals - Admin</title>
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
        .table-custom {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .table-custom thead { background: linear-gradient(135deg, #0f3460, #16213e); color: white; }
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .btn-add {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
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
                    <small>Admin Panel</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="children.php" class="nav-link"><i class="fas fa-child"></i> Child Details</a>
                    <a href="hospitals.php" class="nav-link active"><i class="fas fa-hospital"></i> Hospitals</a>
                    <a href="vaccines.php" class="nav-link"><i class="fas fa-syringe"></i> Vaccines</a>
                    <a href="manage_dates.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Available Dates</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="manage_reviews.php" class="nav-link"><i class="fas fa-star"></i> Manage Reviews</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-hospital me-2"></i>Manage Hospitals</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <!-- Add Hospital Form -->
                <div class="form-card">
                    <h5><i class="fas fa-plus-circle me-2"></i>Add New Hospital</h5>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <input type="text" name="name" class="form-control" placeholder="Hospital Name" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="text" name="address" class="form-control" placeholder="Address" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="text" name="city" class="form-control" placeholder="City" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="text" name="contact" class="form-control" placeholder="Contact" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <button type="submit" name="add" class="btn-add w-100">Add Hospital</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Hospitals List -->
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>City</th>
                                <th>Contact</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($hospitals as $h): ?>
                            <tr>
                                <form method="POST" style="display: inline;">
                                    <td><?php echo $h['id']; ?><input type="hidden" name="id" value="<?php echo $h['id']; ?>"></td>
                                    <td><input type="text" name="name" value="<?php echo $h['name']; ?>" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="address" value="<?php echo $h['address']; ?>" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="city" value="<?php echo $h['city']; ?>" class="form-control form-control-sm"></td>
                                    <td><input type="text" name="contact" value="<?php echo $h['contact']; ?>" class="form-control form-control-sm"></td>
                                    <td>
                                        <button type="submit" name="edit" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Update</button>
                                        <a href="?delete=<?php echo $h['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this hospital?')"><i class="fas fa-trash"></i> Delete</a>
                                    </td>
                                </form>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>