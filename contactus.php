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
</style>

<style>
<?php include "NonSession_CSS/index.css" ?>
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



<div class = "contactbackground">

<div class = "intouch">
<label id = "contactlab">Contact Us</label>
<p id = " condisc">Got any questions? Reach out to us for assistance or inquiries.</p>
</div>


         <div class="contact-form">
    <label class="contact-label">Get in touch</label>
    <form>
        <label for="fullName">Full Name</label>
        <input type="text" id="fullName" name="fullName" required>
        
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required>
        
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="4" required style="resize: none;"></textarea>
        
        <button type="submit">Submit</button>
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
