<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotParent();
require_once __DIR__ . '/../config/db.php';

$parent_id = $_SESSION['user_id'];

// Handle add child
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_child'])) {
    $stmt = $pdo->prepare("INSERT INTO child_details (parent_id, child_name, dob, gender, blood_group) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$parent_id, $_POST['child_name'], $_POST['dob'], $_POST['gender'], $_POST['blood_group']]);
    $success = "Child added successfully!";
    header("Location: child_details.php");
    exit();
}

// Handle edit child
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_child'])) {
    $stmt = $pdo->prepare("UPDATE child_details SET child_name=?, dob=?, gender=?, blood_group=? WHERE id=? AND parent_id=?");
    $stmt->execute([$_POST['child_name'], $_POST['dob'], $_POST['gender'], $_POST['blood_group'], $_POST['child_id'], $parent_id]);
    $success = "Child updated successfully!";
    header("Location: child_details.php");
    exit();
}

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM child_details WHERE id=? AND parent_id=?");
    $stmt->execute([$_GET['delete'], $parent_id]);
    header("Location: child_details.php");
    exit();
}

// Get children
$stmt = $pdo->prepare("SELECT * FROM child_details WHERE parent_id = ? ORDER BY created_at DESC");
$stmt->execute([$parent_id]);
$children = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Children - Parent Dashboard</title>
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
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .btn-add {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
        }
        .child-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .child-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .child-avatar { width: 80px; height: 80px; background: linear-gradient(135deg, #00b4db, #0083b0); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 20px; }
        .child-avatar i { font-size: 40px; color: white; }
        .badge-age { background: #00b4db; color: white; padding: 5px 10px; border-radius: 20px; font-size: 12px; }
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
                    <a href="child_details.php" class="nav-link active"><i class="fas fa-child"></i> Child Details</a>
                    <a href="book_hospital.php" class="nav-link"><i class="fas fa-calendar-plus"></i> Book Hospital</a>
                    <a href="appointments.php" class="nav-link"><i class="fas fa-calendar-check"></i> Appointments</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="profile.php" class="nav-link"><i class="fas fa-user"></i> My Profile</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-child me-2"></i>My Children</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <!-- Add Child Form -->
                <div class="form-card">
                    <h5><i class="fas fa-plus-circle me-2"></i>Add New Child</h5>
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <input type="text" name="child_name" class="form-control" placeholder="Child Name" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                            <div class="col-md-2 mb-2">
                                <select name="gender" class="form-control" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="text" name="blood_group" class="form-control" placeholder="Blood Group">
                            </div>
                            <div class="col-md-2 mb-2">
                                <button type="submit" name="add_child" class="btn-add w-100">Add Child</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Children List -->
                <div class="row">
                    <?php foreach($children as $child): 
                        $age = date_diff(date_create($child['dob']), date_create('today'))->y;
                        $months = date_diff(date_create($child['dob']), date_create('today'))->m;
                    ?>
                    <div class="col-md-6">
                        <div class="child-card">
                            <div class="d-flex align-items-center">
                                <div class="child-avatar">
                                    <i class="fas fa-baby"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h4><?php echo $child['child_name']; ?></h4>
                                    <p class="mb-1"><i class="fas fa-calendar-alt"></i> DOB: <?php echo date('d M Y', strtotime($child['dob'])); ?></p>
                                    <p class="mb-1"><i class="fas fa-clock"></i> Age: <span class="badge-age"><?php echo $age; ?> years <?php echo $months; ?> months</span></p>
                                    <p class="mb-1"><i class="fas fa-venus-mars"></i> Gender: <?php echo $child['gender']; ?></p>
                                    <p class="mb-1"><i class="fas fa-tint"></i> Blood Group: <?php echo $child['blood_group'] ?: 'Not specified'; ?></p>
                                </div>
                                <div>
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $child['id']; ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <a href="?delete=<?php echo $child['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this child?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo $child['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Child: <?php echo $child['child_name']; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="child_id" value="<?php echo $child['id']; ?>">
                                        <div class="mb-3">
                                            <label>Child Name</label>
                                            <input type="text" name="child_name" class="form-control" value="<?php echo $child['child_name']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Date of Birth</label>
                                            <input type="date" name="dob" class="form-control" value="<?php echo $child['dob']; ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Gender</label>
                                            <select name="gender" class="form-control">
                                                <option value="Male" <?php echo $child['gender']=='Male'?'selected':''; ?>>Male</option>
                                                <option value="Female" <?php echo $child['gender']=='Female'?'selected':''; ?>>Female</option>
                                                <option value="Other" <?php echo $child['gender']=='Other'?'selected':''; ?>>Other</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label>Blood Group</label>
                                            <input type="text" name="blood_group" class="form-control" value="<?php echo $child['blood_group']; ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_child" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <?php if(count($children) == 0): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle"></i> No children added yet. Click "Add New Child" to get started.
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>