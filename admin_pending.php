<?php

session_start();

if (!empty($_SESSION["admin_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    $admin_id = $_SESSION["admin_id"];
    
    // Retrieve admin details
    $sql = "SELECT * FROM admintbl WHERE admin_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $admin_id); 
    $stmt->execute();
    
    // Fetch the result for admin
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Retrieve pending bookings
    $sql2 = "SELECT * FROM pendingbooking_tbl ORDER BY user_id DESC";
    $stmt2 = $mysqli->prepare($sql2);
    $stmt2->execute();
    
    $result2 = $stmt2->get_result();
} else {
    echo "Admin not logged in.";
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
        <center><a href="admin_dashboard.php" style="text-decoration: none;"><img src="pictures/logo.png" alt="PreciousSuites Logo" width="100px" ></center>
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
    <h2>Pending Request for Booking</h2>
    <table width='80%' border=0>
        <tr bgcolor='#DDDDDD'>
            <td><strong>Full Name</strong></td>
            <td><strong>Check-in</strong></td>
            <td><strong>Check-in time</strong></td>
            <td><strong>Check-out</strong></td>
            <td><strong>Check-out time</strong></td>
            <td><strong>Room Selected</strong></td>
            <td><strong>Payment Method</strong></td>
            <td><strong>Request</strong></td>
            <td><strong>Downpayment</strong></td>
            <td><strong>Balance</strong></td>
            <td><strong>Status</strong></td>
            <td colspan="2"><strong>Command</strong></td>
        </tr>
        <?php
        // Fetch and display pending bookings
        if ($result2->num_rows > 0) {
            while ($res = $result2->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($res['fname']) . "</td>";    
                echo "<td>" . htmlspecialchars($res['checkin']) . "</td>";    
                echo "<td>" . htmlspecialchars($res['checkin_time']) . "</td>";
                echo "<td>" . htmlspecialchars($res['checkout']) . "</td>";    
                echo "<td>" . htmlspecialchars($res['checkout_time']) . "</td>";    
                echo "<td>" . htmlspecialchars($res['room_selected']) . "</td>";    
                echo "<td>" . htmlspecialchars($res['payment_method']) . "</td>";
                echo "<td>" . htmlspecialchars($res['request']) . "</td>";    
                echo "<td>";
                if (!empty($res['downpayment'])) {
                    echo "<a href='uploads/" . htmlspecialchars($res['downpayment']) . "' target='_blank'>";
                    echo "<img src='uploads/" . htmlspecialchars($res['downpayment']) . "' width='100' title='" . htmlspecialchars($res['downpayment']) . "'>";
                    echo "</a>";
                } else {
                    echo "No image uploaded";
                }
                echo "</td>";
                echo "<td>" . htmlspecialchars($res['balance']) . "</td>";
                echo "<td>" . htmlspecialchars($res['status']) . "</td>";        
                echo "<td><a href=\"approve.php?id=" . $res['user_id'] . "\">Approve</a></td>";
                echo "<td><a href='#' onclick=\"confirmDecline(" . $res['user_id'] . ")\">Decline</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='12'>No pending bookings found.</td></tr>";
        }
        ?>
    </table>
</div>

<script>
function confirmDecline(userId) {
    var reason = prompt("Please enter the reason for declining this booking:");
    
    if (reason !== null && reason.trim() !== "") {
        window.location.href = "decline.php?id=" + userId + "&reason=" + encodeURIComponent(reason);
    } else {
        alert("Decline reason is required.");
    }
}
</script>

</body>
</html>
