<?php

session_start();
if (!isset($_SESSION['uid'])) {
    header('Location: login.php');
    exit();
}

require_once '../model/db_functions.php';

$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$designation = isset($_GET['designation']) ? $_GET['designation'] : '';

$sql = "SELECT * FROM Employee WHERE 1=1";
$params = [];

if (!empty($searchTerm)) {
    $sql .= " AND (FullName LIKE ? OR Designation LIKE ? OR Email LIKE ? OR PhoneNumber LIKE ?)";
    $searchParam = "%$searchTerm%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

if (!empty($designation)) {
    $sql .= " AND Designation LIKE ?";
    $params[] = "%$designation%";
}

$sql .= " ORDER BY FullName";

try {
    $db = connectDB();
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $employees = [];
}

$designations = [];
try {
    $stmt = $db->query("SELECT DISTINCT Designation FROM Employee ORDER BY Designation");
    $designations = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Directory</title>
    <link rel="stylesheet" href="portalstyle.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="page-content">
            <h1>Employee Directory</h1>
            <p>Browse and search through all employees in the system</p>
            
            <!-- Filter Form -->
            <form method="GET" action="employees.php" class="filter-container">
                <div class="filter-group">
                    <label for="search">Search by Name/Contact</label>
                    <input type="text" id="search" name="search" value="<?= htmlspecialchars($searchTerm) ?>" 
                           placeholder="Enter name, email, or phone...">
                </div>
                
                <div class="filter-group">
                    <label for="designation">Designation</label>
                    <select id="designation" name="designation">
                        <option value="">All Designations</option>
                        <?php foreach ($designations as $des): ?>
                            <option value="<?= htmlspecialchars($des) ?>" 
                                <?= $designation == $des ? 'selected' : '' ?>>
                                <?= htmlspecialchars($des) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="filter-btn">Apply Filters</button>
                    <a href="employees.php" class="filter-btn reset-btn">Reset</a>
                </div>
            </form>
            
            <div class="results-count">
                Showing <?= count($employees) ?> employee(s)
            </div>
            
            <div class="employee-grid">
                <?php if (count($employees) > 0): ?>
                    <?php foreach ($employees as $employee): 
                        // Get first letter of first name for avatar
                        $nameParts = explode(' ', $employee['FullName']);
                        $firstName = $nameParts[0];
                        $firstLetter = strtoupper(substr($firstName, 0, 1));
                    ?>
                    <div class="employee-card">
                        <div class="employee-avatar"><?= $firstLetter ?></div>
                        <div class="employee-name"><?= htmlspecialchars($employee['FullName']) ?></div>
                        <div class="employee-designation"><?= htmlspecialchars($employee['Designation']) ?></div>
                        
                        
                        <?php if (!empty($employee['Email'])): ?>
                        <div class="employee-email">
                            <span>✉️</span>
                            <?= htmlspecialchars($employee['Email']) ?>
                        </div>
                        <?php endif; ?>
                        
                        <a href="employee_profile.php?id=<?= $employee['E_ID'] ?>" class="view-profile-btn">View Profile</a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon">👤</div>
                        <h3>No employees found</h3>
                        <p>Try adjusting your search filters</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="employees.js"></script>
</body>
</html>