<?php
require_once __DIR__ . '/../includes/auth.php';
redirectIfNotAdmin();
require_once __DIR__ . '/../config/db.php';

// Handle approve
if(isset($_GET['approve'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET status='approved' WHERE id=?");
    $stmt->execute([$_GET['approve']]);
    header("Location: manage_reviews.php");
    exit();
}

// Handle reject
if(isset($_GET['reject'])) {
    $stmt = $pdo->prepare("UPDATE reviews SET status='rejected' WHERE id=?");
    $stmt->execute([$_GET['reject']]);
    header("Location: manage_reviews.php");
    exit();
}

// Handle delete
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    header("Location: manage_reviews.php");
    exit();
}

// Get all reviews
$reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC")->fetchAll();

$pending_count = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status='pending'")->fetchColumn();
$approved_count = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status='approved'")->fetchColumn();
$total_count = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Admin</title>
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
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
        }
        .stat-card h3 { font-size: 32px; font-weight: 700; }
        .rating-stars { color: #ffc107; font-size: 12px; }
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
                    <a href="manage_reviews.php" class="nav-link active"><i class="fas fa-star"></i> Reviews</a>
                    <a href="reports.php" class="nav-link"><i class="fas fa-chart-line"></i> Reports</a>
                    <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Website Home</a>
                </nav>
            </div>

            <div class="col-md-10 main-content">
                <div class="top-navbar d-flex justify-content-between align-items-center">
                    <h4 class="page-title"><i class="fas fa-star me-2"></i>Manage Reviews</h4>
                    <div>
                        <span class="me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['name']; ?></span>
                        <a href="../logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3><?php echo $total_count; ?></h3>
                            <p>Total Reviews</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3 class="text-warning"><?php echo $pending_count; ?></h3>
                            <p>Pending Approval</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h3 class="text-success"><?php echo $approved_count; ?></h3>
                            <p>Approved Reviews</p>
                        </div>
                    </div>
                </div>

                <!-- Reviews Table -->
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Rating</th>
                                <th>Title</th>
                                <th>Review</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($reviews as $r): ?>
                            <tr>
                                <td><?php echo $r['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($r['user_name']); ?></strong><br>
                                    <small><?php echo htmlspecialchars($r['user_email']); ?></small>
                                </td>
                                <td>
                                    <div class="rating-stars">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <?php if($i <= $r['rating']): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </div>
                                 </td>
                                <td><?php echo htmlspecialchars($r['title']); ?></td>
                                <td><?php echo substr(htmlspecialchars($r['review']), 0, 80); ?>...</td>
                                <td><?php echo date('d M Y', strtotime($r['created_at'])); ?></td>
                                <td>
                                    <?php if($r['status'] == 'pending'): ?>
                                        <span class="badge bg-warning">Pending</span>
                                    <?php elseif($r['status'] == 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Rejected</span>
                                    <?php endif; ?>
                                 </td>
                                <td>
                                    <?php if($r['status'] == 'pending'): ?>
                                        <a href="?approve=<?php echo $r['id']; ?>" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Approve</a>
                                        <a href="?reject=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Reject</a>
                                    <?php else: ?>
                                        <a href="?delete=<?php echo $r['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i> Delete</a>
                                    <?php endif; ?>
                                 </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($reviews) == 0): ?>
                            <tr>
                                <td colspan="8" class="text-center">No reviews found</td>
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