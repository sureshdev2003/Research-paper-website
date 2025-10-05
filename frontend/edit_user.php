<?php
// Edit User page for admin
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit;
}

$user_id = $_GET['id'];
$message = '';
$error = '';

// Get user data
$stmt = $conn->prepare("SELECT id, username, email, role, first_name, last_name, institution FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: manage_users.php");
    exit;
}

$user = $result->fetch_assoc();
$stmt->close();

// Prevent editing admin users (except by admin themselves)
if ($user['role'] == 'admin' && $user_id != $_SESSION['user_id']) {
    $error = "Admin users cannot be edited by other administrators.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $role = $_POST['role'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $institution = trim($_POST['institution']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }
    if (empty($role) || !in_array($role, ['author', 'reviewer', 'admin'])) {
        $errors[] = "Please select a valid role.";
    }
    if (empty($first_name)) {
        $errors[] = "First name is required.";
    }
    if (empty($last_name)) {
        $errors[] = "Last name is required.";
    }
    
    // Password validation (only if new password is provided)
    if (!empty($new_password)) {
        if (strlen($new_password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }
        if ($new_password !== $confirm_password) {
            $errors[] = "Passwords do not match.";
        }
    }

    // Check if username or email already exists (excluding current user)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->bind_param("ssi", $username, $email, $user_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username or email already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        // Update user
        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, role = ?, first_name = ?, last_name = ?, institution = ? WHERE id = ?");
            $stmt->bind_param("sssssssi", $username, $email, $hashed_password, $role, $first_name, $last_name, $institution, $user_id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, role = ?, first_name = ?, last_name = ?, institution = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $username, $email, $role, $first_name, $last_name, $institution, $user_id);
        }

        if ($stmt->execute()) {
            $message = "User updated successfully!";
            // Refresh user data
            $user['username'] = $username;
            $user['email'] = $email;
            $user['role'] = $role;
            $user['first_name'] = $first_name;
            $user['last_name'] = $last_name;
            $user['institution'] = $institution;
        } else {
            $error = "Error updating user: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = implode("<br>", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Research Paper Submission & Review System</title>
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
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    <main>
        <h2>Edit User: <?php echo htmlspecialchars($user['username']); ?></h2>
        
        <?php if (!empty($message)) { ?>
            <div class="success-message">
                <p><?php echo $message; ?></p>
            </div>
        <?php } ?>
        
        <?php if (!empty($error)) { ?>
            <div class="error-message">
                <p><?php echo $error; ?></p>
            </div>
        <?php } ?>
        
        <?php if (empty($error) || $error == "Error updating user: " . $stmt->error) { ?>
        <form method="post" action="edit_user.php?id=<?php echo $user_id; ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name:</label>
                    <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="institution">Institution:</label>
                <input type="text" id="institution" name="institution" value="<?php echo htmlspecialchars($user['institution']); ?>">
            </div>
            
            <div class="form-group">
                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="author" <?php echo $user['role'] == 'author' ? 'selected' : ''; ?>>Author</option>
                    <option value="reviewer" <?php echo $user['role'] == 'reviewer' ? 'selected' : ''; ?>>Reviewer</option>
                    <?php if ($user['role'] == 'admin') { ?>
                        <option value="admin" selected>Admin</option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="form-group">
                <h3>Change Password (Optional)</h3>
                <small>Leave blank to keep current password</small>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password">
                    <small>Minimum 6 characters</small>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm New Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>
            </div>
            
            <div class="form-actions">
                <input type="submit" value="Update User" class="btn-primary">
                <a href="manage_users.php" class="btn-secondary">Cancel</a>
            </div>
        </form>
        <?php } else { ?>
            <p><a href="manage_users.php" class="btn-secondary">Back to Manage Users</a></p>
        <?php } ?>
    </main>
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
</body>
</html>

<?php
$conn->close();
?>

