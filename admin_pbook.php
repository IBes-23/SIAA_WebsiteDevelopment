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
    
    $result = mysqli_query($mysqli, "SELECT * FROM pastbooking_tbl ORDER BY user_id DESC");

    } else {
        // Optional: Handle no results or query failure
        if (!$result) {
            error_log("Query failed: " . $mysqli->error); // Log the error for debugging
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
	<h2>Previous Bookings</h2>
	<table width='80%' border=0>
		<tr bgcolor='#DDDDDD'>
            <td><strong>User ID</strong></td>
            <td><strong>Booking ID</strong></td>
			<td><strong>Full Name</strong></td>
			<td><strong>Room Selected</strong></td>
            <td><strong>Check-in</strong></td>
            <td><strong>Check-out</strong></td>
			<td><strong>Reviews</strong></td>
            
		</tr>
		<?php
		if ($result->num_rows > 0) {
		while ($res = mysqli_fetch_assoc($result)) {
            echo "<tr>";
			echo "<td>".$res['user_id']."</td>";	
            echo "<td>".$res['booking_id']."</td>";	
			echo "<td>".$res['fname']."</td>";	
			echo "<td>".$res['room_selected']."</td>";
            echo "<td>".$res['checkin']."</td>";	
            echo "<td>".$res['checkout']."</td>";	
			echo "<td>".$res['reviews']."</td>";	
            echo "</tr>";
        }
        } else {
            echo "<tr><td colspan='4'>No previous bookings yet.</td></tr>";
        }	
		?>
	</table>
    </div>
</body>
</html>

</body>
</html>
