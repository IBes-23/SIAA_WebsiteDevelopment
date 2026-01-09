<?php
session_start();
$invalid = "";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["email"]) && isset($_POST["password"])) {
        $email = trim($_POST["email"]);
        $password = trim($_POST["password"]);

        // Hardcoded credentials for admin (replace with database query in production)
        if ($email === "admin@gmail.com" && $password === "admin123") {
            // Set session variables
            $_SESSION["is_admin"] = true;
            $_SESSION["email"] = $email;

            // Redirect to the admin login page for re-authentication
            header("Location: admin_login.php");
            exit();
        } else {
            // Database query for regular user login
            $mysqli = require __DIR__ . "/database.php";

            $stmt = $mysqli->prepare("SELECT * FROM login_tbl WHERE email = ?");
            $stmt->bind_param("s", $_POST["email"]);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if ($user) {
                // Compare plaintext password
                if ($_POST["password"] === $user['password']) {
                    // Check if email is verified
                    if ($user["email_verified"] === "Yes") {
                        // Set session variables for successful login
                        $_SESSION["user_id"] = $user["user_id"];
                        header("Location: s_homepage.php");
                        exit;
                    } else {
                        echo "<script>
                            alert('Account not verified! Please verify your email.');
                            document.location.href = 'email_verification.php';
                            </script>";
                        exit;
                    }
                } else {
                    $invalid = "Invalid Password";
                }
            } else {
                $invalid = "Invalid Email";
            }
        }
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
        <h2>Login</h2>
        <em style="color: red;"><?php echo $invalid; ?></em>
        <form method="POST">
            <input type="email" id="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
        <button>Login</button>
        </form>
        <p>Don't have an account? <a href="signup.php">Sign up</a></p>
    </div>
    <script src="s_navbar.js"></script>
</body>
</html>