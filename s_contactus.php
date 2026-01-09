<?php
session_start();

if (isset($_SESSION["user_id"])) {
    
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = "SELECT * FROM login_tbl
            WHERE user_id = {$_SESSION["user_id"]}";
            
    $result = $mysqli->query($sql);
    
    $user = $result->fetch_assoc();
    
} else {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <!-- add or change the css name in accordance to css file name -->
<title>Precious Suites</title>

<style>
<?php include "contactus.css"?>
<?php include "navbar.css" ?>
<?php include "Session_CSS/s_navbar.css" ?>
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
                <a href="s_homepage.php">Home</a>
                <a href="s_rooms.php">Rooms</a>
                <a href="s_booking.php">Booking</a>
                <a href="s_contactus.php">Contact Us</a>
                <a href="#" class="btn" onclick="toggleMenu()">Profile</a>

               <div class="sub-menu-wrap" id="subMenu">
                    <div class="sub-menu">
                        <div class="user-info">
                            <?php if (isset($user)): ?>
                                <center><h3>Hello! <?= htmlspecialchars($user["fname"]) ?></h3></center>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <a href="profile.php" class="sub-menu-link">
                            <p>View Profile</p>
                            <span>></span>
                        </a>
                        <a href="reservation.php" class="sub-menu-link">
                            <p>Check Reservation</p>
                            <span>></span>
                        </a>
                        <a href="pendingrequest.php" class="sub-menu-link">
                            <p>Check Request</p>
                            <span>></span>
                        </a>
                        <a href="makereviews.php" class="sub-menu-link">
                            <p>Rate your stay</p>
                            <span>></span>
                        </a>
                        <a href="logout.php" class="sub-menu-link">
                            <p>Log Out</p>
                            <span>></span>
                        </a>
                    </div>
                </div>
            </nav>
         </header>



<div class = "contactbackground">

<div class = "intouch">
<label id = "contactlab">Contact Us</label>
<p id = " condisc">Got any questions? Reach out to us for assistance or inquiries.</p>
</div>


         <div class="contact-form">
    <label class="contact-label">Get in touch</label>
    <form id="contact" action="mail.php" method="POST">
        
        <label for="fullName">Full Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($user["fname"]) ?>" readonly>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>" readonly>
        
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" required>

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required style="resize: none;"></textarea>

        <button type="submit" name="send" id="contact-submit">Submit</button>
    </form>
</div>

         <div class="info">
    <label class="labeltag">Address</label>
    <p>LAVALAV Residences, Zone 6 Cusipag Street, 
        Barangay Linao East, Tuguegarao City, Cagayan</p>
    <br><br>

    <label class="labeltag">Contact Number</label>
    <p>Mobile Number: 0966 760 7153</p>
    <br><br>

    <label class="labeltag">Email</label>
    <p>kmbrlydngcn1@gmail.com</p>
    <br><br>
    
    <div class="fb-container">

        <a href="https://www.facebook.com/profile.php?id=61560680863835" target="_blank">
            <img src="facebookicon.png" id="fbicon" alt="Facebook Icon">
        </a>
    </div>

 
</div>

</div>

<script src="s_navbar.js"></script>
</body>
</html>
