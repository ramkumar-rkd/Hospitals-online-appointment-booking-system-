<?php
session_start();
include 'db_connect.php'; 
$status = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['find_id'])) {
        $email = $_POST['email'];
        try {
            
            $query = "SELECT doctor_id FROM doctors WHERE email = :email"; 
            $stmt = $conn->prepare($query);
            $stmt->execute([':email' => $email]);
            
            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $status = "id_found";
                $message = $row['doctor_id']; 
            } else {
                $status = "not_found";
            }
        } catch (PDOException $e) {
            $status = "error";
            $message = $e->getMessage();
        }
    }

    if (isset($_POST['reset_password'])) {
        $doc_id = $_POST['doc_id'];
        $email = $_POST['email'];
        $new_pass = $_POST['new_password'];
        
        try {
            $query = "SELECT * FROM doctors WHERE doctor_id = :id AND email = :email";
            $stmt = $conn->prepare($query);
            $stmt->execute([':id' => $doc_id, ':email' => $email]);
            
            if ($stmt->rowCount() > 0) {
                
                $update = "UPDATE doctors SET password = :pass WHERE doctor_id = :id";
                $up_stmt = $conn->prepare($update);
                if ($up_stmt->execute([':pass' => $new_pass, ':id' => $doc_id])) {
                    $status = "pass_success";
                } else {
                    $status = "error";
                }
            } else {
                $status = "not_found";
            }
        } catch (PDOException $e) {
            $status = "error";
            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Account Recovery | RDV Hospitals</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }

        body {
            height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('WhatsApp Image 2026-03-07 at 3.52.47 PM.jpeg');
            background-size: cover; background-position: center;
        }

        .recovery-container {
            background: rgba(255, 255, 255, 0.98); width: 100%; max-width: 420px;
            padding: 35px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.4); text-align: center;
        }

        .tabs { display: flex; margin-bottom: 25px; background: #f0f2f5; border-radius: 10px; padding: 5px; }
        .tab { flex: 1; padding: 10px; cursor: pointer; border-radius: 8px; font-weight: 600; color: #555; transition: 0.3s; }
        .active-tab { background: #1e88e5; color: white; }

        .form-section { display: none; text-align: left; }
        .active-section { display: block; }

        .form-group { margin-bottom: 18px; position: relative; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #333; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 12px 40px 12px 40px; border: 1.5px solid #ddd; border-radius: 10px; outline: none; }
        .form-group .left-icon { position: absolute; left: 15px; top: 35px; color: #1e88e5; }
        
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 35px;
            color: #777;
            cursor: pointer;
            transition: 0.2s;
        }
        .toggle-password:hover { color: #1e88e5; }

        .btn-action { width: 100%; padding: 14px; background: #1e88e5; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .back-to-login { display: block; margin-top: 20px; color: #1e88e5; text-decoration: none; font-size: 14px; font-weight: 600; }
    </style>
</head>
<body>

<div class="recovery-container">
    <div style="margin-bottom: 20px;">
        <i class="fas fa-user-shield" style="font-size: 3rem; color: #1e88e5;"></i>
        <h2 style="color: #1e3c72; margin-top: 10px;">Account Recovery</h2>
    </div>

    <div class="tabs">
        <div class="tab active-tab" id="tab1" onclick="switchTab('id-section', 'tab1')">Forgot ID</div>
        <div class="tab" id="tab2" onclick="switchTab('pass-section', 'tab2')">Forgot Password</div>
    </div>

    <div id="id-section" class="form-section active-section">
        <form method="POST">
            <div class="form-group">
                <label>Registered Email</label>
                <i class="fas fa-envelope left-icon"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <button type="submit" name="find_id" class="btn-action">Retrieve Doctor ID</button>
        </form>
    </div>

    <div id="pass-section" class="form-section">
        <form method="POST">
            <div class="form-group">
                <label>Doctor ID</label>
                <i class="fas fa-id-badge left-icon"></i>
                <input type="text" name="doc_id" placeholder="e.g., DID" required>
            </div>
            <div class="form-group">
                <label>Registered Email</label>
                <i class="fas fa-envelope left-icon"></i>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>New Password</label>
                <i class="fas fa-lock left-icon"></i>
                <input type="password" name="new_password" id="new_password" placeholder="••••••••" required>
                <i class="fas fa-eye toggle-password" id="togglePassword"></i>
            </div>
            <button type="submit" name="reset_password" class="btn-action">Update Password</button>
        </form>
    </div>

    <a href="doctor_login.php" class="back-to-login"><i class="fas fa-arrow-left"></i> Back to Login</a>
</div>

<script>
    function switchTab(sectionId, tabId) {
        document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active-section'));
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active-tab'));
        document.getElementById(sectionId).classList.add('active-section');
        document.getElementById(tabId).classList.add('active-tab');
    }

    const togglePassword = document.querySelector('#togglePassword');
    const passwordField = document.querySelector('#new_password');

    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    <?php if($status == "id_found"): ?>
        Swal.fire({
            icon: 'info',
            title: 'ID Found!',
            html: 'Hello Doctor ID: <b style="font-size:22px; color:#1e88e5;"><?php echo $message; ?></b>',
            confirmButtonColor: '#1e88e5'
        });
    <?php elseif($status == "pass_success"): ?>
        Swal.fire({
            icon: 'success',
            title: 'Password Updated!',
            text: 'Now use your new password doctor!',
            confirmButtonColor: '#28a745'
        }).then(() => { window.location = 'doctor_login.php'; });
    <?php elseif($status == "not_found"): ?>
        Swal.fire({
            icon: 'error',
            title: 'No Match Found',
            text: 'Please Enter Valid Details!',
            confirmButtonColor: '#d33'
        });
    <?php elseif($status == "error"): ?>
        Swal.fire({ icon: 'error', title: 'Error', text: '<?php echo addslashes($message); ?>' });
    <?php endif; ?>
</script>

</body>
</html>