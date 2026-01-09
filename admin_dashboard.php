<?php
session_start();

if (!empty($_SESSION["admin_id"])) {
    $mysqli = require __DIR__ . "/database.php";
    $admin_id = $_SESSION["admin_id"];
    
    $sql = "SELECT * FROM admintbl WHERE admin_id = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $admin_id); 
    $stmt->execute();
    
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    $sql2 = "SELECT checkin, checkout, fname, room_selected FROM booking_tbl";
    $result = $mysqli->query($sql2);

    $bookings = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $bookings[] = [
                'checkin' => $row['checkin'],
                'checkout' => $row['checkout'],
                'fname' => $row['fname'],
                'room_selected' => $row['room_selected']
            ];
        }
    }

    if (!$user) {
        header("Location: login.php");
        exit;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="images/fav-icon.png">
    <script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
    <title>Precious Suites</title>
    <style>
        <?php include "dashboard.css"?>
        <?php include "dashboard_calendar.css" ?>
    </style>
</head>
<body>

<div class="wrapper">
        <div class="sidebar">
            <center><a href="admin_dashboard.php" style="text-decoration: none;"><img src="pictures/logo.png" alt="PreciousSuites Logo" width="100px" href="admin_dashboard.php"></center>
            <br>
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


    <div class="container">
        <div class="calendar">
            <div class="header">
                <div class="month">December 2024</div>
                <div class="btns">
                    <div class="btn today">Today</div>
                    <div class="btn prev">&lt;=</div>
                    <div class="btn next">=&gt;</div>
                </div>
            </div>
            <div class="weekdays">
                <div class="weekday">Sun</div>
                <div class="weekday">Mon</div>
                <div class="weekday">Tue</div>
                <div class="weekday">Wed</div>
                <div class="weekday">Thu</div>
                <div class="weekday">Fri</div>
                <div class="weekday">Sat</div>
            </div>
            <div class="days"></div>
        </div>
        <div id="booking-details" class="booking-details" style="display: none;"></div>
    </div>

    <div class="popup" id="popup" style="display: none;">
        <div class="popup-content">
            <div id="popup-booking-details"></div>
            <br>
            <center><button type="button" onclick="closePopup()">Back</button></center>
        </div>
    </div>



    
    <script>
        const bookings = <?php echo json_encode($bookings); ?>;

        function parseDate(dateStr) {
            const [year, month, day] = dateStr.split('-');
            return new Date(year, month - 1, day);
        }

        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();

        function renderCalendar(month, year) {
            const daysContainer = document.querySelector('.days');
            const monthDisplay = document.querySelector('.month');
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            
            monthDisplay.textContent = `${monthNames[month]} ${year}`;
            daysContainer.innerHTML = '';

            // Create empty slots for days before the first of the month
            for (let i = 0; i < firstDay.getDay(); i++) {
                daysContainer.appendChild(document.createElement('div')).classList.add('day', 'empty');
            }

            // Generate days of the month
            for (let day = 1; day <= lastDay.getDate(); day++) {
                const dayCell = document.createElement('div');
                dayCell.classList.add('day');
                dayCell.textContent = day; // Show day number
                const currentDate = new Date(year, month, day);
                
                // Find bookings for the specific day
                const dayBookings = bookings.filter(booking => {
                    const checkinDate = parseDate(booking.checkin);
                    const checkoutDate = parseDate(booking.checkout);
                    return currentDate.getTime() === checkinDate.getTime() || currentDate.getTime() === checkoutDate.getTime();
                });

                // Display the number of bookings instead of client names
                if (dayBookings.length > 0) {
                    const bookingCount = document.createElement('div');
                    bookingCount.classList.add('booking-count');
                    bookingCount.textContent = `${dayBookings.length} booking(s) for this day`;
                    dayCell.appendChild(bookingCount);
                    
                    // Open popup when clicking on the day
                    dayCell.addEventListener('click', () => {
                        console.log("Clicked date:", currentDate.toISOString().split("T")[0]);
                        console.log("Bookings for this day:", dayBookings);

                        if (dayBookings.length > 0) {
                            showBookingDetails(dayBookings);
                        } else {
                            alert("No bookings found for this date.");
                        }
                    });
                }

                daysContainer.appendChild(dayCell);
            }
        }


        function showBookingDetails(bookings) {
            const detailsWidget = document.getElementById("popup-booking-details"); // Use correct ID
            detailsWidget.innerHTML = "<center><h3>Booking Details</h3></center><br>"; // Reset content

            if (bookings.length === 0) {
                detailsWidget.innerHTML += "<p>No bookings for this date.</p>";
            } else {
                bookings.forEach(booking => {
                    detailsWidget.innerHTML += `
                        <p><strong>Name:</strong> ${booking.fname}</p>
                        <p><strong>Room:</strong> ${booking.room_selected}</p>
                        <p><strong>Check-in:</strong> ${booking.checkin}</p>
                        <p><strong>Check-out:</strong> ${booking.checkout}</p>
                        <br>
                        <hr>
                        <br>
                    `;
                });
            }

            console.log("Popup should now be visible.");
            document.getElementById("popup").style.display = "block"; // Ensure popup is shown
        }

        function closePopup() {
            document.getElementById("popup").style.display = "none"; // Hide popup
        }









        document.querySelector('.btn.prev').addEventListener('click', () => changeMonth(-1));
        document.querySelector('.btn.next').addEventListener('click', () => changeMonth(1));
        document.querySelector('.btn.today').addEventListener('click', () => {
            currentDate = new Date();
            currentMonth = currentDate.getMonth();
            currentYear = currentDate.getFullYear();
            renderCalendar(currentMonth, currentYear);
        });

        function changeMonth(offset) {
            currentMonth += offset;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            } else if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            renderCalendar(currentMonth, currentYear);
        }

        renderCalendar(currentMonth, currentYear);
    </script>
</body>
</html>
