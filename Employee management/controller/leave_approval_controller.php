<?php
// leave_approval_controller.php

session_start();

if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leaveRequestId = isset($_POST['leaveRequestId']) ? intval($_POST['leaveRequestId']) : 0;
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $managerComment = isset($_POST['managerComment']) ? trim($_POST['managerComment']) : '';
    
    // Validate inputs
    $errors = [];
    
    if ($leaveRequestId <= 0) {
        $errors[] = "Invalid leave request ID";
    }
    
    if (!in_array($action, ['approve', 'deny'])) {
        $errors[] = "Invalid action specified";
    }
    
    $leaveRequest = getLeaveRequestById($leaveRequestId);
    if (!$leaveRequest) {
        $errors[] = "Leave request not found";
    }
    
    if (!empty($errors)) {
        $_SESSION['approval_error'] = implode("<br>", $errors);
        header('Location: ../view/leave_approval.php');
        exit();
    }
    
    // Determine status based on action
    $status = ($action === 'approve') ? 'Approved' : 'Denied';
    
    $success = updateLeaveRequestStatus($leaveRequestId, $status);
    
    if ($success) {
        $_SESSION['approval_success'] = "Leave request has been $status successfully!";
        header('Location: ../view/leave_approval.php');
        exit();
    } else {
        $_SESSION['approval_error'] = "Failed to update leave request. Please try again.";
        header('Location: ../view/leave_approval.php');
        exit();
    }
} else {
    header('Location: ../view/leave_approval.php');
    exit();
}
?>