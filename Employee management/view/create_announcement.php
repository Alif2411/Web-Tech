<?php
// create_announcement.php - View

session_start();
if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

// Check for success/error messages
$success = isset($_SESSION['announcement_success']) ? $_SESSION['announcement_success'] : null;
$error = isset($_SESSION['announcement_error']) ? $_SESSION['announcement_error'] : null;

unset($_SESSION['announcement_success']);
unset($_SESSION['announcement_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Announcement</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="page-content">
            <h1>Create New Announcement</h1>
            <p>Share important information with all employees</p>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <p><?= $success ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>
            
            <form action="../controller/create_announcement_controller.php" method="post" class="announcement-form">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required placeholder="Enter announcement title">
                </div>
                
                <div class="form-group">
                    <label for="content">Content *</label>
                    <textarea id="content" name="content" rows="8" required placeholder="Enter announcement content"></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Publish Announcement</button>
            </form>
        </div>
    </div>
    
    <script src="announcement.js"></script>
</body>
</html>