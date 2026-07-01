<?php
$servername = "localhost";
$username = "root";
$password = "shadhi_3106";
$dbname = "my_project"; 

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Processing...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php
if (isset($_POST['register'])) {

    $name    = mysqli_real_escape_string($conn, $_POST['h_name']);
    $email   = mysqli_real_escape_string($conn, $_POST['h_email']); 
    $license = mysqli_real_escape_string($conn, $_POST['h_license']);
    $phone   = mysqli_real_escape_string($conn, $_POST['h_contact']);
    $city    = mysqli_real_escape_string($conn, $_POST['h_city']);
    $open    = $_POST['h_open'];
    $close   = $_POST['h_close'];
    $address = mysqli_real_escape_string($conn, $_POST['h_address']);

    if (!preg_match("/^HOSP-[0-9]{3}-[0-9]{5}$/", $license)) {
        echo "<script>
            Swal.fire({
                title: 'Invalid License Format!',
                text: 'Please Enter Licence Number Correctly!',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            }).then(() => {
                window.history.back();
            });
        </script>";
        exit();
    }

    $check_query = "SELECT * FROM hospitals WHERE hospital_name = '$name' OR hospital_email = '$email' OR hospital_license_no = '$license' OR hospital_phone = '$phone' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $existing = mysqli_fetch_assoc($check_result);
        $error_msg = "";

        if ($existing['hospital_name'] === $name) {
            $error_msg = "This Hospital Name is already registered!";
        } else if ($existing['hospital_email'] === $email) {
            $error_msg = "This Official Email is already registered!";
        } else if ($existing['hospital_license_no'] === $license) {
            $error_msg = "This License Number is already registered!";
        } else if ($existing['hospital_phone'] === $phone) {
            $error_msg = "This Contact Number is already registered!";
        }

        echo "<script>
            Swal.fire({
                title: 'Registration Blocked!',
                text: '$error_msg',
                icon: 'warning',
                confirmButtonColor: '#007bff'
            }).then(() => {
                window.history.back();
            });
        </script>";
        exit();
    }

    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    function uploadImage($file_field, $target_dir) {
        if (!empty($_FILES[$file_field]["name"])) {
            $file_name = time() . "_" . rand(100, 999) . "_" . basename($_FILES[$file_field]["name"]);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES[$file_field]["tmp_name"], $target_file)) {
                return $file_name;
            }
        }
        return ""; 
    }

    $main_img = uploadImage("h_logo", $target_dir);
    $f_img1 = uploadImage("f_img1", $target_dir);
    $f_img2 = uploadImage("f_img2", $target_dir);
    $f_img3 = uploadImage("f_img3", $target_dir);
    $f_img4 = uploadImage("f_img4", $target_dir);

    if ($main_img != "") {
        
        $sql = "INSERT INTO hospitals (hospital_name, hospital_email, hospital_license_no, hospital_img, hospital_phone, city, open_time, close_time, hospital_address, f_img1, f_img2, f_img3, f_img4) 
                VALUES ('$name', '$email', '$license', '$main_img', '$phone', '$city', '$open', '$close', '$address', '$f_img1', '$f_img2', '$f_img3', '$f_img4')";

        if (mysqli_query($conn, $sql)) {
            
            $last_numeric_id = mysqli_insert_id($conn); 
            $custom_hid = "HID" . str_pad($last_numeric_id, 3, "0", STR_PAD_LEFT);

            $update_sql = "UPDATE hospitals SET hospital_id = '$custom_hid' WHERE id = $last_numeric_id";
            
            if(mysqli_query($conn, $update_sql)) {
                echo "<script>
                    Swal.fire({
                        title: 'Registration Successful!',
                        html: 'Hospital Registered.<br>Your Unique ID is: <b style=\"color:#007bff; font-size:20px;\">" . $custom_hid . "</b>',
                        icon: 'success',
                        confirmButtonText: 'Great!',
                        confirmButtonColor: '#007bff'
                    }).then((result) => {
                        window.location.href='index.php'; 
                    });
                </script>";
            }
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "<script>
            Swal.fire({
                title: 'Error!',
                text: 'Main Hospital Image is required!',
                icon: 'error',
                confirmButtonText: 'Go Back'
            }).then(() => {
                window.history.back();
            });
        </script>";
    }
}
?>

</body>
</html>
<?php mysqli_close($conn); ?>