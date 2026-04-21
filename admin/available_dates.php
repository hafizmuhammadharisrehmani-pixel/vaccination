<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Handle add available date
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_date'])) {
    $hospital_id = $_POST['hospital_id'];
    $available_date = $_POST['available_date'];
    $max_slots = $_POST['max_slots'];
    
    // Check if date already exists for this hospital
    $stmt = $pdo->prepare("SELECT id FROM available_dates WHERE hospital_id = ? AND available_date = ?");
    $stmt->execute([$hospital_id, $available_date]);
    if($stmt->rowCount() > 0) {
        $error = "This date is already available for selected hospital!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO available_dates (hospital_id, available_date, max_slots) VALUES (?, ?, ?)");
        $stmt->execute([$hospital_id, $available_date, $max_slots]);
        $success = "Available date added successfully!";
    }
}

// Handle delete available date
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM available_dates WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: available_dates.php");
    exit();
}

// Handle update max slots
if(isset($_POST['update_slots'])) {
    $stmt = $pdo->prepare("UPDATE available_dates SET max_slots = ? WHERE id = ?");
    $stmt->execute([$_POST['max_slots'], $_POST['date_id']]);
    $success = "Max slots updated successfully!";
}

// Get all hospitals
$hospitals = $pdo->query("SELECT * FROM hospitals ORDER BY name")->fetchAll();

// Get all available dates with hospital names
$stmt = $pdo->query("SELECT ad.*, h.name as hospital_name 
                     FROM available_dates ad 
                     JOIN hospitals h ON ad.hospital_id = h.id 
                     ORDER BY ad.available_date DESC");
$available_dates = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Available Dates - Admin</title>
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
        .sidebar .nav-link.active { background: linear-gradient(135deg, #00b4db, #0083b0); color: white; }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; }
        .main-content { padding: 20px; }
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .page-title { font-weight: 700; color: #0f3460; margin: 0; }
        .btn-logout {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 8px 20px;
            border-radius: 10px;
            text-decoration: none;
        }
        .form-card, .table-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .form-card h5, .table-card h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #0f3460;
        }
        .btn-add {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
        }
        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }
        .table-custom th, .table-custom td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        .table-custom th {
            background: linear-gradient(135deg, #0f3460, #16213e);
            color: white;
        }
        .badge-available { background: #2ecc71; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .badge-full { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="brand">
                    <i class="fas fa-syringe"></i>
                    <h4>VaxiCare</h4>
                    <small>Admin Panel</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="children.php" class="nav-link"><i class="fas fa-child"></i> Child Details</a>
                    <a href="hospitals.php" class="nav-link"><i class="fas fa-hospital"></i> Hospitals</a>
                    <a href="vaccines.php" class="nav-link"><i class="fas fa-syringe"></i> Vaccines</a>
                     <a href="manage_dates.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Available Dates</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="manage_reviews.php" class="nav-link"><i class="fas fa-star"></i> Manage Reviews</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-calendar-alt me-2"></i>Manage Available Dates</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <!-- Add Available Date Form -->
                <div class="form-card">
                    <h5><i class="fas fa-plus-circle me-2"></i>Add Available Date</h5>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <select name="hospital_id" class="form-control" required>
                                    <option value="">Select Hospital</option>
                                    <?php foreach($hospitals as $h): ?>
                                        <option value="<?php echo $h['id']; ?>"><?php echo $h['name']; ?> (<?php echo $h['city']; ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="date" name="available_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="number" name="max_slots" class="form-control" placeholder="Max Slots" value="20" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <button type="submit" name="add_date" class="btn-add w-100">Add Available Date</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Available Dates List -->
                <div class="table-card">
                    <h5><i class="fas fa-list me-2"></i>Available Dates</h5>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Hospital</th>
                                    <th>Available Date</th>
                                    <th>Max Slots</th>
                                    <th>Booked Slots</th>
                                    <th>Available Slots</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($available_dates as $date): 
                                    $available_slots = $date['max_slots'] - $date['booked_slots'];
                                    $status_class = $available_slots > 0 ? 'badge-available' : 'badge-full';
                                    $status_text = $available_slots > 0 ? 'Available' : 'Full';
                                ?>
                                <tr>
                                    <td><?php echo $date['id']; ?></td>
                                    <td><?php echo $date['hospital_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($date['available_date'])); ?></td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="date_id" value="<?php echo $date['id']; ?>">
                                            <input type="number" name="max_slots" value="<?php echo $date['max_slots']; ?>" style="width: 70px;" class="form-control form-control-sm d-inline-block">
                                            <button type="submit" name="update_slots" class="btn btn-primary btn-sm">Update</button>
                                        </form>
                                    </td>
                                    <td><?php echo $date['booked_slots']; ?></td>
                                    <td><?php echo $available_slots; ?></td>
                                    <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                    <td>
                                        <a href="?delete=<?php echo $date['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this available date?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($available_dates) == 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No available dates added yet</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>