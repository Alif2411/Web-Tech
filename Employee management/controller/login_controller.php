<?php
session_start();

require_once '../model/db_functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validate credentials
    $db = connectDB();
    $stmt = $db->prepare("SELECT UID, Password, Status FROM User WHERE Username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Check if account is approved
        if ($user['Status'] !== 'Approved') {
            $_SESSION['login_error'] = "Your account is pending approval. Please contact HR.";
            header('Location: ../view/login.php');
            exit();
        }
        
        if (password_verify($password, $user['Password'])) {
            // Get employee data
            $stmt = $db->prepare("SELECT * FROM Employee WHERE UID = ?");
            $stmt->execute([$user['UID']]);
            $employee = $stmt->fetch();
            
            if ($employee) {
                $_SESSION['uid'] = $user['UID'];
                $_SESSION['employee'] = $employee;
                
                header('Location: ../view/dashboard.php');
                exit();
            }
        }
    }
    
    $_SESSION['login_error'] = "Invalid username or password";
    header('Location: ../view/login.php');
    exit();
} else {
    header('Location: ../view/login.php');
    exit();
}
?>