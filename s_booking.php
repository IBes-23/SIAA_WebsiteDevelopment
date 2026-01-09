<?php
session_start();

$alert = "";

if (isset($_SESSION["user_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    
    // Fetch user information
    $stmt = $mysqli->prepare("SELECT * FROM login_tbl WHERE user_id = ?");
    $stmt->bind_param("i", $_SESSION["user_id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Fetch available rooms
    $room_sql = "SELECT room_id, price FROM rooms_tbl WHERE room_status = 'Available'";
    $room_result = $mysqli->query($room_sql);

    $rooms = [];
    while ($row = $room_result->fetch_assoc()) {
        $rooms[] = [
            'room_id' => $row['room_id'],
            'price'   => $row['price']
        ];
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
            
            $checkin_date = $_POST["checkin"];
            $checkout_date = $_POST["checkout"];
            $checkin_datetime = $checkin_date . ' ' . $_POST["checkin_time"];
            $checkout_datetime = $checkout_date . ' ' . $_POST["checkout_time"];

            $checkin_time = strtotime($checkin_datetime);
            $checkout_time = strtotime($checkout_datetime);

            // Calculate the total number of hours
            $total_hours = ($checkout_time - $checkin_time) / 3600; // Convert seconds to hours
            
            if ($checkin_date === $checkout_date) {
                // Same-day booking: charge full price
                $price = $room_price;
            } else {
                // Calculate full nights and remaining hours
                $full_nights = floor($total_hours / 24); // Full nights (24 hours)
                $remaining_hours = $total_hours % 24;

                // Calculate the price
                $price = $full_nights * $room_price;

                // If there are remaining hours, calculate the price for those
                if ($remaining_hours > 0) {
                    $price += ($remaining_hours / 12) * ($room_price / 2); // Price for partial night
                }
            }

            $sql2 = "INSERT INTO pendingbooking_tbl (user_id, fname, checkin, checkin_time, checkout, checkout_time, room_selected, payment_method, balance, request)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $mysqli->stmt_init();

            if (!$stmt->prepare($sql2)) {
                die("SQL error: " . $mysqli->error);
            }

            // Bind the parameters
            $stmt->bind_param("isssssssss",
                $user['user_id'],
                $user['fname'],
                $_POST["checkin"],
                $_POST["checkin_time"],
                $_POST["checkout"],
                $_POST["checkout_time"],
                $_POST["rooms"],
                $_POST['payment'],
                $price,
                $request
            );

            try {
                if ($stmt->execute()) {
                    echo "<script>
                            alert('Booking has been successfully added! Wait for confirmation.');
                            window.location.href = 'pendingrequest.php';
                          </script>";
                    exit;
                } else {
                    $alert = "Failed to add booking.";
                }
            } catch (mysqli_sql_exception $e) {
                die("Database error: " . $e->getMessage());
            }
        }
    }
} else {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Precious Suites by Kim D.</title>
        <link rel="icon" type="images/x-icon" href="logo.png"> <!-- change the logo.png to file name -->
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!--change to font that will be used-->
        <link rel="shortcut icon" href="images/fav-icon.png"/>
        <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
        <!-- add or change the css name in accordance to css file name -->
        <style>
            <?php include "Session_CSS/booking.css" ?>
            <?php include "navbar.css" ?>
            <?php include "Session_CSS/s_navbar.css" ?>
            <?php include "toggle_navbar.css" ?>
         </style>

    </head>
    
    <body>
      <!--header-->
        <header class="header">

         <div class="logointro">
            <img src="pictures/logo.png" alt="PreciousSuites Logo" width="55px">
         </div>
            <a href ="index.php" id="quote">Precious Suites</a>
            <nav class="navbar">
                <a href="s_homepage.php">Home</a>
                <a href="s_rooms.php">Rooms</a>
                <a href="s_booking.php">Booking</a>
                <a href="s_contactus.php">Contact Us</a>
                <a href="#" class="btn" onclick="toggleMenu()">Profile</a>

               <div class="sub-menu-wrap" id="subMenu">
                    <div class="sub-menu">
                        <div class="user-info">
                            <?php if (isset($user)): ?>
                                <center><h3>Hello! <?= htmlspecialchars($user["fname"]) ?></h3></center>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <a href="profile.php" class="sub-menu-link">
                            <p>View Profile</p>
                            <span>></span>
                        </a>
                        <a href="reservation.php" class="sub-menu-link">
                            <p>Check Reservation</p>
                            <span>></span>
                        </a>
                        <a href="pendingrequest.php" class="sub-menu-link">
                            <p>Check Request</p>
                            <span>></span>
                        </a>
                        <a href="makereviews.php" class="sub-menu-link">
                            <p>Rate your stay</p>
                            <span>></span>
                        </a>
                        <a href="logout.php" class="sub-menu-link">
                            <p>Log Out</p>
                            <span>></span>
                        </a>
                    </div>
                </div>
            </nav>
         </header>
            <!-- Main wrapper for the calendar application -->
    <div class="wrapper">
        <div class="container-calendar">
            <div id="left">
            <form method="post">
                <h1>Booking</h1>
                <em style="color: red;"><?php echo $alert; ?></em>
                <div id="event-section">
                    <h3>Check In</h3>
                    <input type="date" id="checkin" name="checkin" value="<?= isset($_POST['checkin']) ? htmlspecialchars($_POST['checkin']) : '' ?>">
                    <input type="time" id="checkin_time" name="checkin_time" value="<?= isset($_POST['checkin_time']) ? htmlspecialchars($_POST['checkin_time']) : '' ?>">

                    <h3>Check Out</h3>
                    <input type="date" id="checkout" name="checkout" value="<?= isset($_POST['checkout']) ? htmlspecialchars($_POST['checkout']) : '' ?>">
                    <input type="time" id="checkout_time" name="checkout_time" value="<?= isset($_POST['checkout_time']) ? htmlspecialchars($_POST['checkout_time']) : '' ?>">

                    <select name="rooms" id="rooms">
                        <option value="">Choose your Room</option>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= htmlspecialchars($room['room_id']) ?>" 
                                <?= (isset($_POST['rooms']) && $_POST['rooms'] == $room['room_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars(ucwords($room['room_id'])) ?> || <?= htmlspecialchars(number_format($room['price'], 2)) ?>/night
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="payment" id="payment">
                        <option value="">Choose Payment Method</option>
                        <option value="gcash" <?= (isset($_POST['payment']) && $_POST['payment'] == 'gcash') ? 'selected' : '' ?>>GCash</option>
                        <option value="cash" <?= (isset($_POST['payment']) && $_POST['payment'] == 'cash') ? 'selected' : '' ?>>Cash</option>
                    </select>

                    <input type="text" id="request" name="request" placeholder="Any special request?" value="<?= isset($_POST['request']) ? htmlspecialchars($_POST['request']) : '' ?>">
                    <button type="submit">Request Booking</button>
                </div>
            </form>
                <div id="reminder-section">
                    <h3>For Downpayment</h3>
                    Please proceed to your profile and click "Payment"
                    send proof of payment through GCash (If applicable)
                    and the reference number should be seen.
                    <br>
                    *For your request to be approved, downpayment should be done first*
                    <ul id="reminderList">
                        <li data-event-id="1">
                            <strong>For Downpayment</strong>
                            
                        </li>
                    </ul>
                </div>
            </div>
            <div id="right">
                <h3 id="monthAndYear"></h3>
                <div class="button-container-calendar">
                    <button id="previous"
                            onclick="previous()">
                        ‹
                    </button>
                    <button id="next"
                            onclick="next()">
                        ›
                    </button>
                </div>
                <table class="table-calendar"
                    id="calendar"
                    data-lang="en">
                    <thead id="thead-month"></thead>
                    <tbody id="calendar-body"></tbody>
                </table>
                <div class="footer-container-calendar">
                    <label for="month">Jump To: </label>
                    <select id="month" onchange="jump()">
                        <option value=0>Jan</option>
                        <option value=1>Feb</option>
                        <option value=2>Mar</option>
                        <option value=3>Apr</option>
                        <option value=4>May</option>
                        <option value=5>Jun</option>
                        <option value=6>Jul</option>
                        <option value=7>Aug</option>
                        <option value=8>Sep</option>
                        <option value=9>Oct</option>
                        <option value=10>Nov</option>
                        <option value=11>Dec</option>
                    </select>
                    <select id="year" onchange="jump()"></select>
                </div>
                
            </div>
        </div>
    </div>
    <script src="Session_JS/script.js"></script>
    <script src="s_navbar.js"></script>
    <script src="checkdate.js"></script>
    </body>
</html>