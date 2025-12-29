<?php
// leave_request.php - View


session_start();
if (!isset($_SESSION['uid']) || !isset($_SESSION['employee'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

$e_id = $_SESSION['employee']['E_ID'];

$leaveTypes = getLeaveTypes();

$leaveRequests = getEmployeeLeaveRequests($e_id);


$success = isset($_SESSION['leave_success']) ? $_SESSION['leave_success'] : null;
$error = isset($_SESSION['leave_error']) ? $_SESSION['leave_error'] : null;


unset($_SESSION['leave_success']);
unset($_SESSION['leave_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Request</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="page-content">
            <h1>Request Leave</h1>
            <p>Submit a new leave request or view your previous requests</p>
            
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
            
            <div class="leave-container">
                <div class="leave-form-section">
                    <h2>New Leave Request</h2>
                    <form id="leave-request-form" action="../controller/leave_request_controller.php" method="post">
                        <div class="form-group">
                            <label for="leaveType">Leave Type</label><br>
                            <select id="leaveType" name="leaveType" required>
                                <option value="">Select Leave Type</option>
                                <?php foreach ($leaveTypes as $type): ?>
                                    <option value="<?= $type['LeaveTypeID'] ?>"><?= htmlspecialchars($type['LeaveTypeName']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="startDate">Start Date </label><br>
                                <input type="date" id="startDate" name="startDate" required><br>
                            </div>
                            
                            <div class="form-group">
                                <label for="endDate">End Date </label><br>
                                <input type="date" id="endDate" name="endDate" required><br>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="comment">Comments</label><br>
                            <textarea id="comment" name="comment" placeholder="Provide any additional information about your leave request"></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Submit Request</button>
                    </form>
                </div>
                
                <div class="leave-history-section">
                    <h2>Your Leave History</h2>
                    
                    <?php if (count($leaveRequests) > 0): ?>
                        <div class="leave-requests">
                            <?php foreach ($leaveRequests as $request): ?>
                                <div class="leave-card status-<?= strtolower($request['Status']) ?>">
                                    <div class="leave-header">
                                        <span class="leave-type"><?= htmlspecialchars($request['LeaveTypeName']) ?></span>
                                        <span class="leave-status"><?= $request['Status'] ?></span>
                                    </div>
                                    
                                    <div class="leave-dates">
                                        <span><?= date('M d, Y', strtotime($request['LeaveStart'])) ?></span>
                                        <span>to</span>
                                        <span><?= date('M d, Y', strtotime($request['LeaveEnd'])) ?></span>
                                    </div>
                                    
                                    <?php if (!empty($request['Comment'])): ?>
                                        <div class="leave-comment">
                                            <p><?= htmlspecialchars($request['Comment']) ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="leave-meta">
                                        <span>Requested on <?= date('M d, Y', strtotime($request['RequestDate'] ?? 'now')) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-leave-requests">
                            <p>You haven't submitted any leave requests yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="leave_request.js"></script>
</body>
</html>