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
    <title>VaxiCare - Complete Vaccination Solution</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .navbar-brand span { color: #00b4db; }
        .highlight { color: #ffd700; }
        .section-badge {
            display: inline-block;
            background: linear-gradient(135deg, #00b4db20, #0083b020);
            color: #00b4db;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .section-title { font-size: 42px; font-weight: 800; color: #0f3460; margin-bottom: 20px; }
        .section-title span { color: #00b4db; }
        .vaccine-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            height: 100%;
        }
        .vaccine-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .vaccine-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #00b4db20, #0083b020);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .vaccine-icon i { font-size: 35px; color: #00b4db; }
        .vaccine-features { list-style: none; padding: 0; margin: 20px 0; }
        .vaccine-features li { margin: 10px 0; color: #555; }
        .vaccine-features li i { color: #00b4db; margin-right: 10px; }
        .btn-vaccine {
            display: inline-block;
            padding: 10px 25px;
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-vaccine:hover { transform: translateX(5px); color: white; }
        .why-item { display: flex; margin-bottom: 30px; }
        .why-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #00b4db20, #0083b020);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
        }
        .why-icon i { font-size: 28px; color: #00b4db; }
        .testimonial-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            height: 100%;
        }
        .testimonial-card:hover { transform: translateY(-5px); }
        .rating { margin-bottom: 20px; color: #ffc107; }
        .testimonial-author { display: flex; align-items: center; margin-top: 20px; }
        .author-img { width: 50px; height: 50px; border-radius: 50%; margin-right: 15px; object-fit: cover; }
        .contact-info-card, .newsletter-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            height: 100%;
        }
        .contact-item { display: flex; align-items: center; margin-bottom: 25px; }
        .contact-item i {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #00b4db20, #0083b020);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #00b4db;
            margin-right: 15px;
        }
        /* Footer Styles */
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
        .footer-brand span { color: #00b4db; }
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
        .stat-item h3 { font-size: 36px; font-weight: 800; }
        .scroll-indicator {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
        }
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(10px); }
        }
        @media (max-width: 768px) {
            .section-title { font-size: 32px; }
            .footer-bottom .text-md-end { text-align: left !important; margin-top: 10px; }
            .footer-bottom a { margin-left: 0; margin-right: 15px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNav" style="background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.1); padding: 15px 0;">
    <div class="container">
        <a class="navbar-brand" href="index.php" style="font-size: 28px; font-weight: 800; color: #0f3460;">
            <i class="fas fa-syringe"></i> Vaxi<span style="color: #00b4db;">Care</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php" style="font-weight: 500; margin: 0 10px; color: #333;">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#vaccination-options" style="font-weight: 500; margin: 0 10px; color: #333;">Vaccines</a></li>
                <li class="nav-item"><a class="nav-link" href="doctors.php" style="font-weight: 500; margin: 0 10px; color: #333;">Doctors</a></li>
                <li class="nav-item"><a class="nav-link" href="gallery.php" style="font-weight: 500; margin: 0 10px; color: #333;">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="reviews.php" style="font-weight: 500; margin: 0 10px; color: #333;">Reviews</a></li>
                <li class="nav-item"><a class="nav-link" href="#services" style="font-weight: 500; margin: 0 10px; color: #333;">Services</a></li>
                <li class="nav-item"><a class="nav-link" href="#contact" style="font-weight: 500; margin: 0 10px; color: #333;">Contact</a></li>
                <?php if($logged_in): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" style="font-weight: 500; color: #333;">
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
                    <li class="nav-item"><a class="nav-link" href="login.php" style="font-weight: 500; margin: 0 10px; color: #333;"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php" style="font-weight: 500; margin: 0 10px; color: #333;"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero-section" style="position: relative; min-height: 100vh; overflow: hidden;">
    <div class="video-background" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: -1;">
        <video autoplay muted loop style="width: 100%; height: 100%; object-fit: cover;">
            <source src="video/7423727-uhd_2160_3840_30fps.mp4" type="video/mp4">
        </video>
        <div class="overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(15,52,96,0.9), rgba(0,180,219,0.8));"></div>
    </div>
    <div class="container hero-content" style="position: relative; z-index: 2; color: white; padding-top: 100px;">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="badge bg-primary mb-3">Trusted by 50,000+ Families</span>
                <h1 class="display-3 fw-bold">Protect Your Family with <span class="highlight">Safe Vaccination</span></h1>
                <p class="lead mt-3">Get vaccinated at certified centers near you. Book your appointment today and join the fight against preventable diseases.</p>
                <div class="mt-4">
                    <?php if($logged_in): ?>
                        <a href="<?php echo $user_role; ?>/dashboard.php" class="btn btn-primary btn-lg me-3" style="background: linear-gradient(135deg, #00b4db, #0083b0); border: none; padding: 12px 30px; border-radius: 50px;"><i class="fas fa-calendar-check"></i> Go to Dashboard</a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-primary btn-lg me-3" style="background: linear-gradient(135deg, #00b4db, #0083b0); border: none; padding: 12px 30px; border-radius: 50px;"><i class="fas fa-calendar-check"></i> Book Appointment</a>
                    <?php endif; ?>
                    <a href="#vaccination-options" class="btn btn-outline-light btn-lg" style="padding: 12px 30px; border-radius: 50px;"><i class="fas fa-play"></i> Learn More</a>
                </div>
                <div class="stats-container mt-5">
                    <div class="row">
                        <div class="col-4"><div class="stat-item"><h3><span class="counter">50000</span>+</h3><p>Vaccinated Children</p></div></div>
                        <div class="col-4"><div class="stat-item"><h3><span class="counter">100</span>+</h3><p>Vaccination Centers</p></div></div>
                        <div class="col-4"><div class="stat-item"><h3><span class="counter">99</span>%</h3><p>Satisfaction Rate</p></div></div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <div class="scroll-indicator"><a href="#vaccination-options"><i class="fas fa-chevron-down"></i></a></div>
</section>

<!-- VACCINATION OPTIONS SECTION -->
<section class="vaccination-options section-padding" id="vaccination-options" style="padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Our Services</span>
            <h2 class="section-title">Vaccination <span>Options</span></h2>
            <p class="section-subtitle">Choose from a wide range of vaccines for all ages</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-virus"></i></div><h3>COVID-19 Vaccine</h3><p>Protect yourself and others from COVID-19 with our safe and effective vaccines.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> Pfizer, Moderna, Johnson & Johnson</li><li><i class="fas fa-check-circle"></i> Booster doses available</li><li><i class="fas fa-check-circle"></i> Free for eligible individuals</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-temperature-high"></i></div><h3>Influenza (Flu) Vaccine</h3><p>Annual flu shots to protect against seasonal influenza outbreaks.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> For adults and children 6+ months</li><li><i class="fas fa-check-circle"></i> High-dose for seniors</li><li><i class="fas fa-check-circle"></i> Covered by most insurance</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-baby-carriage"></i></div><h3>Polio Vaccine</h3><p>Essential for infants and children to prevent poliomyelitis.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> IPV and OPV options</li><li><i class="fas fa-check-circle"></i> Part of routine immunization</li><li><i class="fas fa-check-circle"></i> Free government program</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-liver"></i></div><h3>Hepatitis B Vaccine</h3><p>Protects against Hepatitis B virus infection.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> 3-dose series for infants</li><li><i class="fas fa-check-circle"></i> Catch-up for adults</li><li><i class="fas fa-check-circle"></i> Lifetime protection</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-allergies"></i></div><h3>MMR Vaccine</h3><p>Protects against Measles, Mumps, and Rubella.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> 2-dose schedule</li><li><i class="fas fa-check-circle"></i> Required for school entry</li><li><i class="fas fa-check-circle"></i> High effectiveness rate</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
                <div class="vaccine-card"><div class="vaccine-icon"><i class="fas fa-female"></i></div><h3>HPV Vaccine</h3><p>Prevents cervical cancer and other HPV-related diseases.</p><ul class="vaccine-features"><li><i class="fas fa-check-circle"></i> For ages 9-45</li><li><i class="fas fa-check-circle"></i> 2-3 doses depending on age</li><li><i class="fas fa-check-circle"></i> Cancer prevention</li></ul><a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-vaccine">Book Now →</a></div>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US SECTION -->
<section class="why-choose-us section-padding bg-light" id="services" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                 <video autoplay muted loop style="width: 100%; height: 700px; object-fit: cover;">
            <source src="video/7423713-uhd_2160_3840_30fps.mp4" type="video/mp4">
        </video>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-badge">Why Choose Us</span>
                <h2 class="section-title">We Make Vaccination <span>Easy & Accessible</span></h2>
                <div class="why-item mt-4"><div class="why-icon"><i class="fas fa-shield-alt"></i></div><div class="why-content"><h4>100% Safe & Approved Vaccines</h4><p>All our vaccines are WHO-approved and stored under optimal conditions.</p></div></div>
                <div class="why-item"><div class="why-icon"><i class="fas fa-calendar-check"></i></div><div class="why-content"><h4>Easy Online Booking</h4><p>Schedule appointments 24/7 with our simple booking system.</p></div></div>
                <div class="why-item"><div class="why-icon"><i class="fas fa-map-marker-alt"></i></div><div class="why-content"><h4>100+ Centers Nationwide</h4><p>Find a vaccination center near you with our location finder.</p></div></div>
                <div class="why-item"><div class="why-icon"><i class="fas fa-clock"></i></div><div class="why-content"><h4>Reminder Service</h4><p>Get SMS/Email reminders for upcoming doses.</p></div></div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS SECTION -->
<section class="testimonials section-padding" style="padding: 80px 0;">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Testimonials</span>
            <h2 class="section-title">What Our <span>Customers Say</span></h2>
            <p class="section-subtitle">Trusted by thousands of happy families</p>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="testimonial-card"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"Excellent service! The staff was very professional and caring. My child didn't even feel the injection. Highly recommended!"</p><div class="testimonial-author"><img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Author" class="author-img"><div><h5>Sarah Johnson</h5><small>Parent of 2</small></div></div></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="testimonial-card"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"The online booking system is so easy to use. Got my COVID booster without any hassle. Will definitely use again."</p><div class="testimonial-author"><img src="https://randomuser.me/api/portraits/men/1.jpg" alt="Author" class="author-img"><div><h5>Michael Chen</h5><small>Regular Customer</small></div></div></div>
            </div>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="testimonial-card"><div class="rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p class="testimonial-text">"Very organized vaccination drive. The reminders helped us not miss any dose for our baby. Thank you VaxiCare!"</p><div class="testimonial-author"><img src="https://randomuser.me/api/portraits/women/2.jpg" alt="Author" class="author-img"><div><h5>Priya Sharma</h5><small>New Parent</small></div></div></div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section section-padding bg-light" id="contact" style="padding: 80px 0; background: #f8f9fa;">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4" data-aos="fade-right">
                <div class="contact-info-card"><h3>Get In Touch</h3><p>Have questions? We're here to help!</p><div class="contact-item"><i class="fas fa-phone-alt"></i><div><h5>Call Us</h5><p>+1 (555) 123-4567</p></div></div><div class="contact-item"><i class="fas fa-envelope"></i><div><h5>Email Us</h5><p>info@vaxicare.com</p></div></div><div class="contact-item"><i class="fas fa-map-marker-alt"></i><div><h5>Visit Us</h5><p>123 Health Street, Medical District, NY 10001</p></div></div></div>
            </div>
            <div class="col-lg-6 mb-4" data-aos="fade-left">
                <div class="newsletter-card"><h3>Subscribe to Our Newsletter</h3><p>Get updates on new vaccines, health tips, and special offers</p><form action="#" method="POST" class="newsletter-form"><div class="input-group"><input type="email" class="form-control" placeholder="Enter your email" required><button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #00b4db, #0083b0); border: none;">Subscribe</button></div></form><div class="social-links mt-4"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-linkedin-in"></i></a><a href="#"><i class="fab fa-youtube"></i></a></div></div>
            </div>
        </div>
    </div>
</section>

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
                    <li><a href="#contact">Contact Us</a></li>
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
    
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            navbar.style.padding = '10px 0';
            navbar.style.background = 'white';
        } else {
            navbar.style.padding = '15px 0';
            navbar.style.background = 'rgba(255,255,255,0.95)';
        }
    });
    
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
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
</body>
</html>