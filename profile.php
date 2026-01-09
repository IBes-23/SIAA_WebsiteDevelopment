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
<html lang="en">
<head>
<meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites by Kim D.</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
<style>
            <?php include "navbar.css" ?>
            <?php include "Session_CSS/profile.css" ?>
            <?php include "Session_CSS/s_navbar.css" ?>
    </style>
</head>
<body>
    <header class="header">
        <div class="logointro">
            <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
        </div>
            <a href ="s_homepage.php" id="quote">Precious Suites</a>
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
        <div class="profile-container"> 
            <?php if(!empty($user)):?>
                <div class="row col-lg-8 border rounded mx-auto mt-5 p-2 shadow-lg">
                            <div class="col-md-8">
                                <div class="h2">User Profile</div>
                                <form action="update-profile.php" method="post" id="profileForm">
                                    <table class="table table-striped">
                                        <tr><th colspan="2">User Details: 000<?=htmlspecialchars($user['user_id'])?></th></tr>
                                        <tr><th>Full name:</th><td><?=htmlspecialchars($user['fname'])?></td></tr>
                                        <tr><th>Birthday:</th><td><?=htmlspecialchars($user['bdate'])?></td></tr>
                                        <tr><th>Email:</th><td><input type="email" id="email" name="email" readonly="readonly" value="<?=htmlspecialchars($user['email'])?>"></td></tr>
                                        <tr><th>Password:</th><td><input type="password" id="password" name="password" readonly="readonly" value="<?=htmlspecialchars($user['password'])?>"><input type="checkbox" id="showPassword"> Show Password</td></tr>
                                    </table>
                                    <!-- Edit and Update buttons -->
                                    <a href="#" class="btn" style="text-decoration: none; color: #398D8D;" onclick="toggleEdit()">Edit</a>
                                    <button type="submit" class="update-link" id="updateBtn" disabled>Update</button>
                                </form>
                                </div>
                            </div>
                    <?php else:?>
                        <div class="text-center alert alert-danger">That profile was not found</div>
                        <a href="index.php">
                            <button class="btn btn-primary m-4">Home</button>
                        </a>
                    <?php endif;?>
        </div>
    <script src="Session_JS/profile.js"></script>
    <script src="s_navbar.js"></script>
</body>
</html>