<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

$error = '';
$success = '';

// Define working hours and holidays
$working_hours = [
    'Monday' => ['09:00', '20:00'],
    'Tuesday' => ['09:00', '20:00'],
    'Wednesday' => ['09:00', '20:00'],
    'Thursday' => ['09:00', '20:00'],
    'Friday' => ['09:00', '20:00'],
    'Saturday' => ['10:00', '18:00'],
    'Sunday' => ['10:00', '14:00']  // Sunday limited hours
];

$holidays = [
    '2024-01-01', // New Year
    '2024-01-26', // Republic Day
    '2024-08-15', // Independence Day
    '2024-10-02', // Gandhi Jayanti
    '2024-12-25', // Christmas
];

// Function to check if a date is a holiday
function isHoliday($date, $holidays) {
    return in_array($date, $holidays);
}

// Function to check if time slot is within working hours
function isValidTimeSlot($date, $time_slot, $working_hours) {
    $dayOfWeek = date('l', strtotime($date));
    $hours = $working_hours[$dayOfWeek];
    
    $slot_start = explode('-', $time_slot)[0];
    $slot_end = explode('-', $time_slot)[1];
    
    return ($slot_start >= $hours[0] && $slot_end <= $hours[1]);
}

// Function to check for duplicate booking
function isDuplicateBooking($pdo, $hospital_id, $appointment_date, $time_slot, $exclude_id = null) {
    $sql = "SELECT COUNT(*) FROM appointments WHERE hospital_id = ? AND appointment_date = ? AND time_slot = ? AND status != 'rejected'";
    $params = [$hospital_id, $appointment_date, $time_slot];
    
    if($exclude_id) {
        $sql .= " AND id != ?";
        $params[] = $exclude_id;
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn() > 0;
}

// Handle approve with validations
if(isset($_GET['approve'])) {
    $appointment_id = $_GET['approve'];
    
    // Get appointment details
    $stmt = $pdo->prepare("SELECT a.*, h.name as hospital_name FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.id = ?");
    $stmt->execute([$appointment_id]);
    $appointment = $stmt->fetch();
    
    if($appointment) {
        $appointment_date = $appointment['appointment_date'];
        $time_slot = $appointment['time_slot'];
        $hospital_id = $appointment['hospital_id'];
        $today = date('Y-m-d');
        
        // Validation 1: Check if date is in the past
        if($appointment_date < $today) {
            $error = "❌ Cannot approve appointment for past date (" . date('d M Y', strtotime($appointment_date)) . ")!";
        }
        // Validation 2: Check if date is a holiday
        elseif(isHoliday($appointment_date, $holidays)) {
            $error = "❌ Cannot approve appointment on a holiday (" . date('d M Y', strtotime($appointment_date)) . " is a holiday)!";
        }
        // Validation 3: Check if time slot is within working hours
        elseif(!isValidTimeSlot($appointment_date, $time_slot, $working_hours)) {
            $dayOfWeek = date('l', strtotime($appointment_date));
            $hours = $working_hours[$dayOfWeek];
            $error = "❌ Cannot approve appointment! Selected time slot ($time_slot) is outside working hours for $dayOfWeek (" . $hours[0] . " - " . $hours[1] . ").";
        }
        // Validation 4: Check for duplicate booking
        elseif(isDuplicateBooking($pdo, $hospital_id, $appointment_date, $time_slot, $appointment_id)) {
            $error = "❌ Cannot approve appointment! This time slot is already booked at this hospital.";
        }
        else {
            $stmt = $pdo->prepare("UPDATE appointments SET status='approved' WHERE id=?");
            $stmt->execute([$appointment_id]);
            $success = "✅ Appointment approved successfully!";
        }
    }
}

// Handle reject
if(isset($_GET['reject'])) {
    $stmt = $pdo->prepare("UPDATE appointments SET status='rejected' WHERE id=?");
    $stmt->execute([$_GET['reject']]);
    $success = "Appointment rejected successfully!";
    header("Location: appointments.php");
    exit();
}

// Get all appointments
$stmt = $pdo->query("SELECT a.*, u.name as parent, c.child_name, h.name as hospital, v.vaccine_name 
                     FROM appointments a 
                     JOIN users u ON a.parent_id = u.id 
                     JOIN child_details c ON a.child_id = c.id 
                     JOIN hospitals h ON a.hospital_id = h.id
                     JOIN vaccines v ON a.vaccine_id = v.id
                     ORDER BY a.created_at DESC");
$appointments = $stmt->fetchAll();

// Get statistics
$total_appointments = count($appointments);
$pending_count = count(array_filter($appointments, function($a) { return $a['status'] == 'pending'; }));
$approved_count = count(array_filter($appointments, function($a) { return $a['status'] == 'approved'; }));
$completed_count = count(array_filter($appointments, function($a) { return $a['status'] == 'completed'; }));
$rejected_count = count(array_filter($appointments, function($a) { return $a['status'] == 'rejected'; }));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Appointments - Admin</title>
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
        
        .status-pending { background: #f39c12; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-approved { background: #2ecc71; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-completed { background: #3498db; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        .status-rejected { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; display: inline-block; }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .stat-card h3 { font-size: 28px; font-weight: 700; margin-bottom: 5px; }
        .stat-card p { color: #666; margin: 0; }
        
        .alert-error {
            background: #fee2e2;
            color: #e74c3c;
            border: 1px solid #fcc5c5;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
        }
        .info-badge {
            background: #e8f4f8;
            color: #0f3460;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 12px;
            margin-right: 10px;
            display: inline-block;
        }
        .past-date {
            opacity: 0.6;
            background: #f8f9fa;
        }
        .holiday-badge {
            background: #e74c3c20;
            color: #e74c3c;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 5px;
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
                    <a href="appointments.php" class="nav-link active"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="manage_reviews.php" class="nav-link"><i class="fas fa-star"></i> Manage Reviews</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-calendar-check me-2"></i>Appointment Requests</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <?php if($error): ?>
                    <div class="alert-error">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <?php if($success): ?>
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3><?php echo $total_appointments; ?></h3>
                            <p>Total Appointments</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3 class="text-warning"><?php echo $pending_count; ?></h3>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3 class="text-success"><?php echo $approved_count; ?></h3>
                            <p>Approved</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <h3 class="text-info"><?php echo $completed_count; ?></h3>
                            <p>Completed</p>
                        </div>
                    </div>
                </div>

                <!-- Working Hours Info -->
                <div class="mb-3">
                    <span class="info-badge"><i class="fas fa-clock"></i> Mon-Fri: 9AM - 8PM</span>
                    <span class="info-badge"><i class="fas fa-clock"></i> Saturday: 10AM - 6PM</span>
                    <span class="info-badge"><i class="fas fa-clock"></i> Sunday: 10AM - 2PM</span>
                    <span class="info-badge"><i class="fas fa-calendar-times"></i> Holidays: Jan 1, Jan 26, Aug 15, Oct 2, Dec 25</span>
                </div>

                <!-- Appointments Table -->
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Parent</th>
                                <th>Child</th>
                                <th>Hospital</th>
                                <th>Vaccine</th>
                                <th>Date</th>
                                <th>Time Slot</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($appointments as $a): 
                                $is_past = ($a['appointment_date'] < date('Y-m-d'));
                                $is_holiday = isHoliday($a['appointment_date'], $holidays);
                                $row_class = $is_past ? 'past-date' : '';
                            ?>
                            <tr class="<?php echo $row_class; ?>">
                                <td><strong><?php echo $a['parent']; ?></strong></td>
                                <td><?php echo $a['child_name']; ?></td>
                                <td><?php echo $a['hospital']; ?></td>
                                <td><?php echo $a['vaccine_name']; ?></td>
                                <td>
                                    <?php echo date('d M Y', strtotime($a['appointment_date'])); ?>
                                    <?php if($is_holiday): ?>
                                        <span class="holiday-badge"><i class="fas fa-calendar-times"></i> Holiday</span>
                                    <?php endif; ?>
                                    <?php if($is_past): ?>
                                        <span class="holiday-badge"><i class="fas fa-history"></i> Past</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $a['time_slot'] ?: 'Not specified'; ?></td>
                                <td>
                                    <?php if($a['status'] == 'pending'): ?>
                                        <span class="status-pending">Pending</span>
                                    <?php elseif($a['status'] == 'approved'): ?>
                                        <span class="status-approved">Approved</span>
                                    <?php elseif($a['status'] == 'completed'): ?>
                                        <span class="status-completed">Completed</span>
                                    <?php else: ?>
                                        <span class="status-rejected">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($a['status'] == 'pending'): ?>
                                        <?php if($is_past): ?>
                                            <button class="btn btn-secondary btn-sm" disabled title="Cannot approve past date">
                                                <i class="fas fa-ban"></i> Past Date
                                            </button>
                                        <?php elseif($is_holiday): ?>
                                            <button class="btn btn-secondary btn-sm" disabled title="Cannot approve on holiday">
                                                <i class="fas fa-ban"></i> Holiday
                                            </button>
                                        <?php else: ?>
                                            <a href="?approve=<?php echo $a['id']; ?>" class="btn btn-success btn-sm" onclick="return confirmApprove('<?php echo $a['appointment_date']; ?>', '<?php echo $a['time_slot']; ?>')">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                            <a href="?reject=<?php echo $a['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this appointment?')">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($appointments) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center">No appointments found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function confirmApprove(date, timeSlot) {
            return confirm(`Are you sure you want to approve this appointment?\n\n📅 Date: ${date}\n⏰ Time: ${timeSlot}\n\nNote: This will notify the parent and hospital.`);
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>