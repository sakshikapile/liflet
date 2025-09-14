
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $otp = $_POST['otp'];

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $subject = "Your OTP for Electrosoni Inquiry";
        $message = "Hello $name,\n\nYour OTP is: $otp\n\nThank you for your inquiry.";
        $headers = "From: sakshikapile12@gmail.com";

        if (mail($email, $subject, $message, $headers)) {
            echo "OTP sent successfully to $email.";
        } else {
            echo "Failed to send OTP.";
        }
    } else {
        echo "Invalid email address.";
    }
} else {
    echo "Invalid request.";
}
?>
