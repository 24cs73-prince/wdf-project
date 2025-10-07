<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

$mail = new PHPMailer(true);

try {
  
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com";
    $mail->SMTPAuth   = true;
    $mail->Username   = "patelprincej6@gmail.com"; 
    $mail->Password   = "igzf jmng hjsv hgjj"; 
    $mail->SMTPSecure = "tls";
    $mail->Port       = 587;

   
    $mail->setFrom("patelprincej6@gmail.com", "Barber Booking System");
    $mail->addAddress("patelprincej6@gmail.com"); 

    $mail->Subject = "New Appointment Booking";
    $mail->Body = "📌 New Booking Details\n\n"
                . "Name: " . $_SESSION['user']['name'] . "\n"
                . "Email: " . $_SESSION['user']['email'] . "\n"
                . "Service: " . $_POST['service'] . "\n"
                . "Date: " . $_POST['date'] . "\n"
                . "Time: " . $_POST['time'];

    $mail->send();

    
    $mail->clearAddresses(); 
    $mail->addAddress($_SESSION['user']['email']); 

    $mail->Subject = "Your Appointment is Confirmed ✅";
    $mail->Body = "Hello " . $_SESSION['user']['name'] . ",\n\n"
                . "Your appointment has been booked successfully.\n\n"
                . "📅 Date: " . $_POST['date'] . "\n"
                . "⏰ Time: " . $_POST['time'] . "\n"
                . "💈 Service: " . $_POST['service'] . "\n\n"
                . "We look forward to serving you!\n\n"
                . "- Barber Shop";

    $mail->send();

    
    header("Location: dashboard.php?status=success");
    exit;

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
