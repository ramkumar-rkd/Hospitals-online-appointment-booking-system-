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

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $dob       = $_POST['DOB'];
    $blood     = $_POST['blood_group'];
    $phone     = mysqli_real_escape_string($conn, $_POST['patient_phone']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']); 
    $gender    = $_POST['gender'];

    $check_sql = "SELECT email, patient_phone, password FROM users WHERE email = '$email' OR patient_phone = '$phone' OR password = '$password' LIMIT 1";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $existing = $check_result->fetch_assoc();
        $error_msg = "";

        if ($existing['email'] === $email) {
            $error_msg = "Enter A Valid Email!";
        } else if ($existing['patient_phone'] === $phone) {
            $error_msg = "Enter A valid Phone Number!";
        } else if ($existing['password'] === $password) {
            $error_msg = "Enter A Valid Password!";
        }

        echo "<script>
            window.onload = function() {
                Swal.fire({
                    title: 'Registration Blocked!',
                    text: '$error_msg',
                    icon: 'warning',
                    confirmButtonColor: '#d33'
                }).then(() => {
                    window.history.back();
                });
            };
        </script>";
        exit();
    }

    $count_sql = "SELECT COUNT(*) as total FROM users";
    $result = $conn->query($count_sql);
    $row = $result->fetch_assoc();
    $next_id_num = $row['total'] + 1;
    $patient_id = "PID" . str_pad($next_id_num, 3, '0', STR_PAD_LEFT);


    $sql = "INSERT INTO users (patient_id, full_name, email, dob, blood_group, patient_phone, password, gender) 
            VALUES ('$patient_id', '$full_name', '$email', '$dob', '$blood', '$phone', '$password', '$gender')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
            window.onload = function() {
                Swal.fire({
                    title: 'Registration Successful!',
                    html: 'Welcome! Your Patient ID is: <b style=\"color:#1e88e5;\">$patient_id</b>',
                    icon: 'success',
                    showConfirmButton: false, 
                    timer: 1000,
                    timerProgressBar: true,
                    width: '400px'
                }).then(() => {
                    window.location.href = 'login.php'; 
                });
            };
        </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>