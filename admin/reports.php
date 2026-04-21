<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

$from_date = $_GET['from_date'] ?? date('Y-m-01');
$to_date = $_GET['to_date'] ?? date('Y-m-t');

$stmt = $pdo->prepare("SELECT a.*, u.name as parent, c.child_name, h.name as hospital, v.vaccine_name, vr.status as vaccination_status, vr.vaccination_date
                       FROM appointments a 
                       JOIN users u ON a.parent_id = u.id 
                       JOIN child_details c ON a.child_id = c.id 
                       JOIN hospitals h ON a.hospital_id = h.id
                       JOIN vaccines v ON a.vaccine_id = v.id
                       LEFT JOIN vaccination_records vr ON a.id = vr.appointment_id
                       WHERE a.appointment_date BETWEEN ? AND ?
                       ORDER BY a.appointment_date");
$stmt->execute([$from_date, $to_date]);
$reports = $stmt->fetchAll();

// Get summary statistics
$total_appointments = count($reports);
$completed = count(array_filter($reports, function($r) { return $r['status'] == 'completed'; }));
$pending = count(array_filter($reports, function($r) { return $r['status'] == 'pending'; }));
$approved = count(array_filter($reports, function($r) { return $r['status'] == 'approved'; }));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin</title>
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
        .summary-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .summary-card h3 { font-size: 28px; font-weight: 700; margin-bottom: 5px; }
        .filter-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .btn-print {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 10px 20px;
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
                    <a href="hospitals.php" class="nav-link"><i class="fas fa-hospital"></i> Hospitals</a>
                    <a href="vaccines.php" class="nav-link"><i class="fas fa-syringe"></i> Vaccines</a>
                    <a href="manage_dates.php" class="nav-link"><i class="fas fa-calendar-alt"></i> Available Dates</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link active"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="manage_reviews.php" class="nav-link"><i class="fas fa-star"></i> Manage Reviews</a>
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

                <!-- Filter Form -->
                <div class="filter-card">
                    <form method="GET" class="row align-items-end">
                        <div class="col-md-4">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="<?php echo $from_date; ?>">
                        </div>
                        <div class="col-md-4">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="<?php echo $to_date; ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Generate Report</button>
                        </div>
                    </form>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="summary-card">
                            <h3><?php echo $total_appointments; ?></h3>
                            <p>Total Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card">
                            <h3><?php echo $completed; ?></h3>
                            <p>Completed</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card">
                            <h3><?php echo $pending; ?></h3>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-card">
                            <h3><?php echo $approved; ?></h3>
                            <p>Approved</p>
                        </div>
                    </div>
                </div>

                <!-- Report Table -->
                <div class="table-responsive">
                    <table class="table table-custom" id="reportTable">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Parent</th>
                                <th>Child</th>
                                <th>Hospital</th>
                                <th>Vaccine</th>
                                <th>Status</th>
                                <th>Vaccination Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reports as $r): ?>
                            <tr>
                                <td><?php echo date('d M Y', strtotime($r['appointment_date'])); ?></td>
                                <td><?php echo $r['parent']; ?></td>
                                <td><?php echo $r['child_name']; ?></td>
                                <td><?php echo $r['hospital']; ?></td>
                                <td><?php echo $r['vaccine_name']; ?></td>
                                <td>
                                    <?php if($r['status'] == 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php elseif($r['status'] == 'approved'): ?>
                                        <span class="badge bg-info">Approved</span>
                                    <?php elseif($r['status'] == 'pending'): ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $r['vaccination_date'] ? date('d M Y', strtotime($r['vaccination_date'])) : '-'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($reports) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center">No records found for selected date range</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Print Button -->
                <div class="mt-3 text-end">
                    <button onclick="window.print()" class="btn-print"><i class="fas fa-print"></i> Print Report</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>