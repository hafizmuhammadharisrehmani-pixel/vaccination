<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotParent();
require_once __DIR__ . '/../config/db.php';

$parent_id = $_SESSION['user_id'];

// Get vaccination records
$stmt = $pdo->prepare("SELECT vr.*, a.appointment_date, v.vaccine_name, c.child_name, h.name as hospital_name
                       FROM vaccination_records vr
                       JOIN appointments a ON vr.appointment_id = a.id
                       JOIN vaccines v ON a.vaccine_id = v.id
                       JOIN child_details c ON a.child_id = c.id
                       JOIN hospitals h ON a.hospital_id = h.id
                       WHERE a.parent_id = ?
                       ORDER BY vr.vaccination_date DESC");
$stmt->execute([$parent_id]);
$vaccinations = $stmt->fetchAll();

// Get upcoming appointments
$stmt = $pdo->prepare("SELECT a.*, v.vaccine_name, c.child_name, h.name as hospital_name
                       FROM appointments a
                       JOIN vaccines v ON a.vaccine_id = v.id
                       JOIN child_details c ON a.child_id = c.id
                       JOIN hospitals h ON a.hospital_id = h.id
                       WHERE a.parent_id = ? AND a.status = 'approved' AND a.appointment_date >= CURDATE()
                       ORDER BY a.appointment_date");
$stmt->execute([$parent_id]);
$upcoming = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vaccination Reports - Parent Dashboard</title>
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
        .report-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .certificate-btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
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
                    <a href="reports.php" class="nav-link active"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-chart-line me-2"></i>Vaccination Reports</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <!-- Completed Vaccinations -->
                <div class="report-card">
                    <h5><i class="fas fa-check-circle text-success me-2"></i>Completed Vaccinations</h5>
                    <div class="table-responsive mt-3">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Child</th>
                                    <th>Vaccine</th>
                                    <th>Hospital</th>
                                    <th>Vaccination Date</th>
                                    <th>Status</th>
                                    <th>Certificate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($vaccinations as $vac): ?>
                                <tr>
                                    <td><strong><?php echo $vac['child_name']; ?></strong></td>
                                    <td><?php echo $vac['vaccine_name']; ?></td>
                                    <td><?php echo $vac['hospital_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($vac['vaccination_date'])); ?></td>
                                    <td><span class="badge bg-success">Vaccinated</span></td>
                                    <td>
                                        <button class="certificate-btn" onclick="alert('Certificate for <?php echo $vac['child_name']; ?> - <?php echo $vac['vaccine_name']; ?>')">
                                            <i class="fas fa-download"></i> Download
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($vaccinations) == 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No completed vaccinations yet</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Upcoming Scheduled Vaccinations -->
                <div class="report-card">
                    <h5><i class="fas fa-calendar-alt text-warning me-2"></i>Upcoming Scheduled Vaccinations</h5>
                    <div class="table-responsive mt-3">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>Child</th>
                                    <th>Vaccine</th>
                                    <th>Hospital</th>
                                    <th>Appointment Date</th>
                                    <th>Time Slot</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($upcoming as $app): ?>
                                <tr>
                                    <td><strong><?php echo $app['child_name']; ?></strong></td>
                                    <td><?php echo $app['vaccine_name']; ?></td>
                                    <td><?php echo $app['hospital_name']; ?></td>
                                    <td><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></td>
                                    <td><?php echo $app['time_slot']; ?></td>
                                    <td><span class="badge bg-warning">Scheduled</span></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(count($upcoming) == 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No upcoming scheduled vaccinations</td>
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