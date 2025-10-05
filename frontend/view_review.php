<?php
// View Review page
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['review_id'])) {
    header("Location: index.html");
    exit;
}

$review_id = $_GET['review_id'];
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$query = "
    SELECT r.review_text, r.rating, r.recommendation, r.submitted_at,
           p.title as paper_title, u.username as reviewer, au.username as author
    FROM reviews r
    JOIN papers p ON r.paper_id = p.id
    JOIN users u ON r.reviewer_id = u.id
    JOIN users au ON p.author_id = au.id
    WHERE r.id = ?
";

// Allow admin to view all, reviewers their own, authors their papers' reviews
if ($role == 'admin') {
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $review_id);
} elseif ($role == 'reviewer') {
    $query .= " AND r.reviewer_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $review_id, $user_id);
} elseif ($role == 'author') {
    $query .= " AND p.author_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $review_id, $user_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Review not found or access denied.";
    exit;
}

$review = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Review - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="<?php echo $role; ?>_dashboard.php">Dashboard</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Review Details</h2>
        <p><strong>Paper:</strong> <?php echo htmlspecialchars($review['paper_title']); ?></p>
        <p><strong>Author:</strong> <?php echo htmlspecialchars($review['author']); ?></p>
        <p><strong>Reviewer:</strong> <?php echo htmlspecialchars($review['reviewer']); ?></p>
        <p><strong>Rating:</strong> <?php echo $review['rating']; ?>/5</p>
        <p><strong>Recommendation:</strong> <?php echo ucfirst($review['recommendation']); ?></p>
        <p><strong>Submitted:</strong> <?php echo date('Y-m-d H:i', strtotime($review['submitted_at'])); ?></p>
        <h3>Review Comments</h3>
        <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
        <p><a href="javascript:history.back()">Back</a></p>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>