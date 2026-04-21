<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hospital_id = $_POST['hospital_id'];
    $available_date = $_POST['available_date'];
    $max_slots = $_POST['max_slots'];
    
    $stmt = $pdo->prepare("INSERT INTO available_dates (hospital_id, available_date, max_slots) VALUES (?, ?, ?)");
    if($stmt->execute([$hospital_id, $available_date, $max_slots])) {
        $success = "Date added successfully!";
    } else {
        $error = "Failed to add date. It might already exist.";
    }
}

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM available_dates WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: add_dates_simple.php");
    exit();
}

$hospitals = $pdo->query("SELECT * FROM hospitals ORDER BY name")->fetchAll();
$available_dates = $pdo->query("SELECT ad.*, h.name as hospital_name 
                                FROM available_dates ad 
                                JOIN hospitals h ON ad.hospital_id = h.id 
                                ORDER BY ad.available_date")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Available Dates - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2><i class="fas fa-calendar-alt"></i> Manage Available Dates</h2>
        
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Add Date Form -->
        <div class="card mt-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Add New Available Date</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4">
                            <select name="hospital_id" class="form-control" required>
                                <option value="">Select Hospital</option>
                                <?php foreach($hospitals as $h): ?>
                                    <option value="<?php echo $h['id']; ?>"><?php echo $h['name']; ?> (<?php echo $h['city']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" name="available_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="max_slots" class="form-control" placeholder="Max Slots" value="20" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">Add Available Date</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Available Dates List -->
        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Available Dates List</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Hospital</th>
                            <th>Date</th>
                            <th>Max Slots</th>
                            <th>Booked</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($available_dates as $date): 
                            $available = $date['max_slots'] - $date['booked_slots'];
                        ?>
                        <tr>
                            <td><?php echo $date['id']; ?></td>
                            <td><?php echo $date['hospital_name']; ?></td>
                            <td><?php echo date('d M Y', strtotime($date['available_date'])); ?></td>
                            <td><?php echo $date['max_slots']; ?></td>
                            <td><?php echo $date['booked_slots']; ?></td>
                            <td><?php echo $available; ?></td>
                            <td>
                                <a href="?delete=<?php echo $date['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(count($available_dates) == 0): ?>
                            <tr>
                                <td colspan="7" class="text-center">No available dates added yet. Add one above!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>