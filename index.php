<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment Manager - Academic Portal</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        
        .hero {
            background: linear-gradient(135deg, #008080 0%, #005a5a 100%);
            color: #ffffff;
            padding: 80px 0;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }
        @media (max-width: 768px) {
            .hero-grid { grid-template-columns: 1fr; }
        }
        .hero h1 {
            font-size: 42px;
            margin: 0 0 20px 0;
            line-height: 1.2;
        }
        .hero p {
            font-size: 18px;
            line-height: 1.6;
            margin: 0 0 30px 0;
            opacity: 0.9;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            padding: 30px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .hero-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .hero-card li {
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .hero-card li:last-child { margin-bottom: 0; }
        .section { padding: 60px 0; background: #f8fafc; }
        .section-title {
            text-align: center;
            font-size: 32px;
            color: #2d3748;
            margin: 0 0 40px 0;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .feature-item {
            border-top: 4px solid #008080 !important;
            transition: transform 0.2s ease;
        }
        .feature-item:hover {
            transform: translateY(-5px);
        }
        .feature-item h3 {
            margin: 0 0 12px 0;
            color: #008080;
            font-size: 20px;
        }
        .feature-item p {
            margin: 0;
            color: #718096;
            line-height: 1.6;
            font-size: 15px;
        }
        .btn-light-nav {
            background: #008080;
            color: #ffffff;
            border: 1px solid #008080;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }
        .btn-light-nav:hover {
            background: #005a5a;
        }
        .btn-hero-start {
            background: #ffffff;
            color: #008080;
            padding: 12px 30px;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            border-radius: 6px;
            font-weight: 600;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-hero-start:hover {
            background: #e6f2f2;
        }
    </style>
</head>
<body>

<nav class="app-navbar">
    <div class="nav-container">
        <span class="brand-logo" style="font-size: 24px;">Assignment Manager</span>
        <div class="nav-links">
            <a href="#features" class="nav-btn" style="margin-right: 15px;">Features</a>
            <a href="login.php" class="btn-light-nav">Login</a>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Student Assignment Manager</h1>
            <p>A professional web application for creating assignments, uploading submissions, tracking upcoming deadlines, sending real-time notifications, and evaluating student work.</p>
            <a href="login.php" class="btn-hero-start">Get Started</a>
        </div>
        <div class="hero-card">
            <ul>
                <li> New assignment notifications</li>
                <li> Deadline reminders</li>
                <li> Submission confirmation</li>
                <li> Bonus and penalty system</li>
            </ul>
        </div>
    </div>
</section>

<section id="features" class="section">
    <div class="container">
        <h2 class="section-title">Core Modules</h2>
        <div class="features-grid">
            <div class="card feature-item">
                <h3>Admin Dashboard</h3>
                <p>Create teachers and students, map accounts securely, manage users, and monitor overall system usage parameters.</p>
            </div>
            <div class="card feature-item">
                <h3>Teacher Portal</h3>
                <p>Create detailed assignment criteria, check incoming homework uploads, distribute marks, and provide constructive feedback loops.</p>
            </div>
            <div class="card feature-item">
                <h3>Student Workspace</h3>
                <p>View open academic tasks, upload digital files, monitor structural deadline countdowns, and check published criteria grades.</p>
            </div>
        </div>
    </div>
</section>

<footer class="app-footer">
    <div>
        &copy; <?php echo date('Y'); ?> <strong>Assignment Manager</strong>. All Rights Reserved.
    </div>
</footer>

</body>
</html>
