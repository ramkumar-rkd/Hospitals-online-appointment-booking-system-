<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration | RDV Hospitals Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url("image3.jpeg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            backdrop-filter: blur(5px);
        }

        .header {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 26px;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .header p {
            opacity: 0.9;
            font-size: 14px;
        }

        .form-container {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 13px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fdfdfd;
        }

        .toggle-btn {
            position: absolute;
            right: 15px;
            top: 40px;
            cursor: pointer;
            color: #7f8c8d;
            z-index: 10;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 8px rgba(52, 152, 219, 0.2);
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
            font-size: 13px;
            color: #444;
        }

        .checkbox-group input {
            margin-right: 10px;
            margin-top: 3px;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: #1e88e5;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-register:hover {
            background: #1565c0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(21, 101, 192, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 14px;
        }

        .login-link a {
            color: #1e88e5;
            text-decoration: none;
            font-weight: 700;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header">
            <h1>Patient Registration</h1>
            <p>Enter your details to join RDV Appointment Booking</p>
        </div>
        
        <form id="regForm" class="form-container" action="register_process.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" placeholder="Name with initial" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label for="DOB">D-O-B *</label>
                    <input type="date" id="DOB" name="DOB" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="bloodgroup">Blood Group</label>
                    <select id="bloodgroup" name="blood_group">
                        <option value="">Select</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="patient_phone">Phone Number *</label>
                <input type="tel" id="patient_phone" name="patient_phone" placeholder="10-digit mobile number" required>
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
                <i class="fa-solid fa-eye toggle-btn" onclick="togglePassword('password', this)"></i>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirm Password *</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                <i class="fa-solid fa-eye toggle-btn" onclick="togglePassword('confirmPassword', this)"></i>
            </div>

            <div class="form-group">
                <label for="gender">Gender *</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" id="terms" name="terms" required>
                <label for="terms">I agree to the Terms & Conditions of RDV Webpage *</label>
            </div>

            <button type="submit" class="btn-register">Register Now</button>

            <div class="login-link">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </form>
    </div>

    <script>
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        const form = document.getElementById('regForm');
        const phoneInput = document.getElementById('patient_phone');
        const pass = document.getElementById('password');
        const confirmPass = document.getElementById('confirmPassword');

        form.addEventListener('submit', function(event) {
            const phoneValue = phoneInput.value;

            if (pass.value !== confirmPass.value) {
                event.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Mismatch!',
                    text: 'Passwords do not match!',
                    confirmButtonColor: '#1e88e5'
                });
                confirmPass.style.borderColor = "red";
                return;
            }

            if (phoneValue.length !== 10 || isNaN(phoneValue)) {
                event.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Check Phone Number',
                    text: 'Please enter a valid 10-digit mobile number!',
                    confirmButtonColor: '#1e88e5'
                });
                phoneInput.style.borderColor = "red";
                return;
            }
        });

        phoneInput.addEventListener('input', function() {
           
            this.value = this.value.replace(/[^0-9]/g, '');
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10); 
            }
            if (this.value.length === 10) {
                this.style.borderColor = "#e1e8ed";
            }
        });
    </script>
</body>
</html>