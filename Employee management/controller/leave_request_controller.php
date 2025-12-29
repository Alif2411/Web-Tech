<?php
// leave_request_controller.php

session_start();

if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $leaveTypeID = isset($_POST['leaveType']) ? intval($_POST['leaveType']) : 0;
    $startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
    $endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $e_id = $_SESSION['employee']['E_ID'];
    
    // Validate inputs
    $errors = [];
    
    if ($leaveTypeID <= 0) {
        $errors[] = "Please select a valid leave type";
    }
    
    if (empty($startDate) || empty($endDate)) {
        $errors[] = "Both start and end dates are required";
    } elseif (strtotime($startDate) > strtotime($endDate)) {
        $errors[] = "End date must be after start date";
    }
    
    if (!empty($errors)) {
        $_SESSION['leave_error'] = implode("<br>", $errors);
        header('Location: ../view/leave_request.php');
        exit();
    }
    
    $success = createLeaveRequest($e_id, $leaveTypeID, $startDate, $endDate, $comment);
    
    if ($success) {
        $_SESSION['leave_success'] = "Your leave request has been submitted successfully!";
        header('Location: ../view/leave_request.php');
        exit();
    } else {
        $_SESSION['leave_error'] = "Failed to submit leave request. Please try again.";
        header('Location: ../view/leave_request.php');
        exit();
    }
} else {
    header('Location: ../view/leave_request.php');
    exit();
}
?>