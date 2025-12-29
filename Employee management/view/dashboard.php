<?php
session_start();

if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

$isHR = isHR($_SESSION['employee']['E_ID']);

// Get pending registrations if HR
$pendingRegistrations = [];
if ($isHR) {
    $pendingRegistrations = getPendingRegistrations();
}

if ($isHR && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $uid = intval($_POST['uid']);
    
    if ($action === 'approve' || $action === 'reject') {
        $status = $action === 'approve' ? 'Approved' : 'Rejected';
        if (updateUserStatus($uid, $status)) {
            $_SESSION['approval_success'] = "User #$uid has been $status successfully!";
        } else {
            $_SESSION['approval_error'] = "Failed to update user status. Please try again.";
        }
        header('Location: dashboard.php');
        exit();
    }
}

$totalEmployees = getTotalEmployees();
$pendingLeaves = getPendingLeaveRequests();
$activeAnnouncements = getActiveAnnouncements();
$recentActivity = getRecentActivity();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Portal - Dashboard</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1>Welcome, <?= htmlspecialchars($_SESSION['employee']['FullName']) ?></h1>
            <p>Here's what's happening in your employee portal</p>
            
            <?php if ($isHR): ?>
                <div class="hr-badge">HR Manager</div>
            <?php endif; ?>
        </div>
        
        <!-- Display success/error messages -->
        <?php if (isset($_SESSION['approval_success'])): ?>
            <div class="success-message">
                <p><?= $_SESSION['approval_success'] ?></p>
            </div>
            <?php unset($_SESSION['approval_success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['approval_error'])): ?>
            <div class="error-message">
                <p><?= $_SESSION['approval_error'] ?></p>
            </div>
            <?php unset($_SESSION['approval_error']); ?>
        <?php endif; ?>
        
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <h3>Total Employees</h3>
                <div class="number"><?= $totalEmployees ?></div>
                <p>All employees in the system</p>
            </div>
            
            <div class="dashboard-card">
                <h3>Pending Leaves</h3>
                <div class="number"><?= $pendingLeaves ?></div>
                <p>Leave requests awaiting approval</p>
            </div>
            
            <div class="dashboard-card">
                <h3>Active Announcements</h3>
                <div class="number"><?= $activeAnnouncements ?></div>
                <p>Posted in the last 30 days</p>
            </div>
            
            <?php if ($isHR): ?>
                <div class="dashboard-card">
                    <h3>Pending Registrations</h3>
                    <div class="number"><?= count($pendingRegistrations) ?></div>
                    <p>Waiting for your approval</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($isHR && count($pendingRegistrations) > 0): ?>
            <div class="pending-registrations">
                <h2>Pending Registrations</h2>
                <div class="registrations-list">
                    <?php foreach ($pendingRegistrations as $registration): ?>
                        <div class="registration-card">
                            <div class="reg-header">
                                <h3>#<?= $registration['UID'] ?> - <?= htmlspecialchars($registration['FullName']) ?></h3>
                                <div class="reg-meta">
                                    <span>Username: <?= htmlspecialchars($registration['Username']) ?></span>
                                    <span>Designation: <?= htmlspecialchars($registration['Designation']) ?></span>
                                </div>
                            </div>
                            
                            <div class="reg-details">
                                <div class="detail-item">
                                    <span class="label">Email:</span>
                                    <span><?= htmlspecialchars($registration['Email']) ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">Phone:</span>
                                    <span><?= htmlspecialchars($registration['PhoneNumber']) ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">Address:</span>
                                    <span><?= htmlspecialchars($registration['Address']) ?></span>
                                </div>
                            </div>
                            
                            <form method="post" class="approval-form">
                                <input type="hidden" name="uid" value="<?= $registration['UID'] ?>">
                                <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
                                <button type="submit" name="action" value="reject" class="reject-btn">Reject</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="recent-activity">
            <h2>Recent Activity</h2>
            
            <?php if (count($recentActivity) > 0): ?>
                <div class="activity-list">
                    <?php foreach ($recentActivity as $activity): 
                        $date = new DateTime($activity['date']);
                        $formattedDate = $date->format('M d, Y');
                    ?>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <?php if ($activity['type'] === 'Leave'): ?>
                                📅
                            <?php else: ?>
                                📢
                            <?php endif; ?>
                        </div>
                        <div class="activity-details">
                            <div class="activity-title"><?= htmlspecialchars($activity['title']) ?></div>
                            <div class="activity-meta">
                                <span class="activity-type"><?= $activity['type'] ?></span>
                                <span class="activity-date"><?= $formattedDate ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-activity">
                    <p>No recent activity found</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>