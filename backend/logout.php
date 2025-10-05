<?php
// Logout script for Research Paper Submission & Review System
session_start();

// Destroy all session data
session_destroy();

// Redirect to home page
header("Location: ../frontend/index.html");
exit;
?>