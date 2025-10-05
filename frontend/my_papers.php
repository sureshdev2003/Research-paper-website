<?php
// My Papers page for authors to view their submitted papers
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'author') {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, title, status, submitted_at, file_path FROM papers WHERE author_id = ? ORDER BY submitted_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Papers - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="author_dashboard.php">Dashboard</a></li>
            <li><a href="submit_paper.html">Submit Paper</a></li>
            <li><a href="my_papers.php" class="active">My Papers</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>My Submitted Papers</h2>
        <?php if ($result->num_rows > 0) { ?>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td>
                        <span class="status-badge <?php echo str_replace('_', '-', $row['status']); ?>">
                            <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                        </span>
                    </td>
                    <td><?php echo date('Y-m-d H:i', strtotime($row['submitted_at'])); ?></td>
                    <td>
                        <a href="view_paper.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">View</a>
                        <a href="paper_tracking.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">Track</a>
                        <?php if ($row['file_path'] && file_exists('../' . $row['file_path'])) { ?>
                            <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-success">Download</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
        <p>You haven't submitted any papers yet. <a href="submit_paper.html">Submit your first paper</a></p>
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