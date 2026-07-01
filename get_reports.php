<?php
session_start();
$conn = mysqli_connect("localhost", "root", "shadhi_3106", "my_project");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['doctor_id'])) {
    header("Location: doc_login.php");
    exit();
}

$doctor_id = $_SESSION['doctor_id'];
$doc_info_query = "SELECT doctor_name, available_days FROM doctors WHERE doctor_id = '$doctor_id'";
$doc_info_res = mysqli_query($conn, $doc_info_query);
$doc_info_row = mysqli_fetch_assoc($doc_info_res);

$current_doctor_name = $doc_info_row['doctor_name'] ?? "Doctor";
$available_days_str = $doc_info_row['available_days'] ?? ""; 

if (isset($_GET['hid'])) {
    $hospital_id = mysqli_real_escape_string($conn, $_GET['hid']);
    $h_query = "SELECT hospital_name FROM hospitals WHERE hospital_id = '$hospital_id'";
    $h_res = mysqli_query($conn, $h_query);
    $h_row = mysqli_fetch_assoc($h_res);
    $hospital_name = $h_row['hospital_name'] ?? "Unknown Hospital";
} else {
    $hospital_name = "Royal Hospital"; 
}

$selected_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');
$sql = "SELECT * FROM appointments 
        WHERE hospital_name = '$hospital_name' 
        AND doctor_name = '$current_doctor_name' 
        AND appointment_date = '$selected_date'
        ORDER BY preferred_time ASC"; 

$result = mysqli_query($conn, $sql);
$total_count = mysqli_num_rows($result);

$cancel_sql = "SELECT COUNT(*) as total_canceled FROM appointments 
               WHERE hospital_name = '$hospital_name' 
               AND doctor_name = '$current_doctor_name' 
               AND appointment_date = '$selected_date'
               AND status = 'Canceled'";
