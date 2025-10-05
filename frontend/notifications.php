<?php
// Notifications page for users
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$stmt = $conn->prepare("SELECT id, message, type, sent_at, read_status FROM notifications WHERE user_id = ? ORDER BY sent_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Mark as read
if (isset($_GET['mark_read'])) {
    $notification_id = (int)$_GET['mark_read'];
    $update_stmt = $conn->prepare("UPDATE notifications SET read_status = 1 WHERE id = ? AND user_id = ?");
    $update_stmt->bind_param("ii", $notification_id, $user_id);
    $update_stmt->execute();
    $update_stmt->close();
    header("Location: notifications.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <li><a href="<?php echo $role; ?>_dashboard.php">Dashboard</a></li>
            <li><a href="notifications.php" class="active">Notifications</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="faq.html">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>My Notifications</h2>
        <?php if ($result->num_rows > 0) { ?>
        <ul class="notifications">
            <?php while ($row = $result->fetch_assoc()) { ?>
            <li class="<?php echo $row['read_status'] ? 'read' : 'unread'; ?>">
                <strong><?php echo ucfirst($row['type']); ?>:</strong> <?php echo htmlspecialchars($row['message']); ?>
                <br><small><?php echo date('Y-m-d H:i', strtotime($row['sent_at'])); ?></small>
                <?php if (!$row['read_status']) { ?>
                    <a href="notifications.php?mark_read=<?php echo $row['id']; ?>">Mark as Read</a>
                <?php } ?>
            </li>
            <?php } ?>
        </ul>
        <?php } else { ?>
        <p>No notifications yet.</p>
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