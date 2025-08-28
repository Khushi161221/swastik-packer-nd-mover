<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// PHPMailer load karo (agar composer use kar rahe ho)


// Agar direct PHPMailer folder use karna hai to uncomment karke apna path do
require 'phpmailer/Exception.php';
 require 'phpmailer/PHPMailer.php';
 require 'phpmailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname   = $_POST['fname'];
    $lname   = $_POST['lname'];
    $email   = $_POST['email'];
    $phone   = $_POST['phone'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'matricsmartdeveloper@gmail.com'; // Your email
        $mail->Password   = 'jnwx iryo svfe prwa'; // App password (not normal Gmail password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom('matricsmartdeveloper@gmail.com', 'Swastik Packers & Movers Website');
        $mail->addAddress('matricsmartdeveloper@gmail.com', 'Admin'); // Your receiving email
        $mail->addReplyTo($email, $fname . ' ' . $lname);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission - Swastik Packers & Movers";
        $mail->Body    = "
            <h2>New Message from Contact Form</h2>
            <p><strong>First Name:</strong> {$fname}</p>
            <p><strong>Last Name:</strong> {$lname}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Message:</strong> {$message}</p>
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
