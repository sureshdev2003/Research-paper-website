<?php
// Admin Reports page with charts and analytics
session_start();
include '../backend/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.html");
    exit;
}

// Get comprehensive statistics
$stats = [];

// User statistics
$stmt = $conn->prepare("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $stats['users'][$row['role']] = $row['count'];
}
$stmt->close();

// Paper status statistics
$stmt = $conn->prepare("SELECT status, COUNT(*) as count FROM papers GROUP BY status");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $stats['papers'][$row['status']] = $row['count'];
}
$stmt->close();

// Monthly submission statistics (last 12 months)
$stmt = $conn->prepare("
    SELECT 
        DATE_FORMAT(submitted_at, '%Y-%m') as month,
        COUNT(*) as count 
    FROM papers 
    WHERE submitted_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
    GROUP BY DATE_FORMAT(submitted_at, '%Y-%m')
    ORDER BY month ASC
");
$stmt->execute();
$result = $stmt->get_result();
$monthly_data = [];
while ($row = $result->fetch_assoc()) {
    $monthly_data[] = $row;
}
$stmt->close();

// Review statistics
$stmt = $conn->prepare("
    SELECT 
        recommendation, 
        COUNT(*) as count 
    FROM reviews 
    GROUP BY recommendation
");
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $stats['reviews'][$row['recommendation']] = $row['count'];
}
$stmt->close();

// Average review ratings
$stmt = $conn->prepare("SELECT AVG(rating) as avg_rating FROM reviews");
$stmt->execute();
$avg_rating = $stmt->get_result()->fetch_assoc()['avg_rating'];
$stmt->close();

// Top authors by submission count
$stmt = $conn->prepare("
    SELECT 
        u.first_name, 
        u.last_name, 
        u.institution,
        COUNT(p.id) as paper_count
    FROM users u
    LEFT JOIN papers p ON u.id = p.author_id
    WHERE u.role = 'author'
    GROUP BY u.id
    ORDER BY paper_count DESC
    LIMIT 5
");
$stmt->execute();
$top_authors = $stmt->get_result();
$stmt->close();

// Recent activity (last 30 days)
$stmt = $conn->prepare("
    SELECT 
        p.title,
        p.status,
        p.submitted_at,
        u.first_name,
        u.last_name
    FROM papers p
    JOIN users u ON p.author_id = u.id
    WHERE p.submitted_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ORDER BY p.submitted_at DESC
    LIMIT 10
");
$stmt->execute();
$recent_activity = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Reports - Research Paper Submission & Review System</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <li><a href="admin_reports.php" class="active">Reports</a></li>
            <li><a href="../backend/logout.php">Logout</a></li>
        </ul>
    </nav>
    
    <main>
        <div class="container">
            <h2>System Analytics & Reports</h2>
            
            <!-- Key Metrics Overview -->
            <div class="stats">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <p><?php echo array_sum($stats['users'] ?? []); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Papers</h3>
                    <p><?php echo array_sum($stats['papers'] ?? []); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Reviews</h3>
                    <p><?php echo array_sum($stats['reviews'] ?? []); ?></p>
                </div>
                <div class="stat-card">
                    <h3>Avg Rating</h3>
                    <p><?php echo number_format($avg_rating ?? 0, 1); ?>/5</p>
                </div>
            </div>
            
            <!-- Charts Section -->
            <div class="dashboard">
                <!-- User Distribution Chart -->
                <div class="card">
                    <h3>User Distribution</h3>
                    <canvas id="userChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Paper Status Chart -->
                <div class="card">
                    <h3>Paper Status Distribution</h3>
                    <canvas id="paperStatusChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Review Recommendations Chart -->
                <div class="card">
                    <h3>Review Recommendations</h3>
                    <canvas id="reviewChart" width="400" height="200"></canvas>
                </div>
                
                <!-- Monthly Submissions Trend -->
                <div class="card" style="grid-column: 1 / -1;">
                    <h3>Monthly Submission Trends (Last 12 Months)</h3>
                    <canvas id="monthlyChart" width="800" height="300"></canvas>
                </div>
            </div>
            
            <!-- Detailed Tables -->
            <div class="dashboard">
                <!-- Top Authors -->
                <div class="card">
                    <h3>Most Active Authors</h3>
                    <?php if ($top_authors->num_rows > 0) { ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Author</th>
                                    <th>Institution</th>
                                    <th>Papers</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($author = $top_authors->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($author['first_name'] . ' ' . $author['last_name']); ?></td>
                                    <td><?php echo htmlspecialchars($author['institution']); ?></td>
                                    <td><strong><?php echo $author['paper_count']; ?></strong></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } else { ?>
                    <p>No author data available.</p>
                    <?php } ?>
                </div>
                
                <!-- Recent Activity -->
                <div class="card">
                    <h3>Recent Submissions (Last 30 Days)</h3>
                    <?php if ($recent_activity->num_rows > 0) { ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Paper Title</th>
                                    <th>Author</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($activity = $recent_activity->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars(substr($activity['title'], 0, 50)) . '...'; ?></td>
                                    <td><?php echo htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo str_replace('_', '-', $activity['status']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $activity['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($activity['submitted_at'])); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } else { ?>
                    <p>No recent activity.</p>
                    <?php } ?>
                </div>
            </div>
            
            <!-- Export Options -->
            <div class="card">
                <h3>Export Reports</h3>
                <div class="form-actions">
                    <button onclick="exportToPDF()" class="btn btn-primary">Export to PDF</button>
                    <button onclick="exportToCSV()" class="btn btn-secondary">Export to CSV</button>
                    <button onclick="window.print()" class="btn btn-success">Print Report</button>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; 2023 Research Paper Submission & Review System</p>
    </footer>
    
    <script>
        // Chart.js Configuration
        Chart.defaults.font.family = 'Inter, sans-serif';
        Chart.defaults.color = '#64748b';
        
        // User Distribution Chart
        const userCtx = document.getElementById('userChart').getContext('2d');
        new Chart(userCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($stats['users'] ?? [])); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($stats['users'] ?? [])); ?>,
                    backgroundColor: ['#2563eb', '#06d6a0', '#f59e0b', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Paper Status Chart
        const paperCtx = document.getElementById('paperStatusChart').getContext('2d');
        new Chart(paperCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_map(function($status) { 
                    return ucfirst(str_replace('_', ' ', $status)); 
                }, array_keys($stats['papers'] ?? []))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($stats['papers'] ?? [])); ?>,
                    backgroundColor: ['#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#ef4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Review Recommendations Chart
        const reviewCtx = document.getElementById('reviewChart').getContext('2d');
        new Chart(reviewCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_map('ucfirst', array_keys($stats['reviews'] ?? []))); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($stats['reviews'] ?? [])); ?>,
                    backgroundColor: ['#10b981', '#ef4444', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        
        // Monthly Submissions Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($monthly_data, 'month')); ?>,
                datasets: [{
                    label: 'Submissions',
                    data: <?php echo json_encode(array_column($monthly_data, 'count')); ?>,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Export functions
        function exportToPDF() {
            alert('PDF export functionality would be implemented with a library like jsPDF or server-side PDF generation.');
        }
        
        function exportToCSV() {
            alert('CSV export functionality would be implemented to generate downloadable CSV files.');
        }
    </script>
    
    <style>
        @media print {
            nav, .form-actions { display: none; }
            .container { box-shadow: none; }
        }
    </style>
</body>
</html>

<?php
$conn->close();
?>

