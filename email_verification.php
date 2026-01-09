<?php

$invalid = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mysqli = require __DIR__ . "/database.php";

    $stmt = $mysqli->prepare("SELECT * FROM login_tbl WHERE email = ?");
    $stmt->bind_param("s", $_POST["email"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Check if a user was found and verification code matches
    if ($user && $_POST["verification_code"] === $user['verification_code']) {
        // Mark email as verified
        $updateStmt = $mysqli->prepare("UPDATE login_tbl SET email_verified = 'Yes' WHERE email = ? AND verification_code = ?");
        $updateStmt->bind_param("ss", $_POST["email"], $_POST["verification_code"]);
        $updateStmt->execute();

        if ($updateStmt->affected_rows > 0) {
            $invalid = "Your email has been verified. You can now log in.";
        } else {
            $invalid = "Wrong verification code. Please try again.";
        }

        $updateStmt->close();

        echo "<script> 
                alert('Account verified!');
                document.location.href = 'login.php'; 
              </script>";
        exit;
    } else {
        $invalid = "Invalid email or verification code.";
    }
}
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
        <h2>Email verification</h2>
        <em style="color: red;"><?php echo $invalid; ?></em>
        <form method="POST">
            <input type="text" placeholder="Email" name="email" required>
            <input type="text" name="verification_code" placeholder="Enter verification code" required />
            <button type="submit" name="verify_email" value="Verify Email">Verify</button>
        </form>
        <p>Don't have an account? <a href="signup.php">Sign up</a></p>
        <p>Check your Spam :></p>
    </div>
    <script src="s_navbar.js"></script>
</body>
</html>