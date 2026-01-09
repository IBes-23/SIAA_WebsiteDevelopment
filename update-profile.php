<?php
session_start();

$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Check if the user is logged in
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }

    // Include the database connection file
    $mysqli = require __DIR__ . "/database.php";
    
    // Get the current user's ID from the session
    $user_id = $_SESSION["user_id"];

    // Prepare the SQL statement for updating user details
    $stmt = $mysqli->prepare("UPDATE login_tbl SET email = ?, password = ? WHERE user_id = ?");
    $stmt->bind_param("ssi", $_POST["email"], $_POST["password"], $user_id);

    // Execute the query
    if ($stmt->execute()) {
        // Redirect to a confirmation page or reload the profile page
        header("Location: profile.php");
        exit;
    } else {
        $is_invalid = true;
    }
}
?>