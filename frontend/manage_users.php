<?php
// Manage Users page for admin
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

$stmt = $conn->prepare("SELECT id, username, email, role, first_name, last_name, institution, created_at FROM users ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Research Paper Submission & Review System</title>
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
        <div class="container">
            <div class="d-flex justify-space-between align-center mb-4">
                <h2>Manage Users</h2>
                <a href="add_user.php" class="btn btn-primary">Add New User</a>
            </div>
        </div>
        
        <?php if ($result->num_rows > 0) { ?>
        <div class="table-container">
            <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Name</th>
                    <th>Institution</th>
                    <th>Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo ucfirst($row['role']); ?></td>
                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['institution']); ?></td>
                    <td><?php echo date('Y-m-d', strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">Edit</a>
                        <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
            </table>
        </div>
        <?php } else { ?>
        <div class="container">
            <p>No users found. <a href="add_user.php" class="btn btn-primary">Add the first user</a></p>
        </div>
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