$cancel_result = mysqli_query($conn, $cancel_sql);
$cancel_row = mysqli_fetch_assoc($cancel_result);
$total_canceled = $cancel_row['total_canceled'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Reports - <?php echo htmlspecialchars($hospital_name); ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --royal-blue: #004a99; --royal-gold: #b8860b; --light-bg: #f4f7f6; --white: #ffffff; --success: #28a745; --danger: #dc3545; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--light-bg); display: flex; min-height: 100vh; }

        .sidebar { width: 280px; background: var(--royal-blue); color: white; padding: 2rem 1.5rem; position: fixed; height: 100%; display: flex; flex-direction: column; z-index: 100; }
        .sidebar .hospital-brand { text-align: center; margin-bottom: 2.5rem; }
        .sidebar h2 { font-size: 1.4rem; color: var(--white); text-transform: uppercase; margin-top: 10px; }
        .welcome-box { background: rgba(255,255,255,0.1); padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .welcome-box h4 { font-size: 1.1rem; color: var(--royal-gold); }

        .main-content { margin-left: 280px; width: calc(100% - 280px); padding: 2rem; flex-grow: 1; }
        
        .filter-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .filter-card input { padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; width: 220px; cursor: pointer; background: #fff; }
        .filter-card button { background: var(--royal-blue); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }

        .header-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 2rem; }
        .stat-card { background: var(--white); padding: 1.5rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; border-left: 5px solid var(--royal-blue); }
        .stat-card.confirmed { border-left-color: var(--success); }
        .stat-card.canceled { border-left-color: var(--danger); }
        .stat-info p { font-size: 2rem; font-weight: bold; }

        .section { background: var(--white); padding: 2rem; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 15px; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; color: var(--royal-blue); font-weight: 700; text-transform: uppercase; font-size: 0.85rem; }
        
        .status-badge { padding: 6px 12px; border-radius: 20px; font-weight: 700; font-size: 0.8rem; }
        .badge-confirmed { background: #e8f5e9; color: #2e7d32; }
        .badge-canceled { background: #ffebee; color: #c62828; }

        .button-container { width: 100%; display: flex; justify-content: flex-end; margin-top: 30px; }
        .print-btn { background: var(--success); color: white; padding: 12px 25px; border-radius: 8px; border: none; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 8px; }

        .logout-link { color: white; text-decoration: none; margin-top: auto; padding: 10px; border: 1px solid rgba(255,255,255,0.3); text-align: center; border-radius: 5px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="hospital-brand">
            <i class="fas fa-hospital-alt" style="font-size: 3.5rem; color: var(--royal-gold);"></i>
            <h2><?php echo htmlspecialchars($hospital_name); ?></h2>
        </div>
        <div class="welcome-box">
            <p>Welcome,</p>
            <h4> <?php echo htmlspecialchars($current_doctor_name); ?></h4>
        </div>
        <a href="index.php" class="logout-link">Back to Dashboard</a>
    </div>

    <div class="main-content">
        <div class="filter-card">
            <form method="GET" action="get_reports.php" style="display:flex; align-items:center; gap:15px;">
                <input type="hidden" name="hid" value="<?php echo isset($_GET['hid']) ? htmlspecialchars($_GET['hid']) : ''; ?>">
                <label><strong>Select Report Date:</strong></label>
                <input type="text" name="filter_date" id="calendar_input" value="<?php echo $selected_date; ?>" readonly>
                <button type="submit"><i class="fas fa-search"></i> View Patients</button>
            </form>
            <div id="availability_info" style="color: #666; font-size: 0.9rem;"></div>
        </div>

        <div class="header-stats">
            <div class="stat-card confirmed">
                <div class="stat-info"><h3>Active Appointments</h3><p style="color: var(--success);"><?php echo $total_count - $total_canceled; ?></p></div>
                <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: var(--success); opacity: 0.1;"></i>
            </div>
            <div class="stat-card canceled">
                <div class="stat-info"><h3>Canceled by Patients</h3><p style="color: var(--danger);"><?php echo $total_canceled; ?></p></div>
                <i class="fas fa-user-times" style="font-size: 2.5rem; color: var(--danger); opacity: 0.1;"></i>
            </div>
        </div>

        <div class="section">
            <h2 style="margin-bottom: 20px; color: var(--royal-blue); border-left: 5px solid var(--royal-gold); padding-left: 15px;">
                Appointment List: <?php echo date("d-M-Y", strtotime($selected_date)); ?>
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>Patient Name</th>
                        <th>Phone</th>
                        <th>Time Slot</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if($total_count > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $db_status = $row['status']; 
                            if ($db_status == 'Canceled') {
                                $badge_class = 'badge-canceled';
                                $status_text = 'Canceled by Patient';
                            } else {
                                $badge_class = 'badge-confirmed';
                                $status_text = 'Confirmed';
                            }

                            echo "<tr>
                                    <td>" . htmlspecialchars($row['patient_id']) . "</td>
                                    <td>" . htmlspecialchars($row['full_name']) . "</td>
                                    <td>" . htmlspecialchars($row['patient_phone']) . "</td>
                                    <td style='font-weight:bold; color:var(--royal-blue);'>" . htmlspecialchars($row['preferred_time']) . "</td>
                                    <td><span class='status-badge $badge_class'>$status_text</span></td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; padding: 40px;'>No appointments found for this date.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <div class="button-container">
                <button class="print-btn" onclick="window.print()"><i class="fas fa-print"></i> Print List</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        const availableDaysFromDB = "<?php echo $available_days_str; ?>";
        const dayMap = { 'Sunday': 0, 'Monday': 1, 'Tuesday': 2, 'Wednesday': 3, 'Thursday': 4, 'Friday': 5, 'Saturday': 6 };
        const allowedDays = availableDaysFromDB.split(',').map(d => dayMap[d.trim()]);

        flatpickr("#calendar_input", {
            dateFormat: "Y-m-d",
            minDate: "today",
            disable: [ function(date) { return !allowedDays.includes(date.getDay()); } ],
            locale: { "firstDayOfWeek": 1 }
        });

        document.getElementById('availability_info').innerHTML = `<i class='fas fa-clock'></i> Doctor Available: <b>${availableDaysFromDB}</b>`;
    </script>
</body>
</html>