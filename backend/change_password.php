<?php
// Change password for logged-in users
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../frontend/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $user_id = (int)$_SESSION['user_id'];
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        echo "<p style='color: red;'>All fields are required.</p>";
        exit;
    }
    if (strlen($new_password) < 6) {
        echo "<p style='color: red;'>New password must be at least 6 characters.</p>";
        exit;
    }
    if ($new_password !== $confirm_password) {
        echo "<p style='color: red;'>New passwords do not match.</p>";
        exit;
    }

    // Get current hash
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    if ($stmt->fetch()) {
        $stmt->close();
        if (!password_verify($current_password, $hashed_password)) {
            echo "<p style='color: red;'>Current password is incorrect.</p>";
            exit;
        }

        $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt2 = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt2->bind_param("si", $new_hashed, $user_id);
        $stmt2->execute();
        $stmt2->close();

        echo "<p style='color: green;'>Password updated successfully. <a href='../frontend/" . ($_SESSION['role'] === 'admin' ? "admin_dashboard.php" : ($_SESSION['role'] === 'reviewer' ? "reviewer_dashboard.php" : "author_dashboard.php")) . "'>Return to Dashboard</a></p>";
    } else {
        $stmt->close();
        echo "<p style='color: red;'>User not found.</p>";
    }
}

$conn->close();
?>



