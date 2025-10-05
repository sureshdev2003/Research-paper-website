<?php
// Assigned Papers page for reviewers to view their assigned papers
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'reviewer') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "
    SELECT p.id, p.title, p.abstract, p.keywords, a.deadline, a.status as assignment_status, r.id as review_id
    FROM assignments a
    JOIN papers p ON a.paper_id = p.id
    LEFT JOIN reviews r ON r.paper_id = p.id AND r.reviewer_id = a.reviewer_id
    WHERE a.reviewer_id = ?
    ORDER BY a.deadline ASC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Papers - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="reviewer_dashboard.php">Dashboard</a></li>
            <li><a href="assigned_papers.php" class="active">Assigned Papers</a></li>
            <li><a href="my_reviews.php">My Reviews</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>My Assigned Papers</h2>
        <?php if ($result->num_rows > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Abstract</th>
                    <th>Keywords</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars(substr($row['abstract'], 0, 100)) . '...'; ?></td>
                    <td><?php echo htmlspecialchars($row['keywords']); ?></td>
                    <td><?php echo date('Y-m-d', strtotime($row['deadline'])); ?></td>
                    <td><?php echo $row['review_id'] ? 'Reviewed' : 'Pending'; ?></td>
                    <td>
                        <?php if (!$row['review_id']) { ?>
                            <a href="submit_review.php?paper_id=<?php echo $row['id']; ?>">Submit Review</a>
                        <?php } else { ?>
                            <a href="view_review.php?review_id=<?php echo $row['review_id']; ?>">View Review</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
        <p>No papers assigned to you yet.</p>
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