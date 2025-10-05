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
    <title>FAQ - Research Paper Submission & Review System</title>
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
            <li><a href="about.php">About</a></li>
            <li><a href="faq.php" class="active">FAQ</a></li>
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
            <h2>Frequently Asked Questions</h2>
            <div class="card">
                <h3>How do I submit a paper?</h3>
                <p>Register as an Author, log in, and go to Submit Paper. Upload a PDF/DOC/DOCX up to 50MB.</p>
            </div>
            <div class="card">
                <h3>How does the review process work?</h3>
                <p>Papers move through statuses: Submitted → Under Review → Reviewed → Accepted/Rejected. Track progress in your dashboard.</p>
            </div>
            <div class="card">
                <h3>I forgot my password. What do I do?</h3>
                <p>Use the Forgot Password link on the login page to reset via a secure token.</p>
            </div>
            <div class="card">
                <h3>Can I register as an Admin?</h3>
                <p>No. Admin is created manually by the system owner. Only one Admin is allowed.</p>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>


