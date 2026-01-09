<?php
// Include the database connection file
include("database.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_id = $_POST['room_id'];
    $room_available = $_POST['room_available'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $bed_type = $_POST['bed_type'];
    $room_description = $_POST['room_description'];
    $room_status = $_POST['room_status'];

    // Update query
    $update_query = "UPDATE rooms_tbl SET room_available = ?, price = ?, capacity = ?, bed_type = ?, room_description = ?, room_status = ? WHERE room_id = ?";
    $stmt = $mysqli->prepare($update_query);
    $stmt->bind_param("sisssss", $room_available, $price, $capacity, $bed_type, $room_description, $room_status, $room_id);

    if ($stmt->execute()) {
        echo "<script>alert('Room updated successfully.'); window.location.href='admin_room.php';</script>";
    } else {
        echo "<script>alert('Error updating room: " . $mysqli->error . "'); window.location.href='admin_room.php';</script>";
    }

    $stmt->close();
    $mysqli->close();
}
?>
