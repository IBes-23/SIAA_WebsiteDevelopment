<?php
// Include the database connection file
include("database.php");

// Check if the 'id' parameter is set in the URL and is not empty
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Retrieve the 'id' parameter
    $room_id = $_GET['id']; // room_id is a varchar, so we keep it as a string

    // Check if the room exists before attempting to delete
    $check_query = "SELECT * FROM rooms_tbl WHERE room_id = ?";
    $stmt = $mysqli->prepare($check_query);
    $stmt->bind_param("s", $room_id);  // Use "s" for string binding
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Room exists, proceed to delete
        $delete_query = "DELETE FROM rooms_tbl WHERE room_id = ?";
        $delete_stmt = $mysqli->prepare($delete_query);
        $delete_stmt->bind_param("s", $room_id); // Use "s" for string binding

        if ($delete_stmt->execute()) {
            // If the deletion is successful
            echo "<script>alert('Room deleted successfully.'); window.location.href='admin_room.php';</script>";
        } else {
            // If there's an error
            echo "<script>alert('Error deleting room: " . $mysqli->error . "'); window.location.href='admin_room.php';</script>";
        }
    } else {
        // Room ID not found
        echo "<script>alert('Room not found.'); window.location.href='admin_room.php';</script>";
    }
} else {
    // Invalid or missing 'id' parameter
    echo "<script>alert('Invalid request.'); window.location.href='admin_room.php';</script>";
}

// Close the database connection
$mysqli->close();
?>