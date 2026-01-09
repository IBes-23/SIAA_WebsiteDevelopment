<?php
// Include the database connection file
include("database.php");

// Check if the ID is set in the URL
if (isset($_GET['id'])) {
    // Sanitize the input to prevent SQL injection
    $id = intval($_GET['id']);
    
    // Delete query
    $sql = "DELETE FROM booking_tbl WHERE user_id = ?";
    $stmt = $mysqli->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Redirect back to admin_cbook.php with a success message
            header("Location: admin_cbook.php?message=RecordDeleted");
        } else {
            // Redirect with an error message if no rows were deleted
            header("Location: admin_cbook.php?error=RecordNotFound");
        }
        $stmt->close();
    } else {
        // Redirect with a database error
        header("Location: admin_cbook.php?error=QueryFailed");
    }
} else {
    // Redirect with an error message if ID is not set
    header("Location: admin_cbook.php?error=InvalidID");
}
exit;
