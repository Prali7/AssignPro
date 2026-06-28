<?php
// Core application dependency mapping handles your session setup automatically!
require_once '../includes.php'; 
checkRole('admin');

require_once '../config/db.php';
require_once '../config/mail.php';

$status_msg = "";

if (isset($_POST['create_user'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $role = mysqli_real_escape_string($conn, $_POST['role']); 
    
    // Auto-extract a username from the email address (e.g., samir@gmail.com -> samir)
    $username = explode('@', $email)[0];
    
    // Check both unique identifier keys to prevent duplication crashes
    $check_user = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' OR username = '$username'");
    
    if (mysqli_num_rows($check_user) > 0) {
        $status_msg = "
        <div class='alert alert-danger'>
            <strong>Registration Blocked:</strong> A user with this email or username (<code>$username</code>) already exists.
        </div>";
    } else {
        // Generate a simple 8-character plain text password matching your system seed standard
        $temp_password = bin2hex(random_bytes(4)); 
        
        // Plain text injection (NO HASHING) matching your user login parameters
        $insert = "INSERT INTO users (name, username, email, password, role) VALUES ('$name', '$username', '$email', '$temp_password', '$role')";
        
        if (mysqli_query($conn, $insert)) {
            if (sendCredentialsEmail($email, $name, $temp_password, $role)) {
                $status_msg = "<div class='alert alert-success'>🎉 <strong>Success!</strong> Account created. Password sent to Gmail.</div>";
            } else {
                $status_msg = "<div class='alert alert-success'>✔ <strong>Saved to DB!</strong> Mail delivery failed. Plain Password is: <code class='fallback-pass'>$temp_password</code></div>";
            }
        }
    }
}

// Fetch existing platform accounts to populate the overview table
$all_users = $conn->query("SELECT id, name, username, email, role, created_at FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Assignment Manager</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        
        .panel-card { 
            max-width: 1000px; 
            margin: 20px auto 30px auto; 
            border-top: 4px solid var(--secondary, #008080) !important; 
        }
        .subtitle { 
            margin: 5px 0 20px 0; 
            font-size: 14px; 
            color: var(--muted, #6b7280); 
            line-height: 1.5; 
        }
        .styled-form label { 
            display: block; 
            font-weight: 600; 
            margin: 15px 0 6px 0; 
            font-size: 14px; 
            color: var(--text, #1f2937); 
        }
        .form-actions { 
            margin-top: 30px; 
            border-top: 1px solid var(--border, #e5e7eb); 
            padding-top: 20px; 
            text-align: right; 
        }
        .fallback-pass { 
            background: #feebc8; 
            padding: 2px 6px; 
            border-radius: 4px; 
            font-family: monospace; 
            font-size: 15px; 
            color: #c05621; 
            font-weight: bold;
        }
        .role-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 5px;
            text-transform: capitalize;
        }
        .role-teacher { background: #e0f2fe; color: #0369a1; }
        .role-student { background: #f0fdf4; color: #15803d; }
        .role-admin { background: #f3e8ff; color: #6b21a8; }
    </style>
</head>
<body>

<nav class="app-navbar">
    <div class="nav-container">
        <span class="brand-logo">Assignment Manager</span>
        <div class="nav-links">
            <span class="welcome-text">Logged in as: <b>Admin</b></span>
        </div>
    </div>
</nav>

<div class="dashboard">
    <aside class="sidebar">
        <h2>System Menus</h2>
        <a href="dashboard.php">Dashboard Overview</a>
        <a class="active" href="users.php">Register System Users</a>
        <a href="../logout.php" style="color: #f87171; margin-top: 30px;"> Logout</a>
    </aside>

    <main class="main">
        <h1>User Management</h1>
        
        <div class="card panel-card" style="max-width: 750px; margin: 20px 0 40px 0;">
            <div class="card-header">
                <h2>Register System Users</h2>
                <p class="subtitle">Add new members to the platform.</p>
            </div>
            
            <?php echo $status_msg; ?>
            
            <form action="" method="POST" class="styled-form">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" placeholder="e.g., John Doe" required>
                    </div>
                    <div>
                        <label for="email">Gmail Address</label>
                        <input type="email" id="email" name="email" placeholder="username@gmail.com" required>
                    </div>
                </div>
                
                <div style="max-width: 50%;">
                    <label for="role"> Role </label>
                    <select id="role" name="role" required>
                        <option value="" disabled selected>Select role</option>
                        <option value="teacher">Teacher</option>
                        <option value="student">Student</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="create_user" class="btn btn-primary" style="padding: 12px 24px;">
                        Credentials
                    </button>
                </div>
            </form>
        </div>

        <h2>System Users Directory</h2>
        <div class="table-wrap" style="margin-top: 15px;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email Address</th>
                        <th>System Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($all_users && $all_users->num_rows > 0): ?>
                        <?php while($row = $all_users->fetch_assoc()): 
                           
                            $roleClass = 'role-student';
                            if($row['role'] === 'teacher') $roleClass = 'role-teacher';
                            if($row['role'] === 'admin') $roleClass = 'role-admin';
                        ?>
                            <tr>
                                <td><code>#<?= $row['id'] ?></code></td>
                                <td><strong><?= e($row['name']) ?></strong></td>
                                <td><code><?= e($row['username']) ?></code></td>
                                <td><?= e($row['email']) ?></td>
                                <td>
                                    <span class="role-badge <?= $roleClass ?>">
                                        <?= e($row['role']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--muted); padding: 20px;">
                                No system records found in the users table database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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