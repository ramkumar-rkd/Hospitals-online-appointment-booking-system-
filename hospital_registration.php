<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Registration | RDV Hospitals Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #007bff;
            --secondary: #6c757d;
            --success: #28a745;
            --dark: #1e3c72;
            --white: #ffffff;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { 
            
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),  
                        url('hos bg image'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex; 
            justify-content: center; 
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px; 
        }
        
        .reg-container { 
            background: rgba(255, 255, 255, 0.95); 
            width: 100%;
            max-width: 650px; 
            padding: 45px; 
            border-radius: 25px; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.3); 
            backdrop-filter: blur(10px);
        }
        
        .header-section { text-align: center; margin-bottom: 35px; }
        .header-section h2 { 
            color: var(--dark); 
            font-size: 2.2rem; 
            font-weight: 800;
            margin-bottom: 8px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-section p { color: #555; font-size: 1rem; font-weight: 500; }

        .form-group { margin-bottom: 22px; }
        label { 
            display: block; 
            font-weight: 700; 
            font-size: 0.85rem; 
            margin-bottom: 10px; 
            color: #333; 
            display: flex;
            align-items: center;
            gap: 8px;
        }
        label i { color: var(--primary); font-size: 1rem; }
        
        input[type="text"], 
        input[type="email"],
        input[type="tel"],
        input[type="time"], 
        input[type="file"],
        textarea {
            width: 100%; 
            padding: 14px 18px; 
            border: 2px solid #e1e8ed; 
            border-radius: 12px; 
            font-size: 1rem;
            background: #fdfdfd;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 12px rgba(0, 123, 255, 0.15);
        }

        .flex-row { display: flex; gap: 25px; }
        .flex-row .form-group { flex: 1; }

        .image-section {
            background: #f0f4f8;
            padding: 25px;
            border-radius: 15px;
            border: 2px dashed #cbd5e0;
            margin-bottom: 30px;
        }
        
        .image-grid { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 20px; 
            margin-top: 15px;
        }

        .img-input label { font-size: 0.75rem; color: #666; font-weight: 600; }
        input[type="file"] { 
            padding: 8px; 
            font-size: 0.85rem; 
            background: white;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%; 
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%); 
            color: white; 
            padding: 18px;
            border: none; 
            border-radius: 12px; 
            font-size: 1.2rem; 
            font-weight: 700;
            cursor: pointer; 
            transition: 0.4s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-submit:hover { 
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0, 123, 255, 0.4);
        }

        .home-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 25px;
            text-decoration: none;
            color: var(--dark);
            font-weight: 700;
            font-size: 0.95rem;
            transition: 0.3s;
        }
        .home-link:hover { color: var(--primary); }

        @media (max-width: 600px) {
            .flex-row { flex-direction: column; gap: 0; }
            .image-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="reg-container">
    <div class="header-section">
        <h2><i class="fa fa-plus-square"></i> RDV Hospitals</h2>
        <p>Facility Registration Portal</p>
    </div>

    <form id="hospitalForm" action="hospital_registration_process.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label><i class="fa fa-h-square"></i> Official Hospital Name *</label>
            <input type="text" name="h_name" placeholder="Enter Full Hospital Name" required>
        </div>

        <div class="form-group">
            <label><i class="fa fa-envelope"></i> Official Hospital Email *</label>
            <input type="email" name="h_email" placeholder="officialhospital@gmail.com" required>
        </div>

        <div class="form-group">
            <label><i class="fa fa-file-contract"></i> Hospital License Number *</label>
            <input type="text" name="h_license" placeholder="HOSP-000-00000" required>
        </div>

        <div class="form-group">
            <label><i class="fa fa-id-card"></i> Main Banner /Profile Card Image *</label>
            <input type="file" name="h_logo" accept="image/*" required>
        </div>

        <div class="image-section">
            <label><i class="fa fa-images"></i> Facility Photo Gallery</label>
            <div class="image-grid">
                <div class="img-input">
                    <label>Image 1*</label>
                    <input type="file" name="f_img1" accept="image/*" required>
                </div>
                <div class="img-input">
                    <label>Image 2*</label>
                    <input type="file" name="f_img2" accept="image/*" required>
                </div>
                <div class="img-input">
                    <label>Image 3*</label>
                    <input type="file" name="f_img3" accept="image/*" required>
                </div>
                <div class="img-input">
                    <label>Image 4*</label>
                    <input type="file" name="f_img4" accept="image/*" required>
                </div>
            </div>
        </div>

        <div class="flex-row">
            <div class="form-group">
                <label><i class="fa fa-phone-alt"></i> Contact Number *</label>
                <input type="tel" name="h_contact" id="h_contact" maxlength="10" required>
            </div>
            <div class="form-group">
                <label><i class="fa fa-map-marked-alt"></i> City *</label>
                <input type="text" name="h_city" placeholder="e.g. Chennai" required>
            </div>
        </div>

        <div class="flex-row">
            <div class="form-group">
                <label><i class="fa fa-clock"></i> Opening Time *</label>
                <input type="time" name="h_open" required>
            </div>
            <div class="form-group">
                <label><i class="fa fa-history"></i> Closing Time *</label>
                <input type="time" name="h_close" required>
            </div>
        </div>

        <div class="form-group">
            <label><i class="fa fa-map-pin"></i> Complete Address *</label>
            <textarea name="h_address" rows="3" placeholder="Door No, Street, Area, Landmark, Pincode..." required></textarea>
        </div>

        <button type="submit" name="register" class="btn-submit">
            <i class="fa fa-check-circle"></i> COMPLETE REGISTRATION
        </button>

        <a href="index.php" class="home-link"><i class="fa fa-arrow-left"></i> Back to Home</a>
    </form>
</div>

<script>
    
    document.getElementById('h_contact').addEventListener('input', function (e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    document.getElementById('hospitalForm').addEventListener('submit', function(e) {
        const contact = document.getElementById('h_contact').value;
        if(contact.length !== 10) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Contact',
                text: 'Please enter a valid 10-digit phone number.',
                confirmButtonColor: '#007bff'
            });
        }
    });
</script>

</body>
</html>