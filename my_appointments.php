<?php
session_start();
include 'db_connect.php'; 


$patient_id = isset($_SESSION['patient_id']) ? $_SESSION['patient_id'] : 'PID001';

try {
    
    $sql = "SELECT id, hospital_name, specialization, doctor_name, appointment_date, preferred_time, status 
            FROM appointments 
            WHERE patient_id = ? 
            ORDER BY appointment_date DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$patient_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Booking History | RDV Hospitals Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #77a9f3; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .booking-container {
            width: 95%;
            max-width: 1100px;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .title {
            color: #007bff;
            font-size: 2.2rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 30px;
        }

        .table-wrapper {
            overflow-x: auto;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 1.1rem;
            border: 1px solid #0069d9;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #eee;
            font-size: 1rem;
            color: #333;
        }

        .status-confirmed {
            color: #25702a;
            font-weight: bold;
        }
        .status-cancelled {
            color: #dc3545;
            font-weight: bold;
        }

        .btn-cancel {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-cancel:hover {
            background-color: #a71d2a;
        }

        .btn-receipt {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
            transition: 0.3s;
        }
        .btn-receipt:hover {
            color: #0056b3;
        }

        .book-link {
            display: inline-block;
            margin-top: 25px;
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
        }
        .book-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <h2 class="title">Your Booking History</h2>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Hospital</th>
                    <th>Specialization</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Receipt</th> <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($appointments) > 0): ?>
                    <?php foreach ($appointments as $app): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($app['hospital_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($app['specialization']); ?></td>
                        <td> <?php echo htmlspecialchars($app['doctor_name']); ?></td>
                        <td><?php echo date("d-m-Y", strtotime($app['appointment_date'])); ?></td>
                        <td><?php echo $app['preferred_time']; ?></td>
                        <td>
                            <span class="<?php echo ($app['status'] == 'Confirmed') ? 'status-confirmed' : 'status-cancelled'; ?>">
                                <?php echo htmlspecialchars($app['status']); ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <?php if ($app['status'] == 'Confirmed'): ?>
                                <a href="generate_receipt.php?id=<?php echo $app['id']; ?>" class="btn-receipt" title="Download Receipt">
                                    <i class="fa fa-file-pdf"></i>
                                </a>
                            <?php else: ?>
                                <span style="color: #ccc;"><i class="fa fa-ban"></i></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($app['status'] == 'Confirmed'): ?>
                                <button type="button" class="btn-cancel" onclick="confirmCancel(<?php echo $app['id']; ?>)">Cancel</button>
                            <?php else: ?>
                                <span style="color: #999;">---</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px;">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a href="appointment.php" class="book-link">+ Book New Appointment</a>
</div>

<script>
function confirmCancel(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "Do you really want to cancel this appointment?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, cancel it!',
        cancelButtonText: 'No, keep it'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'cancel_booking.php?id=' + id;
        }
    })
}
</script>

</body>
</html>