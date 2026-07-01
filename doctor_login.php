<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RDV | Doctor Login</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('WhatsApp Image 2026-03-07 at 3.52.47 PM.jpeg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .login-container {
            background: rgba(255, 255, 255, 0.95);
            width: 420px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .login-header i { font-size: 3.5rem; color: #1e88e5; margin-bottom: 15px; }
        .login-header h2 { color: #1e88e5; margin-bottom: 5px; font-size: 30px; letter-spacing: 1px; }
        .login-header p { color: #555; font-size: 14px; font-weight: 700; margin-bottom: 30px; text-transform: uppercase; }

        .form-group { margin-bottom: 25px; text-align: left; position: relative; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #333; padding-left: 5px; }

        .form-group input {
            width: 100%;
            padding: 14px 45px;
            border: 1.5px solid #ddd;
            border-radius: 10px;
            outline: none;
            transition: 0.4s;
            font-size: 15px;
        }

        .form-group input:focus { border-color: #1e88e5; box-shadow: 0 0 10px rgba(30, 136, 229, 0.2); }
        .form-group .left-icon { position: absolute; left: 15px; top: 41px; color: #1e88e5; font-size: 18px; }

        #togglePassword { position: absolute; right: 15px; top: 41px; color: #777; cursor: pointer; transition: 0.2s; font-size: 18px; }
        #togglePassword:hover { color: #1e88e5; }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #1e88e5;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            box-shadow: 0 5px 15px rgba(30, 136, 229, 0.3);
        }

        .btn-login:hover { background: #1565c0; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(30, 136, 229, 0.4); }

        .extra-links { margin-top: 25px; font-size: 14px; color: #555; }
        .extra-links a { color: #1e88e5; text-decoration: none; font-weight: bold; }
        .extra-links a:hover { text-decoration: underline; }
        .recovery-link { display: inline-block; margin-top: 15px; color: #888 !important; font-weight: normal !important; font-size: 13px; transition: 0.3s; }
        .recovery-link:hover { color: #1e88e5 !important; }

        .home-link { display: block; margin-top: 20px; font-size: 12px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-user-md"></i>
            <h2>RDV</h2>
            <p>Doctor Portal Login</p>
        </div>

        <form action="doc_login_process.php" method="POST">
            <div class="form-group">
                <label>Doctor ID</label>
                <i class="fas fa-id-badge left-icon"></i>
                <input type="text" name="doctor_id" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <i class="fas fa-lock left-icon"></i>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                <i class="fas fa-eye" id="togglePassword"></i>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="extra-links">
            Don't have an account? <a href="doctor_register.php">Register here</a>
            <br>
            <a href="doctor_recovery.php" class="recovery-link">Forgot Password or Doctor ID?</a>
        </div>
        
        <a href="index.php" class="home-link"><i class="fas fa-arrow-left"></i> Back to Main Website</a>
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