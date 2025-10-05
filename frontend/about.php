<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$role = $isLoggedIn ? $_SESSION['role'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="browse_papers.php">Browse Papers</a></li>
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if ($isLoggedIn && $role === 'admin') { ?>
                <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                <li><a href="../backend/logout.php">Logout</a></li>
            <?php } elseif ($isLoggedIn && $role === 'author') { ?>
                <li><a href="author_dashboard.php">Author Dashboard</a></li>
                <li><a href="../backend/logout.php">Logout</a></li>
            <?php } elseif ($isLoggedIn && $role === 'reviewer') { ?>
                <li><a href="reviewer_dashboard.php">Reviewer Dashboard</a></li>
                <li><a href="../backend/logout.php">Logout</a></li>
            <?php } else { ?>
                <li><a href="login.html">Login</a></li>
                <li><a href="register.html">Register</a></li>
            <?php } ?>
        </ul>
    </nav>
    <main>
        <div class="container">
            <h2>About Us</h2>
            <p>Our platform streamlines academic paper submission and peer review, providing a fair, transparent, and efficient workflow for authors, reviewers, and administrators.</p>
            <div class="dashboard">
                <div class="card">
                    <h3>Mission</h3>
                    <p>Empower researchers with a seamless submission and review experience while maintaining academic integrity.</p>
                </div>
                <div class="card">
                    <h3>Values</h3>
                    <p>Transparency, fairness, accessibility, and continuous improvement.</p>
                </div>
                <div class="card">
                    <h3>Technology</h3>
                    <p>Built with PHP, MySQL, and a modern UI for responsive, accessible, and secure usage.</p>
                </div>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>


