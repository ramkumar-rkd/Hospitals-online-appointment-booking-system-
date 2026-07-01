<?php
$servername = "localhost";
$username = "root";
$password = "shadhi_3106";
$dbname = "my_project"; 

$conn = new mysqli($servername, $username, $password, $dbname, 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $query = "SELECT doctor_id FROM doctors ORDER BY id DESC LIMIT 1";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_id = $row['doctor_id']; 
        $number = (int)substr($last_id, 3); 
        $new_number = str_pad($number + 1, 3, '0', STR_PAD_LEFT);
        $doctor_id = "DID" . $new_number; 
    } else {
        $doctor_id = "DID001";
    }
   
    $doctor_name    = mysqli_real_escape_string($conn, $_POST['doctor_name']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $dob            = mysqli_real_escape_string($conn, $_POST['dob']); 
    $hospital       = mysqli_real_escape_string($conn, $_POST['hospital_name']); 
    $specialty      = mysqli_real_escape_string($conn, $_POST['specialization']);
    $license        = mysqli_real_escape_string($conn, $_POST['license']); 
    $experience     = intval($_POST['experience']);
    $phone          = mysqli_real_escape_string($conn, $_POST['phone']);
    $start_time     = $_POST['start_time'];
    $end_time       = $_POST['end_time'];
    $slot_duration  = intval($_POST['slot_duration']); 
    $password       = mysqli_real_escape_string($conn, $_POST['password']); 
    $available_days = isset($_POST['days']) ? implode(", ", $_POST['days']) : "";

    if (!preg_match("/^DOC-[0-9]{3}-[0-9]{3}$/", $license)) {
        echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid License Format!',
                        text: 'Medical License must be in DOC-000-000 format (e.g., DOC-123-456)',
                        confirmButtonColor: '#ec0606'
                    }).then(() => { window.history.back(); });
                };
            </script>";
        exit();
    }

    $hospital_check = "SELECT id FROM hospitals WHERE hospital_name = '$hospital' LIMIT 1";
    $h_result = $conn->query($hospital_check);

    if ($h_result->num_rows == 0) {
        echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Hospital!',
                        text: 'Selected hospital is not registered in our system.',
                        confirmButtonColor: '#ec0606'
                    }).then(() => { window.history.back(); });
                };
            </script>";
        exit();
    }

    $check = "SELECT email, license_no, phone FROM doctors WHERE email = '$email' OR license_no = '$license' OR phone = '$phone' LIMIT 1";
    $check_result = $conn->query($check);
    
    if ($check_result && $check_result->num_rows > 0) {
        $existing = $check_result->fetch_assoc();
        $error_msg = "";

        if ($existing['email'] === $email) {
            $error_msg = "This Email is already registered!";
        } else if ($existing['phone'] === $phone) {
            $error_msg = "This Phone Number is already registered!";
        } else if ($existing['license_no'] === $license) {
            $error_msg = "This Medical License No is already registered!";
        }

        echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Registration Failed!',
                        text: '$error_msg',
                        confirmButtonColor: '#ec0606'
                    }).then(() => { window.history.back(); });
                };
            </script>";
        exit();
    }

    $sql = "INSERT INTO doctors (doctor_id, doctor_name, email, dob, hospital_name, specialization, license_no, experience, phone, available_days, start_time, end_time, slot_duration, password) 
            VALUES ('$doctor_id', '$doctor_name', '$email', '$dob', '$hospital', '$specialty', '$license', $experience, '$phone', '$available_days', '$start_time', '$end_time', '$slot_duration', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                window.onload = function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        html: 'Registration Complete! <br> Your Doctor ID: <b style=\"color:#1e88e5; font-size:22px;\">$doctor_id</b>',
                        confirmButtonText: 'Login Now',
                        confirmButtonColor: '#1e88e5'
                    }).then((result) => {
                        window.location.href = 'doctor_login.php';
                    });
                };
            </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>