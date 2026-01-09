<?php
session_start();
include('database.php');

$alert = "";

// Input validations
if (empty($_POST["fname"])) {
    $alert = "Name is required";
} elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
    $alert = "Valid email is required";
} elseif (strlen($_POST["password"]) < 8) {
    $alert = "Password must be at least 8 characters";
} elseif (!preg_match("/[a-z]/i", $_POST["password"])) {
    $alert = "Password must contain at least one letter";
} elseif (!preg_match("/[0-9]/", $_POST["password"])) {
    $alert = "Password must contain at least one number";
} elseif ($_POST["password"] !== $_POST["password_confirmation"]) {
    $alert = "Passwords must match";
} elseif (empty($_POST["checkbox"])) {
    $alert = "You must agree to the terms and conditions.";
}

if (!empty($alert)) {
    $_SESSION['form_data'] = $_POST;
    header("Location: signup.php?alert=" . urlencode($alert));
    exit;
}

// Database connection
$mysqli = require __DIR__ . "/database.php";

$email = $_POST["email"];
$fname = $_POST["fname"];

// Check if email already exists
$emailCheckSql = "SELECT email FROM login_tbl WHERE email = ?";
$stmt = $mysqli->prepare($emailCheckSql);

if (!$stmt) {
    die("SQL error: " . $mysqli->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $alert = "Email is already taken. Please choose another one.";
    $_SESSION['form_data'] = $_POST;
    header("Location: signup.php?alert=" . urlencode($alert));
    exit;
}

$stmt->close();

// PHPMailer setup
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

try {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'precioussuitesupp@gmail.com';
    $mail->Password = 'qcjcpdcqwlihshkp';
    $mail->SMTPSecure = 'ssl';
    $mail->Port = 465;

    $mail->setFrom('precioussuitesupp@gmail.com', 'Precious Suites');
    $mail->addAddress($email, $fname);
    $mail->isHTML(true);

    $verification_code = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

    $mail->Subject = 'Email verification';
    $mail->Body = '<p>Your verification code is: <b style="font-size: 30px;">' . $verification_code . '</b></p>';

    $mail->send();

    // Insert user data into the database
    $sql = "INSERT INTO login_tbl (fname, bdate, email, password, verification_code, email_verified)
            VALUES (?, ?, ?, ?, ?, ?)";
            
    $stmt = $mysqli->stmt_init();

    if (!$stmt->prepare($sql)) {
        die("SQL error: " . $mysqli->error);
    }

    $email_verified = "No"; // default value

    $stmt->bind_param(
        "ssssss",
        $_POST["fname"],
        $_POST["bdate"],
        $_POST["email"],
        $_POST["password"],
        $verification_code,
        $email_verified
    );

    if ($stmt->execute()) {
        header("Location: email_verification.php");
        exit;
    }

} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
} catch (mysqli_sql_exception $e) {
    die("Database error: " . $e->getMessage());
}
