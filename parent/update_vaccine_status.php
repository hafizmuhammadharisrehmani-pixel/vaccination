<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotHospital();
require_once __DIR__ . '/../config/db.php';

$hospital_name = $_SESSION['name'];

// Get hospital details
$stmt = $pdo->prepare("SELECT id FROM hospitals WHERE name = ?");
$stmt->execute([$hospital_name]);
$hospital = $stmt->fetch();
$hospital_id = $hospital ? $hospital['id'] : 0;

// Handle vaccine status update
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    // Update appointment status to completed
    $stmt = $pdo->prepare("UPDATE appointments SET status='completed' WHERE id=?");
    $stmt->execute([$_POST['appointment_id']]);
    
    // Insert into vaccination records
    $stmt = $pdo->prepare("INSERT INTO vaccination_records (appointment_id, vaccination_date, status, administered_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['appointment_id'], $_POST['vaccination_date'], 'vaccinated', $hospital_name]);
    
    $success = "Vaccination status updated successfully!";
}

// Get specific appointment if requested
$selected_appointment = null;
if(isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT a.*, c.child_name, v.vaccine_name, u.name as parent_name 
                           FROM appointments a 
                           JOIN child_details c ON a.child_id = c.id 
                           JOIN vaccines v ON a.vaccine_id = v.id
                           JOIN users u ON a.parent_id = u.id
                           WHERE a.id = ?");
    $stmt->execute([$_GET['id']]);
    $selected_appointment = $stmt->fetch();
}

// Get all approved appointments for this hospital
$stmt = $pdo->prepare("SELECT a.*, c.child_name, v.vaccine_name, u.name as parent_name 
                       FROM appointments a 
                       JOIN child_details c ON a.child_id = c.id 
                       JOIN vaccines v ON a.vaccine_id = v.id
                       JOIN users u ON a.parent_id = u.id
                       WHERE a.hospital_id = ? AND a.status = 'approved'
                       ORDER BY a.appointment_date ASC");
$stmt->execute([$hospital_id]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Vaccine Status - Hospital</title>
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
        .table-custom {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .table-custom thead { background: linear-gradient(135deg, #0f3460, #16213e); color: white; }
        .update-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .btn-update {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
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
                    <small>Hospital Portal</small>
                </div>
                <nav class="nav flex-column mt-3">
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="update_vaccine_status.php" class="nav-link active"><i class="fas fa-syringe"></i> Update Status</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-hospital"></i> Hospital Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-syringe me-2"></i>Update Vaccine Status</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if($selected_appointment): ?>
                    <!-- Update form for specific appointment -->
                    <div class="update-card">
                        <h5><i class="fas fa-syringe me-2"></i>Mark Vaccination as Completed</h5>
                        <div class="info-box">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Parent:</strong> <?php echo $selected_appointment['parent_name']; ?></p>
                                    <p><strong>Child:</strong> <?php echo $selected_appointment['child_name']; ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Vaccine:</strong> <?php echo $selected_appointment['vaccine_name']; ?></p>
                                    <p><strong>Appointment Date:</strong> <?php echo date('d M Y', strtotime($selected_appointment['appointment_date'])); ?></p>
                                </div>
                            </div>
                        </div>
                        
                        <form method="POST">
                            <input type="hidden" name="appointment_id" value="<?php echo $selected_appointment['id']; ?>">
                            <div class="mb-3">
                                <label><i class="fas fa-calendar-alt"></i> Vaccination Date</label>
                                <input type="date" name="vaccination_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <button type="submit" name="update_status" class="btn-update">
                                <i class="fas fa-check-circle"></i> Confirm Vaccination
                            </button>
                            <a href="update_vaccine_status.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
                        </form>
                    </div>
                <?php else: ?>
                    <!-- List all pending appointments -->
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Parent</th>
                                    <th>Child</th>
                                    <th>Vaccine</th>
                                    <th>Appointment Date</th>
                                    <th>Time Slot</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($appointments as $app): ?>
                                <tr>
                                    <td><?php echo $app['parent_name']; ?></td>
                                    <td><?php echo $app['child_name']; ?></td>
                                    <td><?php echo $app['vaccine_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></td>
                                    <td><?php echo $app['time_slot']; ?></td>
                                    <td>
                                        <a href="?id=<?php echo $app['id']; ?>" class="btn btn-success btn-sm">
                                            <i class="fas fa-syringe"></i> Mark Vaccinated
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($appointments) == 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No pending appointments</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>