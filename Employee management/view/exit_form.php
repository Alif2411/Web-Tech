<?php
// exit_form.php

session_start();

// Check if user is logged in (standardized to use 'uid')
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit();
}

// Handle exit form
require_once '../controller/exit_controller.php';
$data = handleExitForm();
extract($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exit Form - Employee Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="portalstyle.css">
    <script src="script.js" defer></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <main>
        <div class="container">
            <h2>Employee Exit Form</h2>
            
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="exit-form">
                <form action="exit_form.php" method="post">
                    <div class="form-group">
                        <label for="leaving_reason">Reason for Leaving:</label>
                        <textarea id="leaving_reason" name="leaving_reason" rows="4" required><?= 
                            htmlspecialchars($formData['leaving_reason']) 
                        ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Satisfaction Rating:</label>
                        <div class="rating-container">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <label class="rating-option">
                                    <input type="radio" name="satisfaction" value="<?= $i ?>" 
                                        <?= $formData['satisfaction'] == $i ? 'checked' : '' ?> required>
                                    <?= $i ?>
                                </label>
                            <?php endfor; ?>
                            <div class="rating-labels">
                                <span>1 (Very Dissatisfied)</span>
                                <span>5 (Very Satisfied)</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="knowledge_transfer">Knowledge Transfer:</label>
                        <textarea id="knowledge_transfer" name="knowledge_transfer" rows="6" required><?= 
                            htmlspecialchars($formData['knowledge_transfer']) 
                        ?></textarea>
                        <p class="form-hint">Please share important information about your projects, responsibilities, and processes</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="feedback">Feedback/Suggestions:</label>
                        <textarea id="feedback" name="feedback" rows="4"><?= 
                            htmlspecialchars($formData['feedback']) 
                        ?></textarea>
                        <p class="form-hint">Share any suggestions for improvement</p>
                    </div>
                    
                    <button type="submit" class="btn">Submit Exit Form</button>
                </form>
            </div>
            
            <?php if (!empty($submissions)): ?>
                <div class="submission-history">
                    <h3>Your Previous Submissions</h3>
                    <div class="history-list">
                        <?php foreach ($submissions as $submission): ?>
                            <div class="submission-item">
                                <div class="submission-header">
                                    <span class="submission-date">
                                        <?= date('M d, Y h:i A', strtotime($submission['submitted_at'])) ?>
                                    </span>
                                    <span class="satisfaction-rating">
                                        Satisfaction: <?= $submission['satisfaction_rating'] ?>/5
                                    </span>
                                </div>
                                <div class="submission-details">
                                    <p><strong>Reason:</strong> <?= htmlspecialchars($submission['leaving_reason']) ?></p>
                                    <p><strong>Knowledge Transfer:</strong> <?= htmlspecialchars($submission['knowledge_transfer']) ?></p>
                                    <?php if (!empty($submission['feedback'])): ?>
                                        <p><strong>Feedback:</strong> <?= htmlspecialchars($submission['feedback']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?= date('Y') ?> Employee Management System</p>
    </footer>
</body>
</html>