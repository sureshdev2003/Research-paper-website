<?php
// Assign reviewers to papers script for Research Paper Submission & Review System
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../frontend/login.html");
    exit;
}

// Get all submitted papers that are not yet under review
$submitted_papers = $conn->query("SELECT id, title FROM papers WHERE status = 'submitted'");

// Get all reviewers
$reviewers = $conn->query("SELECT id, username FROM users WHERE role = 'reviewer'");

$reviewer_ids = [];
while ($reviewer = $reviewers->fetch_assoc()) {
    $reviewer_ids[] = $reviewer['id'];
}

$assignments_made = 0;

while ($paper = $submitted_papers->fetch_assoc()) {
    $paper_id = $paper['id'];

    // Check if already assigned using prepared statement
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM assignments WHERE paper_id = ?");
    $stmt->bind_param("i", $paper_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();

    if ($count == 0) {
        // Assign 2 reviewers randomly
        shuffle($reviewer_ids);
        $assigned_reviewers = array_slice($reviewer_ids, 0, min(2, count($reviewer_ids)));

        foreach ($assigned_reviewers as $reviewer_id) {
            $deadline = date('Y-m-d', strtotime('+14 days')); // 14 days deadline
            $stmt = $conn->prepare("INSERT INTO assignments (paper_id, reviewer_id, deadline) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $paper_id, $reviewer_id, $deadline);
            $stmt->execute();
            $stmt->close();
        }

        // Update paper status to under_review using prepared statement
        $stmt = $conn->prepare("UPDATE papers SET status = 'under_review' WHERE id = ?");
        $stmt->bind_param("i", $paper_id);
        $stmt->execute();
        $stmt->close();

        // Notify reviewers
        foreach ($assigned_reviewers as $reviewer_id) {
            $message = "You have been assigned to review the paper: " . $paper['title'];
            $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, 'assignment')");
            $stmt->bind_param("is", $reviewer_id, $message);
            $stmt->execute();
            $stmt->close();
        }

        $assignments_made++;
    }
}

echo "<p style='color: green;'>$assignments_made papers assigned to reviewers.</p>";
echo "<p><a href='../frontend/admin_dashboard.php'>Back to Dashboard</a></p>";

$conn->close();
?>