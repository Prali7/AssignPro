<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/db.php'; 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username']); 
    $password_input = $_POST['password'];

   
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username_input, $username_input); 
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
    
    if ($password_input === $user['password']) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = strtolower($user['role']); 
        $_SESSION['user']    = $user; 

        if ($_SESSION['role'] === 'admin') {
            header('Location: admin/users.php');
        } else {
            header('Location: ' . $_SESSION['role'] . '/dashboard.php');
        }
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Assignment Manager</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { display: flex; align-items: center; justify-content: center; background-color: #f8fafc; min-height: 100vh; margin: 0; }
        .login-card { max-width: 400px; width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 35px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05); border-top: 4px solid #008080; }
        .login-card h2 { margin: 0 0 10px 0; font-size: 24px; color: #2d3748; text-align: center; }
        .login-card p { font-size: 14px; color: #718096; text-align: center; margin: 0 0 25px 0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; color: #4a5568; }
        .alert-danger { background-color: #fff5f5; border: 1px solid #fed7d7; color: #742a2a; padding: 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Assignment Manager</h2>
    
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username or Email</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        
        <button type="submit" class="btn-teal" style="width:100%; padding: 12px; font-size: 15px; margin-top: 10px;">
            Login
        </button>
    </form>
</div>

</body>
</html>