<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$msg = '';

if(isset($_POST['submit'])) {

$customerName = $_POST['name'];
$customerEmail = $_POST['email'];
$date = $_POST['date'];
$time = $_POST['time'];
$service = $_POST['service'];

// Barber info
$barberEmail = "patelprincej6@gmail.com";
$barberName = "Barber John";

// Gmail SMTP
$gmailUser = "patelprincej6@gmail.com";
$gmailPass = "igzfjmnghjsvhgjj"; // App password

// Email body for barber
$bodyBarber = "Hello $barberName,<br><br>"
. "$customerName has booked an appointment.<br>"
. "Date: $date<br>"
. "Time: $time<br>"
. "Service: $service<br>";

// ---------------------------
// Send mail to barber
// ---------------------------
$mail1 = new PHPMailer(true);
try {
$mail1->isSMTP();
$mail1->Host = 'smtp.gmail.com';
$mail1->SMTPAuth = true;
$mail1->Username = $gmailUser;
$mail1->Password = $gmailPass;
$mail1->SMTPSecure = 'tls';
$mail1->Port = 587;

$mail1->setFrom($gmailUser, 'Barber Shop');
$mail1->addAddress($barberEmail, $barberName);
$mail1->addReplyTo($customerEmail, $customerName);

$mail1->isHTML(true);
$mail1->Subject = "New Appointment from $customerName";
$mail1->Body = $bodyBarber;

$mail1->send();
} catch (Exception $e) {
$msg .= "Mail to barber could not be sent. Error: {$mail1->ErrorInfo}<br>";
}

/
$bodyCustomer = "Hello $customerName,<br><br>"
. "Your appointment with $barberName is confirmed.<br>"
. "Date: $date<br>"
. "Time: $time<br>"
. "Service: $service<br>"
. "Thank you for booking with us!";


$mail2 = new PHPMailer(true);
try {
$mail2->isSMTP();
$mail2->Host = 'smtp.gmail.com';
$mail2->SMTPAuth = true;
$mail2->Username = $gmailUser;
$mail2->Password = $gmailPass;
$mail2->SMTPSecure = 'tls';
$mail2->Port = 587;

$mail2->setFrom($gmailUser, 'Barber Shop');
$mail2->addAddress($customerEmail, $customerName);

$mail2->isHTML(true);
$mail2->Subject = "Appointment Confirmation with $barberName";
$mail2->Body = $bodyCustomer;

$mail2->send();
$msg .= "Booking confirmation sent to customer.";
} catch (Exception $e) {
$msg .= "Mail to customer could not be sent. Error: {$mail2->ErrorInfo}";
}
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mr. Barber</title>
<link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
<h1>Mr. Barber</h1>
<nav>
<a href="#home">Home</a>

<a href="#services">Services</a>
<a href="#why-choose-us">About</a>
<a href="#book">Book Now</a>
<a href="#location">Location</a>
</nav>
</header>

<section id="home">
<h2>Welcome to Mr. Barber</h2>
<p>Your style, our passion!</p>
</section>



<section id="services">
<h2>Our Services</h2>
<div class="service-card"><h3>Haircut</h3><p>₹100</p></div>
<div class="service-card"><h3>Beard Trim</h3><p>₹50</p></div>
<div class="service-card"><h3>Shave</h3><p>₹90</p></div>
<div class="service-card"><h3>Combo</h3><p>₹150</p></div>
</section>
<section id="hero">
<div class="hero-text">
<h1>LIFE IS MORE BEAUTIFUL WHEN YOU MEET THE RIGHT HAIRDRESSER.</h1>
<p>
Meet the team of great hairdressers of the salon industry only at <b>Mr. Barber</b>
</p>
<a href="#book" class="btn">BOOK NOW</a>
</div>
<div class="hero-img">
<img src="https://media.istockphoto.com/id/506514230/photo/beard-grooming.jpg?s=612x612&w=0&k=20&c=QDwo1L8-f3gu7mcHf00Az84fVU8oNpQLgvUw6eGPEkc=" alt="Barber cutting hair">
</div>
</section>

<section class="why-choose-us">
<h2>Why Choose Us?</h2>
<div class="features">

<div class="feature">

<h3>Experienced Stylists</h3>
<p>Practice on live models, use professional tools, and gain confidence through practical learning.</p>
</div>

<div class="feature">

<h3>Premium Products</h3>
<p>Certified instructors with proven expertise in hair wrapping, styling, and beauty entrepreneurship.</p>
</div>

<div class="feature">

<h3>Customized Styles</h3>
<p>Go beyond the classroom with real client scenarios to develop speed, precision, and customer service skills.</p>
</div>

<div class="feature">

<h3>Spotless & Sanitized</h3>
<p>Weekday, weekend, or online sessions — perfect for busy professionals and parents.</p>
</div>

</div>
</section>



<section id="book">
<h2>Book an Appointment</h2>
<?php if (!empty($msg)) echo "<p style='color:green;font-weight:bold;'>$msg</p>"; ?>
<form method="POST">
<input type="text" name="name" placeholder="Your Name" required>
<input type="email" name="email" placeholder="Your Email" required>
<input type="date" name="date" required>
<label for="time"></label>
<select id="time" name="time" required>
<option value="">-- Select Time --</option>
<option>10:00 AM</option>
<option>10:30 AM</option>
<option>11:00 AM</option>
<option>11:30 AM</option>
<option>12:00 PM</option>
<option>12:30 PM</option>
<option>1:00 PM</option>
<option>1:30 PM</option>
<option>2:00 PM</option>
<option>2:30 PM</option>
<option>3:00 PM</option>
<option>3:30 PM</option>
<option>4:00 PM</option>
<option>4:30 PM</option>
<option>5:00 PM</option>
<option>5:30 PM</option>
<option>6:00 PM</option>
<option>6:30 PM</option>
<option>7:00 PM</option>
</select>


<select name="service" required>
<option value="">Select Service</option>
<option>Haircut</option>
<option>Beard Trim</option>
<option>Shave</option>
<option>Hair + Beard Combo</option>
</select>
<button type="submit" name="submit">Book Now</button>

</form>
</section>
<section id="location">
<h2>Our Location</h2>
<p>Near CHARUSAT Campus, Changa, Gujarat</p>
<iframe
src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3680.572229832585!2d72.8204989!3d22.6023482!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e50c43cdea6c7%3A0x5074fe9e0c1c8bd!2sCHARUSAT%20Campus!5e0!3m2!1sen!2sin!4v1693699200000!5m2!1sen!2sin"
width="600" height="450" style="border:0;"
allowfullscreen="" loading="lazy">
</iframe>
</section>


<footer>
<p>&copy; 2025 Mr. Barber. All Rights Reserved.</p>
</footer>
