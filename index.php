
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sarkari Naukri 2025 - Latest Government Jobs</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo h1 {
            font-size: 28px;
            font-weight: bold;
        }

        .logo p {
            font-size: 14px;
            opacity: 0.9;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav-links a:hover {
            opacity: 0.8;
        }

        /* Alert Banner */
        .alert-banner {
            background: #ff6b6b;
            color: white;
            padding: 12px;
            text-align: center;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Search Bar */
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
        }

        .search-bar input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-bar select {
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-bar button {
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .search-bar button:hover {
            transform: translateY(-2px);
        }

        /* Stats Cards */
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
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card h3 {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-card p {
            color: #666;
            font-size: 16px;
        }

        /* Sections */
        .section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }

        .section-header h2 {
            font-size: 24px;
            color: #333;
        }

        .view-all {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        /* Job Cards */
        .job-grid {
            display: grid;
            gap: 20px;
        }

        .job-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s;
            background: #fafafa;
        }

        .job-card:hover {
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            border-color: #667eea;
        }

        .job-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .job-title {
            font-size: 20px;
            color: #333;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .job-org {
            color: #666;
            font-size: 14px;
        }

        .job-badge {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .job-badge.urgent {
            background: #ff6b6b;
        }

        .job-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .job-detail {
            font-size: 14px;
        }

        .job-detail strong {
            color: #667eea;
            display: block;
            margin-bottom: 3px;
        }

        .job-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-block;
            text-align: center;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        /* Notification Ticker */
        .notification-ticker {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            margin-bottom: 30px;
            border-radius: 5px;
            display: flex;
            align-items: center;
        }

        .notification-ticker strong {
            color: #856404;
            margin-right: 15px;
        }

        .ticker-content {
            flex: 1;
            overflow: hidden;
        }

        .ticker-text {
            display: inline-block;
            animation: ticker 20s linear infinite;
            white-space: nowrap;
        }

        @keyframes ticker {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .footer-section h3 {
            margin-bottom: 15px;
            color: #667eea;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: white;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #34495e;
            color: #bdc3c7;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                text-align: center;
            }

            .nav-links {
                margin-top: 15px;
            }

            .nav-links a {
                margin: 0 10px;
            }

            .search-bar {
                flex-direction: column;
            }

            .job-details {
                grid-template-columns: 1fr;
            }

            .job-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-container">
            <div class="logo">
                <h1>🇮🇳 Sarkari Naukri 2025</h1>
                <p>Latest Government Jobs & Results</p>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="jobs.php">All Jobs</a>
                <a href="results.php">Results</a>
                <a href="admin/login.php">Admin Login</a>
            </div>
        </div>
    </div>

    <!-- Alert Banner -->
    <div class="alert-banner">
        🔥 New! SSC CGL 2025 Notification Released - Apply Before 31st October 2025
    </div>

    <!-- Notification Ticker -->
    <div class="container">
        <div class="notification-ticker">
            <strong>📢 Latest Updates:</strong>
            <div class="ticker-content">
                <span class="ticker-text">
                    Railway Recruitment 2025: 10,000+ Posts | UPSC Civil Services: Apply Now | Bank PO Exam Date Announced | SSC CHSL Result 2025 Out
                </span>
            </div>
        </div>
    </div>

    <!-- Search Section -->
    <div class="container">
        <div class="search-section">
            <h2 style="margin-bottom: 20px;">🔍 Find Your Dream Government Job</h2>
            <form class="search-bar" method="GET" action="jobs.php">
                <input type="text" name="search" placeholder="Search by job title, organization...">
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="Railway">Railway</option>
                    <option value="Banking">Banking</option>
                    <option value="SSC">SSC</option>
                    <option value="UPSC">UPSC</option>
                    <option value="Police">Police</option>
                    <option value="Teaching">Teaching</option>
                    <option value="Defence">Defence</option>
                </select>
                <button type="submit">Search Jobs</button>
            </form>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <h3>2,547</h3>
                <p>Active Jobs</p>
            </div>
            <div class="stat-card">
                <h3>185</h3>
                <p>New This Week</p>
            </div>
            <div class="stat-card">
                <h3>1.2M+</h3>
                <p>Applications Filed</p>
            </div>
            <div class="stat-card">
                <h3>450+</h3>
                <p>Organizations</p>
            </div>
        </div>
    </div>

    <!-- Latest Jobs Section -->
    <div class="container">
        <div class="section">
            <div class="section-header">
                <h2>🆕 Latest Government Jobs</h2>
                <a href="jobs.php" class="view-all">View All →</a>
            </div>
            <div class="job-grid">
                <!-- Job Card 1 -->
                <div class="job-card">
                    <div class="job-header">
                        <div>
                            <div class="job-title">Staff Selection Commission - Combined Graduate Level</div>
                            <div class="job-org">Staff Selection Commission (SSC)</div>
                        </div>
                        <span class="job-badge urgent">HOT</span>
                    </div>
                    <div class="job-details">
                        <div class="job-detail">
                            <strong>📝 Total Posts:</strong> 17,727
                        </div>
                        <div class="job-detail">
                            <strong>🎓 Qualification:</strong> Graduate
                        </div>
                        <div class="job-detail">
                            <strong>💰 Salary:</strong> ₹25,000 - ₹81,000
                        </div>
                        <div class="job-detail">
                            <strong>📅 Last Date:</strong> 31 Oct 2025
                        </div>
                    </div>
                    <div class="job-actions">
                        <a href="job-details.php?id=1" class="btn btn-primary">View Details</a>
                        <a href="#" class="btn btn-secondary">Apply Online</a>
                    </div>
                </div>

                <!-- Job Card 2 -->
                <div class="job-card">
                    <div class="job-header">
                        <div>
                            <div class="job-title">Railway Recruitment Board - Group D</div>
                            <div class="job-org">Railway Recruitment Board (RRB)</div>
                        </div>
                        <span class="job-badge">NEW</span>
                    </div>
                    <div class="job-details">
                        <div class="job-detail">
                            <strong>📝 Total Posts:</strong> 62,907
                        </div>
                        <div class="job-detail">
                            <strong>🎓 Qualification:</strong> 10th Pass
                        </div>
                        <div class="job-detail">
                            <strong>💰 Salary:</strong> ₹18,000 - ₹56,900
                        </div>
                        <div class="job-detail">
                            <strong>📅 Last Date:</strong> 15 Nov 2025
                        </div>
                    </div>
                    <div class="job-actions">
                        <a href="job-details.php?id=2" class="btn btn-primary">View Details</a>
                        <a href="#" class="btn btn-secondary">Apply Online</a>
                    </div>
                </div>

                <!-- Job Card 3 -->
                <div class="job-card">
                    <div class="job-header">
                        <div>
                            <div class="job-title">IBPS - Probationary Officer / Management Trainee</div>
                            <div class="job-org">Institute of Banking Personnel Selection</div>
                        </div>
                        <span class="job-badge">NEW</span>
                    </div>
                    <div class="job-details">
                        <div class="job-detail">
                            <strong>📝 Total Posts:</strong> 4,455
                        </div>
                        <div class="job-detail">
                            <strong>🎓 Qualification:</strong> Graduate
                        </div>
                        <div class="job-detail">
                            <strong>💰 Salary:</strong> ₹57,000 per month
                        </div>
                        <div class="job-detail">
                            <strong>📅 Last Date:</strong> 28 Oct 2025
                        </div>
                    </div>
                    <div class="job-actions">
                        <a href="job-details.php?id=3" class="btn btn-primary">View Details</a>
                        <a href="#" class="btn btn-secondary">Apply Online</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Results Section -->
    <div class="container">
        <div class="section">
            <div class="section-header">
                <h2>🏆 Recent Results</h2>
                <a href="results.php" class="view-all">View All →</a>
            </div>
            <div class="job-grid">
                <div class="job-card">
                    <div class="job-title">SSC CHSL Tier 1 Result 2024</div>
                    <div class="job-org">Staff Selection Commission</div>
                    <div style="margin-top: 15px;">
                        <a href="#" class="btn btn-primary">Check Result</a>
                    </div>
                </div>
                <div class="job-card">
                    <div class="job-title">UPSC NDA Result 2024</div>
                    <div class="job-org">Union Public Service Commission</div>
                    <div style="margin-top: 15px;">
                        <a href="#" class="btn btn-primary">Check Result</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>About Us</h3>
                <p>Sarkari Naukri 2025 is India's leading job portal for government job seekers. We provide latest updates on central and state government jobs.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#">Latest Jobs</a></li>
                    <li><a href="#">Results</a></li>
                    <li><a href="#">Admit Card</a></li>
                    <li><a href="#">Answer Key</a></li>
                    <li><a href="#">Syllabus</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">Railway Jobs</a></li>
                    <li><a href="#">Banking Jobs</a></li>
                    <li><a href="#">SSC Jobs</a></li>
                    <li><a href="#">UPSC Jobs</a></li>
                    <li><a href="#">State Govt Jobs</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>Email: info@sarkarinaukri2025.com</p>
                <p>Phone: +91 9876543210</p>
                <p>Follow us on social media for daily updates!</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Sarkari Naukri. All rights reserved. | <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
        </div>
    </div>
</body>
</html>
