<?php
// Handle password reset using token
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($token) || empty($password) || empty($confirm_password)) {
        echo "<p style='color: red;'>All fields are required.</p>";
        exit;
    }
    if (strlen($password) < 6) {
        echo "<p style='color: red;'>Password must be at least 6 characters.</p>";
        exit;
    }
    if ($password !== $confirm_password) {
        echo "<p style='color: red;'>Passwords do not match.</p>";
        exit;
    }

    // Look up token
    $stmt = $conn->prepare("SELECT user_id, expiry FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        echo "<p style='color: red;'>Invalid or expired token.</p>";
        exit;
    }
    $row = $result->fetch_assoc();
    $stmt->close();

    if (strtotime($row['expiry']) < time()) {
        echo "<p style='color: red;'>This token has expired.</p>";
        exit;
    }

    $user_id = (int)$row['user_id'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Update password
    $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt2->bind_param("si", $hashed_password, $user_id);
    $stmt2->execute();
    $stmt2->close();

    // Invalidate tokens for this user
    $stmt3 = $conn->prepare("DELETE FROM password_resets WHERE user_id = ?");
    $stmt3->bind_param("i", $user_id);
    $stmt3->execute();
    $stmt3->close();

    echo "<p style='color: green;'>Password updated successfully. <a href='../frontend/login.html'>Login</a></p>";
}

$conn->close();
?>



