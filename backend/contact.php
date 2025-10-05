<?php
// Simple contact form handler - prints message or could email admin if SMTP configured
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $errors = [];
    if (empty($name)) $errors[] = 'Name is required.';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (empty($subject)) $errors[] = 'Subject is required.';
    if (empty($message)) $errors[] = 'Message is required.';

    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color: red;'>$err</p>";
        }
        echo "<p><a href='../frontend/contact.php'>Go back</a></p>";
        exit;
    }

    // Here you can implement email sending (PHPMailer) if SMTP is configured
    echo "<p style='color: green;'>Thank you, $name. Your message has been received.</p>";
    echo "<p><a href='../frontend/index.html'>Return to Home</a></p>";
}
?>



