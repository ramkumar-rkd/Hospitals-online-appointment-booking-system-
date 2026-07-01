<?php
session_start();
include 'db_connect.php'; 

if (isset($_POST['login_btn'])) {

    $email = $_POST['u_email'];
    $pass  = $_POST['u_pass'];

    try {
        
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>window.onload = function() {";

        if ($user) {
            
            if ($user['password'] === $pass) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['patient_id'] = $user['patient_id']; 

                echo "Swal.fire({
                        title: 'Login Successful!',
                        text: 'Welcome back, " . $user['full_name'] . "',
                        icon: 'success',
                        position: 'center',
                        showConfirmButton: false, 
                        timer: 1250, 
                        timerProgressBar: true
                    }).then(() => {
                        window.location='index.php';
                    });";
            } else {
                
                echo "Swal.fire({
                        title: 'Incorrect Password!',
                        text: 'Please Enter The Password Correctly!',
                        icon: 'warning',
                        confirmButtonColor: '#d33'
                    }).then(() => {
                        window.history.back();
                    });";
            }
        } else {
            
            echo "Swal.fire({
                    title: 'Email Not Found!',
                    text: 'Please Enter A Valid Email!',
                    icon: 'error',
                    confirmButtonColor: '#d33'
                }).then(() => {
                    window.history.back();
                });";
        }

        echo "};</script>";

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: login.html");
    exit();
}
?>