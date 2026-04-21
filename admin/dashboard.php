<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Get statistics
$totalChildren = $pdo->query("SELECT COUNT(*) FROM child_details")->fetchColumn();
$totalHospitals = $pdo->query("SELECT COUNT(*) FROM hospitals")->fetchColumn();
$totalVaccines = $pdo->query("SELECT COUNT(*) FROM vaccines")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$pendingAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status='pending'")->fetchColumn();
$completedVaccinations = $pdo->query("SELECT COUNT(*) FROM vaccination_records WHERE status='vaccinated'")->fetchColumn();
$pendingReviews = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status='pending'")->fetchColumn();

// Get recent appointments
$stmt = $pdo->query("SELECT a.*, u.name as parent, c.child_name, h.name as hospital 
                     FROM appointments a 
                     JOIN users u ON a.parent_id = u.id 
                     JOIN child_details c ON a.child_id = c.id 
                     JOIN hospitals h ON a.hospital_id = h.id 
                     ORDER BY a.created_at DESC LIMIT 5");
$recentAppointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VaxiCare</title>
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
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }
        .stat-card h3 { font-size: 32px; font-weight: 700; margin: 0; }
        .stat-card .icon { font-size: 40px; float: right; opacity: 0.3; }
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
            border: none;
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
        .table-custom th, .table-custom td { padding: 12px 15px; }
        .badge-pending { background: #f39c12; }
        .badge-approved { background: #2ecc71; }
        .badge-completed { background: #3498db; }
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
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="children.php" class="nav-link">
                        <i class="fas fa-child"></i> Child Details
                    </a>
                    <a href="hospitals.php" class="nav-link">
                        <i class="fas fa-hospital"></i> Hospitals
                    </a>
                    <a href="vaccines.php" class="nav-link">
                        <i class="fas fa-syringe"></i> Vaccines
                    </a>
                  <a href="manage_dates.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Available Dates</a>
                    <a href="appointments.php" class="nav-link">
                        <i class="fas fa-calendar-check"></i> Appointments
                    </a>
                    <a href="manage_reviews.php" class="nav-link">
                        <i class="fas fa-star"></i> Manage Reviews
                        <?php if($pendingReviews > 0): ?>
                            <span class="badge bg-danger float-end"><?php echo $pendingReviews; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="reports.php" class="nav-link">
                        <i class="fas fa-chart-line"></i> Reports
                    </a>
                    <a href="../index.php" class="nav-link">
                        <i class="fas fa-home"></i> Website Home
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #3498db;">
                            <i class="fas fa-child icon"></i>
                            <h3><?php echo $totalChildren; ?></h3>
                            <p>Total Children</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #2ecc71;">
                            <i class="fas fa-hospital icon"></i>
                            <h3><?php echo $totalHospitals; ?></h3>
                            <p>Hospitals</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #e74c3c;">
                            <i class="fas fa-calendar-check icon"></i>
                            <h3><?php echo $totalAppointments; ?></h3>
                            <p>Total Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card" style="border-left-color: #f39c12;">
                            <i class="fas fa-clock icon"></i>
                            <h3><?php echo $pendingAppointments; ?></h3>
                            <p>Pending Requests</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card" style="border-left-color: #1abc9c;">
                            <i class="fas fa-syringe icon"></i>
                            <h3><?php echo $totalVaccines; ?></h3>
                            <p>Vaccines Available</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card" style="border-left-color: #9b59b6;">
                            <i class="fas fa-check-circle icon"></i>
                            <h3><?php echo $completedVaccinations; ?></h3>
                            <p>Completed Vaccinations</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card" style="border-left-color: #e67e22;">
                            <i class="fas fa-star icon"></i>
                            <h3><?php echo $pendingReviews; ?></h3>
                            <p>Pending Reviews</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Appointments Table -->
                <div class="mt-4">
                    <h5 class="mb-3"><i class="fas fa-history me-2"></i> Recent Appointments</h5>
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr><th>Parent</th><th>Child</th><th>Hospital</th><th>Date</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentAppointments as $app): ?>
                                <tr>
                                    <td><?php echo $app['parent']; ?></td>
                                    <td><?php echo $app['child_name']; ?></td>
                                    <td><?php echo $app['hospital']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></td>
                                    <td>
                                        <?php if($app['status'] == 'pending'): ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php elseif($app['status'] == 'approved'): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php elseif($app['status'] == 'completed'): ?>
                                            <span class="badge bg-info">Completed</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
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