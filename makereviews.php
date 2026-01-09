<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";

// Fetch all past bookings for the user
$sql = "SELECT * FROM pastbooking_tbl WHERE user_id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
$bookings = $result->fetch_all(MYSQLI_ASSOC);

// Fetch user details
$sql2 = "SELECT * FROM login_tbl WHERE user_id = ?";
$stmt2 = $mysqli->prepare($sql2);
$stmt2->bind_param("i", $_SESSION["user_id"]);
$stmt2->execute();
$result2 = $stmt2->get_result();
$login = $result2->fetch_assoc();

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit']) && isset($_POST['reviews']) && isset($_POST['booking_id'])) {
    $reviews = $mysqli->real_escape_string($_POST['reviews']);
    $booking_id = intval($_POST['booking_id']);

    // List of banned words
    $banned_words = ["fuck you", "fuck", "putangina", "tangina", "bobo"];

    // Check for profanity
    foreach ($banned_words as $word) {
        if (stripos($reviews, $word) !== false) {
            echo "<script>alert('Your review contains inappropriate language. Please revise.');</script>";
            echo "<script>window.location.href='makereviews.php';</script>";
            exit;
        }
    }

    // Check if a review already exists for this booking
    $sql_check = "SELECT reviews FROM pastbooking_tbl WHERE booking_id = ? AND user_id = ?";
    $stmt_check = $mysqli->prepare($sql_check);
    $stmt_check->bind_param("ii", $booking_id, $_SESSION["user_id"]);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    $booking = $result_check->fetch_assoc();

    if (!empty($booking['reviews'])) {
        echo "<script>alert('You have already submitted a review for this booking.');</script>";
        echo "<script>window.location.href='makereviews.php';</script>";
        exit;
    }

    // Update review
    $sql3 = "UPDATE pastbooking_tbl SET reviews = ? WHERE booking_id = ? AND user_id = ?";
    $stmt3 = $mysqli->prepare($sql3);
    $stmt3->bind_param("sii", $reviews, $booking_id, $_SESSION["user_id"]);

    if ($stmt3->execute()) {
        echo "<script>alert('Review submitted successfully.'); window.location.href='makereviews.php';</script>";
    } else {
        echo "<script>alert('Error submitting review.'); window.location.href='makereviews.php';</script>";
    }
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
        <?php include "navbar.css"; ?>
        <?php include "Session_CSS/profile.css"; ?>
        <?php include "Session_CSS/s_navbar.css"; ?>
    </style>
</head>
<body>
<header class="header">
    <div class="logointro">
        <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
    </div>
    <a href="s_homepage.php" id="quote">Precious Suites</a>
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
                <a href="profile.php" class="sub-menu-link"><p>View Profile</p><span>></span></a>
                <a href="reservation.php" class="sub-menu-link"><p>Check Reservation</p><span>></span></a>
                <a href="pendingrequest.php" class="sub-menu-link"><p>Check Request</p><span>></span></a>
                <a href="makereviews.php" class="sub-menu-link"><p>Rate your stay</p><span>></span></a>
                <a href="logout.php" class="sub-menu-link"><p>Log Out</p><span>></span></a>
            </div>
        </div>
    </nav>
</header>

<div class="profile-container">
    <?php if (!empty($bookings)): ?>
        <br>
        <br>
        
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <br>
        <div class="row col-lg-8 border rounded mx-auto mt-5 p-2 shadow-lg">
            <div class="col-md-8">
                <div class="h2">Give us some feedback!</div>
                <?php foreach ($bookings as $booking): ?>
                    <table class="table table-striped">
                        <tr><th colspan="2">Booking Details for: <?= htmlspecialchars($login['fname']) ?> || Booking ID: <?= htmlspecialchars($booking['booking_id']) ?></th></tr>
                        <tr><th>Room Selected:</th><td><?= ucfirst(htmlspecialchars($booking['room_selected'])) ?></td></tr>
                        <tr><th>Check-in Date:</th><td><?= ucfirst(htmlspecialchars($booking['checkin'])) ?></td></tr>
                        <tr><th>Check-out Date:</th><td><?= ucfirst(htmlspecialchars($booking['checkout'])) ?></td></tr>
                        <form action="" method="post">
                            <tr>
                                <th>Reviews:</th>
                                <td>
                                    <textarea name="reviews" rows="4" cols="50" <?= !empty($booking['reviews']) ? 'readonly' : '' ?>><?= htmlspecialchars($booking['reviews']) ?></textarea>
                                    <?php if (empty($booking['reviews'])): ?>
                                        <input type="hidden" name="booking_id" value="<?= htmlspecialchars($booking['booking_id']) ?>">
                                        <br><button type="submit" name="submit">Submit</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </form>
                    </table>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center alert alert-danger">There are no previous bookings</div>
        <a href="s_booking.php" class="btn" style="text-decoration: none; color: #398D8D;">Book Now?</a>
    <?php endif; ?>
</div>

<script src="s_navbar.js"></script>
</body>
</html>
