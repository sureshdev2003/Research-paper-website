<?php
// Delete User script for admin
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit;
}

$user_id = $_GET['id'];

if ($user_id == $_SESSION['user_id']) {
    echo "<p style='color: red;'>You cannot delete your own account.</p>";
    echo "<p><a href='manage_users.php'>Back to Manage Users</a></p>";
    exit;
}

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);

if ($stmt->execute()) {
    echo "<p style='color: green;'>User deleted successfully.</p>";
} else {
    echo "<p style='color: red;'>Error deleting user: " . $stmt->error . "</p>";
}

echo "<p><a href='manage_users.php'>Back to Manage Users</a></p>";

$stmt->close();
$conn->close();
?>