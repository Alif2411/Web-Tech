<?php
// reviews_controller.php

//session_start();
require_once '../model/db_functions.php';

function handleReviewsAndGoals()
{
    // Check if user is logged in (standardized to use 'uid')
    if (!isset($_SESSION['uid'])) {
        header('Location: ../view/login.php');
        exit();
    }

    $userId = $_SESSION['uid'];
    $error = '';
    $success = '';
    $reviews = [];
    $goals = [];
    $reviewFormData = [
        'review_date' => date('Y-m-d'),
        'rating' => 3,
        'feedback' => ''
    ];
    $goalFormData = [
        'title' => '',
        'description' => '',
        'target_date' => date('Y-m-d', strtotime('+1 month')),
        'status' => 'Not Started',
        'progress' => 0
    ];

    try {
        // Get existing data
        $reviews = getUserReviews($userId);
        $goals = getUserGoals($userId);

        // Handle review submission
        if (isset($_POST['submit_review'])) {
            $reviewDate = trim($_POST['review_date'] ?? '');
            $rating = (int) ($_POST['rating'] ?? 0);
            $feedback = trim($_POST['feedback'] ?? '');

            $reviewFormData = [
                'review_date' => $reviewDate,
                'rating' => $rating,
                'feedback' => $feedback
            ];

            // Validate inputs
            if (empty($reviewDate)) {
                throw new Exception('Review date is required');
            }

            if ($rating < 1 || $rating > 5) {
                throw new Exception('Please select a valid rating (1-5)');
            }

            if (empty($feedback)) {
                throw new Exception('Feedback is required');
            }

            // Save to database
            if (saveReview($userId, $reviewDate, $rating, $feedback)) {
                $success = 'Performance review submitted successfully!';
                $reviews = getUserReviews($userId); // Refresh reviews

                // Reset form data
                $reviewFormData = [
                    'review_date' => date('Y-m-d'),
                    'rating' => 3,
                    'feedback' => ''
                ];
            } else {
                throw new Exception('Failed to save performance review');
            }
        }

        // Handle goal submission
        if (isset($_POST['submit_goal'])) {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $targetDate = trim($_POST['target_date'] ?? '');
            $status = trim($_POST['status'] ?? 'Not Started');
            $progress = (int) ($_POST['progress'] ?? 0);

            $goalFormData = [
                'title' => $title,
                'description' => $description,
                'target_date' => $targetDate,
                'status' => $status,
                'progress' => $progress
            ];

            // Validate inputs
            if (empty($title)) {
                throw new Exception('Goal title is required');
            }

            if (empty($description)) {
                throw new Exception('Goal description is required');
            }

            if (empty($targetDate)) {
                throw new Exception('Target date is required');
            }

            if ($progress < 0 || $progress > 100) {
                throw new Exception('Progress must be between 0-100');
            }

            // Save to database
            if (saveGoal($userId, $title, $description, $targetDate, $status, $progress)) {
                $success = 'Goal created successfully!';
                $goals = getUserGoals($userId); // Refresh goals

                // Reset form data
                $goalFormData = [
                    'title' => '',
                    'description' => '',
                    'target_date' => date('Y-m-d', strtotime('+1 month')),
                    'status' => 'Not Started',
                    'progress' => 0
                ];
            } else {
                throw new Exception('Failed to save goal');
            }
        }

        // Handle goal update
        if (isset($_POST['update_goal'])) {
            $goalId = (int) ($_POST['goal_id'] ?? 0);
            $status = trim($_POST['status'] ?? 'Not Started');
            $progress = (int) ($_POST['progress'] ?? 0);

            if ($goalId < 1) {
                throw new Exception('Invalid goal');
            }

            if ($progress < 0 || $progress > 100) {
                throw new Exception('Progress must be between 0-100');
            }

            // Update goal
            if (updateGoalStatus($goalId, $userId, $status, $progress)) {
                $success = 'Goal updated successfully!';
                $goals = getUserGoals($userId); // Refresh goals
            } else {
                throw new Exception('Failed to update goal');
            }
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    return [
        'reviews' => $reviews,
        'goals' => $goals,
        'reviewFormData' => $reviewFormData,
        'goalFormData' => $goalFormData,
        'error' => $error,
        'success' => $success
    ];
}
?>