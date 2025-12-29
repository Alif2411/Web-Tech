<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'EmployeeManagement');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connect to database
function connectDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8';
            $db = new PDO($dsn, DB_USER, DB_PASS);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection error. Please try again later.");
        }
    }
    
    return $db;
}

// Check if username exists
function usernameExists($username) {
    $db = connectDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM User WHERE Username = ?");
    $stmt->execute([$username]);
    return $stmt->fetchColumn() > 0;
}

// Check if email exists
function emailExists($email) {
    $db = connectDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM Employee WHERE Email = ?");
    $stmt->execute([$email]);
    return $stmt->fetchColumn() > 0;
}

// Create new user (set status to Pending)
function createUser($username, $password, $fullName, $address, $email, $phone, $designation) {
    $db = connectDB();
    
    try {
        $db->beginTransaction();
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into User table with Pending status
        $stmt = $db->prepare("INSERT INTO User (Username, Password, Status) VALUES (?, ?, 'Pending')");
        $stmt->execute([$username, $hashedPassword]);
        
        $uid = $db->lastInsertId();
        
        $stmt = $db->prepare("INSERT INTO Employee (FullName, Address, Email, PhoneNumber, Designation, UID) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $fullName, 
            $address, 
            $email, 
            $phone, 
            $designation, 
            $uid
        ]);
        
        $db->commit();
        return $uid;
    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Database error: " . $e->getMessage());
        return false;
    }
}

function getPendingRegistrations() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT u.UID, u.Username, e.* 
                            FROM User u
                            JOIN Employee e ON u.UID = e.UID
                            WHERE u.Status = 'Pending'
                            ORDER BY u.UID DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching pending registrations: " . $e->getMessage());
        return [];
    }
}

function updateUserStatus($uid, $status) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("UPDATE User SET Status = ? WHERE UID = ?");
        return $stmt->execute([$status, $uid]);
    } catch (PDOException $e) {
        error_log("Error updating user status: " . $e->getMessage());
        return false;
    }
}

function isHR($e_id) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("SELECT IsHR FROM Employee WHERE E_ID = ?");
        $stmt->execute([$e_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result && $result['IsHR'] == 1;
    } catch (PDOException $e) {
        error_log("Error checking HR status: " . $e->getMessage());
        return false;
    }
}

function getManagerOptions() {
    $db = connectDB();
    $stmt = $db->prepare("SELECT E_ID, FullName, Designation FROM Employee WHERE Designation LIKE '%Manager%'");
    $stmt->execute();
    return $stmt->fetchAll();
}

function validateUser($username, $password) {
    $db = connectDB();
    
    try {
        $stmt = $db->prepare("SELECT UID, Password FROM User WHERE Username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['Password'])) {
            return $user['UID'];
        }
        return false;
    } catch (PDOException $e) {
        error_log("Login error: " . $e->getMessage());
        return false;
    }
}

function getEmployeeByUID($uid) {
    $db = connectDB();
    
    try {
        $stmt = $db->prepare("SELECT * FROM Employee WHERE UID = ?");
        $stmt->execute([$uid]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Employee fetch error: " . $e->getMessage());
        return false;
    }
}

function getAllEmployees() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT * FROM Employee ORDER BY FullName");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching employees: " . $e->getMessage());
        return [];
    }
}

function getEmployeeById($id) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("SELECT * FROM Employee WHERE E_ID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching employee: " . $e->getMessage());
        return false;
    }
}

function getLeaveTypes() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT * FROM LeaveType ORDER BY LeaveTypeName");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching leave types: " . $e->getMessage());
        return [];
    }
}

function createLeaveRequest($e_id, $leaveTypeID, $leaveStart, $leaveEnd, $comment) {
    $db = connectDB();
    
    try {
        $stmt = $db->prepare("INSERT INTO LeaveRequest (E_ID, LeaveTypeID, LeaveStart, LeaveEnd, Status, Comment) 
                              VALUES (?, ?, ?, ?, 'Pending', ?)");
        $stmt->execute([$e_id, $leaveTypeID, $leaveStart, $leaveEnd, $comment]);
        return $db->lastInsertId();
    } catch (PDOException $e) {
        error_log("Error creating leave request: " . $e->getMessage());
        return false;
    }
}

function getEmployeeLeaveRequests($e_id) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("SELECT lr.*, lt.LeaveTypeName 
                              FROM LeaveRequest lr
                              JOIN LeaveType lt ON lr.LeaveTypeID = lt.LeaveTypeID
                              WHERE lr.E_ID = ?
                              ORDER BY lr.LeaveStart DESC");
        $stmt->execute([$e_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching leave requests: " . $e->getMessage());
        return [];
    }
}

function getAllPendingLeaveRequests() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT lr.*, e.FullName, e.Designation, lt.LeaveTypeName 
                            FROM LeaveRequest lr
                            JOIN Employee e ON lr.E_ID = e.E_ID
                            JOIN LeaveType lt ON lr.LeaveTypeID = lt.LeaveTypeID
                            WHERE lr.Status = 'Pending'
                            ORDER BY lr.LeaveStart ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching pending leave requests: " . $e->getMessage());
        return [];
    }
}

function updateLeaveRequestStatus($leaveRequestId, $status) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("UPDATE LeaveRequest 
                              SET Status = ?, DecisionDate = NOW() 
                              WHERE LeaveRequestID = ?");
        return $stmt->execute([$status, $leaveRequestId]);
    } catch (PDOException $e) {
        error_log("Error updating leave request: " . $e->getMessage());
        return false;
    }
}

