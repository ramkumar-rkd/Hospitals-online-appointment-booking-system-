<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RDV | Doctor Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('doc bg image');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            max-width: 600px; 
            width: 100%;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .header {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .header h1 { font-size: 30px; margin-bottom: 10px; letter-spacing: 1px; }
        .header p { opacity: 0.9; font-size: 15px; font-weight: 300; }

        .form-container { padding: 40px; }

        .form-group { margin-bottom: 22px; position: relative; }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            color: #1a237e;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group i.label-icon { color: #1976d2; width: 20px; }

        .form-group input, .form-group select {
            width: 100%;
            padding: 13px 15px;
            border: 2px solid #e1e8ed;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #1976d2;
            box-shadow: 0 0 10px rgba(25, 118, 210, 0.2);
        }
        .schedule-section {
            background: #f0f4f8;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #d1d9e6;
            margin-bottom: 20px;
        }

        .day-selection {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }

        .day-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            cursor: pointer;
            background: white;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #e1e8ed;
            transition: 0.2s;
        }

        .day-checkbox:hover { border-color: #1976d2; background: #e3f2fd; }

        .time-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .toggle-btn {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: #7f8c8d;
            z-index: 10;
        }

        .btn-register {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #1976d2 0%, #0d47a1 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13, 71, 161, 0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #eee;
        }

        .login-link a { color: #1976d2; text-decoration: none; font-weight: 700; }
        .login-link a:hover { text-decoration: underline; }

        @media (max-width: 500px) { .time-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header">
            <h1><i class="fa-solid fa-user-md"></i> Doctor Registration</h1>
            <p>Create your professional profile to start consulting</p>
        </div>
        
        <form id="docRegForm" class="form-container" action="doctor_register_process.php" method="POST">
            
            <div class="form-group">
                <label><i class="fa-solid fa-user label-icon"></i> Full Name *</label>
                <input type="text" name="doctor_name" placeholder="Dr.*******......" required>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-envelope label-icon"></i> Email Address *</label>
                <input type="email" name="email" placeholder="@gmail.com" required>
            </div>

            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label><i class="fa-solid fa-calendar label-icon"></i> D-O-B *</label>
                    <input type="date" name="dob" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label><i class="fa-solid fa-phone label-icon"></i> Phone *</label>
                    <input type="tel" id="phone" name="phone" placeholder="" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '');" required>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-hospital label-icon"></i> Hospital Name *</label>
                <select name="hospital_name" required>
                    <option value="">Select Registered Hospital</option>
                    <?php
                        
                        $conn = mysqli_connect("localhost", "root", "shadhi_3106", "my_project");
                        if($conn){
                            $h_sql = "SELECT hospital_name FROM hospitals ORDER BY hospital_name ASC";
                            $h_res = mysqli_query($conn, $h_sql);
                            while($h_row = mysqli_fetch_assoc($h_res)){
                                echo "<option value='".htmlspecialchars($h_row['hospital_name'])."'>".htmlspecialchars($h_row['hospital_name'])."</option>";
                            }
                            mysqli_close($conn);
                        }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="specialization">Specialization *</label>
                <select id="specialization" name="specialization" required>
                    <option value="">Select Specialization</option>
                    <option value="General Physician">General Physician</option>
                    <option value="Cardiologist">Cardiologist</option>
                    <option value="Dermatologist">Dermatologist</option>
                    <option value="Orthopedic">Orthopedic</option>
                    <option value="Neurologist">Neurologist</option>
                    <option value="Pediatrician">Pediatrician</option>
                    <option value="Ophthalmologist">Ophthalmologist</option>
                    <option value="Dentist">Dentist</option>
                    <option value="Nephrologist">Nephrologist</option>
                    <option value="Hepatologist">Hepatologist</option>
                    <option value="Gynaecologist">Gynaecologist</option>
                    <option value="Gastroenterologists">Gastroenterologists</option>
                    <option value="Otolaryngologist">Otolaryngologist</option>
                    <option value="Pulmonologist">Pulmonologist</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-award label-icon"></i> Medical License & Experience *</label>
                <div style="display: flex; gap: 15px;">
                    <input type="text" name="license" placeholder="License No" style="flex: 2;" required>
                    <input type="number" name="experience" placeholder="Exp (Years)" style="flex: 1;" min="0" required>
                </div>
            </div>

            <div class="schedule-section">
                <label style="color: #0d47a1;"><i class="fa-solid fa-clock-rotate-left"></i> Consultation Schedule</label>
                <p style="font-size: 11px; color: #666; margin-bottom: 12px;">Select your available days and timings:</p>
                
                <div class="day-selection">
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Monday"> Monday</label>
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Tuesday"> Tuesday</label>
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Wednesday"> Wednesday</label>
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Thursday"> Thursday</label>
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Friday"> Friday</label>
                    <label class="day-checkbox"><input type="checkbox" name="days[]" value="Saturday"> Saturday</label>
                </div>

                <div class="time-grid">
                    <div>
                        <label style="font-size: 11px;">Start Time</label>
                        <input type="time" name="start_time" required>
                    </div>
                    <div>
                        <label style="font-size: 11px;">End Time</label>
                        <input type="time" name="end_time" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-hourglass-half label-icon"></i> Slot Duration</label>
                <select name="slot_duration" required>
                    <option value="15">15 Mins</option>
                    <option value="30" selected>30 Mins</option>
                    <option value="60">1 Hour</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-lock label-icon"></i> Password *</label>
                <input type="password" id="password" name="password" required>
                <i class="fa-solid fa-eye toggle-btn" onclick="togglePassword('password', this)"></i>
            </div>

            <div class="form-group">
                <label><i class="fa-solid fa-shield-check label-icon"></i> Confirm Password *</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                <i class="fa-solid fa-eye toggle-btn" onclick="togglePassword('confirmPassword', this)"></i>
            </div>

            <button type="submit" class="btn-register">Register Doctor</button>

            <div class="login-link">
                <p>Already a member? <a href="doctor_login.php">Login here</a></p>
            </div>
        </form>
    </div>

    <script>
        function togglePassword(id, icon) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }

        const form = document.getElementById('docRegForm');
        form.addEventListener('submit', function(event) {
            const days = document.querySelectorAll('input[name="days[]"]:checked');
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;
            const phone = document.getElementById('phone').value;

            if (days.length === 0) {
                event.preventDefault();
                Swal.fire({ icon: 'warning', title: 'Schedule Missing', text: 'Select at least one available day!' });
                return;
            }
            if (pass !== confirm) {
                event.preventDefault();
                Swal.fire({ icon: 'error', title: 'Mismatch', text: 'Passwords do not match!' });
                return;
            }
            if (phone.length !== 10) {
                event.preventDefault();
                Swal.fire({ icon: 'warning', title: 'Invalid Phone', text: 'Enter 10 digit number!' });
                return;
            }
        });
    </script>
</body>
</html>