<?php
session_start();
// Redirect to dashboard if already logged in
if (isset($_SESSION['uid'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if (isset($_SESSION['login_error'])) {
    $error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management - Login</title>
    <link rel="stylesheet" href="loginstyle.css">
</head>
<body>
    <div class="Container">
    <div class="login-container">
        <div class="login-header">
            <h1>Employee Manager</h1>
            <p>Please sign in to access your account</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <p><?= $error ?></p>
            </div>
        <?php endif; ?>
        
        <form class="login-form" action="../controller/login_controller.php" method="post">
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
            </div>
            
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
            </div>
            
            <button type="submit" class="login-btn">Sign In</button>
        </form>
        
        <div class="login-footer">
            <p>Don't have an account? <a href="Register.php">Register now</a></p>
        </div>
    </div>
    </div>
</body>
</html>