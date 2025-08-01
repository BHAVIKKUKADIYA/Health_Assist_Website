<?php
include 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $phone = htmlspecialchars($_POST['phone']);
  $message = htmlspecialchars($_POST['message']);

  // Save to database
  $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, message) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("ssss", $name, $email, $phone, $message);
  $stmt->execute();
  $stmt->close();

  // Send Email
  $to = "kukadiyabhavik07@gmail.com";
  $subject = "New Contact Message from $name";
  $body = "You have received a new message from your website contact form:\n\n"
        . "Name: $name\n"
        . "Email: $email\n"
        . "Phone: $phone\n"
        . "Message:\n$message";

  $headers = "From: $email\r\n";
  $headers .= "Reply-To: $email\r\n";

  mail($to, $subject, $body, $headers);

  echo "<script>
    alert('Thank you $name, your message has been sent!');
    window.location.href = 'contact.php';
  </script>";
  exit();
}
?>
