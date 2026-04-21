<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
$user_name = $logged_in ? $_SESSION['name'] : '';
$user_role = $logged_in ? $_SESSION['role'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - VaxiCare Vaccination Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Gallery Page Specific Styles */
        .gallery-hero {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            padding: 150px 0 80px;
            color: white;
            text-align: center;
        }
        .gallery-hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .gallery-hero p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 40px;
        }
        .filter-btn {
            padding: 10px 25px;
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s;
            cursor: pointer;
        }
        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border-color: transparent;
        }
        
        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            padding: 40px 0;
        }
        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
        }
        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .gallery-item img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: all 0.5s;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: all 0.3s;
        }
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        .gallery-overlay h4 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        .gallery-overlay p {
            font-size: 12px;
            opacity: 0.8;
            margin: 0;
        }
        
        /* Lightbox Modal */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 9999;
            cursor: pointer;
        }
        .lightbox.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .lightbox img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            border-radius: 10px;
        }
        .lightbox .close {
            position: absolute;
            top: 20px;
            right: 40px;
            color: white;
            font-size: 40px;
            cursor: pointer;
        }
        .lightbox .prev, .lightbox .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 40px;
            cursor: pointer;
            padding: 20px;
            background: rgba(0,0,0,0.5);
            border-radius: 50%;
        }
        .lightbox .prev { left: 20px; }
        .lightbox .next { right: 20px; }
        .lightbox .caption {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            font-size: 16px;
        }
        
        /* Video Section */
        .video-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 60px 0;
        }
        .video-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .video-card:hover {
            transform: translateY(-5px);
        }
        .video-card video {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .video-info {
            padding: 20px;
        }
        .video-info h4 {
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        /* Stats Counter */
        .gallery-stats {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            padding: 60px 0;
            color: white;
        }
        .stat-box {
            text-align: center;
        }
        .stat-box h3 {
            font-size: 48px;
            font-weight: 800;
        }
        
        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            .filter-buttons {
                gap: 10px;
            }
            .filter-btn {
                padding: 6px 15px;
                font-size: 12px;
            }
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
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-syringe"></i> Vaxi<span>Care</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#vaccination-options">Vaccines</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="reviews.php" style="font-weight: 500; margin: 0 10px; color: #333;">Reviews</a></li>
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

<!-- Gallery Hero Section -->
<section class="gallery-hero">
    <div class="container">
        <h1 data-aos="fade-up">Our <span style="color: #00b4db;">Gallery</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Moments from our vaccination drives, happy families, and dedicated healthcare workers</p>
    </div>
</section>

<!-- Gallery Stats -->
<section class="gallery-stats">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-4" data-aos="fade-up">
                <div class="stat-box">
                    <h3><span class="counter">50000</span>+</h3>
                    <p>Vaccinated Children</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-box">
                    <h3><span class="counter">1000</span>+</h3>
                    <p>Vaccination Drives</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-box">
                    <h3><span class="counter">500</span>+</h3>
                    <p>Happy Healthcare Workers</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-box">
                    <h3><span class="counter">100</span>+</h3>
                    <p>Cities Covered</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Filter Buttons -->
<div class="container mt-5">
    <div class="filter-buttons" data-aos="fade-up">
        <button class="filter-btn active" data-filter="all">All Photos</button>
        <button class="filter-btn" data-filter="vaccination">Vaccination Drives</button>
        <button class="filter-btn" data-filter="hospital">Hospitals & Centers</button>
        <button class="filter-btn" data-filter="staff">Healthcare Staff</button>
        <button class="filter-btn" data-filter="children">Happy Children</button>
        <button class="filter-btn" data-filter="event">Events & Campaigns</button>
    </div>
</div>

<!-- Gallery Grid -->
<div class="container">
    <div class="gallery-grid" id="galleryGrid">
        <!-- Vaccination Drives Category -->
        <div class="gallery-item" data-category="vaccination" data-aos="fade-up" data-aos-delay="100">
            <img src="img/vaccin2.jpg" alt="Vaccination Drive">
            <div class="gallery-overlay">
                <h4>COVID-19 Vaccination Drive</h4>
                <p>Community Hall, Downtown - March 2024</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="vaccination" data-aos="fade-up" data-aos-delay="150">
            <img src="img/vaccine1.jpg" alt="Child Vaccination">
            <div class="gallery-overlay">
                <h4>Child Immunization Camp</h4>
                <p>City General Hospital - February 2024</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="vaccination" data-aos="fade-up" data-aos-delay="200">
            <img src="img/vaccine3.jpg" alt="Polio Drive">
            <div class="gallery-overlay">
                <h4>Polio Eradication Drive</h4>
                <p>Rural Health Center - January 2024</p>
            </div>
        </div>
        
        <!-- Hospitals Category -->
        <div class="gallery-item" data-category="hospital" data-aos="fade-up" data-aos-delay="250">
            <img src="img/hospital1.jpg" alt="Modern Hospital">
            <div class="gallery-overlay">
                <h4>State-of-the-Art Facility</h4>
                <p>City Medical Center</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="hospital" data-aos="fade-up" data-aos-delay="300">
            <img src="img/hospital2.jpg" alt="Vaccination Center">
            <div class="gallery-overlay">
                <h4>Vaccination Center</h4>
                <p>Community Health Hub</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="hospital" data-aos="fade-up" data-aos-delay="350">
            <img src="img/hospital3.jpg" alt="Mobile Clinic">
            <div class="gallery-overlay">
                <h4>Mobile Vaccination Van</h4>
                <p>Serving Remote Areas</p>
            </div>
        </div>
        
        <!-- Staff Category -->
        <div class="gallery-item" data-category="staff" data-aos="fade-up" data-aos-delay="400">
            <img src="https://images.unsplash.com/photo-1527613426441-4da17471b66d?w=400" alt="Healthcare Worker">
            <div class="gallery-overlay">
                <h4>Dedicated Healthcare Team</h4>
                <p>Nurses & Doctors at Work</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="staff" data-aos="fade-up" data-aos-delay="450">
            <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?w=400" alt="Doctor">
            <div class="gallery-overlay">
                <h4>Expert Pediatricians</h4>
                <p>Specialized Child Care</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="staff" data-aos="fade-up" data-aos-delay="500">
            <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?w=400" alt="Staff Training">
            <div class="gallery-overlay">
                <h4>Staff Training Session</h4>
                <p>Continuous Learning & Development</p>
            </div>
        </div>
        
        <!-- Children Category -->
        <div class="gallery-item" data-category="children" data-aos="fade-up" data-aos-delay="550">
            <img src="img/happy child3.jpg" alt="Happy Child">
            <div class="gallery-overlay">
                <h4>Happy & Healthy Children</h4>
                <p>Protected with Vaccines</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="children" data-aos="fade-up" data-aos-delay="600">
            <img src="img/happy child1.jpg" alt="Child with Parents">
            <div class="gallery-overlay">
                <h4>Family Moments</h4>
                <p>Parents with Vaccinated Child</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="children" data-aos="fade-up" data-aos-delay="650">
            <img src="img/happychild2.jpg" alt="School Vaccination">
            <div class="gallery-overlay">
                <h4>School Vaccination Program</h4>
                <p>Reaching Every Child</p>
            </div>
        </div>
        
        <!-- Events Category -->
        <div class="gallery-item" data-category="event" data-aos="fade-up" data-aos-delay="700">
            <img src="img/event 1.jpg" alt="Health Camp">
            <div class="gallery-overlay">
                <h4>Free Health Checkup Camp</h4>
                <p>Community Outreach Event</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="event" data-aos="fade-up" data-aos-delay="750">
            <img src="img/event 2.jpg" alt="Awareness Campaign">
            <div class="gallery-overlay">
                <h4>Vaccination Awareness Campaign</h4>
                <p>Educating Communities</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="event vaccination" data-aos="fade-up" data-aos-delay="800">
            <img src="img/event 3.jpg" alt="Mass Vaccination">
            <div class="gallery-overlay">
                <h4>Mass Vaccination Event</h4>
                <p>City Stadium - Record Setting Day</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="staff hospital" data-aos="fade-up" data-aos-delay="850">
            <img src="https://images.unsplash.com/photo-1629909615184-74f2d455f10a?w=400" alt="Team Photo">
            <div class="gallery-overlay">
                <h4>Our Amazing Team</h4>
                <p>Together for a Healthier Future</p>
            </div>
        </div>
        
        <div class="gallery-item" data-category="children vaccination" data-aos="fade-up" data-aos-delay="900">
            <img src="https://images.unsplash.com/photo-1615813967515-e18326c8106b?w=400" alt="Infant Vaccination">
            <div class="gallery-overlay">
                <h4>Protecting Our Future</h4>
                <p>Infant Immunization Program</p>
            </div>
        </div>
        
    </div>
</div>

<!-- Video Section -->
<section class="video-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Watch</span>
            <h2 class="section-title">Our <span>Vaccination Stories</span></h2>
            <p class="section-subtitle">Real moments from our vaccination drives across the country</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="video-card">
                    <video controls>
                        <source src="video/4260500-uhd_3840_2160_25fps.mp4" type="video/mp4">
                    </video>
                    <div class="video-info">
                        <h4>COVID-19 Vaccination Drive</h4>
                        <p>Watch how we vaccinated 10,000+ people in a single day</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="video-card">
                    <video controls>
                        <source src="video/8413542-uhd_3840_2160_25fps.mp4" type="video/mp4">
                    </video>
                    <div class="video-info">
                        <h4>Child Immunization Program</h4>
                        <p>Ensuring every child gets protected</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="video-card">
                    <video controls>
                        <source src="video/19314110-uhd_3840_2160_30fps.mp4" type="video/mp4">
                    </video>
                    <div class="video-info">
                        <h4>Mobile Vaccination Van</h4>
                        <p>Bringing vaccines to remote areas</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <span class="prev">&#10094;</span>
    <span class="next">&#10095;</span>
    <img id="lightbox-img" src="" alt="">
    <div class="caption" id="lightbox-caption"></div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="footer-brand">
                    <i class="fas fa-syringe"></i> Vaxi<span>Care</span>
                </div>
                <p>Committed to providing safe and accessible vaccination services for everyone. Your health is our priority.</p>
                <div class="social-links mt-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="doctors.php">Our Doctors</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="reviews.php">Reviews</a></li>
                    <li><a href="index.php#contact">Contact Us</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-6 mb-4">
                <h5>Vaccines</h5>
                <ul>
                    <li><a href="#">COVID-19</a></li>
                    <li><a href="#">Influenza (Flu)</a></li>
                    <li><a href="#">Polio</a></li>
                    <li><a href="#">Hepatitis B</a></li>
                    <li><a href="#">MMR</a></li>
                    <li><a href="#">HPV</a></li>
                </ul>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <h5>Working Hours</h5>
                <ul class="hours">
                    <li>Monday - Friday: <span>9:00 AM - 8:00 PM</span></li>
                    <li>Saturday: <span>10:00 AM - 6:00 PM</span></li>
                    <li>Sunday: <span>10:00 AM - 2:00 PM</span></li>
                    <li>Emergency: <span>24/7 Available</span></li>
                </ul>
                <div class="mt-3">
                    <h5>Contact Info</h5>
                    <ul class="hours">
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@vaxicare.com</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Health Street, Medical District, NY</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="row">
                <div class="col-md-6">
                    <p>&copy; 2024 VaxiCare. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                    <a href="#">FAQs</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
    
    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const animateCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        let count = 0;
        const increment = target / speed;
        
        const updateCount = () => {
            if (count < target) {
                count += increment;
                counter.innerText = Math.ceil(count);
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCount();
    };
    
    const observerOptions = { threshold: 0.5 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = counter.innerText;
                counter.setAttribute('data-target', target);
                counter.innerText = '0';
                animateCounter(counter);
                observer.unobserve(counter);
            }
        });
    }, observerOptions);
    
    counters.forEach(counter => observer.observe(counter));
    
    // Gallery Filter
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            const filterValue = button.getAttribute('data-filter');
            
            galleryItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-category').includes(filterValue)) {
                    item.style.display = 'block';
                    item.style.animation = 'fadeIn 0.5s ease';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Lightbox functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCaption = document.getElementById('lightbox-caption');
    const galleryImages = document.querySelectorAll('.gallery-item img');
    let currentIndex = 0;
    
    function openLightbox(index) {
        currentIndex = index;
        const item = galleryImages[currentIndex].parentElement;
        const imgSrc = galleryImages[currentIndex].src;
        const title = item.querySelector('.gallery-overlay h4')?.innerText || 'Gallery Image';
        const description = item.querySelector('.gallery-overlay p')?.innerText || '';
        
        lightboxImg.src = imgSrc;
        lightboxCaption.innerHTML = `<strong>${title}</strong><br>${description}`;
        lightbox.classList.add('active');
    }
    
    galleryImages.forEach((img, index) => {
        img.addEventListener('click', () => openLightbox(index));
    });
    
    document.querySelector('.lightbox .close').addEventListener('click', () => {
        lightbox.classList.remove('active');
    });
    
    document.querySelector('.lightbox .prev').addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        openLightbox(currentIndex);
    });
    
    document.querySelector('.lightbox .next').addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % galleryImages.length;
        openLightbox(currentIndex);
    });
    
    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) lightbox.classList.remove('active');
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // CSS animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    `;
    document.head.appendChild(style);
</script>
</body>
</html>