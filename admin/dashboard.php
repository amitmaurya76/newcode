<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Get statistics
$stmt = $pdo->query("SELECT COUNT(*) FROM jobs WHERE status = 'active'");
$total_jobs = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM notifications WHERE status = 'active'");
$total_notifications = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM results WHERE status = 'active'");
$total_results = $stmt->fetchColumn();

// Get recent jobs
$stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC LIMIT 5");
$recent_jobs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sarkari Naukri 2025</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            display: flex;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 20px;
            background: #1a252f;
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 20px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 15px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #34495e;
        }

        .sidebar-menu a span {
            margin-right: 10px;
            font-size: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

        /* Top Bar */
        .topbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .topbar h1 {
            color: #333;
            font-size: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info span {
            color: #666;
        }

        .btn-logout {
            padding: 8px 20px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-info h3 {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: #666;
        }

        .stat-icon {
            font-size: 50px;
            opacity: 0.3;
        }

        /* Card */
        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .card-header h2 {
            color: #333;
            font-size: 20px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
        }

        table tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>📊 Admin Panel</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><span>🏠</span> Dashboard</a></li>
            <li><a href="manage-jobs.php"><span>💼</span> Manage Jobs</a></li>
            <li><a href="manage-notifications.php"><span>🔔</span> Notifications</a></li>
            <li><a href="manage-results.php"><span>🏆</span> Results</a></li>
            <li><a href="settings.php"><span>⚙️</span> Settings</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <h1>Dashboard Overview</h1>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['name']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_jobs; ?></h3>
                    <p>Active Jobs</p>
                </div>
                <div class="stat-icon">💼</div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_notifications; ?></h3>
                    <p>Active Notifications</p>
                </div>
                <div class="stat-icon">🔔</div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_results; ?></h3>
                    <p>Active Results</p>
                </div>
                <div class="stat-icon">🏆</div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>1.2M+</h3>
                    <p>Total Visitors</p>
                </div>
                <div class="stat-icon">👥</div>
            </div>
        </div>

        <!-- Recent Jobs -->
        <div class="card">
            <div class="card-header">
                <h2>Recent Jobs</h2>
                <a href="manage-jobs.php" class="btn btn-primary">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Job Title</th>
                        <th>Organization</th>
                        <th>Category</th>
                        <th>Posts</th>
                        <th>Last Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_jobs as $job): ?>
                    <tr>
                        <td><?php echo $job['title']; ?></td>
                        <td><?php echo $job['organization']; ?></td>
                        <td><?php echo $job['category']; ?></td>
                        <td><?php echo $job['total_posts']; ?></td>
                        <td><?php echo date('d M Y', strtotime($job['last_date'])); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $job['status'] == 'active' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($job['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit-job.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="delete-job.php?id=<?php echo $job['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>