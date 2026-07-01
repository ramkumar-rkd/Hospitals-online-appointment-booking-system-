<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login | RDV Hospitals Appointment Booking</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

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

        .login-container {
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

        .login-header i {
            font-size: 3.5rem;
            color: #1e88e5;
            margin-bottom: 15px;
        }

        .login-header h2 {
            color: #1e3c72;
            margin-bottom: 5px;
            font-size: 32px;
            letter-spacing: 1px;
        }

        .login-header p {
            color: #555;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        .form-group {
            margin-bottom: 22px;
            text-align: left;
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #030303cc;
        }

        .form-group input {
            width: 100%;
            padding: 14px 45px 14px 45px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            outline: none;
            transition: 0.3s all ease;
            font-size: 15px;
            background: #f8f9fa;
        }

        .form-group input:focus {
            border-color: #1e88e5;
            background: #fff;
            box-shadow: 0 0 10px rgba(30, 136, 229, 0.2);
        }

        .form-group .left-icon {
            position: absolute;
            left: 15px;
            top: 41px;
            color: #1e88e5;
        }

        #togglePassword {
            position: absolute;
            right: 15px;
            top: 40px;
            color:  #1e88e5;
            cursor: pointer;
            padding: 5px;
        }

        .btn-login {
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
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(30, 136, 229, 0.4);
        }

        .extra-links {
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .extra-links a {
            color: #1e88e5;
            text-decoration: none;
            font-weight: bold;
        }
        .forgot-password-link {
            display: block;
            margin-top: 15px;
            font-size: 13px;
            color: #888;
            text-decoration: none;
            transition: 0.3s;
        }

        .forgot-password-link:hover {
            color: #1e88e5;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-user-circle"></i>
            <h2>RDV Login</h2>
            <p>Welcome Patient!</p>
        </div>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="u_email" placeholder="example@gmail.com" required>
                <i class="fas fa-envelope left-icon"></i>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="u_pass" id="password" placeholder="••••••••" required>
                <i class="fas fa-lock left-icon"></i>
                <i class="fas fa-eye" id="togglePassword"></i>
            </div>

            <button type="submit" name="login_btn" class="btn-login">Login</button>
        </form>

        <div class="extra-links">
            Don't have an account? <a href="register.php">Register Now</a>
            <a href="forgot_password.php" class="forgot-password-link">Forgot your password?</a>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordField = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body> 
</html>