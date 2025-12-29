<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<nav class="navbar">
    <div class="nav-container">
        <div class="logo">
            <span>Employee Manager</span>
        </div>
        
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link<?= $currentPage === 'dashboard.php' ? ' active' : '' ?>">Dashboard</a>
            <a href="employees.php" class="nav-link<?= $currentPage === 'employees.php' ? ' active' : '' ?>">Employees</a>
            <a href="leave_request.php" class="nav-link<?= $currentPage === 'leave_request.php' ? ' active' : '' ?>">Leave Request</a>
            <a href="leave_approval.php" class="nav-link<?= $currentPage === 'leave_approval.php' ? ' active' : '' ?>">Leave Approval</a>
            <a href="announcements.php" class="nav-link<?= $currentPage === 'announcements.php' ? ' active' : '' ?>">Announcements</a>
            <a href="documents.php" class="nav-link<?= $currentPage === 'documents.php' ? ' active' : '' ?>">Document Vault</a>
            <a href="exit_form.php" class="nav-link<?= $currentPage === 'exit_form.php' ? ' active' : '' ?>">Exit Form</a>
            <a href="reviews.php" class="nav-link<?= $currentPage === 'reviews.php' ? ' active' : '' ?>">Reviews & Goals</a>
        </div>
        
        <div class="user-menu">
            <span class="username"><?= htmlspecialchars($_SESSION['employee']['FullName']) ?></span>
            <a href="../controller/logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</nav>