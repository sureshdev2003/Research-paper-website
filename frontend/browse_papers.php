<?php
// Browse Papers page for public access
include '../backend/config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : 'accepted';

$query = "
    SELECT p.id, p.title, p.abstract, p.keywords, p.status, p.submitted_at,
           u.username as author, u.first_name, u.last_name
    FROM papers p
    JOIN users u ON p.author_id = u.id
    WHERE p.status = ?
";

$params = [$filter_status];
$types = "s";

if (!empty($search)) {
    $query .= " AND (p.title LIKE ? OR p.keywords LIKE ? OR u.username LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
    $types .= "ssss";
}

$query .= " ORDER BY p.submitted_at DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Papers - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="browse_papers.php" class="active">Browse Papers</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="login.html">Login</a></li>
            <li><a href="register.html">Register</a></li>
        </ul>
    </nav>
    <main>
        <h2>Browse Research Papers</h2>
        <form method="get" action="browse_papers.php">
            <label for="search">Search:</label>
            <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Title, keywords, or author">

            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="accepted" <?php echo $filter_status == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                <option value="submitted" <?php echo $filter_status == 'submitted' ? 'selected' : ''; ?>>All Submitted</option>
            </select>

            <input type="submit" value="Search">
        </form>

        <?php if ($result->num_rows > 0) { ?>
        <div class="papers-list">
            <?php while ($row = $result->fetch_assoc()) { ?>
            <div class="paper-card">
                <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                <p><strong>Author:</strong> <?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?> (<?php echo htmlspecialchars($row['author']); ?>)</p>
                <p><strong>Abstract:</strong> <?php echo htmlspecialchars(substr($row['abstract'], 0, 200)) . '...'; ?></p>
                <p><strong>Keywords:</strong> <?php echo htmlspecialchars($row['keywords']); ?></p>
                <p><strong>Status:</strong> <span class="status-<?php echo $row['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?></span></p>
                <p><strong>Submitted:</strong> <?php echo date('Y-m-d', strtotime($row['submitted_at'])); ?></p>
                <a href="view_paper.php?id=<?php echo $row['id']; ?>">View Full Paper</a>
            </div>
            <?php } ?>
        </div>
        <?php } else { ?>
        <p>No papers found matching your criteria.</p>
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