<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Add new date
if(isset($_POST['add_date'])) {
    $hospital_id = $_POST['hospital_id'];
    $available_date = $_POST['available_date'];
    $max_slots = $_POST['max_slots'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO available_dates (hospital_id, available_date, max_slots) VALUES (?, ?, ?)");
        $stmt->execute([$hospital_id, $available_date, $max_slots]);
        $success = "✅ Available date added successfully!";
    } catch(PDOException $e) {
        $error = "❌ Failed to add date. It may already exist.";
    }
}

// Delete date
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM available_dates WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_dates.php");
    exit();
}

// Update slots
if(isset($_POST['update_slots'])) {
    $stmt = $pdo->prepare("UPDATE available_dates SET max_slots = ? WHERE id = ?");
    $stmt->execute([$_POST['max_slots'], $_POST['date_id']]);
    $success = "✅ Slots updated successfully!";
}

// Reset booked slots
if(isset($_GET['reset'])) {
    $stmt = $pdo->prepare("UPDATE available_dates SET booked_slots = 0 WHERE id = ?");
    $stmt->execute([$_GET['reset']]);
    $success = "✅ Booked slots reset successfully!";
}

$hospitals = $pdo->query("SELECT * FROM hospitals ORDER BY name")->fetchAll();
$dates = $pdo->query("SELECT ad.*, h.name as hospital_name FROM available_dates ad JOIN hospitals h ON ad.hospital_id = h.id ORDER BY ad.available_date")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Available Dates - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            background: linear-gradient(135deg, #0f3460, #16213e);
            min-height: 100vh;
            color: white;
            position: fixed;
            width: 250px;
        }
        .sidebar .brand { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; margin: 5px 10px; border-radius: 10px; display: block; text-decoration: none; }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); }
        .sidebar .nav-link i { margin-right: 10px; }
        .main-content { margin-left: 250px; padding: 20px; }
        .card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); margin-bottom: 25px; background: white; }
        .card-header { border-radius: 15px 15px 0 0 !important; }
        .btn-primary { background: linear-gradient(135deg, #00b4db, #0083b0); border: none; }
        .table th { background: #0f3460; color: white; }
        .badge-available { background: #2ecc71; color: white; padding: 5px 10px; border-radius: 20px; }
        .badge-full { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 20px; }
        .badge-low { background: #f39c12; color: white; padding: 5px 10px; border-radius: 20px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-syringe fa-2x"></i>
            <h4 class="mt-2">VaxiCare</h4>
            <small>Admin Panel</small>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="manage_dates.php" class="nav-link" style="background: linear-gradient(135deg, #00b4db, #0083b0);"><i class="fas fa-calendar-alt"></i> Available Dates</a>
            <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
            <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
        </nav>
    </div>
    
    <div class="main-content">
        <h2><i class="fas fa-calendar-alt"></i> Manage Available Dates</h2>
        <p>Set which dates are available for booking and how many slots per date.</p>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Add Date Form -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Available Date</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <select name="hospital_id" class="form-control" required>
                                <option value="">-- Select Hospital --</option>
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
                            <button type="submit" name="add_date" class="btn btn-primary w-100">Add Available Date</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Dates List -->
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-list"></i> Available Dates List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hospital</th>
                                <th>Date</th>
                                <th>Max Slots</th>
                                <th>Booked</th>
                                <th>Available</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($dates as $d): 
                                $available = $d['max_slots'] - $d['booked_slots'];
                                if($available <= 0) {
                                    $status_class = 'badge-full';
                                    $status_text = 'FULL';
                                } elseif($available <= 5) {
                                    $status_class = 'badge-low';
                                    $status_text = 'Low Stock';
                                } else {
                                    $status_class = 'badge-available';
                                    $status_text = 'Available';
                                }
                            ?>
                            <tr>
                                <td><?php echo $d['id']; ?></td>
                                <td><?php echo $d['hospital_name']; ?></td>
                                <td><?php echo date('d M Y', strtotime($d['available_date'])); ?></td>
                                <td>
                                    <form method="POST" style="display:inline">
                                        <input type="hidden" name="date_id" value="<?php echo $d['id']; ?>">
                                        <input type="number" name="max_slots" value="<?php echo $d['max_slots']; ?>" style="width:70px" class="form-control-sm">
                                        <button type="submit" name="update_slots" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                 </td>
                                <td><?php echo $d['booked_slots']; ?></td>
                                <td><strong><?php echo $available; ?></strong> <?php echo $available <= 5 ? '⚠️' : ''; ?></td>
                                <td><span class="<?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                                <td>
                                    <a href="?reset=<?php echo $d['id']; ?>" class="btn btn-sm btn-warning" onclick="return confirm('Reset booked slots for this date?')">Reset</a>
                                    <a href="?delete=<?php echo $d['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this date?')">Delete</a>
                                 </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($dates) == 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center">No available dates added yet. Add one above!</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>