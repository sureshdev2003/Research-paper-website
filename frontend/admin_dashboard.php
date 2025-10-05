<?php
// Admin Dashboard
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get system statistics
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$total_users = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers");
$stmt->execute();
$total_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM reviews");
$stmt->execute();
$total_reviews = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE status = 'submitted'");
$stmt->execute();
$pending_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="manage_papers.php">Manage Papers</a></li>
            <li><a href="manage_reviews.php">Manage Reviews</a></li>
            <li><a href="admin_reports.php">Reports</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <div class="container">
            <h2>Welcome to Admin Dashboard</h2>
            <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! Here you can oversee the entire system.</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Users</h3>
                <p><?php echo $total_users; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Papers</h3>
                <p><?php echo $total_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Reviews</h3>
                <p><?php echo $total_reviews; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Papers</h3>
                <p><?php echo $pending_papers; ?></p>
            </div>
        </div>
        
        <div class="dashboard">
            <div class="card">
                <h3>User Management</h3>
                <p>View and manage all registered users, add new users, and control access.</p>
                <a href="manage_users.php" class="btn btn-primary">Manage Users</a>
            </div>
            <div class="card">
                <h3>Paper Management</h3>
                <p>Oversee all submitted papers, update statuses, and track progress.</p>
                <a href="manage_papers.php" class="btn btn-primary">Manage Papers</a>
            </div>
            <div class="card">
                <h3>Review Management</h3>
                <p>Monitor review assignments, feedback, and ensure quality control.</p>
                <a href="manage_reviews.php" class="btn btn-primary">Manage Reviews</a>
            </div>
            <div class="card">
                <h3>Analytics & Reports</h3>
                <p>View comprehensive system statistics, charts, and generate reports.</p>
                <a href="admin_reports.php" class="btn btn-primary">View Reports</a>
            </div>
        </div>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>

