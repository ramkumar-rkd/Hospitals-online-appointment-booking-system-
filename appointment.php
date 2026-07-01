<?php 
session_start(); 
include 'db_connect.php'; 

$patient_id = isset($_SESSION['patient_id']) ? $_SESSION['patient_id'] : 'PID001';
$patient_phone = '';
$full_name = ''; 
try {
    if (!empty($patient_id)) {
        $p_stmt = $conn->prepare("SELECT full_name, patient_phone FROM users WHERE patient_id = ?");
        $p_stmt->execute([$patient_id]);
        $p_data = $p_stmt->fetch(PDO::FETCH_ASSOC);

        if ($p_data) {
            $patient_phone = $p_data['patient_phone'];
            $full_name = $p_data['full_name']; 
        } else {
            $patient_phone = "Not Found";
            $full_name = "Not Found";
        }
    }
} catch (PDOException $e) {
    $patient_phone = "Error"; 
    $full_name = "Error";
}

$hospital_name   = isset($_POST['hospital_name']) ? $_POST['hospital_name'] : '';
$selected_spec   = isset($_POST['specialization']) ? $_POST['specialization'] : '';
$selected_doctor = isset($_POST['doctor_name']) ? $_POST['doctor_name'] : '';
$selected_date   = isset($_POST['appointment_date']) ? $_POST['appointment_date'] : '';

$hosp_sql = "SELECT DISTINCT hospital_name FROM doctors";
$hosp_result = $conn->query($hosp_sql)->fetchAll(PDO::FETCH_ASSOC);

