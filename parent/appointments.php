<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotParent();
require_once __DIR__ . '/../config/db.php';

$parent_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT a.*, h.name as hospital_name, v.vaccine_name, c.child_name 
                       FROM appointments a 
                       JOIN hospitals h ON a.hospital_id = h.id 
                       JOIN vaccines v ON a.vaccine_id = v.id
                       JOIN child_details c ON a.child_id = c.id
                       WHERE a.parent_id = ?
                       ORDER BY a.appointment_date DESC");
$stmt->execute([$parent_id]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Parent Dashboard</title>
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
        .table-custom th, .table-custom td { padding: 12px 15px; vertical-align: middle; }
        .status-pending { background: #f39c12; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-approved { background: #2ecc71; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-completed { background: #3498db; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
        .status-rejected { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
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
                    <a href="appointments.php" class="nav-link active"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-calendar-check me-2"></i>My Appointments</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Child</th>
                                <th>Vaccine</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Time Slot</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($appointments as $app): ?>
                            <tr>
                                <td><strong><?php echo $app['child_name']; ?></strong></td>
                                <td><?php echo $app['vaccine_name']; ?></td>
                                <td><?php echo $app['hospital_name']; ?></td>
                                <td><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></td>
                                <td><?php echo $app['time_slot'] ?: 'Not specified'; ?></td>
                                <td>
                                    <?php if($app['status'] == 'pending'): ?>
                                        <span class="status-pending">Pending</span>
                                    <?php elseif($app['status'] == 'approved'): ?>
                                        <span class="status-approved">Approved</span>
                                    <?php elseif($app['status'] == 'completed'): ?>
                                        <span class="status-completed">Completed</span>
                                    <?php else: ?>
                                        <span class="status-rejected">Rejected</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($appointments) == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">No appointments found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>