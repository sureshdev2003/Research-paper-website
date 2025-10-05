<?php
// Manage Reviews page for admin
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$query = "
    SELECT r.id, r.review_text, r.rating, r.recommendation, r.submitted_at,
           p.title as paper_title, u.username as reviewer, au.username as author
    FROM reviews r
    JOIN papers p ON r.paper_id = p.id
    JOIN users u ON r.reviewer_id = u.id
    JOIN users au ON p.author_id = au.id
    ORDER BY r.submitted_at DESC
";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage_users.php">Manage Users</a></li>
            <li><a href="manage_papers.php">Manage Papers</a></li>
            <li><a href="manage_reviews.php">Manage Reviews</a></li>
            <li><a href="admin_reports.php">Reports</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Manage Reviews</h2>
        <?php if ($result->num_rows > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Paper</th>
                    <th>Author</th>
                    <th>Reviewer</th>
                    <th>Rating</th>
                    <th>Recommendation</th>
                    <th>Submitted</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['paper_title']); ?></td>
                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                    <td><?php echo htmlspecialchars($row['reviewer']); ?></td>
                    <td><?php echo $row['rating']; ?>/5</td>
                    <td><?php echo ucfirst($row['recommendation']); ?></td>
                    <td><?php echo date('Y-m-d H:i', strtotime($row['submitted_at'])); ?></td>
                    <td>
                        <a href="view_review.php?review_id=<?php echo $row['id']; ?>">View Full Review</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
        <p>No reviews submitted yet.</p>
        <?php } ?>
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