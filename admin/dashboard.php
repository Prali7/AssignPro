<?php 
require_once '../includes.php'; 
checkRole('admin');
$users = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$assignments = $conn->query("SELECT COUNT(*) c FROM assignments")->fetch_assoc()['c'];
$submissions = $conn->query("SELECT COUNT(*) c FROM submissions")->fetch_assoc()['c'];
$notifications = $conn->query("SELECT COUNT(*) c FROM notifications")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Assignment Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        .dashboard-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            min-height: calc(100vh - 50px); 
        }
        @media (max-width: 768px) {
            .dashboard-layout { grid-template-columns: 1fr; }
            .sidebar-nav { display: none; } 
}
        .main-workspace {
            padding: 40px;
            background: var(--bg-light, #f8fafc);
        }
        .main-workspace h1 {
            margin: 0 0 5px 0;
            font-size: 28px;
            color: var(--text-dark, #2d3748);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            margin-bottom: 35px;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            border-left: 4px solid var(--primary-color, #008080);
        }
        .stat-card p {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: #718096;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        .stat-card h2 {
            margin: 0;
            font-size: 36px;
            font-weight: 700;
            color: var(--text-dark, #2d3748);
        }
        .policy-list {
            list-style: none;
            padding: 0;
            margin: 15px 0 0 0;
        }
        .policy-list li {
            padding: 10px 0;
            border-bottom: 1px solid var(--border-color, #e2e8f0);
            font-size: 15px;
            color: #4a5568;
            display: flex;
            align-items: center;
        }
        .policy-list li:last-child { border-bottom: none; }
        .policy-list li::before {
            content: "•";
            color: var(--primary-color, #008080);
            font-weight: bold;
            display: inline-block;
            width: 1.5em;
            font-size: 18px;
        }
    </style>
</head>
<body>

<nav class="app-navbar">
    <div class="nav-container">
        <span class="brand-logo">Assignment Manager</span>
        <div class="nav-links">
            <span class="welcome-text">Logged in as: <b>Admin </b></span>
        </div>
    </div>
</nav>

<div class="dashboard-layout">
    <aside class="sidebar-nav">
        <h2>System Menus</h2>
        <a class="active" href="dashboard.php">Dashboard Overview</a>
        <a href="users.php">Register System Users</a>
        <a href="../logout.php" style="color: #e53e3e; margin-top: 30px;">Logout</a>
    </aside>

    <main class="main-workspace">
        <h1>Administrative Dashboard</h1>
        

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Users</p>
                <h2><?= $users ?></h2>
            </div>
            <div class="stat-card">
                <p>Assignments Issued</p>
                <h2><?= $assignments ?></h2>
            </div>
            <div class="stat-card">
                <p>Submissions Logged</p>
                <h2><?= $submissions ?></h2>
            </div>
            <div class="stat-card">
                <p>System Notifications</p>
                <h2><?= $notifications ?></h2>
            </div>
        </div>

        <div class="card" style="border-top: 4px solid var(--primary-color, #008080) !important;">
            <div class="card-header" style="margin-bottom: 5px;">
                <h2 style="font-size: 20px;">System Settings</h2>
                
            </div>
            <ul class="policy-list">
                <li><strong>Allowed File Formats:</strong> <span style="margin-left: 10px; background: #edf2f7; padding: 2px 8px; border-radius: 4px; font-family: monospace; font-size: 13px;">PDF, DOCX, PPT, ZIP</span></li>
                <li><strong>Maximum Upload Threshold:</strong> <span style="margin-left: 10px;">10MB default size constraint limitation per payload asset.</span></li>
                <li><strong>Late Submission Execution Matrix:</strong> <span style="margin-left: 10px;">Submissions timestamped past deadlines are automatically flagged "late" and forwarded into the evaluating penalty system calculation rules.</span></li>
            </ul>
        </div>
    </main>
</div>

<footer class="app-footer">
    <div>
        &copy; <?php echo date('Y'); ?> <strong>Assignment Manager</strong>. All Rights Reserved.
    </div>
</footer>

<script src="../assets/js/main.js"></script>
</body>
</html>