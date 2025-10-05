<?php
// Paper Tracking page - shows detailed tracking for a specific paper
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: " . ($_SESSION['role'] == 'author' ? 'my_papers.php' : 'admin_dashboard.php'));
    exit;
}

$paper_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];

// Get paper details with author information
$stmt = $conn->prepare("
    SELECT p.*, u.first_name, u.last_name, u.username, u.institution 
    FROM papers p 
    JOIN users u ON p.author_id = u.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $paper_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: " . ($_SESSION['role'] == 'author' ? 'my_papers.php' : 'admin_dashboard.php'));
    exit;
}

$paper = $result->fetch_assoc();
$stmt->close();

// Check permissions - authors can only see their own papers
if ($user_role == 'author' && $paper['author_id'] != $user_id) {
    header("Location: my_papers.php");
    exit;
}

// Get status history
$stmt = $conn->prepare("
    SELECT psh.*, u.first_name, u.last_name, u.username 
    FROM paper_status_history psh 
    LEFT JOIN users u ON psh.changed_by = u.id 
    WHERE psh.paper_id = ? 
    ORDER BY psh.changed_at ASC
");
$stmt->bind_param("i", $paper_id);
$stmt->execute();
$history_result = $stmt->get_result();

// Get reviews if any
$stmt2 = $conn->prepare("
    SELECT r.*, u.first_name, u.last_name 
    FROM reviews r 
    JOIN users u ON r.reviewer_id = u.id 
    WHERE r.paper_id = ? 
    ORDER BY r.submitted_at DESC
");
$stmt2->bind_param("i", $paper_id);
$stmt2->execute();
$reviews_result = $stmt2->get_result();

// Define status progression
$status_progression = [
    'submitted' => 1,
    'under_review' => 2,
    'reviewed' => 3,
    'accepted' => 4,
    'rejected' => 4
];

$current_step = $status_progression[$paper['status']] ?? 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paper Tracking - <?php echo htmlspecialchars($paper['title']); ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
    <header>
        <h1>Research Paper Submission & Review System</h1>
    </header>
    <nav>
        <ul>
            <?php if ($user_role == 'admin') { ?>
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="manage_papers.php">Manage Papers</a></li>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li><a href="manage_reviews.php">Manage Reviews</a></li>
                <li><a href="admin_reports.php">Reports</a></li>
            <?php } elseif ($user_role == 'author') { ?>
                <li><a href="author_dashboard.php">Dashboard</a></li>
                <li><a href="my_papers.php">My Papers</a></li>
                <li><a href="submit_paper.html">Submit Paper</a></li>
            <?php } elseif ($user_role == 'reviewer') { ?>
                <li><a href="reviewer_dashboard.php">Dashboard</a></li>
                <li><a href="assigned_papers.php">Assigned Papers</a></li>
                <li><a href="my_reviews.php">My Reviews</a></li>
            <?php } ?>
            <li><a href="about.php">About</a></li>
            <li><a href="faq.php">FAQ</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <main>
        <div class="container">
            <h2>Paper Tracking</h2>
            
            <!-- Paper Information -->
            <div class="card mb-4">
                <h3><?php echo htmlspecialchars($paper['title']); ?></h3>
                <div class="paper-meta">
                    <span><strong>Author:</strong> <?php echo htmlspecialchars($paper['first_name'] . ' ' . $paper['last_name']); ?></span>
                    <span><strong>Institution:</strong> <?php echo htmlspecialchars($paper['institution']); ?></span>
                    <span><strong>Submitted:</strong> <?php echo date('F j, Y', strtotime($paper['submitted_at'])); ?></span>
                    <span><strong>Last Updated:</strong> <?php echo date('F j, Y g:i A', strtotime($paper['updated_at'])); ?></span>
                </div>
                
                <div class="mt-3">
                    <p><strong>Abstract:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($paper['abstract'])); ?></p>
                </div>
                
                <?php if ($paper['keywords']) { ?>
                <div class="mt-3">
                    <p><strong>Keywords:</strong> <?php echo htmlspecialchars($paper['keywords']); ?></p>
                </div>
                <?php } ?>
            </div>
            
            <!-- Status Progress Tracker -->
            <div class="card mb-4">
                <h3>Submission Progress</h3>
                <div class="progress-tracker">
                    <div class="progress-step <?php echo $current_step >= 1 ? 'completed' : ''; ?>">1</div>
                    <div class="progress-step <?php echo $current_step >= 2 ? ($current_step == 2 ? 'active' : 'completed') : ''; ?>">2</div>
                    <div class="progress-step <?php echo $current_step >= 3 ? ($current_step == 3 ? 'active' : 'completed') : ''; ?>">3</div>
                    <div class="progress-step <?php echo $current_step >= 4 ? 'completed' : ''; ?>">4</div>
                </div>
                <div class="progress-labels">
                    <div class="progress-label">Submitted</div>
                    <div class="progress-label">Under Review</div>
                    <div class="progress-label">Reviewed</div>
                    <div class="progress-label"><?php echo $paper['status'] == 'accepted' ? 'Accepted' : ($paper['status'] == 'rejected' ? 'Rejected' : 'Final Decision'); ?></div>
                </div>
                
                <div class="text-center mt-3">
                    <span class="status-badge <?php echo str_replace('_', '-', $paper['status']); ?>">
                        <?php echo ucfirst(str_replace('_', ' ', $paper['status'])); ?>
                    </span>
                </div>
            </div>
            
            <!-- Admin Controls -->
            <?php if ($user_role == 'admin') { ?>
            <div class="card mb-4">
                <h3>Admin Controls</h3>
                <form id="statusUpdateForm" class="d-flex gap-3 align-center">
                    <input type="hidden" name="paper_id" value="<?php echo $paper_id; ?>">
                    <div class="form-group">
                        <label for="status">Update Status:</label>
                        <select id="status" name="status" required>
                            <option value="submitted" <?php echo $paper['status'] == 'submitted' ? 'selected' : ''; ?>>Submitted</option>
                            <option value="under_review" <?php echo $paper['status'] == 'under_review' ? 'selected' : ''; ?>>Under Review</option>
                            <option value="reviewed" <?php echo $paper['status'] == 'reviewed' ? 'selected' : ''; ?>>Reviewed</option>
                            <option value="accepted" <?php echo $paper['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo $paper['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </form>
                <div id="statusMessage" class="mt-3"></div>
            </div>
            <?php } ?>
            
            <!-- Status History -->
            <?php if ($history_result->num_rows > 0) { ?>
            <div class="card mb-4">
                <h3>Status History</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Changed By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($history = $history_result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo date('M j, Y g:i A', strtotime($history['changed_at'])); ?></td>
                                <td>
                                    <span class="status-badge <?php echo str_replace('_', '-', $history['status']); ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $history['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo $history['first_name'] ? htmlspecialchars($history['first_name'] . ' ' . $history['last_name']) : 'System'; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php } ?>
            
            <!-- Reviews -->
            <?php if ($reviews_result->num_rows > 0) { ?>
            <div class="card mb-4">
                <h3>Reviews</h3>
                <?php while ($review = $reviews_result->fetch_assoc()) { ?>
                <div class="card" style="margin-bottom: 1rem; background-color: var(--gray-50);">
                    <div class="d-flex justify-space-between align-center mb-2">
                        <h4>Review by <?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?></h4>
                        <div>
                            <span class="status-badge <?php echo $review['recommendation']; ?>">
                                <?php echo ucfirst($review['recommendation']); ?>
                            </span>
                            <span class="text-muted">Rating: <?php echo $review['rating']; ?>/5</span>
                        </div>
                    </div>
                    <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                    <small class="text-muted">Submitted on <?php echo date('F j, Y g:i A', strtotime($review['submitted_at'])); ?></small>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
            
            <div class="form-actions">
                <a href="<?php echo $user_role == 'author' ? 'my_papers.php' : ($user_role == 'admin' ? 'manage_papers.php' : 'assigned_papers.php'); ?>" class="btn btn-secondary">Back</a>
                <?php if ($paper['file_path'] && file_exists($paper['file_path'])) { ?>
                    <a href="../<?php echo htmlspecialchars($paper['file_path']); ?>" target="_blank" class="btn btn-primary">View Paper</a>
                <?php } ?>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
    
    <script>
    document.getElementById('statusUpdateForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('../backend/update_paper_status.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            const messageDiv = document.getElementById('statusMessage');
            if (data.success) {
                messageDiv.innerHTML = '<div class="success-message"><p>' + data.message + '</p></div>';
                // Reload page after 1 second to show updated status
                setTimeout(() => location.reload(), 1000);
            } else {
                messageDiv.innerHTML = '<div class="error-message"><p>' + (data.error || 'An error occurred') + '</p></div>';
            }
        })
        .catch(error => {
            document.getElementById('statusMessage').innerHTML = '<div class="error-message"><p>Network error occurred</p></div>';
        });
    });
    </script>
</body>
</html>

<?php
$stmt->close();
$stmt2->close();
$conn->close();
?>

