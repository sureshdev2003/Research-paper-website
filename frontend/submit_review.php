<?php
// Submit Review page for reviewers
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'reviewer') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['paper_id'])) {
    header("Location: assigned_papers.php");
    exit;
}

$paper_id = $_GET['paper_id'];

// Check if assigned to this reviewer
$stmt = $conn->prepare("SELECT a.id, p.title, p.abstract FROM assignments a JOIN papers p ON a.paper_id = p.id WHERE a.paper_id = ? AND a.reviewer_id = ?");
$stmt->bind_param("ii", $paper_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "You are not assigned to review this paper.";
    exit;
}

$assignment = $result->fetch_assoc();

// Check if already reviewed
$stmt2 = $conn->prepare("SELECT id FROM reviews WHERE paper_id = ? AND reviewer_id = ?");
$stmt2->bind_param("ii", $paper_id, $user_id);
$stmt2->execute();
$review_result = $stmt2->get_result();

if ($review_result->num_rows > 0) {
    header("Location: assigned_papers.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $review_text = trim($_POST['review_text']);
    $rating = $_POST['rating'];
    $recommendation = $_POST['recommendation'];

    $errors = [];
    if (empty($review_text)) $errors[] = "Review text is required.";
    if (!in_array($rating, [1,2,3,4,5])) $errors[] = "Invalid rating.";
    if (!in_array($recommendation, ['accept', 'reject', 'revise'])) $errors[] = "Invalid recommendation.";

    if (empty($errors)) {
        $stmt3 = $conn->prepare("INSERT INTO reviews (paper_id, reviewer_id, review_text, rating, recommendation) VALUES (?, ?, ?, ?, ?)");
        $stmt3->bind_param("iisis", $paper_id, $user_id, $review_text, $rating, $recommendation);
        $stmt3->execute();

        // Update assignment status
        $conn->query("UPDATE assignments SET status = 'completed' WHERE paper_id = $paper_id AND reviewer_id = $user_id");

        // Check if all reviews are in, set to reviewed
        $assignment_count = $conn->query("SELECT COUNT(*) as count FROM assignments WHERE paper_id = $paper_id")->fetch_assoc()['count'];
        $completed_count = $conn->query("SELECT COUNT(*) as count FROM assignments WHERE paper_id = $paper_id AND status = 'completed'")->fetch_assoc()['count'];
        if ($completed_count == $assignment_count) {
            $conn->query("UPDATE papers SET status = 'reviewed' WHERE id = $paper_id");
        }

        // Notify author
        $author_query = $conn->query("SELECT author_id FROM papers WHERE id = $paper_id");
        $author = $author_query->fetch_assoc();
        $message = "Your paper '" . $assignment['title'] . "' has received a review.";
        $stmt4 = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'review')");
        $stmt4->bind_param("is", $author['author_id'], $message);
        $stmt4->execute();

        echo "<p style='color: green;'>Review submitted successfully!</p>";
        echo "<p><a href='assigned_papers.php'>Back to Assigned Papers</a></p>";
        exit;
    } else {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Review - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="reviewer_dashboard.php">Dashboard</a></li>
            <li><a href="assigned_papers.php">Assigned Papers</a></li>
            <li><a href="my_reviews.php">My Reviews</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Submit Review</h2>
        <h3><?php echo htmlspecialchars($assignment['title']); ?></h3>
        <p><strong>Abstract:</strong> <?php echo htmlspecialchars($assignment['abstract']); ?></p>

        <form action="submit_review.php?paper_id=<?php echo $paper_id; ?>" method="post">
            <label for="review_text">Review Comments:</label>
            <textarea id="review_text" name="review_text" rows="10" required></textarea>

            <label for="rating">Rating (1-5):</label>
            <select id="rating" name="rating" required>
                <option value="">Select Rating</option>
                <option value="1">1 - Poor</option>
                <option value="2">2 - Below Average</option>
                <option value="3">3 - Average</option>
                <option value="4">4 - Good</option>
                <option value="5">5 - Excellent</option>
            </select>

            <label for="recommendation">Recommendation:</label>
            <select id="recommendation" name="recommendation" required>
                <option value="">Select Recommendation</option>
                <option value="accept">Accept</option>
                <option value="reject">Reject</option>
                <option value="revise">Revise and Resubmit</option>
            </select>

            <input type="submit" value="Submit Review">
        </form>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>

<?php
$stmt->close();
$stmt2->close();
$conn->close();
?>