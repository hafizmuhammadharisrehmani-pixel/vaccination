<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotParent();
require_once __DIR__ . '/../config/db.php';

$parent_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle booking - AUTO APPROVE (no admin needed)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $appointment_date = $_POST['appointment_date'];
    $hospital_id = $_POST['hospital_id'];
    $child_id = $_POST['child_id'];
    $vaccine_id = $_POST['vaccine_id'];
    $time_slot = $_POST['time_slot'];
    
    // Check if date is available and has slots
    $stmt = $pdo->prepare("SELECT id, max_slots, booked_slots, (max_slots - booked_slots) as available_slots 
                           FROM available_dates 
                           WHERE hospital_id = ? AND available_date = ? AND status = 'active'");
    $stmt->execute([$hospital_id, $appointment_date]);
    $available_date = $stmt->fetch();
    
    if(!$available_date) {
        $error = "❌ Selected date is not available for booking!";
    } elseif($available_date['available_slots'] <= 0) {
        $error = "❌ No slots available on selected date! All slots are booked.";
    } else {
        // Insert appointment with AUTO-APPROVED status
        $stmt = $pdo->prepare("INSERT INTO appointments (parent_id, child_id, hospital_id, vaccine_id, appointment_date, time_slot, status) VALUES (?, ?, ?, ?, ?, ?, 'approved')");
        if($stmt->execute([$parent_id, $child_id, $hospital_id, $vaccine_id, $appointment_date, $time_slot])) {
            // Update booked slots
            $stmt = $pdo->prepare("UPDATE available_dates SET booked_slots = booked_slots + 1 WHERE id = ?");
            $stmt->execute([$available_date['id']]);
            $success = "✅ Appointment booked successfully! Your appointment has been confirmed.";
        } else {
            $error = "❌ Something went wrong. Please try again.";
        }
    }
}

// Get data for forms
$children = $pdo->prepare("SELECT * FROM child_details WHERE parent_id = ?");
$children->execute([$parent_id]);
$children = $children->fetchAll();

$hospitals = $pdo->query("SELECT * FROM hospitals ORDER BY name")->fetchAll();
$vaccines = $pdo->query("SELECT * FROM vaccines ORDER BY vaccine_name")->fetchAll();

