<?php
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
            <?php } elseif ($_SESSION['role'] === 'reviewer') { ?>
                <li><a href="reviewer_dashboard.php">Dashboard</a></li>
            <?php } else { ?>
                <li><a href="author_dashboard.php">Dashboard</a></li>
            <?php } ?>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Change Password</h2>
        <form action="../backend/change_password.php" method="post">
            <label for="current_password">Current Password:</label>
            <input type="password" id="current_password" name="current_password" required>

            <label for="new_password">New Password:</label>
            <input type="password" id="new_password" name="new_password" required title="At least 6 characters">

            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>

            <input type="submit" value="Update Password">
        </form>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>



