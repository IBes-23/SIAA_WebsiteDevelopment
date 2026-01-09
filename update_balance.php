<?php
session_start();

if (!empty($_SESSION["admin_id"])) {
    // Connect to the database
    $mysqli = require __DIR__ . "/database.php";

    // Check if form data is submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['balance'], $_POST['user_id'])) {
        $balance = $_POST['balance'];
        $user_id = $_POST['user_id'];

        // Sanitize the inputs to prevent SQL injection
        $balance = $mysqli->real_escape_string($balance);
        $user_id = $mysqli->real_escape_string($user_id);

        // Update the balance in the database
        $sql = "UPDATE booking_tbl SET balance = ? WHERE user_id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("di", $balance, $user_id); // 'd' for double (float), 'i' for integer

        if ($stmt->execute()) {
            // Redirect back to the admin page with a success message
            header("Location: admin_cbook.php?status=success");
            exit();
        } else {
            // Handle error if update fails
            error_log("Error updating balance: " . $mysqli->error);
            echo "Error updating balance. Please try again.";
        }
    } else {
        echo "Invalid request.";
    }
} else {
    // Handle if admin is not logged in
    echo "Unauthorized access.";
}
?>
