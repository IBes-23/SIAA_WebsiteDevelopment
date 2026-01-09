<?php
session_start();

if (!empty($_SESSION["admin_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    $admin_id = $_SESSION["admin_id"];
    
    $sql = "SELECT * FROM admintbl WHERE admin_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $admin_id); 
    $stmt->execute();
    
    // Fetch the result
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    $user_id = $_GET['id'];

// Delete the user from the database
    mysqli_query($mysqli, "DELETE FROM login_tbl WHERE user_id=$user_id");

    // Redirect to the users page after deletion
    header("Location: admin_users.php");

    } else {
        // Optional: Handle no results or query failure
        if (!$result) {
            error_log("Query failed: " . $mysqli->error); // Log the error for debugging
        }
    }
?>