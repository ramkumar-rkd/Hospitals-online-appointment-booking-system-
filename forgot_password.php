<?php
session_start();
include 'db_connect.php'; 
$status = "";
$db_error = "";

if (isset($_POST['reset_password'])) {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_password = $_POST['new_password'];

    try {

        $query = "SELECT * FROM users WHERE email = :email AND patient_phone = :phone";
        $stmt = $conn->prepare($query);
        $stmt->execute([':email' => $email, ':phone' => $phone]);

        if ($stmt->rowCount() > 0) {
            
            $update = "UPDATE users SET password = :pass WHERE email = :email";
            $update_stmt = $conn->prepare($update);
            
            if ($update_stmt->execute([':pass' => $new_password, ':email' => $email])) {
                $status = "success";
            } else {
                $status = "error";
                $db_error = "Update query failed.";
            }
        } else {
            $status = "not_found";
        }
    } catch (PDOException $e) {
        $status = "error";
        $db_error = $e->getMessage(); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | RDV Hospitals Appointment Booking</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('image 4.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .reset-container {
            background: rgba(255, 255, 255, 0.95);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            text-align: center;
            backdrop-filter: blur(10px);
            margin: 20px;
        }

        .reset-header i { font-size: 3.5rem; color: #1e88e5; margin-bottom: 15px; }
        .reset-header h2 { color: #1e3c72; margin-bottom: 20px; font-size: 28px; }

        .form-group { margin-bottom: 20px; text-align: left; position: relative; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #333; }
        .form-group input {
            width: 100%;
            padding: 12px 45px 12px 45px; 
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            outline: none;
            transition: 0.3s all ease;
            font-size: 15px;
            background: #f8f9fa;
        }

        .form-group input:focus { border-color: #1e88e5; background: #fff; box-shadow: 0 0 10px rgba(30, 136, 229, 0.2); }
        .form-group .left-icon { position: absolute; left: 15px; top: 38px; color: #1e88e5; }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 38px;
            color: #777;
            cursor: pointer;
            transition: 0.2s;
        }
        .toggle-password:hover { color: #1e88e5; }

        .btn-reset {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #1e88e5 0%, #1565c0 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.4s;
            margin-top: 10px;
            text-transform: uppercase;
        }

        .btn-reset:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(30, 136, 229, 0.4); }
        .back-link { display: block; margin-top: 20px; font-size: 14px; color: #1e88e5; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="reset-container">
    <div class="reset-header">
        <i class="fas fa-user-shield"></i>
        <h2>Account Recovery</h2>
    </div>

    <form action="forgot_password.php" method="POST">
        <div class="form-group">
            <label>Registered Email</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <i class="fas fa-envelope left-icon"></i>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone" placeholder="Enter phone number" required>
            <i class="fas fa-phone left-icon"></i>
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="new_password" id="new_password" placeholder="••••••••" required>
            <i class="fas fa-lock left-icon"></i>
            <i class="fas fa-eye toggle-password" id="togglePassword"></i>
        </div>

        <button type="submit" name="reset_password" class="btn-reset">Update Password</button>
    </form>

    <a href="login.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#new_password');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    <?php if($status == "success"): ?>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: 'Your New Password Has Been Updated!',
            confirmButtonColor: '#1e88e5'
        }).then(() => { window.location = 'login.php'; });

    <?php elseif($status == "not_found"): ?>
        Swal.fire({
            icon: 'error',
            title: 'No Match',
            text: 'Your email and phone not matched!',
            confirmButtonColor: '#d33'
        });

    <?php elseif($status == "error"): ?>
        Swal.fire({ 
            icon: 'error', 
            title: 'System Error', 
            text: '<?php echo addslashes($db_error); ?>', 
            confirmButtonColor: '#d33'
        });
    <?php endif; ?>
</script>

</body>
</html>