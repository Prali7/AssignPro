<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

if (isset($_POST['update_credentials'])) {
    $current_pass = mysqli_real_escape_string($conn, $_POST['current_pass']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_pass']);
    $confirm_pass = mysqli_real_escape_string($conn, $_POST['confirm_pass']);
    
  
$res = mysqli_query($conn, "SELECT password FROM users WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($res);

if ($current_pass === $user['password']) { 
    if ($new_pass === $confirm_pass) {
        mysqli_query($conn, "UPDATE users SET password = '$new_pass' WHERE id = '$user_id'");
        $msg = "<p style='color:green;'>Password updated successfully!</p>";
    } else {
        $msg = "<p style='color:red;'>New passwords do not match.</p>";
    }
} else {
    $msg = "<p style='color:red;'>Incorrect current password.</p>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Account Settings - Assignment Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container" style="max-width:500px; margin-top:100px;">
        <div class="card">
            <h2>Change Credentials</h2>
            <?php echo $msg; ?>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_pass" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>New Secure Password</label>
                    <input type="password" name="new_pass" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_pass" class="form-control" required>
                </div>
                <button type="submit" name="update_credentials" class="btn-teal">Update Credentials</button>
                <a href="index.php" style="display:block; margin-top:15px; text-align:center; color: #718096; text-decoration:none;">Back to Dashboard</a>
            </form>
        </div>
    </div>
    <footer class="app-footer">
        <div>&copy; <?php echo date('Y'); ?> <strong>Assignment Manager</strong>.</div>
    </footer>
</body>
</html>