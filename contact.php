<?php

include('includes/db.php');

$success = "";

if(isset($_POST['submit']))
{
    $name = mysqli_real_escape_string(
        $conn,
        $_POST['name']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $phone = mysqli_real_escape_string(
        $conn,
        $_POST['phone']
    );

    $message = mysqli_real_escape_string(
        $conn,
        $_POST['message']
    );

    $query = "
    INSERT INTO contacts
    (name,email,phone,message)
    VALUES
    (
        '$name',
        '$email',
        '$phone',
        '$message'
    )";

    if(mysqli_query($conn,$query))
    {
        $success =
        "Thank you! Your inquiry has been submitted successfully.";
    }
}

include('includes/header.php');

?>

<!-- HERO -->

<section class="contact-hero">

    <div class="container text-center">

        <h1>Contact FinancePro</h1>

        <p>
            We're here to help you with your
            insurance, investments, loans and
            financial planning needs.
        </p>

    </div>

</section>

<!-- CONTACT INFO -->

<section class="contact-info py-5">

<div class="container">

<div class="row">

<div class="col-md-4">

<div class="info-card">

<i class="fas fa-map-marker-alt"></i>

<h4>Office Address</h4>

<p>
Ahmedabad, Gujarat, India
</p>

</div>

</div>

<div class="col-md-4">

<div class="info-card">

<i class="fas fa-phone"></i>

<h4>Call Us</h4>

<p>
+91 98765 43210
</p>

</div>

</div>

<div class="col-md-4">

<div class="info-card">

<i class="fas fa-envelope"></i>

<h4>Email Us</h4>

<p>
info@financepro.com
</p>

</div>

</div>

</div>

</div>

</section>

<!-- CONTACT FORM -->

<section class="py-5">

<div class="container">

<div class="row">

<div class="col-lg-7">

<div class="contact-form-box">

<h2 class="mb-4">
Send Us A Message
</h2>

<?php
if($success!="")
{
?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php } ?>

<form method="POST">

<div class="row">

<div class="col-md-6">

<input
type="text"
name="name"
class="form-control mb-3"
placeholder="Full Name"
required>

</div>

<div class="col-md-6">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email Address"
required>

</div>

</div>

<input
type="text"
name="phone"
class="form-control mb-3"
placeholder="Phone Number"
required>

<textarea
name="message"
rows="6"
class="form-control mb-3"
placeholder="Your Message"
required>
</textarea>

<button
type="submit"
name="submit"
class="btn btn-primary btn-lg">

Submit Inquiry

</button>

</form>

</div>

</div>

<!-- OFFICE HOURS -->

<div class="col-lg-5">

<div class="office-box">

<h3>
Business Hours
</h3>

<hr>

<p>
Monday - Friday
<br>
9:00 AM - 6:00 PM
</p>

<p>
Saturday
<br>
10:00 AM - 2:00 PM
</p>

<p>
Sunday
<br>
Closed
</p>

<hr>

<h4>
Need Immediate Help?
</h4>

<p>
Call our financial advisors directly.
</p>

<a href="tel:+919876543210"
class="btn btn-success">

Call Now

</a>

</div>

</div>

</div>

</div>

</section>

<!-- GOOGLE MAP -->

<section class="map-section">

<iframe
src="https://maps.google.com/maps?q=Ahmedabad&t=&z=13&ie=UTF8&iwloc=&output=embed"
width="100%"
height="450"
style="border:0;"
allowfullscreen=""
loading="lazy">
</iframe>

</section>

<?php include('includes/footer.php'); ?>