<?php
session_start(); 
$conn = mysqli_connect("localhost", "root", "shadhi_3106", "my_project");

if (!$conn) {
    die("Database Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['hid'])) {
    $hospital_id = mysqli_real_escape_string($conn, $_GET['hid']);
} else {
    die("Error: URL-la hospital ID Enter.");
}

$sql = "SELECT * FROM hospitals WHERE hospital_id = '$hospital_id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $name  = $row['hospital_name'];
    $email = $row['hospital_email'];
    $phone = $row['hospital_phone'];
    $addr  = $row['hospital_address'];
    $img1 = $row['f_img1'];
    $img2 = $row['f_img2'];
    $img3 = $row['f_img3'];
    $img4 = $row['f_img4'];
} else {
    die("Hospital not found!");
}

$is_assigned_doctor = false;

if (isset($_SESSION['doctor_id'])) {
    $d_id = $_SESSION['doctor_id'];
    
    
    $check_doc = "SELECT hospital_name FROM doctors WHERE doctor_id = '$d_id' LIMIT 1";
    $res_doc = mysqli_query($conn, $check_doc);
    
    if($res_doc && $doc_data = mysqli_fetch_assoc($res_doc)) {
     
        if (trim($doc_data['hospital_name']) == trim($name)) {
            $is_assigned_doctor = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $name; ?> - Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #007bff;
            --success: #28a745; 
            --warning: #ffc107;
            --dark: #2c3e50;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f0f2f5; color: var(--dark); }
        
        nav { 
            background: var(--white); 
            padding: 15px 5%; 
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        nav h2 { color: var(--primary); font-size: 1.5rem; }
        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 600;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        .nav-links a:hover { color: var(--primary); }

        .main-wrapper {
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .image-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .box { 
            background: white; 
            height: 300px; 
            border-radius: 15px; 
            overflow: hidden; 
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .box img { width: 100%; height: 100%; object-fit: cover; }

        .action-area { text-align: center; margin-top: 20px; }
        .book-btn {
            background: var(--primary);
            color: white;
            padding: 18px 60px;
            font-size: 1.4rem;
            font-weight: 700;
            text-decoration: none;
            border-radius: 50px;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .book-btn:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        .report-btn {
            background: var(--success);
            box-shadow: 0 10px 20px rgba(40, 167, 69, 0.3);
        }
        .report-btn:hover {
            background: #218838;
        }

        .access-denied {
            background: #fff3cd;
            color: #856404;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
            font-weight: 600;
            border: 1px solid #ffeeba;
        }

        footer { 
            background: var(--dark); 
            color: white; 
            padding: 40px 20px; 
            text-align: center; 
            margin-top: 60px;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
        }
        .footer-info p { margin: 8px 0; opacity: 0.8; }
        .hospital-title {font-size: 1.8rem; margin-bottom: 15px; color: var(--primary); }
    </style>
</head>
<body>

    <nav>
        <h2><i class="fa fa-hospital"></i> <?php echo $name; ?></h2>
        <div class="nav-links">
            <a href="index.php"><i class="fa fa-home"></i> Home</a>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="image-container">
            <div class="box"><img src="uploads/<?php echo $img1; ?>" alt="Image 1"></div>
            <div class="box"><img src="uploads/<?php echo $img2; ?>" alt="Image 2"></div>
            <div class="box"><img src="uploads/<?php echo $img3; ?>" alt="Image 3"></div>
            <div class="box"><img src="uploads/<?php echo $img4; ?>" alt="Image 4"></div>
        </div>

        <div class="action-area">
            <?php 
            
            if($is_assigned_doctor): ?>
                <a href="get_reports.php?hid=<?php echo $hospital_id; ?>" class="book-btn report-btn">
                    <i class="fa fa-file-medical"></i> GET REPORTS
                </a>

            <?php 
    
            elseif(isset($_SESSION['doctor_id'])): ?>
                <div class="access-denied">
                    <i class="fa fa-lock"></i> Restricted Access: You are assigned to <b><?php echo $doc_data['hospital_name']; ?></b>.
                </div>

            <?php 
    
            elseif(isset($_SESSION['patient_id'])): ?>
                <a href="appointment.php?hid=<?php echo $hospital_id; ?>" class="book-btn">
                    <i class="fa fa-calendar-check"></i> BOOK NOW
                </a>

            <?php 
            else: ?>
                <button onclick="requireLogin()" class="book-btn">
                    <i class="fa fa-calendar-check"></i> BOOK NOW
                </button>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <div class="footer-info">
            <h3 class="hospital-title"><?php echo $name; ?></h3>
            <p><i class="fa fa-envelope"></i> <?php echo $email; ?></p>
            <p><i class="fa fa-phone"></i> <?php echo $phone; ?></p>
            <p><i class="fa fa-location-dot"></i> <?php echo $addr; ?></p>
        </div>
    </footer>

    <script>
        function requireLogin() {
            Swal.fire({
                title: 'Please Login First!',
                text: "You need to login as a patient to book an appointment.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Login Now',
                cancelButtonText: 'Maybe Later'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'login.php';
                }
            })
        }
    </script>
</body>
</html>