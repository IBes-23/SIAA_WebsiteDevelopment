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

// Check if an ID and reason are provided
if (isset($_GET['id']) && isset($_GET['reason'])) {
    $user_id = intval($_GET['id']);
    $decline_reason = htmlspecialchars($_GET['reason'], ENT_QUOTES, 'UTF-8');

    // Fetch user email and name
    $email_query = "SELECT fname, email FROM login_tbl WHERE user_id = ?";
    $stmt = $mysqli->prepare($email_query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $email_result = $stmt->get_result();

    if ($email_result->num_rows > 0) {
        $email_row = $email_result->fetch_assoc();
        $user_email = $email_row['email'];
        $customer_name = $email_row['fname'];

        // Delete booking request
        $delete_query = "DELETE FROM pendingbooking_tbl WHERE user_id = ?";
        $stmt_delete = $mysqli->prepare($delete_query);
        $stmt_delete->bind_param("i", $user_id);

        if ($stmt_delete->execute()) {
            // Send email notification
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
                $mail->addAddress($user_email);

                // Email Content
                $mail->isHTML(true);
                $mail->Subject = 'Booking Request Update: Unable to Confirm Your Booking';
                $mail->Body = "<p>Dear {$customer_name},</p>
                                <p>Thank you for considering Precious Suites for your stay. Unfortunately, we regret to inform you that we are unable to confirm your booking request due to the following reason:</p>
                                <p><strong>{$decline_reason}</strong></p>
                                <p>We sincerely apologize for any inconvenience this may have caused and appreciate your understanding.</p>
                                <p>For further inquiries, feel free to contact us at precioussuitesupp@gmail.com.</p>
                                <p>Best regards,</p>
                                <p>Customer Service Team<br>Precious Suites</p>";

                $mail->send();

                echo "<script>
                        alert('Booking request declined and email sent successfully!');
                        window.location.href = 'admin_pending.php';
                      </script>";
            } catch (Exception $e) {
                echo "<script>
                        alert('Booking request declined but email could not be sent. Error: {$mail->ErrorInfo}');
                        window.location.href = 'admin_pending.php';
                      </script>";
            }
        } else {
            echo "Error deleting booking request: " . $mysqli->error;
        }
    } else {
        echo "Error fetching user details: " . $mysqli->error;
    }
} else {
    echo "Invalid request. No ID or reason provided.";
}

// Close database connection
$mysqli->close();
?>
