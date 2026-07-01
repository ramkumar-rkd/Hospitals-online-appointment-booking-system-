<?php 
session_start(); 
if (!isset($_SESSION['last_booking'])) {
    header("Location: index.php");
    exit();
}
$b = $_SESSION['last_booking'];

date_default_timezone_set('Asia/Kolkata');
$current_dt = date("d/m/Y, h:i A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt | RDV Hospitals Appointment Booking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
        .pdf-browser-header {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: #555;
            margin-bottom: 15px;
            padding: 0 5px;
        }

        .receipt-wrapper {
            width: 100%;
            max-width: 600px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 20px; 
        }

        .receipt-body {
            padding: 10px 20px 30px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .check-circle {
            background-color: #28a745 !important;
            color: white !important;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 10px;
            -webkit-print-color-adjust: exact;
        }

        .hospital-name {
            font-size: 2rem;
            font-weight: 800;
            color: #0056b3;
            margin: 0;
        }

        .receipt-label {
            font-size: 1.1rem;
            color: #333;
            margin-top: 5px;
            font-weight: 600;
        }

        .info-grid {
            margin-top: 20px;
            border-top: 1px solid #eee;
        }

        .info-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f5f5f5;
            align-items: center;
        }

        .label {
            width: 170px; 
            font-weight: 600;
            color: #555;
        }

        .value {
            font-weight: 700;
            color: #000;
            flex: 1;
        }

        .status-badge {
            background-color: #c8e6c9 !important;
            color: #25702a !important;
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 0.8rem;
            font-weight: bold;
            display: inline-block;
        }

        .footer-note {
            text-align: center;
            font-size: 0.85rem;
            color: #666;
            margin-top: 25px;
            line-height: 1.4;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        .action-btns {
            display: flex;
            gap: 15px;
            justify-content: center;
            padding: 20px 20px 10px;
        }

        .btn {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-download { background-color: #28a745; color: white; }
        .btn-home { background-color: #3f4a61; color: white; }
    </style>
</head>
<body>

<div class="receipt-wrapper" id="receipt-content">
    
    <div class="pdf-browser-header">
        <span><?php echo $current_dt; ?></span>
        <span>Receipt | RDV Hospitals Appointment Booking</span>
    </div>

    <div class="receipt-body">
        <div class="header-section">
            <div class="check-circle">
                <i class="fa fa-check"></i>
            </div>
            <h1 class="hospital-name">RDV Hospitals</h1>
            <p class="receipt-label">Appointment Confirmation Receipt</p>
        </div>

        <div class="info-grid">
            <div class="info-row">
                <span class="label">Patient ID:</span>
                <span class="value"><?php echo $b['pid']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Patient Name:</span>
                <span class="value"><?php echo isset($b['fname']) ? $b['fname'] : 'N/A'; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Patient Phone:</span>
                <span class="value"><?php echo $b['pp']; ?></span>
            </div>    
            <div class="info-row">
                <span class="label">Hospital:</span>
                <span class="value"><?php echo $b['hosp']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Specialization:</span>
                <span class="value"><?php echo $b['spec']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Doctor Name:</span>
                <span class="value"><?php echo $b['dname']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">Date:</span>
                <span class="value"><?php echo date("d-m-Y", strtotime($b['date'])); ?></span>
            </div>
            <div class="info-row">
                <span class="label">Time:</span>
                <span class="value"><?php echo $b['time']; ?></span>
            </div>
            <div class="info-row" style="border-bottom: 1px solid #eee;">
                <span class="label">Status:</span>
                <span class="value">
                    <span class="status-badge">CONFIRMED</span>
                </span>
            </div>
        </div>

        <p class="footer-note">
            Please show the receipt at the hospital reception<br>15 mins before your time slot.
        </p>
    </div>

    <div class="action-btns" id="action-btns">
        <button onclick="downloadPDF()" class="btn btn-download">
            <i class="fa fa-download"></i> DOWNLOAD 
        </button>
        <a href="index.php" class="btn btn-home">
            <i class="fa fa-home"></i> GO TO HOME
        </a>
    </div>
</div>

<script>
    function downloadPDF() {
        const element = document.getElementById('receipt-content');
        const btns = document.getElementById('action-btns');
        
        btns.style.display = 'none';

        const opt = {
            margin:       [10, 10, 10, 10],
            filename:     'RDV_Receipt_<?php echo $b['pid']; ?>.pdf',
            image:        { type: 'jpeg', quality: 1 },
            html2canvas:  { 
                scale: 2, 
                scrollY: 0,
                useCORS: true 
            },
            jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(element).save().then(() => {
            btns.style.display = 'flex';
        });
    }
</script>

</body>
</html>