<?php
include 'includes/auth.php';
include 'includes/db.php';
require __DIR__ . '/../vendor/autoload.php'; // Composer autoload

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $reply = $_POST['reply'];

    // Save reply to database with timestamp
    $stmt = $conn->prepare("UPDATE feedback SET reply = ?, reply_timestamp = NOW() WHERE id = ?");
    $stmt->bind_param("si", $reply, $id);
    $stmt->execute();
    $stmt->close();

    // Send reply email
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'kukadiyabhavik07@gmail.com'; // Replace with your Gmail
        $mail->Password = 'xbul wutv ysvb hiyj';   // Replace with your App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('kukadiyabhavik07@gmail.com', 'Health Assistant Admin');
        $mail->addAddress($email, $username);

        $mail->isHTML(true);
        $mail->Subject = 'Reply to Your Feedback';
        $mail->Body = "
            <p>Hi <strong>$username</strong>,</p>
            <p>$reply</p>
            <p>Regards,<br>Health Assistant Admin Team</p>
        ";

        $mail->send();
        header("Location: feedback.php?reply=success");
        exit;
    } catch (Exception $e) {
        echo "<div style='padding:20px; color:red; font-weight:bold;'>Mailer Error: " . htmlspecialchars($mail->ErrorInfo) . "</div>";
    }
}
?>
