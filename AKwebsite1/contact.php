<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize form inputs
    $name    = htmlspecialchars(trim($_POST["name"]));
    $email   = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars(trim($_POST["message"]));

    // Validate inputs
    if (empty($name) || empty($email) || empty($message)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } else {
        // Receiver email address
        $to = "support@aksmartsolutions.com";  // Change this to your official email

        // Subject and message body
        $subject = "New Contact Form Submission from $name";
        $body = "You have received a new message from AK Smart Solutions website:\n\n";
        $body .= "Name: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message\n";

        // Email headers
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";

        // Attempt to send email
        if (mail($to, $subject, $body, $headers)) {
            $success = "Thank you, $name. Your message has been sent successfully!";
        } else {
            $error = "Sorry, something went wrong. Please try again later.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Form - AK Smart Solutions</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <section class="section">
    <h2>Contact Form</h2>
    <?php if (!empty($error)) : ?>
      <p style="color: red;"><?php echo $error; ?></p>
    <?php elseif (!empty($success)) : ?>
      <p style="color: green;"><?php echo $success; ?></p>
    <?php endif; ?>

    <form action="contact.php" method="POST" class="contact-form">
      <input type="text" name="name" placeholder="Your Name" value="<?php echo isset($name) ? $name : ''; ?>" required>
      <input type="email" name="email" placeholder="Your Email" value="<?php echo isset($email) ? $email : ''; ?>" required>
      <textarea name="message" placeholder="Your Message" required><?php echo isset($message) ? $message : ''; ?></textarea>
      <button type="submit">Send Message</button>
    </form>

    <p class="small">Or email us directly at <a href="mailto:support@aksmartsolutions.com">support@aksmartsolutions.com</a></p>
    <p><a href="index.html">← Back to Home</a></p>
  </section>
</body>
</html>
