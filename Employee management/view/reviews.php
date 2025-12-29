<?php
// reviews.php

session_start();

// Check if user is logged in (standardized to use 'uid')
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit();
}

// Handle reviews and goals
require_once '../controller/reviews_controller.php';
$data = handleReviewsAndGoals();
extract($data);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviews & Goals - Employee Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="portalstyle.css">
    <script src="script.js" defer></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <main>
        <div class="container">
            <h2>Performance Reviews & Goal Tracking</h2>
            
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <div class="reviews-goals-container">
                <!-- Performance Reviews Section -->
                <div class="section">
                    <h3>Performance Reviews</h3>
                    
                    <div class="review-form">
                        <form action="reviews.php" method="post">
                            <div class="form-group">
                                <label for="review_date">Review Date:</label>
                                <input type="date" id="review_date" name="review_date" 
                                       value="<?= htmlspecialchars($reviewFormData['review_date']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="rating">Performance Rating (1-5):</label>
                                <select id="rating" name="rating" required>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" 
                                            <?= $reviewFormData['rating'] == $i ? 'selected' : '' ?>>
                                            <?= $i ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="feedback">Feedback:</label>
                                <textarea id="feedback" name="feedback" rows="5" required><?= 
                                    htmlspecialchars($reviewFormData['feedback']) 
                                ?></textarea>
                            </div>
                            
                            <button type="submit" name="submit_review" class="btn">Submit Review</button>
                        </form>
                    </div>
                    
                    <?php if (!empty($reviews)): ?>
                        <div class="reviews-list">
                            <h4>Review History</h4>
                            <div class="review-items">
                                <?php foreach ($reviews as $review): ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <span class="review-date">
                                                <?= date('M d, Y', strtotime($review['review_date'])) ?>
                                            </span>
                                            <span class="review-rating">
                                                Rating: <?= $review['performance_rating'] ?>/5
                                            </span>
                                        </div>
                                        <div class="review-content">
                                            <p><?= nl2br(htmlspecialchars($review['feedback'])) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Goals Section -->
                <div class="section">
                    <h3>Goal Management</h3>
                    
                    <div class="goal-form">
                        <form action="reviews.php" method="post">
                            <div class="form-group">
                                <label for="title">Goal Title:</label>
                                <input type="text" id="title" name="title" 
                                       value="<?= htmlspecialchars($goalFormData['title']) ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description:</label>
                                <textarea id="description" name="description" rows="3" required><?= 
                                    htmlspecialchars($goalFormData['description']) 
                                ?></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="target_date">Target Date:</label>
                                    <input type="date" id="target_date" name="target_date" 
                                           value="<?= htmlspecialchars($goalFormData['target_date']) ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="status">Status:</label>
                                    <select id="status" name="status">
                                        <option value="Not Started" <?= $goalFormData['status'] == 'Not Started' ? 'selected' : '' ?>>Not Started</option>
                                        <option value="In Progress" <?= $goalFormData['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="Completed" <?= $goalFormData['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                        <option value="On Hold" <?= $goalFormData['status'] == 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="progress">Progress (%):</label>
                                    <input type="number" id="progress" name="progress" min="0" max="100"
                                           value="<?= htmlspecialchars($goalFormData['progress']) ?>" required>
                                </div>
                            </div>
                            
                            <button type="submit" name="submit_goal" class="btn">Create Goal</button>
                        </form>
                    </div>
                    
                    <?php if (!empty($goals)): ?>
                        <div class="goals-list">
                            <h4>Your Goals</h4>
                            <div class="goal-items">
                                <?php foreach ($goals as $goal): ?>
                                    <div class="goal-item">
                                        <div class="goal-header">
                                            <h4><?= htmlspecialchars($goal['title']) ?></h4>
                                            <span class="goal-status <?= str_replace(' ', '-', strtolower($goal['status'])) ?>">
                                                <?= $goal['status'] ?>
                                            </span>
                                        </div>
                                        
                                        <div class="goal-details">
                                            <p><?= nl2br(htmlspecialchars($goal['description'])) ?></p>
                                        </div>
                                        
                                        <div class="goal-meta">
                                            <div class="progress-container">
                                                <div class="progress-bar" style="width: <?= $goal['progress'] ?>%">
                                                    <span><?= $goal['progress'] ?>%</span>
                                                </div>
                                            </div>
                                            
                                            <div class="goal-dates">
                                                <span>Target: <?= date('M d, Y', strtotime($goal['target_date'])) ?></span>
                                                <span>Created: <?= date('M d, Y', strtotime($goal['created_at'])) ?></span>
                                            </div>
                                        </div>
                                        
                                        <form action="reviews.php" method="post" class="goal-update-form">
                                            <input type="hidden" name="goal_id" value="<?= $goal['id'] ?>">
                                            
                                            <div class="form-row">
                                                <div class="form-group">
                                                    <select name="status">
                                                        <option value="Not Started" <?= $goal['status'] == 'Not Started' ? 'selected' : '' ?>>Not Started</option>
                                                        <option value="In Progress" <?= $goal['status'] == 'In Progress' ? 'selected' : '' ?>>In Progress</option>
                                                        <option value="Completed" <?= $goal['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                                        <option value="On Hold" <?= $goal['status'] == 'On Hold' ? 'selected' : '' ?>>On Hold</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <input type="number" name="progress" min="0" max="100" 
                                                           value="<?= $goal['progress'] ?>" required>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <button type="submit" name="update_goal" class="btn btn-small">Update</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <p>&copy; <?= date('Y') ?> Employee Management System</p>
    </footer>
</body>
</html>