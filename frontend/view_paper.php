<?php
// View Paper page
include '../backend/config.php';

if (!isset($_GET['id'])) {
    header("Location: browse_papers.php");
    exit;
}

$paper_id = $_GET['id'];

$query = "
    SELECT p.title, p.abstract, p.keywords, p.file_path, p.status, p.submitted_at,
           u.username as author, u.first_name, u.last_name, u.institution
    FROM papers p
    JOIN users u ON p.author_id = u.id
    WHERE p.id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $paper_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Paper not found.";
    exit;
}

$paper = $result->fetch_assoc();

// Only show accepted papers publicly, or if logged in as admin/author/reviewer
$show_full = true;
if ($paper['status'] != 'accepted') {
    session_start();
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
        $show_full = false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($paper['title']); ?> - Research Paper Submission & Review System</title>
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
            <li><a href="about.html">About</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.html">Login</a></li>
        </ul>
    </nav>
    <main>
        <h2><?php echo htmlspecialchars($paper['title']); ?></h2>
        <p><strong>Author:</strong> <?php echo htmlspecialchars($paper['first_name'] . ' ' . $paper['last_name']); ?> (<?php echo htmlspecialchars($paper['author']); ?>)</p>
        <p><strong>Institution:</strong> <?php echo htmlspecialchars($paper['institution']); ?></p>
        <p><strong>Keywords:</strong> <?php echo htmlspecialchars($paper['keywords']); ?></p>
        <p><strong>Status:</strong> <span class="status-<?php echo $paper['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $paper['status'])); ?></span></p>
        <p><strong>Submitted:</strong> <?php echo date('Y-m-d', strtotime($paper['submitted_at'])); ?></p>

        <h3>Abstract</h3>
        <p><?php echo nl2br(htmlspecialchars($paper['abstract'])); ?></p>

        <?php if ($show_full && !empty($paper['file_path'])) { ?>
        <h3>Full Paper</h3>
        <p><a href="<?php echo htmlspecialchars($paper['file_path']); ?>" target="_blank">Download PDF</a></p>
        <?php } elseif (!$show_full) { ?>
        <p>This paper is not yet publicly available.</p>
        <?php } ?>

        <p><a href="browse_papers.php">Back to Browse</a></p>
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