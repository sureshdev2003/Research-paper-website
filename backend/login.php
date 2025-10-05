<?php
// User login script for Research Paper Submission & Review System
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_or_email = trim($_POST['username_or_email']);
    $password = $_POST['password'];

    // Validation
    if (empty($username_or_email) || empty($password)) {
        echo "<p style='color: red;'>Username/Email and password are required.</p>";
        exit;
    }

    // Find user by username or email
    $stmt = $conn->prepare("SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $username, $email, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Login successful, start session
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            // Redirect based on role
            if ($role == 'admin') {
                header("Location: ../frontend/admin_dashboard.php");
            } elseif ($role == 'reviewer') {
                header("Location: ../frontend/reviewer_dashboard.php");
            } else {
                header("Location: ../frontend/author_dashboard.php");
            }
            exit;
        } else {
            echo "<p style='color: red;'>Invalid password.</p>";
        }
    } else {
        echo "<p style='color: red;'>User not found.</p>";
    }

    $stmt->close();
}

$conn->close();
?>