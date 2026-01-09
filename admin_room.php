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
    
    $result = mysqli_query($mysqli, "SELECT * FROM rooms_tbl ORDER BY room_id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form inputs
    $room_id = $_POST['room_id'];
    $room_available = $_POST['room_available'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $bed_type = $_POST['bed_type'];
    $room_description = $_POST['room_description'];

    // Check if room_id already exists
    $check_query = "SELECT room_id FROM rooms_tbl WHERE room_id = '$room_id'";
    $check_result = mysqli_query($mysqli, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Room ID already exists. Please use a unique Room ID.');</script>";
    } else {
        // Insert new room
        $insert_query = "INSERT INTO rooms_tbl (room_id, room_available, price, capacity, bed_type, room_description) 
                         VALUES ('$room_id', '$room_available', '$price', '$capacity', '$bed_type', '$room_description')";

        if (mysqli_query($mysqli, $insert_query)) {
            echo "<script>alert('New room added successfully.'); window.location.href = 'admin_room.php';</script>";
        } else {
            echo "<script>alert('Error adding room: " . mysqli_error($mysqli) . "');</script>";
        }
    }
}

    } else {
        // Optional: Handle no results or query failure
        if (!$result) {
            error_log("Query failed: " . $mysqli->error); // Log the error for debugging
        }
    }

$result = mysqli_query($mysqli, "SELECT * FROM rooms_tbl ORDER BY room_id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form inputs
    $room_id = $_POST['room_id'];
    $room_available = $_POST['room_available'];
    $price = $_POST['price'];
    $capacity = $_POST['capacity'];
    $bed_type = $_POST['bed_type'];
    $room_description = $_POST['room_description'];

    // Check if room_id already exists
    $check_query = "SELECT room_id FROM rooms_tbl WHERE room_id = '$room_id'";
    $check_result = mysqli_query($mysqli, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo "<script>alert('Room ID already exists. Please use a unique Room ID.');</script>";
    } else {
        // Insert new room
        $insert_query = "INSERT INTO rooms_tbl (room_id, room_available, price, capacity, bed_type, room_description) 
                         VALUES ('$room_id', '$room_available', '$price', '$capacity', '$bed_type', '$room_description')";

        if (mysqli_query($mysqli, $insert_query)) {
            echo "<script>alert('New room added successfully.'); window.location.href = 'admin_room.php';</script>";
        } else {
            echo "<script>alert('Error adding room: " . mysqli_error($mysqli) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="images/fav-icon.png">
    <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
    <title>Precious Suites</title>

    <style>
        <?php include "admin_navbar.css"?>
        <?php include "admin_pending.css"?>
    </style>

</head>
<body>
<div class="wrapper">
        <div class="sidebar">
            <center><a href="admin_dashboard.php" style="text-decoration: none;"><img src="pictures/logo.png" alt="PreciousSuites Logo" width="100px" href="admin_dashboard.php"></center>
            <h2 href="admin_dashboard.php">Dashboard</h2></a>
            <ul>
                <li><a href="admin_dashboard.php"><i class="far fa-calendar"></i> Calendar</a></li>
                <li><a href="admin_pending.php"><i class="fas fa-user"></i> Pending Booking</a></li>
                <li><a href="admin_cbook.php"><i class="fas fa-user"></i> Current Booking</a></li>
                <li><a href="admin_pbook.php"><i class="fas fa-user"></i> Past Booking</a></li>
                <li><a href="admin_users.php"><i class="fas fa-user"></i> All Users</a></li>
                <li><a href="admin_room.php"><i class="fas fa-door-open"></i>All Rooms</a></li>
                <li><a href="admin_booking.php"><i class="fas fa-book"></i>Create Booking</a></li>
                <li><a href="admin_logout.php"><i class="fas fa-book"></i>Log Out</a></li>
            </ul>
        </div>
    </div>

    <div class="fortable">
    <h2>All rooms</h2>
    <table width='80%' border=0>
        <tr bgcolor='#DDDDDD'>
            <td><strong>Room ID</strong></td>
            <td><strong>Room Available</strong></td>
            <td><strong>Price</strong></td>
            <td><strong>Capacity</strong></td>
            <td><strong>Bed type</strong></td>
            <td><strong>Room Description</strong></td>
            <td><strong>Room Status</strong></td>
            <td colspan="2"><strong>Command</strong></td>
        </tr>
        <?php while ($res = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <form action="editroom.php" method="POST">
                <td>
                    <input type="text" name="room_id" value="<?= htmlspecialchars($res['room_id']) ?>" readonly>
                </td>
                <td>
                    <input type="text" name="room_available" value="<?= htmlspecialchars($res['room_available']) ?>">
                </td>
                <td>
                    <input type="number" name="price" value="<?= htmlspecialchars($res['price']) ?>">
                </td>
                <td>
                    <input type="text" name="capacity" value="<?= htmlspecialchars($res['capacity']) ?>">
                </td>
                <td>
                    <input type="text" name="bed_type" value="<?= htmlspecialchars($res['bed_type']) ?>">
                </td>
                <td>
                    <input type="text" name="room_description" value="<?= htmlspecialchars($res['room_description']) ?>">
                </td>
                <td>
                    <input type="text" name="room_status" value="<?= htmlspecialchars($res['room_status']) ?>">
                </td>
                <td>
                    <button type="submit">Update</button>
                </td>
                <td>
                    <a href="deleteroom.php?id=<?= $res['room_id'] ?>" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                </td>
            </form>
        </tr>
    <?php } ?>
    </table>
    </div>

    <div class="form-add-room">
        <h2>Add New Room</h2>
        <form action="" method="POST">
            <label for="room_available">Room ID:</label><br>
            <input type="text" id="room_id" name="room_id" required><br>

            <label for="room_available">Room Available:</label><br>
            <input type="text" id="room_available" name="room_available" required><br>

            <label for="price">Price:</label><br>
            <input type="number" id="price" name="price" required><br>

            <label for="capacity">Capacity:</label><br>
            <input type="text" id="capacity" name="capacity" required><br>

            <label for="bed_type">Bed Type:</label><br>
            <input type="text" id="bed_type" name="bed_type" required><br>

            <label for="room_description">Room Description:</label><br>
            <textarea id="room_description" name="room_description" rows="4" required></textarea><br>
            <button type="submit">Add Room</button>
        </form>
    </div>
</body>
</html>