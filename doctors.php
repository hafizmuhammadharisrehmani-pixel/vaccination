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
    <title>Top Doctors - VaxiCare Vaccination Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Doctors Page Specific Styles */
        .doctors-hero {
            background: linear-gradient(135deg, #0f3460 0%, #16213e 100%);
            padding: 150px 0 80px;
            color: white;
            text-align: center;
        }
        .doctors-hero h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .doctors-hero h1 span {
            color: #00b4db;
        }
        .doctors-hero p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        /* Doctor Cards */
        .doctor-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s;
            margin-bottom: 30px;
            position: relative;
        }
        .doctor-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .doctor-img {
            position: relative;
            overflow: hidden;
            height: 300px;
        }
        .doctor-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s;
        }
        .doctor-card:hover .doctor-img img {
            transform: scale(1.05);
        }
        .doctor-social {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px;
            text-align: center;
            transition: all 0.3s;
        }
        .doctor-card:hover .doctor-social {
            bottom: 0;
        }
        .doctor-social a {
            display: inline-block;
            width: 35px;
            height: 35px;
            background: white;
            color: #00b4db;
            border-radius: 50%;
            line-height: 35px;
            margin: 0 5px;
            transition: all 0.3s;
        }
        .doctor-social a:hover {
            background: #00b4db;
            color: white;
            transform: translateY(-3px);
        }
        .doctor-info {
            padding: 25px;
            text-align: center;
        }
        .doctor-info h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 5px;
            color: #0f3460;
        }
        .doctor-specialty {
            color: #00b4db;
            font-weight: 600;
            margin-bottom: 10px;
            display: inline-block;
            background: #00b4db20;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
        }
        .doctor-qualification {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .doctor-experience {
            color: #f39c12;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .doctor-experience i {
            margin-right: 5px;
        }
        .doctor-bio {
            color: #777;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        .rating {
            color: #ffc107;
            margin-bottom: 15px;
        }
        .btn-book-doctor {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-book-doctor:hover {
            transform: translateX(5px);
            color: white;
        }
        
        /* Department Section */
        .department-section {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            padding: 60px 0;
        }
        .dept-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            margin-bottom: 25px;
        }
        .dept-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .dept-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #00b4db20, #0083b020);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        .dept-icon i {
            font-size: 35px;
            color: #00b4db;
        }
        .dept-card h4 {
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        /* Appointment CTA */
        .appointment-cta {
            background: linear-gradient(135deg, #00b4db, #0083b0);
            padding: 60px 0;
            color: white;
            text-align: center;
        }
        .appointment-cta h2 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 20px;
        }
        .btn-cta {
            background: white;
            color: #00b4db;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: #0083b0;
        }
        
        @media (max-width: 768px) {
            .doctors-hero h1 {
                font-size: 32px;
            }
            .doctor-img {
                height: 250px;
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
                <li class="nav-item"><a class="nav-link" href="doctors.php">Doctors</a></li>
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

<!-- Doctors Hero Section -->
<section class="doctors-hero">
    <div class="container">
        <h1 data-aos="fade-up">Meet Our <span>Top Doctors</span></h1>
        <p data-aos="fade-up" data-aos-delay="100">Expert pediatricians and vaccination specialists dedicated to your family's health</p>
    </div>
</section>

<!-- Doctors Grid Section -->
<div class="container py-5">
    <div class="row">
        <!-- Doctor 1 - Senior Pediatrician -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src="img/pexels-tima-miroshnichenko-5452293.jpg" alt="Dr. James Wilson">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. James Wilson</h3>
                    <span class="doctor-specialty"><i class="fas fa-stethoscope"></i> Senior Pediatrician</span>
                    <div class="doctor-qualification">MD, DCH, FRCPCH (London)</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 18+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span style="color:#666; font-size:12px;"> (245 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Expert in childhood immunizations with special interest in neonatology. Former head of pediatrics at City General Hospital.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor 2 - Vaccination Specialist -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src="img/pexels-tima-miroshnichenko-5407249.jpg" alt="Dr. Sarah Chen">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Sarah Chen</h3>
                    <span class="doctor-specialty"><i class="fas fa-syringe"></i> Vaccination Specialist</span>
                    <div class="doctor-qualification">MBBS, MPH (Johns Hopkins)</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 12+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span style="color:#666; font-size:12px;"> (189 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Leading expert in vaccine research and immunization schedules. Published multiple papers on vaccine safety.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor 3 - Child Psychologist -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src="img/pexels-tessy-agbonome-521343232-19963168.jpg" alt="Dr. Michael Rodriguez">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Michael Rodriguez</h3>
                    <span class="doctor-specialty"><i class="fas fa-brain"></i> Child Psychologist</span>
                    <div class="doctor-qualification">PhD, Child Psychology</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 15+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        <span style="color:#666; font-size:12px;"> (167 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Specializes in needle phobia management and child anxiety reduction during vaccinations.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor 4 - Infectious Disease -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src="img/pexels-gustavo-fring-4173251.jpg" alt="Dr. Priya Sharma">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Priya Sharma</h3>
                    <span class="doctor-specialty"><i class="fas fa-disease"></i> Infectious Disease Specialist</span>
                    <div class="doctor-qualification">MD, Infectious Diseases</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 10+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span style="color:#666; font-size:12px;"> (156 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Expert in COVID-19, Flu, and emerging infectious diseases. WHO consultant for vaccination programs.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor 5 - Neonatologist -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src=" img/pexels-konrads-photo-32254658.jpg" alt="Dr. Emma Thompson">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. David Okonkwo</h3>
                    <span class="doctor-specialty"><i class="fas fa-baby"></i> Neonatologist</span>
                    <div class="doctor-qualification">MD, Neonatology Fellow</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 14+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span style="color:#666; font-size:12px;"> (203 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Specializes in newborn care and early childhood immunization schedules. Excellent with premature babies.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <!-- Doctor 6 - Family Physician -->
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="doctor-card">
                <div class="doctor-img">
                    <img src="img/pexels-cottonbro-7578806.jpg" alt="Dr. David Okonkwo">
                    <div class="doctor-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="doctor-info">
                    <h3>Dr. Emma Thompson</h3>
                    <span class="doctor-specialty"><i class="fas fa-user-md"></i> Family Physician</span>
                    <div class="doctor-qualification">MD, Family Medicine</div>
                    <div class="doctor-experience"><i class="fas fa-calendar-alt"></i> 20+ Years Experience</div>
                    <div class="rating">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span style="color:#666; font-size:12px;"> (312 reviews)</span>
                    </div>
                    <div class="doctor-bio">
                        Comprehensive family care with special focus on preventive medicine and adult vaccinations.
                    </div>
                    <a href="<?php echo $logged_in ? ($user_role=='parent'?'parent/book_hospital.php':'login.php') : 'login.php'; ?>" class="btn-book-doctor">
                        <i class="fas fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Departments/Specialties Section -->
<section class="department-section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-badge">Specialties</span>
            <h2 class="section-title">Our Medical <span>Departments</span></h2>
            <p class="section-subtitle">Comprehensive care under one roof</p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="dept-card">
                    <div class="dept-icon"><i class="fas fa-child"></i></div>
                    <h4>Pediatrics</h4>
                    <p>Expert child care & immunization</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="dept-card">
                    <div class="dept-icon"><i class="fas fa-syringe"></i></div>
                    <h4>Vaccinology</h4>
                    <p>Advanced vaccine research</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="dept-card">
                    <div class="dept-icon"><i class="fas fa-brain"></i></div>
                    <h4>Child Psychology</h4>
                    <p>Anxiety & phobia management</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="dept-card">
                    <div class="dept-icon"><i class="fas fa-disease"></i></div>
                    <h4>Infectious Diseases</h4>
                    <p>Expert disease management</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Appointment CTA Section -->
<section class="appointment-cta">
    <div class="container">
        <h2 data-aos="fade-up">Ready to Book an Appointment?</h2>
        <p data-aos="fade-up" data-aos-delay="100">Consult with our top doctors for your vaccination needs</p>
        <?php if($logged_in): ?>
            <a href="<?php echo $user_role; ?>/dashboard.php" class="btn-cta" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-calendar-check"></i> Go to Dashboard
            </a>
        <?php else: ?>
            <a href="register.php" class="btn-cta" data-aos="fade-up" data-aos-delay="200">
                <i class="fas fa-calendar-plus"></i> Book Appointment Now
            </a>
        <?php endif; ?>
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
    AOS.init({
        duration: 1000,
        once: true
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
</script>
</body>
</html>