<?php
// Author Dashboard
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'author') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get paper counts using prepared statements
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$total_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ? AND status = 'submitted'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$submitted_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ? AND status = 'under_review'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$under_review_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ? AND status = 'reviewed'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reviewed_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ? AND status = 'accepted'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$accepted_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as count FROM papers WHERE author_id = ? AND status = 'rejected'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$rejected_papers = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Get unread notifications using prepared statement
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
    <title>Author Dashboard - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="author_dashboard.php" class="active">Dashboard</a></li>
            <li><a href="submit_paper.html">Submit Paper</a></li>
            <li><a href="my_papers.php">My Papers</a></li>
            <li><a href="notifications.php">Notifications <?php if ($unread_notifications > 0) echo "($unread_notifications)"; ?></a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Welcome to Author Dashboard</h2>
        <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>! Here you can manage your research paper submissions.</p>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Papers</h3>
                <p><?php echo $total_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Submitted</h3>
                <p><?php echo $submitted_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Under Review</h3>
                <p><?php echo $under_review_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Reviewed</h3>
                <p><?php echo $reviewed_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Accepted</h3>
                <p><?php echo $accepted_papers; ?></p>
            </div>
            <div class="stat-card">
                <h3>Rejected</h3>
                <p><?php echo $rejected_papers; ?></p>
            </div>
        </div>

        <div class="dashboard">
            <div class="card">
                <h3>Submit New Paper</h3>
                <p>Upload your research paper for review.</p>
                <a href="submit_paper.html">Submit Paper</a>
            </div>
            <div class="card">
                <h3>My Papers</h3>
                <p>View and track the status of your submitted papers.</p>
                <a href="my_papers.php">View Papers</a>
            </div>
            <div class="card">
                <h3>Notifications</h3>
                <p>Check for updates on your submissions.</p>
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