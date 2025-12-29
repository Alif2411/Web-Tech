<?php
// create_announcement_controller.php


session_start();

if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = isset($_POST['title']) ? trim($_POST['title']) : '';
    $content = isset($_POST['content']) ? trim($_POST['content']) : '';
    $e_id = $_SESSION['employee']['E_ID'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($title)) {
        $errors[] = "Title is required";
    }
    
    if (empty($content)) {
        $errors[] = "Content is required";
    }
    
    if (!empty($errors)) {
        $_SESSION['announcement_error'] = implode("<br>", $errors);
        header('Location: ../view/create_announcement.php');
        exit();
    }
    
    $success = createAnnouncement($title, $content, $e_id);
    
    if ($success) {
        $_SESSION['announcement_success'] = "Announcement published successfully!";
        header('Location: ../view/announcements.php');
        exit();
    } else {
        $_SESSION['announcement_error'] = "Failed to publish announcement. Please try again.";
        header('Location: ../view/create_announcement.php');
        exit();
    }
} else {
    header('Location: ../view/create_announcement.php');
    exit();
}
?>