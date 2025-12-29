<?php
// exit_controller.php

//session_start();
require_once '../model/db_functions.php';

function handleExitForm()
{
    // Check if user is logged in (standardized to use 'uid')
    if (!isset($_SESSION['uid'])) {
        header('Location: ../view/login.php');
        exit();
    }

    $userId = $_SESSION['uid'];
    $error = '';
    $success = '';
    $submissions = [];
    $formData = [
        'leaving_reason' => '',
        'satisfaction' => '',
        'knowledge_transfer' => '',
        'feedback' => ''
    ];

    try {
        // Get existing submissions
        $submissions = getUserExitForms($userId);

        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $leavingReason = trim($_POST['leaving_reason'] ?? '');
            $satisfaction = (int) ($_POST['satisfaction'] ?? 0);
            $knowledge = trim($_POST['knowledge_transfer'] ?? '');
            $feedback = trim($_POST['feedback'] ?? '');

            // Save form data for repopulation
            $formData = [
                'leaving_reason' => $leavingReason,
                'satisfaction' => $satisfaction,
                'knowledge_transfer' => $knowledge,
                'feedback' => $feedback
            ];

            // Validate inputs
            if (empty($leavingReason)) {
                throw new Exception('Please provide a reason for leaving');
            }

            if ($satisfaction < 1 || $satisfaction > 5) {
                throw new Exception('Please select a valid satisfaction rating');
            }

            if (empty($knowledge)) {
                throw new Exception('Knowledge transfer is required');
            }

            // Save to database
            if (saveExitForm($userId, $leavingReason, $satisfaction, $knowledge, $feedback)) {
                $success = 'Exit form submitted successfully!';
                $submissions = getUserExitForms($userId); // Refresh submissions

                // Clear form data
                $formData = [
                    'leaving_reason' => '',
                    'satisfaction' => '',
                    'knowledge_transfer' => '',
                    'feedback' => ''
                ];
            } else {
                throw new Exception('Failed to save exit form');
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    return [
        'submissions' => $submissions,
        'formData' => $formData,
        'error' => $error,
        'success' => $success
    ];
}
?>