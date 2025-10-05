<?php
// Update Paper Status - Backend script for admin
session_start();
include 'config.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $paper_id = $_POST['paper_id'];
    $new_status = $_POST['status'];
    
    // Validate status
    $valid_statuses = ['submitted', 'under_review', 'reviewed', 'accepted', 'rejected'];
    if (!in_array($new_status, $valid_statuses)) {
        echo json_encode(['error' => 'Invalid status']);
        exit;
    }
    
    // Update paper status
    $stmt = $conn->prepare("UPDATE papers SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("si", $new_status, $paper_id);
    
    if ($stmt->execute()) {
        // Create status history entry
        $stmt2 = $conn->prepare("INSERT INTO paper_status_history (paper_id, status, changed_by, changed_at) VALUES (?, ?, ?, CURRENT_TIMESTAMP)");
        $stmt2->bind_param("isi", $paper_id, $new_status, $_SESSION['user_id']);
        $stmt2->execute();
        $stmt2->close();
        
        echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    } else {
        echo json_encode(['error' => 'Failed to update status']);
    }
    
    $stmt->close();
}

$conn->close();
?>

