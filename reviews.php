<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
$user_name = $logged_in ? $_SESSION['name'] : '';
$user_role = $logged_in ? $_SESSION['role'] : '';

// Include database connection
require_once 'config/db.php';

// Get approved reviews from database
$stmt = $pdo->query("SELECT * FROM reviews WHERE status = 'approved' ORDER BY created_at DESC");
$db_reviews = $stmt->fetchAll();

// Get review statistics
$avg_rating = $pdo->query("SELECT AVG(rating) FROM reviews WHERE status='approved'")->fetchColumn();
$total_reviews = $pdo->query("SELECT COUNT(*) FROM reviews WHERE status='approved'")->fetchColumn();

// Calculate percentages for rating bars
$rating_percentages = [];
for($i = 5; $i >= 1; $i--) {
    $count = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE rating = ? AND status='approved'");
    $count->execute([$i]);
    $rating_counts = $count->fetchColumn();
    $rating_percentages[$i] = $total_reviews > 0 ? round(($rating_counts / $total_reviews) * 100) : 0;
}

// Show success/error messages
$success_msg = isset($_SESSION['review_success']) ? $_SESSION['review_success'] : '';
$error_msg = isset($_SESSION['review_error']) ? $_SESSION['review_error'] : '';
unset($_SESSION['review_success']);
unset($_SESSION['review_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews - VaxiCare Vaccination Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .reviews-hero {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            padding: 150px 0 80px;
            color: white;
            text-align: center;
        }
        .reviews-hero h1 { font-size: 48px; font-weight: 800; margin-bottom: 20px; }
        .reviews-hero h1 span { color: #00b4db; }
        .rating-summary {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }
        .overall-rating { text-align: center; border-right: 2px solid #e0e0e0; }
        .overall-rating h2 { font-size: 64px; font-weight: 800; color: #0f3460; }
        .overall-rating .stars { font-size: 24px; color: #ffc107; }
        .rating-bars { padding-left: 30px; }
        .rating-bar-item { margin-bottom: 12px; }
        .rating-bar-item .label { display: inline-block; width: 60px; font-weight: 600; }
        .progress { height: 10px; border-radius: 5px; background: #e0e0e0; width: 60%; display: inline-block; margin-left: 10px; }
        .progress-bar { background: linear-gradient(135deg, #00b4db, #0083b0); }
        .review-filters {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin: 30px 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .filter-btn {
            padding: 8px 20px;
            background: #f0f2f5;
            border: none;
            border-radius: 50px;
            margin: 0 5px;
            transition: all 0.3s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
        }
        .review-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .review-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.1); }
        .review-header { display: flex; align-items: center; margin-bottom: 15px; }
        .reviewer-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #00b4db, #0083b0);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        .reviewer-avatar i { font-size: 30px; color: white; }
        .reviewer-info h4 { font-weight: 700; margin-bottom: 5px; color: #0f3460; }
        .review-date { font-size: 12px; color: #999; }
        .review-rating { color: #ffc107; margin-bottom: 15px; }
        .review-title { font-weight: 700; font-size: 18px; margin-bottom: 10px; color: #333; }
        .review-content { color: #666; line-height: 1.6; margin-bottom: 15px; }
        .review-tags { display: flex; gap: 10px; flex-wrap: wrap; }
        .tag {
            background: #e8f4f8;
            color: #00b4db;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 600;
        }
        .verified-badge { color: #2ecc71; font-size: 12px; margin-left: 10px; }
        .write-review {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 20px;
            padding: 40px;
            margin: 50px 0;
            text-align: center;
        }
        .btn-write-review {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
        }
        .modal-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 10px; }
        .modal-rating input { display: none; }
        .modal-rating label { font-size: 30px; color: #ddd; cursor: pointer; }
        .modal-rating input:checked ~ label,
        .modal-rating label:hover,
        .modal-rating label:hover ~ label { color: #ffc107; }
        @media (max-width: 768px) {
            .overall-rating { border-right: none; border-bottom: 2px solid #e0e0e0; padding-bottom: 20px; margin-bottom: 20px; }
            .rating-bars { padding-left: 0; }
            .reviews-hero h1 { font-size: 32px; }
        }
        .footer {
        background: linear-gradient(135deg, #0f3460, #16213e);
        color: white;
        padding: 60px 0 20px;
    }
    .footer-brand {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 20px;
    }
    .footer-brand span {
        color: #00b4db;
    }
    .footer h5 {
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        display: inline-block;
    }
    .footer h5:after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(135deg, #00b4db, #0083b0);
        border-radius: 2px;
    }
    .footer ul {
        list-style: none;
        padding: 0;
    }
    .footer ul li {
        margin-bottom: 10px;
    }
    .footer ul li a {
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s;
    }
    .footer ul li a:hover {
        color: #00b4db;
        padding-left: 5px;
    }
    .hours li {
        display: flex;
        justify-content: space-between;
        color: rgba(255,255,255,0.8);
    }
    .hours li span {
        color: #00b4db;
    }
    .social-links a {
        display: inline-block;
        width: 35px;
        height: 35px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        text-align: center;
        line-height: 35px;
        margin-right: 10px;
        color: white;
        transition: all 0.3s;
    }
    .social-links a:hover {
        background: linear-gradient(135deg, #00b4db, #0083b0);
        transform: translateY(-3px);
    }
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.1);
        padding-top: 20px;
        margin-top: 40px;
    }
    .footer-bottom a {
        color: rgba(255,255,255,0.7);
        text-decoration: none;
        margin-left: 20px;
        transition: all 0.3s;
    }
    .footer-bottom a:hover {
        color: #00b4db;
    }
    @media (max-width: 768px) {
        .footer-bottom .text-md-end {
            text-align: left !important;
            margin-top: 10px;
        }
        .footer-bottom a {
            margin-left: 0;
            margin-right: 15px;
        }
    }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-syringe"></i> Vaxi<span style="color: #00b4db;">Care</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#vaccination-options">Vaccines</a></li>
                <li class="nav-item"><a class="nav-link" href="doctors.php">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="reviews.php">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#services">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#contact">Contact</a></li>
                <?php if($logged_in): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo $user_name; ?>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if($user_role == 'admin'): ?>
                                <li><a class="dropdown-item" href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a></li>
                            <?php elseif($user_role == 'parent'): ?>
                                <li><a class="dropdown-item" href="parent/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <?php elseif($user_role == 'hospital'): ?>
                                <li><a class="dropdown-item" href="hospital/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Reviews Hero Section -->
<section class="reviews-hero">
    <div class="container">
        <h1 data-aos="fade-up">What Our <span>Customers Say</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Real stories from happy families who chose VaxiCare for their vaccination needs</p>
    </div>
</section>

<!-- Rating Summary Section -->
<div class="container">
    <div class="rating-summary" data-aos="fade-up">
        <div class="row">
            <div class="col-md-4 overall-rating">
                <h2><?php echo $avg_rating ? number_format($avg_rating, 1) : '4.8'; ?></h2>
                <div class="stars">
                    <?php 
                    $full_stars = floor($avg_rating ?: 4.8);
                    $half_star = ($avg_rating ?: 4.8) - $full_stars >= 0.5;
                    for($i = 1; $i <= 5; $i++):
                        if($i <= $full_stars):
                    ?>
                        <i class="fas fa-star"></i>
                    <?php elseif($i == $full_stars + 1 && $half_star): ?>
                        <i class="fas fa-star-half-alt"></i>
                    <?php else: ?>
                        <i class="far fa-star"></i>
                    <?php endif; endfor; ?>
                </div>
                <p>Based on <?php echo $total_reviews; ?> reviews</p>
            </div>
            <div class="col-md-8 rating-bars">
                <?php for($i = 5; $i >= 1; $i--): ?>
                <div class="rating-bar-item">
                    <span class="label"><?php echo $i; ?> Star</span>
                    <div class="progress">
                        <div class="progress-bar" style="width: <?php echo $rating_percentages[$i]; ?>%"></div>
                    </div>
                    <span class="ms-2"><?php echo $rating_percentages[$i]; ?>%</span>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if($success_msg): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo $success_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<?php if($error_msg): ?>
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo $error_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<!-- Review Filters -->
<div class="container">
    <div class="review-filters" data-aos="fade-up">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div class="filter-group">
                <button class="filter-btn active" data-filter="all">All Reviews</button>
                <button class="filter-btn" data-filter="5">5 Star</button>
                <button class="filter-btn" data-filter="4">4 Star</button>
                <button class="filter-btn" data-filter="3">3 Star</button>
                <button class="filter-btn" data-filter="2">2 Star</button>
                <button class="filter-btn" data-filter="1">1 Star</button>
            </div>
        </div>
    </div>
</div>

<!-- Reviews Grid -->
<div class="container py-4">
    <div class="row" id="reviewsContainer">
        
        <!-- Static Reviews (Sample Data) -->
        <div class="col-lg-6" data-rating="5" data-aos="fade-up" data-aos-delay="100">
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                    <div class="reviewer-info">
                        <h4>Sarah Johnson <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Parent</span></h4>
                        <div class="review-date"><i class="fas fa-calendar-alt"></i> March 15, 2024</div>
                    </div>
                </div>
                <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-title">Excellent service for my baby's first vaccination!</div>
                <div class="review-content">"I was really nervous about my 2-month-old baby's first vaccines, but the staff at VaxiCare made it so comfortable. Dr. Sarah Chen was amazing - she explained everything and my baby barely cried!"</div>
                <div class="review-tags"><span class="tag"><i class="fas fa-baby"></i> Infant Vaccination</span><span class="tag"><i class="fas fa-smile"></i> Friendly Staff</span></div>
            </div>
        </div>

        <div class="col-lg-6" data-rating="5" data-aos="fade-up" data-aos-delay="150">
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                    <div class="reviewer-info">
                        <h4>Michael Chen <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Parent</span></h4>
                        <div class="review-date"><i class="fas fa-calendar-alt"></i> March 10, 2024</div>
                    </div>
                </div>
                <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-title">COVID-19 booster was quick and painless!</div>
                <div class="review-content">"Got my COVID-19 booster shot here. Online booking was easy, no long queues, and the staff was very professional. Will definitely come back for flu shot."</div>
                <div class="review-tags"><span class="tag"><i class="fas fa-virus"></i> COVID-19</span><span class="tag"><i class="fas fa-bolt"></i> Quick Service</span></div>
            </div>
        </div>

        <div class="col-lg-6" data-rating="5" data-aos="fade-up" data-aos-delay="200">
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                    <div class="reviewer-info">
                        <h4>Priya Sharma <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Parent</span></h4>
                        <div class="review-date"><i class="fas fa-calendar-alt"></i> March 5, 2024</div>
                    </div>
                </div>
                <div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                <div class="review-title">Best pediatric vaccination center in the city!</div>
                <div class="review-content">"I've taken both my children here for all their vaccinations. Dr. James Wilson is wonderful with kids - very patient and explains everything. They also send reminder messages!"</div>
                <div class="review-tags"><span class="tag"><i class="fas fa-child"></i> Pediatric Care</span><span class="tag"><i class="fas fa-bell"></i> Reminder Service</span></div>
            </div>
        </div>

        <!-- Database Reviews (Dynamic) -->
        <?php foreach($db_reviews as $review): ?>
        <div class="col-lg-6" data-rating="<?php echo $review['rating']; ?>" data-aos="fade-up">
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-avatar"><i class="fas fa-user-circle"></i></div>
                    <div class="reviewer-info">
                        <h4><?php echo htmlspecialchars($review['user_name']); ?> <span class="verified-badge"><i class="fas fa-check-circle"></i> Verified Parent</span></h4>
                        <div class="review-date"><i class="fas fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($review['created_at'])); ?></div>
                    </div>
                </div>
                <div class="review-rating">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <?php if($i <= $review['rating']): ?>
                            <i class="fas fa-star"></i>
                        <?php else: ?>
                            <i class="far fa-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <div class="review-title"><?php echo htmlspecialchars($review['title']); ?></div>
                <div class="review-content">"<?php echo htmlspecialchars($review['review']); ?>"</div>
                <?php if($review['tags']): ?>
                <div class="review-tags">
                    <?php 
                    $tags = explode(',', $review['tags']);
                    foreach($tags as $tag): 
                    ?>
                        <span class="tag"><i class="fas fa-tag"></i> <?php echo trim($tag); ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</div>

<!-- Write Review Section -->
<section class="write-review">
    <div class="container">
        <h3 data-aos="fade-up">Share Your Experience</h3>
        <p data-aos="fade-up" data-aos-delay="100">Help other families make informed decisions about their vaccination needs</p>
        <?php if($logged_in): ?>
            <button class="btn-write-review" data-bs-toggle="modal" data-bs-target="#writeReviewModal" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-pen-alt"></i> Write a Review
            </button>
        <?php else: ?>
            <a href="login.php" class="btn-write-review" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-sign-in-alt"></i> Login to Write a Review
            </a>
        <?php endif; ?>
    </div>
</section>

<!-- Write Review Modal -->
<div class="modal fade" id="writeReviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-star"></i> Write Your Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="submit_review.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Your Rating</label>
                        <div class="modal-rating">
                            <input type="radio" name="rating" id="star5" value="5" required><label for="star5">★</label>
                            <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                            <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                            <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                            <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Review Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Summarize your experience" required>
                    </div>
                    <div class="mb-3">
                        <label>Your Review</label>
                        <textarea name="review" class="form-control" rows="4" placeholder="Share details about your experience..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Tags (select all that apply)</label>
                        <div class="row">
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Friendly Staff" id="tag1"><label class="form-check-label" for="tag1">Friendly Staff</label></div></div>
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Quick Service" id="tag2"><label class="form-check-label" for="tag2">Quick Service</label></div></div>
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Clean Facility" id="tag3"><label class="form-check-label" for="tag3">Clean Facility</label></div></div>
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Easy Booking" id="tag4"><label class="form-check-label" for="tag4">Easy Booking</label></div></div>
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Good Doctors" id="tag5"><label class="form-check-label" for="tag5">Good Doctors</label></div></div>
                            <div class="col-md-4"><div class="form-check"><input class="form-check-input" type="checkbox" name="tags[]" value="Affordable" id="tag6"><label class="form-check-label" for="tag6">Affordable</label></div></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand"><i class="fas fa-syringe"></i> Vaxi<span>Care</span></div>
                <p>Committed to providing safe and accessible vaccination services for everyone. Your health is our priority.</p>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul><li><a href="index.php">Home</a></li><li><a href="doctors.php">Doctors</a></li><li><a href="gallery.php">Gallery</a></li><li><a href="reviews.php">Reviews</a></li></ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Resources</h5>
                <ul><li><a href="#">Vaccination Schedule</a></li><li><a href="#">FAQs</a></li><li><a href="#">Privacy Policy</a></li></ul>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Contact Info</h5>
                <ul class="hours"><li><i class="fas fa-phone"></i> +1 (555) 123-4567</li><li><i class="fas fa-envelope"></i> info@vaxicare.com</li></ul>
            </div>
        </div>
        <div class="footer-bottom"><div class="row"><div class="col-md-6"><p>&copy; 2024 VaxiCare. All rights reserved.</p></div></div></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });
    // Filter reviews by rating
    const filterBtns = document.querySelectorAll('.filter-btn');
    const reviewColumns = document.querySelectorAll('[data-rating]');
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filterValue = btn.getAttribute('data-filter');
            reviewColumns.forEach(column => {
                const rating = column.getAttribute('data-rating');
                if (filterValue === 'all' || rating === filterValue) column.style.display = 'block';
                else column.style.display = 'none';
            });
        });
    });
</script>
</body>
</html>