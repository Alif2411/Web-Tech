<?php
session_start();

require_once '../model/db_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $formData = [
        'fullName' => trim($_POST['fullName']),
        'address' => trim($_POST['address']),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone']),
        'designation' => trim($_POST['designation']),
        'username' => trim($_POST['username']),
        'password' => $_POST['password'],
        'confirmPassword' => $_POST['confirmPassword']
    ];
    
    $_SESSION['form_data'] = $formData;
    
    $errors = [];
    
    if (!preg_match("/^[a-zA-Z ]*$/", $formData['fullName'])) {
        $errors[] = "Full name should contain only letters and spaces";
    }
    
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (!preg_match("/^[0-9]{10,15}$/", $formData['phone'])) {
        $errors[] = "Phone number should be 10-15 digits";
    }
    
    if ($formData['password'] !== $formData['confirmPassword']) {
        $errors[] = "Passwords do not match";
    }
    
    if (strlen($formData['password']) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }
    
    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $formData['username'])) {
        $errors[] = "Username should be 4-20 characters (letters, numbers, underscores)";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../view/Register.php");
        exit();
    }
    
    if (usernameExists($formData['username'])) {
        $_SESSION['errors'] = ["Username already taken"];
        header("Location: ../view/Register.php");
        exit();
    }
    
    if (emailExists($formData['email'])) {
        $_SESSION['errors'] = ["Email already registered"];
        header("Location: ../view/Register.php");
        exit();
    }
    
    // Create user (status will be set to Pending)
    $success = createUser(
        $formData['username'], 
        $formData['password'],
        $formData['fullName'],
        $formData['address'],
        $formData['email'],
        $formData['phone'],
        $formData['designation']
    );
    
    if ($success) {
        unset($_SESSION['form_data']);
        
        // Registration successful
        $_SESSION['registration_success'] = "Registration submitted successfully! Your account is pending approval by HR.";
        header("Location: ../view/Login.php");
    } else {
        $_SESSION['errors'] = ["Registration failed. Please try again."];
        header("Location: ../view/Register.php");
    }
} else {

    header("Location: ../view/Register.php");
}
?>