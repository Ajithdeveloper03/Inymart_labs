<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = htmlspecialchars($_POST['name']);
    $email   = htmlspecialchars($_POST['email']);
    $phone   = htmlspecialchars($_POST['phone']);
    $message = htmlspecialchars($_POST['message']);

    $mail = new PHPMailer(true);

    try {
        // SMTP Configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'inymart@gmail.com';
    $mail->Password   = 'pylg qqpq drem zhej'; // Your App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    // Recipients
    // The 'setFrom' address MUST match the authenticated 'Username'
    $mail->setFrom('inymart@gmail.com', 'Inymartlabs Contact Form');
    $mail->addAddress('digitalmarketing@inymart.in');
     $mail->addAddress('hr@jobbycart.com');
      $mail->addAddress('inymartlabs@gmail.com');
        $mail->addReplyTo($email, $name);

        $mail->isHTML(true);
        $mail->Subject = "Popup Enquiry - Inymart Labs";

        $mail->Body = "
            <h2>New Popup Lead</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Requirement:</strong><br>$message</p>
        ";

        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $phone\nRequirement: $message";

        $mail->send();
        echo "success";

    } catch (Exception $e) {
        echo "error";
    }
}
?>
