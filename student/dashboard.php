<?php 
require_once '../includes.php'; 
checkRole('student');

$sid = $_SESSION['user']['id'];

$total = $conn->query("SELECT COUNT(*) c FROM assignments")->fetch_assoc()['c'];
$done = $conn->query("SELECT COUNT(*) c FROM submissions WHERE student_id=$sid")->fetch_assoc()['c'];
$pending = $total - $done;
$graded = $conn->query("SELECT COUNT(*) c FROM submissions WHERE student_id=$sid AND grade IS NOT NULL")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Workspace - Assignment Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>

<nav class="app-navbar">
    <div class="nav-container">
        <span class="brand-logo">Assignment Manager</span>
        <div class="nav-links">
            <span class="welcome-text">Logged in as: <b>Student Workspace</b></span>
        </div>
    </div>
</nav>

<div class="dashboard">
    <aside class="sidebar">
        <h2>Student Menus</h2>
        <a class="active" href="dashboard.php">Dashboard</a>
        <a href="assignments.php">Assignments</a>
        <a href="grades.php">Grades</a>
        <a href="notifications.php">Notifications</a>
        <a href="../logout.php" style="color: #f87171; margin-top: 30px;"> Logout</a>
    </aside>

    <main class="main">
        <h1>Student Dashboard</h1>
        <p style="color: var(--secondary); font-weight: 600; margin: 5px 0 25px 0; font-size: 14px;">
             Review active course assignments, track timelines, and monitor evaluation remarks.
        </p>

        <div class="stats">
            <div class="stat">
                <p>Total Tasks</p>
                <h2><?= $total ?></h2>
            </div>
            <div class="stat">
                <p>Submitted</p>
                <h2><?= $done ?></h2>
            </div>
            <div class="stat">
                <p>Pending Tasks</p>
                <h2 style="<?= $pending > 0 ? 'color: var(--warning);' : '' ?>"><?= $pending ?></h2>
            </div>
            <div class="stat">
                <p>Graded Tasks</p>
                <h2><?= $graded ?></h2>
            </div>
        </div>

        <div class="card" style="border-top: 4px solid var(--secondary) !important;">
            <h3>Academic Motivation System</h3>
            <p style="margin-top: 8px; color: var(--text);">
                 <strong>Early Bird Advantage:</strong> Submit your project artifacts early ahead of timelines to qualify for potential evaluation bonus points. 
            </p>
            <p style="margin-top: 6px; color: var(--muted); font-size: 14px;">
                 <strong>Deadline Penalty warning:</strong> Submissions processed past the designated time thresholds are flagged late and are subject to penalty marks evaluation metrics by your instructor.
            </p>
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