<?php
session_start(); // Start the session

$alert = isset($_GET['alert']) ? htmlspecialchars($_GET['alert']) : '';

// Retrieve form data from the session
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
$fname = isset($form_data['fname']) ? htmlspecialchars($form_data['fname']) : '';
$bdate = isset($form_data['bdate']) ? htmlspecialchars($form_data['bdate']) : '';
$email = isset($form_data['email']) ? htmlspecialchars($form_data['email']) : '';

// Clear form data from the session after use
unset($_SESSION['form_data']);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites by Kim D.</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
    <style>
            <?php include "NonSession_CSS/login_style.css" ?>
            <?php include "navbar.css" ?>
            <?php include "toggle_navbar.css" ?>
    </style>
</head>
<body>
        <header class="header">

        <div class="logointro">
        <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
        </div>
        <a href ="index.php" id="quote">Precious Suites</a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="rooms.php">Rooms</a>
            <a href="booking.php">Booking</a>
            <a href="contactus.php">Contact Us</a>
            <a href="#" class="btn" onclick="toggleMenu()">Log In / Sign Up</a>

            <div class="sub-menu-wrap" id="subMenu">
                <div class="sub-menu">
                    <div class="user-info">
                        <center><h3>Welcome!</h3></center>
                    </div>
                    <hr>
                    <a href="login.php" class="sub-menu-link">
                        <p>Log In</p>
                        <span>></span>
                    </a>
                    <a href="signup.php" class="sub-menu-link">
                        <p>Sign Up</p>
                        <span>></span>
                    </a>
                </div>
            </div>
        </nav>
        </header>
    <div class="container">
        <h2>Sign Up</h2>
        <em style="color: red;"><?php echo $alert; ?></em>
        <form action="signup-process.php" method="post" id="signup" novalidate>
            <input type="text" id="fname" name="fname" placeholder="Full Name" value="<?php echo $fname; ?>" required>
            <div class="birthdate-container">
                <input type="text" id="bday" value="Birthdate:" readonly>
                <input type="date" id="bdate" name="bdate" placeholder="Birth Date" value="<?php echo $bdate; ?>" required>
            </div>
            <input type="email" id="email" name="email" placeholder="Email" value="<?php echo $email; ?>" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repeat Password" required>
            <div class="tacbox">
                <input id="checkbox" type="checkbox" name="checkbox" onclick="openPopup()"/>
                <label for="checkbox"> I agree to these <a href="#" onclick="openPopup()">Terms and Conditions</a>.</label>
            </div>
            <button type="submit">Sign Up</button>
        </form>
        <p>Already have an Account? <a href="login.php">Log in</a></p>
    </div>
    <div class ="popup" id="popup"> 
                <p>
                <h4>Terms and Conditions</h4>
                These terms govern your use of our online booking platform. <br>
                By accessing or using this system, you agree to these terms. <br>
                If not, please refrain from using our services.<br>
                <hr>
                <h4>Booking System Usage</h4>
                You must be at least 16 years old or have the authority to book for others. <br>
                Please provide accurate information to avoid booking cancellations.<br>
                <hr>
                <h4>Booking Confirmation and Payment</h4>
                We accept Gcash and in-person payments. <br>
                For Payment by Counter, you’ll need to settle your bill upon arrival, <br>
                though online payment may be required to hold your booking. <br>
                Follow Gcash’s terms for any Gcash payments.<br>
                <hr>
                <h4>Cancellation and Rescheduling</h4>
                Cancellation policies vary by booking type and may <br>
                include fees for late cancellations or no-shows.<br>
                <hr>
                <h4>Email Notifications</h4>
                You consent to receive booking updates via email. <br>
                Please check your inbox, including spam folders, <br>
                for important notifications.<br>
                <hr>
                <h4>Privacy</h4>
                We handle personal information per our Privacy Policy, using it solely <br>
                to manage bookings and improve services. We do not share data with <br>
                third parties without consent, except as required by law.<br>
                <hr>
                <h4>User Responsibilities</h4>
                Use our system lawfully and avoid activities that may disrupt services. <br>
                Unauthorized access attempts are prohibited.<br>
                <hr>
                <h4>Changes to Terms</h4>
                We may update these terms anytime; continued use implies acceptance. <br>
                These terms are governed by Philippine law. <br>
                Disputes will be settled in local courts.<br>
                </p>
                <button type="button" onclick ="closePopup()">Back</button>
            </div>
      </div>
    <script src="NonSession_JS/signup.js"></script>
    <script src="s_navbar.js"></script>
</body>
</html>