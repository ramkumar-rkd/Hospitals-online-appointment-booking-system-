<?php
session_start();
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patient_id       = $_POST['patient_id'];
    $full_name        = $_POST['full_name']; 
    $patient_phone    = $_POST['patient_phone'];
    $hospital_name    = $_POST['hospital_name'];
    $specialization   = $_POST['specialization'];
    $doctor_name      = $_POST['doctor_name'];
    $appointment_date = $_POST['appointment_date'];
    $preferred_time   = $_POST['preferred_time'];
    $status           = "Confirmed"; 

    echo "<!DOCTYPE html>
    <html>
    <head>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; }
        </style>
    </head>
    <body>";

    try {
        
        $check_sql = "SELECT id FROM appointments WHERE doctor_name = :doc AND appointment_date = :date AND preferred_time = :time AND status != 'Canceled'";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([
            ':doc' => $doctor_name,
            ':date' => $appointment_date,
            ':time' => $preferred_time
        ]);

        if ($check_stmt->rowCount() > 0) {
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Slot already booked!',
                    text: 'Sorry This Slot Already Booked By Someone.',
                    confirmButtonColor: '#004a99'
                }).then(() => { window.history.back(); });
            </script>";
            exit();
        }

        
        $sql = "INSERT INTO appointments (patient_id, full_name, patient_phone, hospital_name, specialization, doctor_name, appointment_date, preferred_time, status) 
                VALUES (:pid, :fname, :pp, :hosp, :spec, :dname, :adate, :atime, :stat)";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':pid'    => $patient_id,
            ':fname'  => $full_name,
            ':pp'     => $patient_phone,
            ':hosp'   => $hospital_name,
            ':spec'   => $specialization,
            ':dname'  => $doctor_name,
            ':adate'  => $appointment_date,
            ':atime'  => $preferred_time,
            ':stat'   => $status
        ]);

        $_SESSION['last_booking'] = [
            'pid'   => $patient_id,
            'fname' => $full_name,
            'pp'    => $patient_phone,
            'hosp'  => $hospital_name,
            'spec'  => $specialization,
            'dname' => $doctor_name,
            'date'  => $appointment_date,
            'time'  => $preferred_time
        ];

        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Appointment Booked!',
                text: 'Your booking has been confirmed successfully.',
                confirmButtonColor: '#28a745'
            }).then(() => { window.location.href = 'receipt.php'; });
        </script>";

    } catch (PDOException $e) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Database Error',
                text: '" . addslashes($e->getMessage()) . "'
            });
        </script>";
    }

    echo "</body></html>";
}
?>