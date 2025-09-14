<?php
// Start the session if you want to use it for OTP
session_start();

// Database connection
$servername = "localhost"; // usually localhost
$username = "root";        // your DB username
$password = "";            // your DB password
$dbname = "login_db"; // your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $company = $_POST['company'];
    $roles = [];
    if (isset($_POST['seller'])) {
        $roles[] = $_POST['seller'];
    }
    if (isset($_POST['buyer'])) {
        $roles[] = $_POST['buyer'];
    }
    $role = implode(", ", $roles);

    $sector = $_POST['sector'];
    $location = $_POST['location'];
    $userOtp = $_POST['otp'];
    $generatedOtp = $_POST['generatedOtp']; // ideally this should come from session

    // Check OTP
    if ($userOtp === $generatedOtp) {
        // ✅ Check if email already exists
        $check = $conn->prepare("SELECT email FROM liflet WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            // Email already exists
            echo "<script>alert('❌ Email already exists'); window.history.back();</script>";
        } else {
            // Email does not exist, insert data
            $stmt = $conn->prepare("INSERT INTO liflet (name, email, phone, company, role, sector, location) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $phone, $company,$role, $sector, $location);

            if ($stmt->execute()) {
                echo "<script>alert('✅ Data saved successfully!'); window.location='form.html';</script>";
            } else {
                echo "<script>alert('❌ Data saving failed!'); window.history.back();</script>";
            }

            $stmt->close();
        }
        $check->close();

    } else {
        echo "<script>alert('❌ Invalid OTP! Please try again.'); window.history.back();</script>";
    }
}

$conn->close();
?>
