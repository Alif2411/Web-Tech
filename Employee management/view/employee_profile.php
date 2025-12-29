<?php
// employee_profile.php - Employee Profile Page


session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit();
}


$employeeId = isset($_GET['id']) ? intval($_GET['id']) : 0;


require_once '../model/db_functions.php';

// Get employee details
try {
    $db = connectDB();
    $stmt = $db->prepare("SELECT * FROM Employee WHERE E_ID = ?");
    $stmt->execute([$employeeId]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $employee = false;
}

if (!$employee) {
    header('Location: employees.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile - <?= htmlspecialchars($employee['FullName']) ?></title>
    <link rel="stylesheet" href="portalstyle.css">
    <style>
        
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <a href="employees.php" class="back-button">Back to Directory</a>
        
        <div class="employee-profile">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?= strtoupper(substr(explode(' ', $employee['FullName'])[0], 0, 1)) ?>
                </div>
                
                <div class="profile-info">
                    <h1 class="profile-name"><?= htmlspecialchars($employee['FullName']) ?></h1>
                    <div class="profile-designation"><?= htmlspecialchars($employee['Designation']) ?></div>
                    
                    <div class="contact-info">
                        <?php if (!empty($employee['Email'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Email</span>
                            <span class="detail-value"><?= htmlspecialchars($employee['Email']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($employee['PhoneNumber'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Phone</span>
                            <span class="detail-value"><?= htmlspecialchars($employee['PhoneNumber']) ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($employee['Address'])): ?>
                        <div class="detail-item">
                            <span class="detail-label">Address</span>
                            <span class="detail-value"><?= htmlspecialchars($employee['Address']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            

        </div>
    </div>
</body>
</html>