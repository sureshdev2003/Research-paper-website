<?php
// Manage Papers page for admin
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$query = "
    SELECT p.id, p.title, p.status, p.submitted_at, p.file_path, u.username as author,
           COUNT(r.id) as review_count, AVG(r.rating) as avg_rating
    FROM papers p
    JOIN users u ON p.author_id = u.id
    LEFT JOIN reviews r ON p.id = r.paper_id
    GROUP BY p.id
    ORDER BY p.submitted_at DESC
";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

// Handle approval/rejection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['paper_id']) && isset($_POST['action'])) {
    $paper_id = $_POST['paper_id'];
    $action = $_POST['action'];

    if ($action == 'accept') {
        $status = 'accepted';
    } elseif ($action == 'reject') {
        $status = 'rejected';
    } else {
        $status = 'submitted'; // reset or something
    }

    $stmt = $conn->prepare("UPDATE papers SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $paper_id);
    $stmt->execute();

    // Notify author using prepared statement
    $author_stmt = $conn->prepare("SELECT author_id, title FROM papers WHERE id = ?");
    $author_stmt->bind_param("i", $paper_id);
    $author_stmt->execute();
    $paper = $author_stmt->get_result()->fetch_assoc();
    $author_stmt->close();
    $message = "Your paper '" . $paper['title'] . "' has been " . $status . ".";
    $stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'decision')");
    $stmt2->bind_param("is", $paper['author_id'], $message);
    $stmt2->execute();

    header("Location: manage_papers.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Papers - Research Paper Submission & Review System</title>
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
        <h2>Manage Papers</h2>
        <p><a href="../backend/assign_reviewers.php">Auto Assign Reviewers</a></p>
        <?php if ($result->num_rows > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th>Reviews</th>
                    <th>Avg Rating</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                    <td class="status-<?php echo $row['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?></td>
                    <td><?php echo date('Y-m-d', strtotime($row['submitted_at'])); ?></td>
                    <td><?php echo $row['review_count']; ?></td>
                    <td><?php echo $row['avg_rating'] ? round($row['avg_rating'], 1) : 'N/A'; ?></td>
                    <td>
                        <a href="view_paper.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">View</a>
                        <?php if ($row['file_path'] && file_exists('../' . $row['file_path'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-primary">Download</a>
                        <?php } ?>
                        <?php if ($row['status'] == 'reviewed') { ?>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="paper_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="accept">
                                <input type="submit" value="Accept" class="btn btn-success" onclick="return confirm('Accept this paper?')">
                            </form>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="paper_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="action" value="reject">
                                <input type="submit" value="Reject" class="btn btn-danger" onclick="return confirm('Reject this paper?')">
                            </form>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
        <p>No papers submitted yet.</p>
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