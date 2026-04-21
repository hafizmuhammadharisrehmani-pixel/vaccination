<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotHospital();
require_once __DIR__ . '/../config/db.php';

$hospital_name = $_SESSION['name'];

// Get hospital details
$stmt = $pdo->prepare("SELECT * FROM hospitals WHERE name = ?");
$stmt->execute([$hospital_name]);
$hospital = $stmt->fetch();
$hospital_id = $hospital ? $hospital['id'] : 0;

// Get pending appointments
$stmt = $pdo->prepare("SELECT a.*, u.name as parent_name, c.child_name, v.vaccine_name 
                       FROM appointments a 
                       JOIN users u ON a.parent_id = u.id 
                       JOIN child_details c ON a.child_id = c.id 
                       JOIN vaccines v ON a.vaccine_id = v.id
                       WHERE a.hospital_id = ? AND a.status = 'approved'
                       ORDER BY a.appointment_date ASC");
$stmt->execute([$hospital_id]);
$pending = $stmt->fetchAll();

// Get completed vaccinations
$stmt = $pdo->prepare("SELECT vr.*, a.appointment_date, v.vaccine_name, c.child_name
                       FROM vaccination_records vr
                       JOIN appointments a ON vr.appointment_id = a.id
                       JOIN vaccines v ON a.vaccine_id = v.id
                       JOIN child_details c ON a.child_id = c.id
                       WHERE a.hospital_id = ?
                       ORDER BY vr.created_at DESC LIMIT 10");
$stmt->execute([$hospital_id]);
$completed = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Dashboard - VaxiCare</title>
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
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }
        .stat-card h3 { font-size: 32px; font-weight: 700; }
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
        .table-custom th, .table-custom td { padding: 12px 15px; }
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
                    <a href="dashboard.php" class="nav-link active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="update_vaccine_status.php" class="nav-link"><i class="fas fa-syringe"></i> Update Status</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-hospital"></i> Hospital Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-tachometer-alt me-2"></i>Hospital Dashboard</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="stat-card" style="border-left-color: #f39c12;">
                            <h3><?php echo count($pending); ?></h3>
                            <p>Pending Vaccinations</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="stat-card" style="border-left-color: #2ecc71;">
                            <h3><?php echo count($completed); ?></h3>
                            <p>Completed Vaccinations</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <h5><i class="fas fa-clock me-2"></i>Pending Appointments</h5>
                    <table class="table table-custom mt-2">
                        <thead><tr><th>Parent</th><th>Child</th><th>Vaccine</th><th>Date</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach($pending as $app): ?>
                            <tr>
                                <td><?php echo $app['parent_name']; ?></td>
                                <td><?php echo $app['child_name']; ?></td>
                                <td><?php echo $app['vaccine_name']; ?></td>
                                <td><?php echo date('d M Y', strtotime($app['appointment_date'])); ?></td>
                                <td><a href="update_vaccine_status.php?id=<?php echo $app['id']; ?>" class="btn btn-success btn-sm">Mark Vaccinated</a></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($pending) == 0): ?>
                            <tr><td colspan="5" class="text-center">No pending appointments</td></tr>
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