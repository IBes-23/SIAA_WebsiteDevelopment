<?php
session_start();

// Check if an admin is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";

// Include PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Check if an ID is provided in the query string
if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Fetch booking data from pendingbooking_tbl
    $fetch_query = "SELECT * FROM pendingbooking_tbl WHERE user_id = $user_id";
    $result = mysqli_query($mysqli, $fetch_query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Insert the fetched data into booking_tbl
        $insert_query = "INSERT INTO booking_tbl (fname, checkin, checkin_time, checkout, checkout_time, room_selected, payment_method, request, user_id, status, balance)
                         VALUES (
                            '" . mysqli_real_escape_string($mysqli, $row['fname']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['checkin']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['checkin_time']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['checkout']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['checkout_time']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['room_selected']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['payment_method']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['request']) . "',
                            '" . mysqli_real_escape_string($mysqli, $row['user_id']) . "',
                            'Approved',
                            '" . mysqli_real_escape_string($mysqli, $row['balance']) . "'
                         )";

        if (mysqli_query($mysqli, $insert_query)) {
            // Delete the approved booking from pendingbooking_tbl
            $delete_query = "DELETE FROM pendingbooking_tbl WHERE user_id = $user_id";

            if (mysqli_query($mysqli, $delete_query)) {

                // Fetch user email and name from login_tbl
                $email_query = "SELECT email, fname FROM login_tbl WHERE user_id = $user_id";
                $email_result = mysqli_query($mysqli, $email_query);

                if ($email_result && mysqli_num_rows($email_result) > 0) {
                    $email_row = mysqli_fetch_assoc($email_result);
                    $user_email = $email_row['email'];
                    $user_name = $email_row['fname'];

                    // Fetch booking ID from booking_tbl
                    $booking_query = "SELECT booking_id, checkin, checkout, room_selected FROM booking_tbl WHERE user_id = $user_id ORDER BY booking_id DESC LIMIT 1";
                    $booking_result = mysqli_query($mysqli, $booking_query);

                    if ($booking_result && mysqli_num_rows($booking_result) > 0) {
                        $booking_row = mysqli_fetch_assoc($booking_result);

                        // Email details
                        $booking_id = $booking_row['booking_id'];
                        $checkin_date = $booking_row['checkin'];
                        $checkout_date = $booking_row['checkout'];
                        $room_type = $booking_row['room_selected'];

                        $mail = new PHPMailer(true);

                        try {
                            // Server settings
                            $mail->isSMTP();
                            $mail->Host = 'smtp.gmail.com';
                            $mail->SMTPAuth = true;
                            $mail->Username = 'precioussuitesupp@gmail.com'; // Your email
                            $mail->Password = 'qcjcpdcqwlihshkp';           // Your email app password
                            $mail->SMTPSecure = 'ssl';
                            $mail->Port = 465;

                            // Recipients
                            $mail->setFrom('precioussuitesupp@gmail.com', 'Precious Suites');
                            $mail->addAddress($user_email); // Customer's email address

                            // Content
                            $mail->isHTML(true);
                            $mail->Subject = 'Booking Confirmation: Welcome to Precious Suites!';
                            $mail->Body = "<p>Dear $user_name,</p>
                                           <p>Thank you for choosing Precious Suites for your stay! We are pleased to inform you that your booking has been successfully confirmed.</p>
                                           <p><strong>Booking Details:</strong></p>
                                           <p>Booking ID: $booking_id<br>
                                           Check-in Date: $checkin_date<br>
                                           Check-out Date: $checkout_date<br>
                                           Room Type: $room_type</p>
                                           <p>We look forward to providing you with a comfortable and memorable experience. Should you have any special requests or need further assistance, please feel free to contact us at precioussuitesupp@gmail.com.</p>
                                           <p>Warm regards,<br>Baby Metal<br>Customer Service Team<br>Precious Suites</p>";

                            $mail->send();

                            echo "<script>
                                    alert('Booking approved and email sent successfully!');
                                    window.location.href = 'admin_pending.php';
                                  </script>";
                        } catch (Exception $e) {
                            echo "<script>
                                    alert('Booking approved but email could not be sent. Error: {$mail->ErrorInfo}');
                                    window.location.href = 'admin_pending.php';
                                  </script>";
                        }
                    } else {
                        echo "Error fetching booking details: " . mysqli_error($mysqli);
                    }
                } else {
                    echo "Error fetching user email and name: " . mysqli_error($mysqli);
                }

            } else {
                echo "Error deleting data from pending table: " . mysqli_error($mysqli);
            }
        } else {
            echo "Error inserting data into booking table: " . mysqli_error($mysqli);
        }
    } else {
        echo "No record found for the provided ID.";
    }
} else {
    echo "Invalid request. No ID provided.";
}

// Close the database connection
mysqli_close($mysqli);
?>
