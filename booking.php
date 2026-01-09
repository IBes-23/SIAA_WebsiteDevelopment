<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites by Kim D.</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <!-- add or change the css name in accordance to css file name -->
        <style>
            <?php include "NonSession_CSS/index.css" ?>
            <?php include "navbar.css" ?>
            <?php include "toggle_navbar.css" ?>
            <?php include "nonbooking.css" ?>
         </style>

    </head>
    
    <body>
      <!--header-->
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
            <p>You're just one click away from your next unforgettable getaway!<br>
            Sign up now to book your perfect escape!</p>
            <br>
            <span class="signup"><a href="signup.php" class="btn">Sign Up</a></span>
        </div>




    
         <script src="s_navbar.js"></script>
    </body>
</html>