<?php
// Reviewer Dashboard
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'reviewer') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get reviewer statistics
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM assignments WHERE reviewer_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_assignments = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM assignments WHERE reviewer_id = ? AND status = 'assigned'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$pending_assignments = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM reviews WHERE reviewer_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$completed_reviews = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Get unread notifications
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND read_status = 0");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$unread_notifications = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviewer Dashboard - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="reviewer_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="assigned_papers.php">Assigned Papers</a></li>
            <li><a href="my_reviews.php">My Reviews</a></li>
            <li><a href="notifications.php">Notifications <?php if ($unread_notifications > 0) echo "($unread_notifications)"; ?></a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Welcome to Reviewer Dashboard</h2>
        <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! Here you can manage your assigned papers and reviews.</p>
        
        <div class="stats">
            <div class="stat-card">
                <h3>Total Assignments</h3>
                <p><?php echo $total_assignments; ?></p>
            </div>
            <div class="stat-card">
                <h3>Pending Reviews</h3>
                <p><?php echo $pending_assignments; ?></p>
            </div>
            <div class="stat-card">
                <h3>Completed Reviews</h3>
                <p><?php echo $completed_reviews; ?></p>
            </div>
        </div>
        
        <div class="dashboard">
            <div class="card">
                <h3>Assigned Papers</h3>
                <p>View papers assigned to you for review.</p>
                <a href="assigned_papers.php">View Assigned Papers</a>
            </div>
            <div class="card">
                <h3>Submit Reviews</h3>
                <p>Provide feedback on reviewed papers.</p>
                <a href="my_reviews.php">My Reviews</a>
            </div>
            <div class="card">
                <h3>Notifications</h3>
                <p>Check for new assignments and updates.</p>
                <a href="notifications.php">View Notifications</a>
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

