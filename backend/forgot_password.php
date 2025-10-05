<?php
// Handle forgot password - generate token and store
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color: red;'>Please enter a valid email.</p>";
        exit;
    }

    // Find user
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        echo "<p style='color: red;'>If this email exists, a reset link has been sent.</p>";
        exit;
    }
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    $stmt->close();

    // Generate token
    $token = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', time() + 3600); // 1 hour

    // Ensure table exists (fallback)
    $conn->query("CREATE TABLE IF NOT EXISTS password_resets (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT, token VARCHAR(255) UNIQUE NOT NULL, expiry DATETIME NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");

    // Store token
    $stmt2 = $conn->prepare("INSERT INTO password_resets (user_id, token, expiry) VALUES (?, ?, ?)");
    $stmt2->bind_param("iss", $user_id, $token, $expiry);
    $stmt2->execute();
    $stmt2->close();

    $reset_link = "../frontend/reset_password.php?token=" . urlencode($token);

    // If SMTP configured, send email here. For now, display link.
    echo "<p style='color: green;'>If this email exists, a reset link has been generated.</p>";
    echo "<p>Reset Link: <a href='$reset_link'>$reset_link</a></p>";
    echo "<p><a href='../frontend/login.html'>Back to Login</a></p>";
}

$conn->close();
?>



