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
    
    $alert ="";

$room_sql = "SELECT room_id, price FROM rooms_tbl WHERE room_status = 'Inactive'";
$room_result = $mysqli->query($room_sql);

$rooms = [];
while ($row = $room_result->fetch_assoc()) {
    $rooms[] = [
        'room_id' => $row['room_id'],
        'price'   => $row['price']
    ];
}
        
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['fname'])) {
    $full_name = $_POST['fname'];
    $status = "Approved";
    $stmt = $mysqli->prepare("SELECT * FROM login_tbl WHERE LOWER(fname) = LOWER(?)");
    $stmt->bind_param("s", $full_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $user_id = $user['user_id'];
    } else {
        // User not found, handle the error
        die('User not found.');
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Form validation
        if (empty($_POST["checkin"])) {
            $alert = "Check-in date is required.";
        } elseif (empty($_POST["checkin_time"])) {
            $alert = "Check-in time is required.";
        } elseif (empty($_POST["checkout"])) {
            $alert = "Check-out date is required.";
        } elseif (empty($_POST["checkout_time"])) {
            $alert = "Check-out time is required.";
        } elseif (empty($_POST["rooms"])) {
            $alert = "Room selection is required.";
        } elseif (empty($_POST["payment"])) {
            $alert = "Payment method is required.";
        } else {
    $request = empty($_POST["request"]) ? "None" : $_POST["request"];
    $room_id = $_POST["rooms"];
    $room_price = 0;
    foreach ($rooms as $room) {
        if ($room['room_id'] == $room_id) {
            $room_price = $room['price'];
            break;
        }
    }

            $checkin_datetime = $_POST["checkin"] . ' ' . $_POST["checkin_time"];
            $checkout_datetime = $_POST["checkout"] . ' ' . $_POST["checkout_time"];

            $checkin_time = strtotime($checkin_datetime);
            $checkout_time = strtotime($checkout_datetime);

            // Calculate the total number of hours
            $total_hours = ($checkout_time - $checkin_time) / 3600; // Convert seconds to hours

            // Calculate full nights and remaining hours
            $full_nights = floor($total_hours / 24); // Full nights (24 hours)
            $remaining_hours = $total_hours % 24;

            // Calculate the price
            $price = $full_nights * $room_price;

            // If there are remaining hours, calculate the price for those
            if ($remaining_hours > 0) {
                $price += ($remaining_hours / 12) * ($room_price / 2); // Price for partial night
            }

            // Insert booking data directly into booking_tbl
            $sql2 = "INSERT INTO booking_tbl (user_id, fname, checkin, checkin_time, checkout, checkout_time, room_selected, payment_method, balance, request, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $mysqli->stmt_init();

            if (!$stmt->prepare($sql2)) {
                die("SQL error: " . $mysqli->error);
            }

            // Bind the parameters for inserting into booking_tbl
            $stmt->bind_param("issssssssss",
                $user_id,           // User ID from login_tbl (integer)
                $user['fname'],     // User full name (string)
                $_POST["checkin"],  // Check-in date (string)
                $_POST["checkin_time"], // Check-in time (string)
                $_POST["checkout"], // Check-out date (string)
                $_POST["checkout_time"], // Check-out time (string)
                $_POST["rooms"],    // Room ID selected (string)
                $_POST['payment'],  // Payment method (string)
                $price,             // Balance/price (float or string)
                $request,           // Special request (string)
                $status             // Status (string)
            );

            if ($stmt->execute()) {
                $alert = "Booking successfully made!";
                // Redirect to admin_cbook.php
                header("Location: admin_cbook.php");
                exit; // Stop script execution after redirect
            } else {
                die("Error inserting booking: " . $stmt->error);
            }
        }
    }
}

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
        <?php include "dashboard.css"?>
        <?php include "admin_booking.css" ?>
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <center><a href="admin_dashboard.php" style="text-decoration: none;"><img src="pictures/logo.png" alt="PreciousSuites Logo" width="100px"></center>
            <h2>Dashboard</h2>
            <ul>
                <li><a href="admin_dashboard.php"><i class="far fa-calendar"></i> Calendar</a></li>
                <li><a href="admin_pending.php"><i class="fas fa-user"></i> Pending Booking</a></li>
                <li><a href="admin_cbook.php"><i class="fas fa-user"></i> Current Booking</a></li>
                <li><a href="admin_pbook.php"><i class="fas fa-user"></i> Past Booking</a></li>
                <li><a href="admin_users.php"><i class="fas fa-user"></i> All Users</a></li>
                <li><a href="admin_room.php"><i class="fas fa-door-open"></i> All Rooms</a></li>
                <li><a href="admin_booking.php"><i class="fas fa-book"></i> Create Booking</a></li>
                <li><a href="admin_logout.php"><i class="fas fa-book"></i> Log Out</a></li>
            </ul>
        </div>
    </div>

    <div class="profile-container"> 
    <form method="POST">
        <div class="row col-lg-8 border rounded mx-auto mt-5 p-2 shadow-lg">
            <div class="col-md-8">
                <div class="h2">Make reservation</div>
                <em style="color: red;"><?php echo $alert; ?></em>
                <table class="table table-striped">
                    <tr>
                        <th>Full Name:</th>
                        <td><input type="text" id="fname" name="fname" value="<?= isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : '' ?>"></td>
                    </tr>

                    <tr>
                        <th>Check In:</th>
                        <td>
                            <input type="date" id="checkin" name="checkin" value="<?= isset($_POST['checkin']) ? htmlspecialchars($_POST['checkin']) : '' ?>">
                            <input type="time" id="checkin_time" name="checkin_time" value="<?= isset($_POST['checkin_time']) ? htmlspecialchars($_POST['checkin_time']) : '' ?>">
                        </td>
                    </tr>

                    <tr>
                        <th>Check Out:</th>
                        <td>
                            <input type="date" id="checkout" name="checkout" value="<?= isset($_POST['checkout']) ? htmlspecialchars($_POST['checkout']) : '' ?>">
                            <input type="time" id="checkout_time" name="checkout_time" value="<?= isset($_POST['checkout_time']) ? htmlspecialchars($_POST['checkout_time']) : '' ?>">
                        </td>
                    </tr>

                    <tr>
                        <th>Choose Your Room:</th>
                        <td>
                        <select name="rooms" id="rooms">
                            <option value="">Choose your Room</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?= htmlspecialchars($room['room_id']) ?>" 
                                    <?= (isset($_POST['rooms']) && $_POST['rooms'] == $room['room_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($room['room_id']) ?> || <?= htmlspecialchars(number_format($room['price'], 2)) ?>/night
                                </option>
                            <?php endforeach; ?>
                        </select>
                        </td>
                    </tr>

                    <tr>
                        <th>Payment Method:</th>
                        <td>
                            <select name="payment" id="payment">
                                <option value="">Choose Payment Method</option>
                                <option value="gcash" <?= (isset($_POST['payment']) && $_POST['payment'] == 'gcash') ? 'selected' : '' ?>>GCash</option>
                                <option value="cash" <?= (isset($_POST['payment']) && $_POST['payment'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <th>Special Request:</th>
                        <td><input type="text" id="request" name="request" placeholder="Any special request?" value="<?= isset($_POST['request']) ? htmlspecialchars($_POST['request']) : '' ?>"></td>
                    </tr>

                    <tr>
                        <td colspan="2"><button type="submit">Book</button></td>
                    </tr>
                </table>
            </div>
        </div>
    </form>
</div>


    <script src="Session_JS/script.js"></script>
    <script src="s_navbar.js"></script>
    <script src="checkdate.js"></script>
</body>
</html>