function getLeaveRequestById($leaveRequestId) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("SELECT lr.*, e.FullName, e.Designation, lt.LeaveTypeName 
                              FROM LeaveRequest lr
                              JOIN Employee e ON lr.E_ID = e.E_ID
                              JOIN LeaveType lt ON lr.LeaveTypeID = lt.LeaveTypeID
                              WHERE lr.LeaveRequestID = ?");
        $stmt->execute([$leaveRequestId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching leave request: " . $e->getMessage());
        return false;
    }
}

function createAnnouncement($title, $content, $e_id) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("INSERT INTO Announcement (Title, Content, E_ID) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $e_id]);
        return $db->lastInsertId();
    } catch (PDOException $e) {
        error_log("Error creating announcement: " . $e->getMessage());
        return false;
    }
}

function getAllAnnouncements() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT a.*, e.FullName 
                            FROM Announcement a
                            JOIN Employee e ON a.E_ID = e.E_ID
                            ORDER BY a.PublishDate DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching announcements: " . $e->getMessage());
        return [];
    }
}

function getAnnouncementById($id) {
    $db = connectDB();
    try {
        $stmt = $db->prepare("SELECT a.*, e.FullName 
                              FROM Announcement a
                              JOIN Employee e ON a.E_ID = e.E_ID
                              WHERE a.AnnouncementID = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching announcement: " . $e->getMessage());
        return false;
    }
}

function getTotalEmployees() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT COUNT(*) FROM Employee");
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error fetching employee count: " . $e->getMessage());
        return 0;
    }
}

function getPendingLeaveRequests() {
    $db = connectDB();
    try {
        $stmt = $db->query("SELECT COUNT(*) FROM LeaveRequest WHERE Status = 'Pending'");
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error fetching pending leave count: " . $e->getMessage());
        return 0;
    }
}

function getActiveAnnouncements() {
    $db = connectDB();
    try {
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $stmt = $db->prepare("SELECT COUNT(*) FROM Announcement WHERE PublishDate >= ?");
        $stmt->execute([$thirtyDaysAgo]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error fetching active announcements: " . $e->getMessage());
        return 0;
    }
}

function getRecentActivity() {
    $db = connectDB();
    try {
        $stmt = $db->query("(
                SELECT 'Leave' AS type, 
                       CONCAT('Leave request by ', e.FullName) AS title, 
                       lr.RequestDate AS date 
                FROM LeaveRequest lr
                JOIN Employee e ON lr.E_ID = e.E_ID
                ORDER BY lr.RequestDate DESC 
                LIMIT 3
            ) UNION ALL (
                SELECT 'Announcement' AS type, 
                       Title AS title, 
                       PublishDate AS date 
                FROM Announcement 
                ORDER BY PublishDate DESC 
                LIMIT 2
            ) 
            ORDER BY date DESC 
            LIMIT 5");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error fetching recent activity: " . $e->getMessage());
        return [];
    }
}

// Get user by username
function getUserByUsername($username) {
    $db = connectDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    return $stmt->fetch();
}

// Verify user credentials
function verifyUser($username, $password) {
    $user = getUserByUsername($username);
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Save document metadata to database
function saveDocument($userId, $filename, $filepath, $filesize, $filetype) {
    $db = connectDB();
    $stmt = $db->prepare("
        INSERT INTO documents (user_id, filename, filepath, filesize, filetype)
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $filename, $filepath, $filesize, $filetype]);
}

// Get documents for a user
function getUserDocuments($userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT id, filename, filesize, filetype, uploaded_at 
        FROM documents 
        WHERE user_id = ?
        ORDER BY uploaded_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getDocument($documentId, $userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT * FROM documents 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$documentId, $userId]);
    return $stmt->fetch();
}

// Delete document from database
function deleteDocument($documentId, $userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        DELETE FROM documents 
        WHERE id = ? AND user_id = ?
    ");
    return $stmt->execute([$documentId, $userId]);
}

// Get document path for download
function getDocumentPath($documentId, $userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT filepath 
        FROM documents 
        WHERE id = ? AND user_id = ?
    ");
    $stmt->execute([$documentId, $userId]);
    return $stmt->fetchColumn();
}

// Save exit form submission
function saveExitForm($userId, $leavingReason, $satisfaction, $knowledge, $feedback) {
    $db = connectDB();
    $stmt = $db->prepare("
        INSERT INTO exit_forms 
        (user_id, leaving_reason, satisfaction_rating, knowledge_transfer, feedback)
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $leavingReason, $satisfaction, $knowledge, $feedback]);
}

// Get user's exit form submissions
function getUserExitForms($userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT * FROM exit_forms 
        WHERE user_id = ?
        ORDER BY submitted_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Reviews functions
function saveReview($userId, $reviewDate, $rating, $feedback) {
    $db = connectDB();
    $stmt = $db->prepare("
        INSERT INTO reviews 
        (user_id, review_date, performance_rating, feedback)
        VALUES (?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $reviewDate, $rating, $feedback]);
}

function getUserReviews($userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT * FROM reviews 
        WHERE user_id = ?
        ORDER BY review_date DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// Goals functions
function saveGoal($userId, $title, $description, $targetDate, $status = 'Not Started', $progress = 0) {
    $db = connectDB();
    $stmt = $db->prepare("
        INSERT INTO goals 
        (user_id, title, description, target_date, status, progress)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$userId, $title, $description, $targetDate, $status, $progress]);
}

function getUserGoals($userId) {
    $db = connectDB();
    $stmt = $db->prepare("
        SELECT * FROM goals 
        WHERE user_id = ?
        ORDER BY target_date ASC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function updateGoalStatus($goalId, $userId, $status, $progress) {
    $db = connectDB();
    $stmt = $db->prepare("
        UPDATE goals 
        SET status = ?, progress = ?
        WHERE id = ? AND user_id = ?
    ");
    return $stmt->execute([$status, $progress, $goalId, $userId]);
}

?>