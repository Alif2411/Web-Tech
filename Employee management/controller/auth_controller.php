<?php
// auth_controller.php

session_start();
require_once '../model/db_functions.php';

function handleLogin()
{
    // Check if already logged in
    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit();
    }

    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        if (!empty($username) && !empty($password)) {
            $user = verifyUser($username, $password);
            if ($user) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Please enter both username and password';
        }
    }

    return $error;
}

function handleLogout()
{
    // Unset all session variables
    $_SESSION = [];

    // Destroy the session
    session_destroy();

    // Redirect to login page
    header('Location: ../view/login.php');
    exit();
}
?>