<?php
// announcements.php - View

session_start();
if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

// Get all announcements
$announcements = getAllAnnouncements();

// Check for success message
$success = isset($_SESSION['announcement_success']) ? $_SESSION['announcement_success'] : null;
unset($_SESSION['announcement_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Announcements</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="page-content">
            <div class="announcement-header">
                <h1>Company Announcements</h1>
                <a href="create_announcement.php" class="create-btn">+ New Announcement</a>
            </div>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <p><?= $success ?></p>
                </div>
            <?php endif; ?>
            
            <?php if (count($announcements) > 0): ?>
                <div class="announcements-grid">
                    <?php foreach ($announcements as $announcement): 
                        $publishDate = new DateTime($announcement['PublishDate']);
                        $formattedDate = $publishDate->format('M d, Y \a\t g:i A');
                    ?>
                    <div class="announcement-card">
                        <div class="announcement-header">
                            <h2><?= htmlspecialchars($announcement['Title']) ?></h2>
                            <div class="announcement-meta">
                                <span class="author">By <?= htmlspecialchars($announcement['FullName']) ?></span>
                                <span class="date"><?= $formattedDate ?></span>
                            </div>
                        </div>
                        
                        <div class="announcement-content">
                            <?= nl2br(htmlspecialchars($announcement['Content'])) ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-announcements">
                    <div class="placeholder-icon">📢</div>
                    <h3>No announcements yet</h3>
                    <p>Be the first to share news with the company</p>
                    <a href="create_announcement.php" class="create-btn">Create Announcement</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>