$booked_slots = [];
if ($selected_doctor && $selected_date) {
    $stmt = $conn->prepare("SELECT preferred_time FROM appointments WHERE doctor_name = ? AND appointment_date = ? AND status != 'Cancelled'");
    $stmt->execute([$selected_doctor, $selected_date]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $booked_slots[] = substr($row['preferred_time'], 0, 5); 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('app bg image');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex; 
            justify-content: center; 
            padding: 40px 20px; 
        }
        .booking-card { 
            background: rgba(255, 255, 255, 0.95); 
            width: 100%; 
            max-width: 500px; 
            padding: 30px; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.3); 
            backdrop-filter: blur(5px);
        }
        h2 { color: #007bff; text-align: center; margin-bottom: 25px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        select, input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px; background: #fff; }
        input[readonly] { background: #f8f9fa; cursor: not-allowed; color: #555; font-weight: bold; }
        #slotContainer { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 15px; }
        .slot-btn { padding: 12px; border: 2px solid #007bff; border-radius: 8px; text-align: center; cursor: pointer; font-weight: bold; color: #007bff; transition: 0.3s; }
        .slot-btn.selected { background: #007bff; color: white; }
        .slot-btn.booked { background: #28a745; border-color: #28a745; color: white; cursor: not-allowed; opacity: 0.8; position: relative; padding-bottom: 18px; }
        .slot-btn.booked::after { content: "Booked"; position: absolute; bottom: 2px; left: 0; right: 0; font-size: 9px; text-align: center; }
        .submit-btn { width: 100%; padding: 16px; background: #007bff; color: white; border: none; border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 25px; }
        .submit-btn:hover { background: #0056b3; }
    </style>
</head>
<body>

<div class="booking-card">
    <h2>Book Appointment</h2>
    <form action="confirm_booking.php" method="POST" id="bookingForm">
        
        <div class="form-group">
            <label>Patient ID</label>
            <input type="text" name="patient_id" value="<?php echo htmlspecialchars($patient_id); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Patient Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" readonly>
        </div>

         <div class="form-group">
            <label>Patient Phone</label>
            <input type="text" name="patient_phone" value="<?php echo htmlspecialchars($patient_phone); ?>" readonly>
        </div>

        <div class="form-group">
            <label>Select Hospital</label>
            <select name="hospital_name" onchange="submitWithScroll('')" required>
                <option value="">-- Choose Hospital --</option>
                <?php foreach($hosp_result as $h): ?>
                    <option value="<?php echo $h['hospital_name']; ?>" <?php echo ($hospital_name == $h['hospital_name']) ? 'selected' : ''; ?>>
                        <?php echo $h['hospital_name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Specialization</label>
            <select name="specialization" onchange="submitWithScroll('')" required>
                <option value="">-- Choose Specialization --</option>
                <?php
                if ($hospital_name) {
                    $stmt = $conn->prepare("SELECT DISTINCT specialization FROM doctors WHERE hospital_name = ?");
                    $stmt->execute([$hospital_name]);
                    while($s = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $sel = ($selected_spec == $s['specialization']) ? 'selected' : '';
                        echo "<option value='".$s['specialization']."' $sel>".$s['specialization']."</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select Doctor</label>
            <select name="doctor_name" id="docSelect" onchange="submitWithScroll('')" required>
                <option value="">-- Choose Doctor --</option>
                <?php
                if ($selected_spec) {
                    $stmt = $conn->prepare("SELECT doctor_name, available_days, start_time, end_time, slot_duration, experience FROM doctors WHERE specialization = ? AND hospital_name = ?");
                    $stmt->execute([$selected_spec, $hospital_name]);
                    while($d = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $sel = ($selected_doctor == $d['doctor_name']) ? 'selected' : '';
                        $doctor_display = $d['doctor_name'] . " (Exp " . $d['experience'] . " Yr)";
                        
                        echo "<option value='".$d['doctor_name']."' 
                                data-days='".$d['available_days']."' 
                                data-start='".$d['start_time']."' 
                                data-end='".$d['end_time']."' 
                                data-dur='".$d['slot_duration']."' $sel>".$doctor_display."</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Appointment Date</label>
            <input type="text" name="appointment_date" id="datePicker" placeholder="Select a date" value="<?php echo $selected_date; ?>" required>
        </div>

        <div class="form-group">
            <label>Select Time Slot</label>
            <div id="slotContainer"></div>
            <input type="hidden" name="preferred_time" id="appTime" required>
        </div>

        <button type="button" class="submit-btn" onclick="submitWithScroll('confirm_booking.php')">Confirm Booking</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
const bookedSlots = <?php echo json_encode($booked_slots); ?>;

function submitWithScroll(actionUrl) {
    localStorage.setItem('scrollPosition', window.scrollY);
    const form = document.getElementById('bookingForm');
    
    if(actionUrl !== '') {
        const timeValue = document.getElementById('appTime').value;
        if(form.checkValidity()) {
            if(!timeValue) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Please select a time slot before confirming!',
                    confirmButtonColor: '#007bff'
                });
                return;
            }
            form.action = actionUrl;
            form.submit();
        } else {
            form.reportValidity();
        }
    } else {
        form.action = '';
        form.submit();
    }
}

window.onload = function() {
    const scrollPos = localStorage.getItem('scrollPosition');
    if (scrollPos) {
        window.scrollTo(0, scrollPos);
        localStorage.removeItem('scrollPosition');
    }

    const doc = document.getElementById('docSelect');
    const dateVal = document.getElementById('datePicker').value;
    if(!doc || doc.selectedIndex <= 0 || !dateVal) return;

    const opt = doc.options[doc.selectedIndex];
    const startStr = opt.getAttribute('data-start');
    const endStr = opt.getAttribute('data-end');
    const dur = parseInt(opt.getAttribute('data-dur')) || 30;
    
    let current = new Date("2026-01-01 " + startStr);
    let end = new Date("2026-01-01 " + endStr);
    const container = document.getElementById('slotContainer');

    while(current < end) {
        let time24 = current.toTimeString().substring(0, 5);
        let time12 = current.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        let div = document.createElement('div');
        div.className = 'slot-btn';
        
        if(bookedSlots.includes(time24)) {
            div.classList.add('booked'); 
            div.innerText = time12;
        } else {
            div.innerText = time12;
            div.onclick = function() {
                document.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
                this.classList.add('selected');
                document.getElementById('appTime').value = time24;
            };
        }
        container.appendChild(div);
        current = new Date(current.getTime() + dur * 60000);
    }
}

const tomorrow = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);

flatpickr("#datePicker", {
    minDate: tomorrow, 
    dateFormat: "Y-m-d",
    disable: [
        function(date) {
            const doc = document.getElementById('docSelect');
            if (!doc || doc.selectedIndex <= 0) return true; 
            const opt = doc.options[doc.selectedIndex];
            const availableDays = opt.getAttribute('data-days'); 
            const dayName = date.toLocaleDateString('en-US', { weekday: 'long' });
            return !availableDays.includes(dayName);
        }
    ],
    onChange: function() { submitWithScroll(''); }
});
</script>
</body>
</html>