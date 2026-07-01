<?php
session_start();
$conn = mysqli_connect("localhost", "root", "shadhi_3106", "my_project");

$doc_count_query = "SELECT COUNT(*) as total FROM doctors";
$doc_count_result = mysqli_query($conn, $doc_count_query);
$doc_row = mysqli_fetch_assoc($doc_count_result);
$total_doctors = $doc_row['total'];

$is_patient_logged = isset($_SESSION['patient_id']);
$is_doctor_logged = isset($_SESSION['doctor_id']);
$is_admin_logged = isset($_SESSION['admin_logged_in']);
$display_name = "";
$display_id = "";

if ($is_patient_logged) {
    $p_id = $_SESSION['patient_id'];
    $p_query = "SELECT full_name FROM users WHERE patient_id = '$p_id'";
    $p_res = mysqli_query($conn, $p_query);
    if($p_row = mysqli_fetch_assoc($p_res)) {
        $display_name = $p_row['full_name'];
        $display_id = $p_id;
    }
} elseif ($is_doctor_logged) {
    $d_id = $_SESSION['doctor_id'];
    $d_query = "SELECT doctor_id, doctor_name FROM doctors WHERE doctor_id = '$d_id'";
    $d_res = mysqli_query($conn, $d_query);
    if($d_res && mysqli_num_rows($d_res) > 0) {
        $d_row = mysqli_fetch_assoc($d_res);
        $display_name = $d_row['doctor_name'];
        $display_id = $d_row['doctor_id'];
    } else {
        $display_name = isset($_SESSION['doctor_name']) ? $_SESSION['doctor_name'] : "Doctor";
        $display_id = $d_id;
    }
} elseif ($is_admin_logged) {
    $display_name = isset($_SESSION['admin_user']) ? $_SESSION['admin_user'] : "Admin";
    $display_id = "ADMIN";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RDV Hospitals Appointment Booking</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #007bff;
            --secondary: #28a745;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
            --white: #fff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; background-color: #77a9f3; overflow-x: hidden; }

        header { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); position: fixed; width: 100%; top: 0; z-index: 1000; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }
        nav { max-width: 1400px; margin: 0 auto; padding: 0.8rem 2%; display: flex; justify-content: space-between; align-items: center; }
        
        .nav-left { display: flex; align-items: center; gap: 15px; }
        .menu-icon { cursor: pointer; display: flex; flex-direction: column; gap: 5px; }
        .menu-icon span { width: 25px; height: 3px; background: var(--primary); border-radius: 2px; }
        .logo { font-size: 1.8rem; font-weight: 800; background: linear-gradient(135deg, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-decoration: none; }
        
        .nav-right { display: flex; align-items: center; gap: 25px; }
        .nav-links { display: flex; list-style: none; gap: 20px; }
        .nav-links a { text-decoration: none; color: var(--dark); font-weight: 600; cursor: pointer; }


        .action-menu { position: relative; }
        .plus-btn { background: var(--primary); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; cursor: pointer; border: none; transition: 0.3s; }
        .dropdown-content {
            display: none; position: absolute; right: 0; top: 55px; background: white; min-width: 240px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15); border-radius: 12px; overflow: hidden; z-index: 1100;
        }
        .dropdown-content a { color: var(--dark); padding: 15px 20px; text-decoration: none; display: block; font-weight: 500; border-bottom: 1px solid #f1f1f1; transition: 0.2s; }
        .dropdown-content a:hover { background-color: #f8f9fa; color: var(--primary); }
        .dropdown-content.show { display: block; }

        .hero { padding: 160px 0 60px; text-align: center; position: relative; }
        .hero h1 { color: white; margin-bottom: 2rem; font-size: clamp(2.2rem, 5vw, 3.8rem); text-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        
        .swiper-container-wrapper { position: relative; max-width: 1300px; margin: 0 auto; padding: 0 50px; }
        .swiper { width: 100%; padding: 20px 0 40px; }
        
        .hospital-card { 
            position: relative; width: 100%; max-width: 850px; min-height: 420px; border-radius: 35px; 
            overflow: hidden; box-shadow: 0 25px 60px rgba(0,0,0,0.3); text-decoration: none; 
            display: flex; align-items: center; justify-content: center; margin: 0 auto;
        }
        .card-bg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }
        .card-bg img { width: 100%; height: 100%; object-fit: cover; filter: brightness(0.4); }
        .hospital-content { position: relative; z-index: 2; color: white; padding: 40px; text-align: center; width: 100%; }

        .swiper-button-next, .swiper-button-prev { color: white !important; filter: drop-shadow(0 0 5px rgba(0,0,0,0.5)); }
        .swiper-button-next::after, .swiper-button-prev::after { font-size: 30px !important; font-weight: bold; }

        .features { padding: 4rem 5% 6rem; max-width: 1400px; margin: 0 auto; background: white; border-radius: 50px 50px 0 0; position: relative; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; max-width: 1200px; margin: 0 auto 5rem; padding-top: 20px; }
        .stat-card { background: #fff; padding: 30px 20px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.30); text-align: center; border: 1px solid #f0f0f0; }
        .stat-card h2 { font-size: 2.5rem; color: var(--primary); margin-bottom: 5px; font-weight: 800; }
        .stat-card p { color: #666; font-weight: 600; font-size: 1rem; }

        .section-header { text-align: center; margin-bottom: 4rem; }
        .section-header h2 { font-size: 2.2rem; color: var(--dark); margin-bottom: 10px; }

        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2rem; justify-content: center; }
        .feature-card { background: #fdfdfd; padding: 2.5rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.30); text-align: center; border: 1px solid #f5f5f5; }
        .feature-icon { font-size: 3.5rem; margin-bottom: 1.5rem; display: block; }
        
        .testimonials { padding: 6rem 5%; background: var(--light); }
        .testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem; max-width: 1200px; margin: 3rem auto 0; }
        .testimonial { background: white; padding: 2.5rem; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.30); position: relative; text-align: center; }
        .stars { color: #ffc107; font-size: 1.3rem; margin-bottom: 1rem; }
        .patient-img { width: 60px; height: 60px; border-radius: 50%; margin: 1.5rem auto 1rem; background: var(--primary); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }

        .drawer-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: none; z-index: 1500; }
        .nav-drawer { position: fixed; top: 0; left: -300px; width: 300px; height: 100%; background: var(--white); z-index: 1600; transition: 0.4s; padding: 2rem; }
        .nav-drawer.active { left: 0; }
        .drawer-overlay.active { display: block; }

        .profile-box { background: #eef2f7; padding: 15px; border-radius: 10px; margin-bottom: 20px; text-align: center; border-left: 4px solid var(--primary); }
        .profile-box h4 { color: var(--primary); margin: 5px 0; }
        .profile-box span { font-size: 0.75rem; font-weight: bold; color: #888; }
        .login-warning { background: #fff5f5; border: 1px solid #feb2b2; color: #c53030; padding: 15px; border-radius: 8px; font-size: 0.85rem; text-align: center; margin-bottom: 20px; }
        
        footer { background: #1a1a1a; color: white; padding: 5rem 5% 2rem; border-top: 5px solid var(--primary); }
        .footer-content { 
            max-width: 800px; margin: 0 auto; display: flex; 
            justify-content: space-around; align-items: flex-start;
            gap: 2rem; 
        }
        .footer-section h3 { color: var(--primary); margin-bottom: 1.5rem; font-size: 1.5rem; }
        .footer-section p { color: #bbb; line-height: 1.8; max-width: 350px; }
        .footer-section ul { list-style: none; }
        .footer-section ul li { margin-bottom: 0.8rem; }
        .footer-section ul li a { color: #bbb; text-decoration: none; transition: 0.3s; }
        .footer-section ul li a:hover { color: var(--primary); padding-left: 5px; }

        .footer-bottom { max-width: 1400px; margin: 4rem auto 0; padding-top: 2rem; border-top: 1px solid #333; text-align: center; color: #777; font-size: 0.9rem; }

        @media (max-width: 768px) {
            .footer-content { flex-direction: column; gap: 2.5rem; text-align: center; align-items: center; }
            .footer-section p { max-width: 100%; }
        }
    </style>
</head>
<body>

    <div class="drawer-overlay" id="overlay"></div>
    <div class="nav-drawer" id="drawer">
        <div class="logo" style="margin-bottom: 2rem; display: block;">RDV Hospitals</div>
        <ul style="list-style: none;">
            <?php if($is_patient_logged || $is_doctor_logged || $is_admin_logged): ?>
                <div class="profile-box">
                    <p style="font-size: 0.8rem; color: #666; margin: 0;">Welcome,</p>
                    <h4><?php echo htmlspecialchars($display_name); ?></h4>
                    <span>Role: <?php echo htmlspecialchars($display_id); ?></span>
                </div>
            <?php else: ?>
                <div class="login-warning">
                    <i class="fas fa-exclamation-circle"></i><br>
                    <strong>Please login first</strong><br>to see your profile.
                </div>
            <?php endif; ?>

            <?php if($is_patient_logged): ?>
            <li style="margin-bottom: 1.5rem;">
                <a href="my_appointments.php" style="text-decoration:none; color:var(--dark); font-weight:600;">
                    My Appointments / Cancel
                </a>
            </li>
            <?php endif; ?>

            <?php if($is_patient_logged || $is_doctor_logged || $is_admin_logged): ?>
            <li style="margin-bottom: 1.5rem;">
                <a onclick="confirmLogout()" style="text-decoration:none; color:var(--danger); font-weight:800; cursor:pointer;">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>

    <header id="header">
        <nav>
            <div class="nav-left">
                <div class="menu-icon" id="openDrawer"><span></span><span></span><span></span></div>
                <a href="#" class="logo">RDV Hospitals Appointment Booking</a>
            </div>
            <div class="nav-right">
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                </ul>
                <div class="action-menu">
                    <button class="plus-btn" id="plusBtn"><i class="fa fa-plus"></i></button>
                    <div class="dropdown-content" id="plusDropdown">
                        <a href="login.php"><i class="fa fa-user-plus"></i> Patient Login/Register</a>
                        <a href="hospital_registration.php"><i class="fa fa-hospital"></i> Add Hospital</a>
                        <a href="doctor_login.php"><i class="fa fa-user-md"></i> Doctor Login/Register</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <section class="hero" id="home">
        <h1>Select a Hospital to book appointment</h1>
        <div class="swiper-container-wrapper">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    <?php
                    $sql = "SELECT * FROM hospitals ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="swiper-slide">
                        <a href="hos.com.php?hid=<?php echo $row['hospital_id']; ?>" class="hospital-card">
                            <div class="card-bg"><img src="uploads/<?php echo $row['hospital_img']; ?>" alt="Hospital Image"></div>
                            <div class="hospital-content">
                                <div style="background:var(--primary); padding:5px 20px; border-radius:12px; display:inline-block; margin-bottom:20px; font-weight:bold;"><?php echo $row['hospital_id']; ?></div>
                                <h3 style="font-size:2.8rem; font-weight:800;"><?php echo $row['hospital_name']; ?></h3>
                                <div style="font-size:1.2rem; margin:10px 0;">📞 <?php echo $row['hospital_phone']; ?></div>
                                <div style="font-size:1.2rem;">🕒 <?php echo $row['open_time']; ?> - <?php echo $row['close_time']; ?></div>
                            </div>
                        </a>
                    </div>
                    <?php } ?>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
    </section>

    <section class="features" id="features">
        <div class="stats-grid">
            <div class="stat-card"><h2>5K+</h2><p>Happy Patients</p></div>
            <div class="stat-card"><h2><?php echo ($total_doctors > 0) ? $total_doctors : "20"; ?>+</h2><p>Expert Doctors</p></div>
            <div class="stat-card"><h2>99.9%</h2><p>Success Rate</p></div>
            <div class="stat-card"><h2>24/7</h2><p>Available</p></div>
        </div>
        <div class="section-header">
            <h2>Why Choose Our Platform?</h2>
            <p>Advanced features trusted by thousands of patients daily</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">📅</span>
                <h3>Real-time Availability</h3>
                <p>View live doctor schedules and book instantly. No more phone calls or waiting.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">⚡</span>
                <h3>Instant Booking</h3>
                <p>Book your appointment in just 3 simple steps. A fast and user-friendly way to secure your visit.</p>
            </div>
        </div>
    </section>

    <section class="testimonials" id="testimonials">
        <div class="section-header">
            <h2>What Our Patients Say</h2>
            <p>Thousands of patients trust us daily</p>
        </div>
        <div class="testimonial-grid">
            <div class="testimonial">
                <div class="stars">★★★★★</div>
                <div class="patient-img">P</div>
                <h4>Pragatheesh</h4>
                <p>"Appointment Booking Process very easy, User friendly Website"</p>
            </div>
            <div class="testimonial">
                <div class="stars">★★★★★</div>
                <div class="patient-img">RK</div>
                <h4>RamKumar</h4>
                <p>"The system shows exactly which doctors are available right now. No more calling!"</p>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>RDV Hospitals Appointment Booking</h3>
                <p>Providing world-class healthcare with easy online appointment booking. Your health is our priority.</p>
            </div>
            <div class="footer-section quick-links">
                <h3 style="color: white; font-size: 1.2rem; border-left: 3px solid var(--primary); padding-left: 10px;">Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 RDV Hospitals Appointment Booking System. All Rights Reserved.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".mySwiper", { 
            slidesPerView: 1, 
            loop: true, 
            autoplay: { delay: 4000 },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
        
        const openBtn = document.getElementById('openDrawer');
        const drawer = document.getElementById('drawer');
        const overlay = document.getElementById('overlay');

        function closeDrawer() {
            drawer.classList.remove('active');
            overlay.classList.remove('active');
        }

        openBtn.addEventListener('click', () => { 
            drawer.classList.add('active'); 
            overlay.classList.add('active'); 
        });

        overlay.addEventListener('click', closeDrawer);

        const drawerLinks = document.querySelectorAll('.nav-drawer a');
        drawerLinks.forEach(link => {
            link.addEventListener('click', () => {
                if(!link.hasAttribute('onclick')) {
                    closeDrawer();
                }
            });
        });

        document.getElementById('plusBtn').addEventListener('click', (e) => {
            e.stopPropagation();
            document.getElementById('plusDropdown').classList.toggle('show');
        });

        window.addEventListener('click', () => {
            document.getElementById('plusDropdown').classList.remove('show');
        });

        function confirmLogout() {
            closeDrawer();
            Swal.fire({
                title: 'Confirm Logout',
                text: "Are you sure you want to sign out?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'logout.php';
                }
            })
        }
    </script>
</body>
</html>