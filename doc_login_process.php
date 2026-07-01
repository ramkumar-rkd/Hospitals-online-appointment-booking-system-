<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "shadhi_3106";
$dbname = "my_project"; 

$conn = new mysqli($servername, $username, $password, $dbname, 3306);

if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $doctor_id = mysqli_real_escape_string($conn, trim($_POST['doctor_id']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));

    $id_check_sql = "SELECT * FROM doctors WHERE doctor_id = '$doctor_id' LIMIT 1";
    $id_check_result = $conn->query($id_check_sql);

    if ($id_check_result && $id_check_result->num_rows > 0) {
        $row = $id_check_result->fetch_assoc();
        
        if ($row['password'] === $password) {
            $_SESSION['doctor_id'] = $row['doctor_id'];
            $_SESSION['doctor_name'] = $row['doctor_name'];

            echo "<script>
                    window.onload = function() {
                        Swal.fire({ icon: 'success', title: 'Login Successful!', text: 'Welcome " . $row['doctor_name'] . "', showConfirmButton: false, timer: 2000 })
                        .then(() => { window.location.href = 'index.php'; });
                    };
                </script>";
        } else {
            
            echo "<script>
                    window.onload = function() {
                        Swal.fire({ icon: 'error', title: 'Login Failed!', text: 'Invalid Password. Please try again.', confirmButtonColor: '#ec0606' })
                        .then(() => { window.history.back(); });
                    };
                </script>";
        }
    } else {
       
        echo "<script>
                window.onload = function() {
                    Swal.fire({ icon: 'error', title: 'Login Failed!', text: 'Invalid Doctor ID. Please check and try again.', confirmButtonColor: '#ec0606' })
                    .then(() => { window.history.back(); });
                };
            </script>";
    }
}
$conn->close();
?>