<?php 
require_once '../includes.php'; 
checkRole('teacher');

$tid = $_SESSION['user']['id'];

// Preserved your exact metric counters
$total = $conn->query("SELECT COUNT(*) c FROM assignments WHERE teacher_id=$tid")->fetch_assoc()['c'];
$subs = $conn->query("SELECT COUNT(*) c FROM submissions s JOIN assignments a ON s.assignment_id=a.id WHERE a.teacher_id=$tid")->fetch_assoc()['c'];
$late = $conn->query("SELECT COUNT(*) c FROM submissions s JOIN assignments a ON s.assignment_id=a.id WHERE a.teacher_id=$tid AND s.status='late'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Dashboard - Assignment Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<nav class="app-navbar">
    <div class="nav-container">
        <span class="brand-logo">Assignment Manager</span>
        <div class="nav-links">
            <span class="welcome-text">Logged in as: <b>Faculty Portal</b></span>
        </div>
    </div>
</nav>

<div class="dashboard">
    <aside class="sidebar">
        <h2>Faculty Menus</h2>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="assignments.php">Assignments</a>
        <a href="submissions.php">Submissions</a>
        <a href="notifications.php">Notifications</a>
        <a href="../logout.php" style="color: #f87171; margin-top: 30px;"> Logout</a>
    </aside>

    <main class="main">
        <h1>Teacher Dashboard</h1>
        <p style="color: var(--secondary); font-weight: 600; margin: 5px 0 25px 0; font-size: 14px;">
             Manage course tracks, evaluate student artifacts, and oversee deadlines.
        </p>

        <div class="stats">
            <div class="stat">
                <p>My Assignments</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="stat">
                <p>Total Submissions</p>
                <h2><?= $subs ?></h2>
            </div>
            <div class="stat">
                <p>Late Submissions</p>
                <h2><?= $late ?></h2>
            </div>
            <div class="stat">
                <p>Status</p>
                <h2 style="color: var(--success); font-size: 24px; padding-top: 5px;">Active</h2>
            </div>
        </div>

        <div class="card" style="border-top: 4px solid var(--secondary) !important;">
            <h3>Teacher Control Tools</h3>
            <p style="margin-top: 8px;">Create assignments, manage upcoming deadlines, track pending student lists, and systematically evaluate submitted work with precise marks and feedback criteria loops.</p>
        </div>
    </main>
</div>

<footer class="app-footer">
    <div>
        &copy; <?php echo date('Y'); ?> <strong>Assignment Manager</strong>. All Rights Reserved.
    </div>
</footer>

</body>
</html>