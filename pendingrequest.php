<?php
session_start();

if (isset($_SESSION["user_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    
    // First query: Fetch user booking data
    $sql = "SELECT * FROM pendingbooking_tbl WHERE user_id = {$_SESSION["user_id"]}";
    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();

    // Second query: Fetch user login data (like fname)
    $sql2 = "SELECT * FROM login_tbl WHERE user_id = {$_SESSION["user_id"]}";
    $result2 = $mysqli->query($sql2);
    $login = $result2->fetch_assoc(); 

    // Handling file upload
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if ($_FILES["image"]["error"] == 4) {
            echo "<script> alert('Image Does Not Exist'); </script>";
        } else {
            $fileName = $_FILES["image"]["name"];
            $fileSize = $_FILES["image"]["size"];
            $tmpName = $_FILES["image"]["tmp_name"];

            $validImageExtension = ['jpg', 'jpeg', 'png'];
            $imageExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            if (!in_array($imageExtension, $validImageExtension)) {
                echo "<script> alert('Invalid Image Extension'); </script>";
            } else {
                $newImageName = uniqid() . '.' . $imageExtension;
                move_uploaded_file($tmpName, 'uploads/' . $newImageName);

                // Insert the image file name into the downpayment column
                $query = "UPDATE pendingbooking_tbl SET downpayment = '$newImageName' WHERE user_id = {$_SESSION["user_id"]}";
                if (mysqli_query($mysqli, $query)) {
                    echo "<script> alert('Successfully Added'); document.location.href = 'pendingrequest.php'; </script>";
                } else {
                    echo "<script> alert('Error uploading image'); </script>";
                }
            }
        }
    }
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
    <link rel="icon" type="images/x-icon" href="logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
                        <?php if (isset($login)): ?>
                            <center><h3>Hello! <?= htmlspecialchars($login["fname"]) ?></h3></center>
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
        <?php if (!empty($user)): ?>
            <div class="row col-lg-8 border rounded mx-auto mt-5 p-2 shadow-lg">
                <div class="col-md-8">
                <br><br>
                    <div class="h2">Check Booking Request</div>
                    <table class="table table-striped">
                        <tr><th colspan="2">Reservation Request Details for: <?= htmlspecialchars($user['fname']) ?></th></tr>
                        <tr><th>Check-in:</th><td><?= htmlspecialchars($user['checkin']) ?> || <?= htmlspecialchars($user['checkin_time']) ?></td></tr>
                        <tr><th>Check-out:</th><td><?= htmlspecialchars($user['checkout']) ?> || <?= htmlspecialchars($user['checkout_time']) ?></td></tr>
                        <tr><th>Room Selected:</th><td><?= ucfirst(htmlspecialchars($user['room_selected'])) ?></td></tr>
                        <tr><th>Payment Method:</th><td><?= ucfirst(htmlspecialchars($user['payment_method'])) ?></td></tr>
                        <tr><th>Request:</th><td><?= ucfirst(htmlspecialchars($user['request'])) ?></td></tr>
                        <tr><th>Total Balance:</th><td>₱<?= htmlspecialchars(number_format($user['balance'], 2)) ?></td></tr>
                    </table>
                    <form action="" method="post" enctype="multipart/form-data">
                        <table class="table">
                            <tr><th>Upload Proof of DP(₱1000):</th><td><input type="file" name="image" id="image" accept=".jpg, .jpeg, .png"><br><button type="submit" name="submit">Submit</button></td></tr>
                        </table>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center alert alert-danger">There is no request made</div>
            <a href="s_booking.php" class="btn" style="text-decoration: none; color: #398D8D;">Book Now?</a>
        <?php endif; ?>
    </div>
    <script src="s_navbar.js"></script>
</body>
</html>
