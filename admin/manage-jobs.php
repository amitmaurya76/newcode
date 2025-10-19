<?php
require_once '../config.php';

if(!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

$success = '';
$error = '';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitize($_POST['title']);
    $organization = sanitize($_POST['organization']);
    $category = sanitize($_POST['category']);
    $qualification = sanitize($_POST['qualification']);
    $total_posts = (int)$_POST['total_posts'];
    $location = sanitize($_POST['location']);
    $salary = sanitize($_POST['salary']);
    $last_date = $_POST['last_date'];
    $application_fee = sanitize($_POST['application_fee']);
    $age_limit = sanitize($_POST['age_limit']);
    $description = sanitize($_POST['description']);
    $how_to_apply = sanitize($_POST['how_to_apply']);
    $important_links = sanitize($_POST['important_links']);
    $status = $_POST['status'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO jobs (title, organization, category, qualification, total_posts, location, salary, last_date, application_fee, age_limit, description, how_to_apply, important_links, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $organization, $category, $qualification, $total_posts, $location, $salary, $last_date, $application_fee, $age_limit, $description, $how_to_apply, $important_links, $status]);
        $success = 'Job posted successfully!';
    } catch(PDOException $e) {
        $error = 'Error posting job: ' . $e->getMessage();
    }
}

// Get all jobs
$stmt = $pdo->query("SELECT * FROM jobs ORDER BY created_at DESC");
$jobs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - Admin Panel</title>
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

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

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

        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .btn {
            padding: 12px 30px;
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

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        table td {
            padding: 12px;
            border-bottom: 1px solid #f0f0f0;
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

        .btn-sm {
            padding: 5px 12px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>📊 Admin Panel</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><span>🏠</span> Dashboard</a></li>
            <li><a href="manage-jobs.php" class="active"><span>💼</span> Manage Jobs</a></li>
            <li><a href="manage-notifications.php"><span>🔔</span> Notifications</a></li>
            <li><a href="manage-results.php"><span>🏆</span> Results</a></li>
            <li><a href="settings.php"><span>⚙️</span> Settings</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h1>Manage Jobs</h1>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="card">
            <h2 style="margin-bottom: 20px;">Add New Job</h2>
            <form method="POST">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Job Title *</label>
                        <input type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Organization *</label>
                        <input type="text" name="organization" required>
                    </div>
                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            <option value="Railway">Railway</option>
                            <option value="Banking">Banking</option>
                            <option value="SSC">SSC</option>
                            <option value="UPSC">UPSC</option>
                            <option value="Police">Police</option>
                            <option value="Teaching">Teaching</option>
                            <option value="Defence">Defence</option>
                            <option value="State Govt">State Govt</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Qualification *</label>
                        <input type="text" name="qualification" required>
                    </div>
                    <div class="form-group">
                        <label>Total Posts *</label>
                        <input type="number" name="total_posts" required>
                    </div>
                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" required>
                    </div>
                    <div class="form-group">
                        <label>Salary</label>
                        <input type="text" name="salary" placeholder="e.g., ₹25,000 - ₹81,000">
                    </div>
                    <div class="form-group">
                        <label>Last Date *</label>
                        <input type="date" name="last_date" required>
                    </div>
                    <div class="form-group">
                        <label>Application Fee</label>
                        <input type="text" name="application_fee" placeholder="e.g., ₹100 (Gen), ₹0 (SC/ST)">
                    </div>
                    <div class="form-group">
                        <label>Age Limit</label>
                        <input type="text" name="age_limit" placeholder="e.g., 18-30 years">
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label>Job Description</label>
                        <textarea name="description" placeholder="Enter detailed job description..."></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label>How to Apply</label>
                        <textarea name="how_to_apply" placeholder="Enter application process details..."></textarea>
                    </div>
                    <div class="form-group full-width">
                        <label>Important Links</label>
                        <textarea name="important_links" placeholder="Official Website: https://...\nNotification PDF: https://..."></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Publish Job</button>
            </form>
        </div>

        <div class="card">
            <h2>All Jobs</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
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
                    <?php foreach($jobs as $job): ?>
                    <tr>
                        <td><?php echo $job['id']; ?></td>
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
                            <a href="edit-job.php?id=<?php echo $job['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                            <a href="delete-job.php?id=<?php echo $job['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>