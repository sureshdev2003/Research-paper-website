<?php
session_start();
include '../backend/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="login.html">Login</a></li>
        </ul>
    </nav>
    <main>
        <h2>Forgot Password</h2>
        <p>Enter your registered email to receive a password reset link.</p>
        <form action="../backend/forgot_password.php" method="post">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required title="Enter the email you used to register">
            <input type="submit" value="Send Reset Link">
        </form>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>



