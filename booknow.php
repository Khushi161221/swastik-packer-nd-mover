<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load Composer's autoloader (if using Composer)


// OR if you're using PHPMailer manually (without Composer)
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';
require 'PHPMailer/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'matricsmartdeveloper@gmail.com'; // Your Gmail
        $mail->Password   = 'jnwx iryo svfe prwa';    // Gmail App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom('matricsmartdeveloper@gmail.com', 'Website Contact Form');
        $mail->addAddress('matricsmartdeveloper@gmail.com'); // Recipient address

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Message from Website Contact Form';
        $mail->Body    = "
            <h2>New Inquiry</h2>
            <p><strong>Name:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Message:</strong><br>{$message}</p>
        ";

          $mail->send();

        // Redirect to thank you page
        header("Location: thankyou.html");
        exit();

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
