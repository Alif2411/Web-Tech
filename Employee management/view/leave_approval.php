<?php
// leave_approval.php - View


session_start();
if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}


require_once '../model/db_functions.php';


$pendingRequests = getAllPendingLeaveRequests();


$success = isset($_SESSION['approval_success']) ? $_SESSION['approval_success'] : null;
$error = isset($_SESSION['approval_error']) ? $_SESSION['approval_error'] : null;


unset($_SESSION['approval_success']);
unset($_SESSION['approval_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Approval</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="page-content">
            <h1>Leave Approval Center</h1>
            <p>Review and approve/deny pending leave requests</p>
            
            <?php if ($success): ?>
                <div class="success-message">
                    <p><?= $success ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <p><?= $error ?></p>
                </div>
            <?php endif; ?>
            
            <?php if (count($pendingRequests) > 0): ?>
                <div class="leave-approval-grid">
                    <?php foreach ($pendingRequests as $request): ?>
                        <div class="leave-approval-card">
                            <div class="employee-info">
                                <div class="employee-avatar-small">
                                    <?= strtoupper(substr($request['FullName'], 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="employee-name"><?= htmlspecialchars($request['FullName']) ?></div>
                                    <div class="employee-designation"><?= htmlspecialchars($request['Designation']) ?></div>
                                </div>
                            </div>
                            
                            <div class="leave-details">
                                <div class="leave-type"><?= htmlspecialchars($request['LeaveTypeName']) ?></div>
                                <div class="leave-dates">
                                    <span><?= date('M d, Y', strtotime($request['LeaveStart'])) ?></span>
                                    <span>to</span>
                                    <span><?= date('M d, Y', strtotime($request['LeaveEnd'])) ?></span>
                                </div>
                                
                                <?php 
                                $start = new DateTime($request['LeaveStart']);
                                $end = new DateTime($request['LeaveEnd']);
                                $interval = $start->diff($end);
                                $days = $interval->days + 1; // Inclusive of start and end dates
                                ?>
                                <div class="leave-duration"><?= $days ?> day<?= $days > 1 ? 's' : '' ?></div>
                                
                                <?php if (!empty($request['Comment'])): ?>
                                    <div class="leave-comment">
                                        <p><?= htmlspecialchars($request['Comment']) ?></p>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="request-date">
                                    Submitted on <?= date('M d, Y', strtotime($request['RequestDate'] ?? 'now')) ?>
                                </div>
                            </div>
                            
                            <form class="approval-form" action="../controller/leave_approval_controller.php" method="post">
                                <input type="hidden" name="leaveRequestId" value="<?= $request['LeaveRequestID'] ?>">
                                <div class="form-group">
                                    <label for="managerComment-<?= $request['LeaveRequestID'] ?>">Approver Comment</label>
                                    <textarea id="managerComment-<?= $request['LeaveRequestID'] ?>" 
                                              name="managerComment" 
                                              placeholder="Add any comments about your decision"></textarea>
                                </div>
                                
                                <div class="approval-buttons">
                                    <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
                                    <button type="submit" name="action" value="deny" class="deny-btn">Deny</button>
                                </div>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="no-pending-requests">
                    <div class="placeholder-icon">✅</div>
                    <h3>No pending leave requests</h3>
                    <p>All leave requests have been processed</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>