// Get available slots count for display
$available_slots = [];
if(isset($_POST['hospital_id']) && !empty($_POST['hospital_id'])) {
    $stmt = $pdo->prepare("SELECT available_date, (max_slots - booked_slots) as available_slots 
                           FROM available_dates 
                           WHERE hospital_id = ? AND available_date >= CURDATE() AND status = 'active'");
    $stmt->execute([$_POST['hospital_id']]);
    $available_slots = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Parent Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; }
        .sidebar {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            width: 260px;
        }
        .sidebar .brand { padding: 25px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .brand i { font-size: 40px; }
        .sidebar .brand h4 { font-weight: 700; margin-top: 10px; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s;
            display: block;
            text-decoration: none;
        }
        .sidebar .nav-link:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar .nav-link.active { background: linear-gradient(135deg, #00b4db, #0083b0); }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: 260px; padding: 20px; }
        .top-navbar {
            background: white;
            border-radius: 15px;
            padding: 15px 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .booking-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { font-weight: 600; margin-bottom: 8px; color: #333; }
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #e0e0e0; 
            border-radius: 10px;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group select:focus { 
            outline: none; 
            border-color: #00b4db;
        }
        .btn-book {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-book:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,180,219,0.3); }
        .alert-error { background: #fee2e2; color: #e74c3c; border: 1px solid #fcc5c5; border-radius: 10px; padding: 12px 15px; margin-bottom: 20px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 10px; padding: 12px 15px; margin-bottom: 20px; }
        .info-text { font-size: 12px; color: #666; margin-top: 5px; }
        .date-warning { background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 10px; padding: 10px 15px; margin-bottom: 20px; font-size: 14px; }
        .loading { display: none; text-align: center; padding: 10px; color: #00b4db; }
        .slot-info { font-size: 11px; color: #2ecc71; margin-top: 3px; }
        .slot-full { color: #e74c3c; }
        @media (max-width: 768px) {
            .sidebar { position: relative; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-syringe"></i>
            <h4>VaxiCare</h4>
            <small>Parent Portal</small>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="child_details.php" class="nav-link"><i class="fas fa-child"></i> Child Details</a>
            <a href="book_hospital.php" class="nav-link active"><i class="fas fa-calendar-plus"></i> Book Hospital</a>
            <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
            <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
            <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-calendar-plus"></i> Book Appointment</h4>
            <div>
                <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>

        <?php if($success): ?>
            <div class="alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(count($children) == 0): ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> You don't have any children registered. 
                <a href="child_details.php">Click here to add a child first</a>
            </div>
        <?php else: ?>
            <div class="booking-card">
                <div class="date-warning">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Note:</strong> Select a hospital first to see available dates. 
                    Appointments are <strong>automatically confirmed</strong> if slots are available.
                </div>
                
                <form method="POST" id="bookingForm">
                    <div class="form-group">
                        <label><i class="fas fa-child"></i> Select Child <span class="text-danger">*</span></label>
                        <select name="child_id" class="form-control" required>
                            <option value="">-- Select Child --</option>
                            <?php foreach($children as $child): ?>
                                <option value="<?php echo $child['id']; ?>">
                                    <?php echo $child['child_name']; ?> (DOB: <?php echo date('d M Y', strtotime($child['dob'])); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-syringe"></i> Select Vaccine <span class="text-danger">*</span></label>
                        <select name="vaccine_id" class="form-control" required>
                            <option value="">-- Select Vaccine --</option>
                            <?php foreach($vaccines as $vaccine): ?>
                                <option value="<?php echo $vaccine['id']; ?>">
                                    <?php echo $vaccine['vaccine_name']; ?> (Dose <?php echo $vaccine['dose_number']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-hospital"></i> Select Hospital <span class="text-danger">*</span></label>
                        <select name="hospital_id" id="hospital_id" class="form-control" required>
                            <option value="">-- Select Hospital --</option>
                            <?php foreach($hospitals as $hospital): ?>
                                <option value="<?php echo $hospital['id']; ?>">
                                    <?php echo $hospital['name']; ?> - <?php echo $hospital['city']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-alt"></i> Appointment Date <span class="text-danger">*</span></label>
                        <select name="appointment_date" id="appointment_date" class="form-control" required disabled>
                            <option value="">-- Select Hospital First --</option>
                        </select>
                        <div id="dateInfo" class="info-text"></div>
                        <div id="loadingSpinner" class="loading"><i class="fas fa-spinner fa-spin"></i> Loading available dates...</div>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Time Slot <span class="text-danger">*</span></label>
                        <select name="time_slot" class="form-control" required>
                            <option value="">-- Select Time Slot --</option>
                            <option value="09:00-10:00">09:00 AM - 10:00 AM</option>
                            <option value="10:00-11:00">10:00 AM - 11:00 AM</option>
                            <option value="11:00-12:00">11:00 AM - 12:00 PM</option>
                            <option value="14:00-15:00">02:00 PM - 03:00 PM</option>
                            <option value="15:00-16:00">03:00 PM - 04:00 PM</option>
                        </select>
                    </div>

                    <button type="submit" name="book_appointment" class="btn-book">
                        <i class="fas fa-check-circle"></i> Confirm & Book Appointment
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
    document.getElementById('hospital_id').addEventListener('change', function() {
        const hospitalId = this.value;
        const dateSelect = document.getElementById('appointment_date');
        const dateInfo = document.getElementById('dateInfo');
        const loadingSpinner = document.getElementById('loadingSpinner');
        
        if(hospitalId) {
            dateSelect.disabled = true;
            dateSelect.innerHTML = '<option value="">Loading...</option>';
            loadingSpinner.style.display = 'block';
            dateInfo.innerHTML = '';
            
            fetch(`../api/get_available_dates.php?hospital_id=${hospitalId}`)
                .then(response => response.json())
                .then(result => {
                    loadingSpinner.style.display = 'none';
                    dateSelect.innerHTML = '<option value="">-- Select Available Date --</option>';
                    
                    if(result.success && result.data && result.data.length > 0) {
                        let hasAvailable = false;
                        result.data.forEach(date => {
                            const option = document.createElement('option');
                            option.value = date.available_date;
                            let slotText = `${date.available_date} - ${date.available_slots} slots available`;
                            if(date.available_slots <= 0) {
                                option.disabled = true;
                                slotText = `${date.available_date} - FULL (No slots left)`;
                                option.style.color = '#e74c3c';
                            } else {
                                hasAvailable = true;
                                if(date.available_slots <= 5) {
                                    slotText += ' ⚠️ Only few slots left!';
                                }
                            }
                            option.textContent = slotText;
                            dateSelect.appendChild(option);
                        });
                        
                        if(hasAvailable) {
                            dateSelect.disabled = false;
                            dateInfo.innerHTML = '<i class="fas fa-check-circle"></i> ' + result.data.length + ' dates available. Select a date to book.';
                            dateInfo.style.color = '#2ecc71';
                        } else {
                            dateSelect.disabled = true;
                            dateInfo.innerHTML = '<i class="fas fa-times-circle"></i> All dates are fully booked! No slots available.';
                            dateInfo.style.color = '#e74c3c';
                        }
                    } else {
                        dateSelect.innerHTML = '<option value="">-- No available dates --</option>';
                        dateSelect.disabled = true;
                        dateInfo.innerHTML = '<i class="fas fa-info-circle"></i> No available dates for this hospital. Please contact admin.';
                        dateInfo.style.color = '#e74c3c';
                    }
                })
                .catch(error => {
                    loadingSpinner.style.display = 'none';
                    dateSelect.innerHTML = '<option value="">-- Error --</option>';
                    dateSelect.disabled = true;
                    dateInfo.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Error loading dates. Please try again.';
                    dateInfo.style.color = '#e74c3c';
                    console.error('Error:', error);
                });
        } else {
            dateSelect.innerHTML = '<option value="">-- Select Hospital First --</option>';
            dateSelect.disabled = true;
            dateInfo.innerHTML = '';
            loadingSpinner.style.display = 'none';
        }
    });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>