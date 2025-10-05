<?php
// Paper submission script for Research Paper Submission & Review System
session_start();
include 'config.php';

// Check if user is logged in and is author
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'author') {
    header("Location: ../frontend/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $abstract = trim($_POST['abstract']);
    $keywords = trim($_POST['keywords']);
    $author_id = $_SESSION['user_id'];

    // File upload handling
    $target_dir = "../uploads/";
    $file_name = basename($_FILES["paper_file"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name; // Add timestamp to avoid conflicts
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed_types = ['pdf','doc','docx'];

    // Validation
    $errors = [];

    if (empty($title)) {
        $errors[] = "Paper title is required.";
    }
    if (empty($abstract)) {
        $errors[] = "Abstract is required.";
    }
    if (empty($_FILES["paper_file"]["name"])) {
        $errors[] = "Paper file is required.";
    } elseif (!in_array($file_type, $allowed_types)) {
        $errors[] = "Only PDF, DOC, or DOCX files are allowed.";
    } elseif ($_FILES["paper_file"]["size"] > 52428800) { // 50MB
        $errors[] = "File size must be less than 50MB.";
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        echo "<p><a href='../frontend/submit_paper.html'>Go back</a></p>";
        exit;
    }

    // Move uploaded file
    if (move_uploaded_file($_FILES["paper_file"]["tmp_name"], $target_file)) {
        // Insert paper into database
        $stmt = $conn->prepare("INSERT INTO papers (title, abstract, keywords, file_path, author_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $abstract, $keywords, $target_file, $author_id);

        if ($stmt->execute()) {
            $paper_id = $conn->insert_id;
            
            // Create initial status history entry
            $stmt2 = $conn->prepare("INSERT INTO paper_status_history (paper_id, status) VALUES (?, 'submitted')");
            $stmt2->bind_param("i", $paper_id);
            $stmt2->execute();
            $stmt2->close();
            
            echo "<p style='color: green;'>Paper submitted successfully! <a href='../frontend/author_dashboard.php'>Return to Dashboard</a></p>";
        } else {
            echo "<p style='color: red;'>Error submitting paper: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        echo "<p style='color: red;'>Error uploading file.</p>";
    }
}

$conn->close();
?>