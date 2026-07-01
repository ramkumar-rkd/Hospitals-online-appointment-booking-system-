<?php
session_start();
include 'db_connect.php'; 

if (isset($_GET['id'])) {
    $appointment_id = $_GET['id'];

    try {
        
        $sql = "UPDATE appointments SET status = 'Canceled' WHERE id = :id";
        $stmt = $conn->prepare($sql);
        
        if ($stmt->execute([':id' => $appointment_id])) {
            
            echo "
            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <style>
                    body { font-family: 'Segoe UI', sans-serif; background-color: #77a9f3; }
                </style>
            </head>
            <body>
                <script>
                    Swal.fire({
                        title: 'Canceled!',
                        text: 'Your appointment has been canceled successfully.',
                        icon: 'success',
                        confirmButtonColor: '#007bff'
                    }).then((result) => {
                        window.location.href = 'my_appointments.php';
                    });
                </script>
            </body>
            </html>";
        } else {
            echo "<script>alert('Error updating status'); window.location.href='my_appointments.php';</script>";
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: my_appointments.php");
    exit();
}
?>