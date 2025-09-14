
<?php
$to = "your_test_email@gmail.com";
$subject = "Test Mail via Gmail SMTP";
$message = "This is a test email sent using sendmail in XAMPP.";
$headers = "From: sakshikapile12@gmail.com";

if (mail($to, $subject, $message, $headers)) {
    echo "Mail sent successfully!";
} else {
    echo "Failed to send mail.";
    print_r(error_get_last());
}
?>
