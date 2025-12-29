<?php
// dashboard_controller.php

session_start();
require_once '../model/db_functions.php';

function getDashboardData()
{
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../view/login.php');
        exit();
    }

    // Return user information
    return [
        'username' => $_SESSION['username'],
        'user_id' => $_SESSION['user_id']
    ];
}
?>