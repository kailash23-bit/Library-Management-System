<?php
$role = $_SESSION['role'];
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <div class="logo">
        <h2>Leave Mgmt</h2>
    </div>
    <nav class="sidebar-nav">
        <?php if($role == 'admin'): ?>
            <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="manage_employees.php" class="<?= $currentPage == 'manage_employees.php' ? 'active' : '' ?>">Employees</a>
            <a href="manage_leave.php" class="<?= $currentPage == 'manage_leave.php' ? 'active' : '' ?>">Leave Requests</a>
            <a href="reports.php" class="<?= $currentPage == 'reports.php' ? 'active' : '' ?>">Reports</a>
            <a href="settings.php" class="<?= $currentPage == 'settings.php' ? 'active' : '' ?>">Settings</a>
        <?php elseif($role == 'manager'): ?>
            <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="manage_leave.php" class="<?= $currentPage == 'manage_leave.php' ? 'active' : '' ?>">Manage Leave</a>
            <a href="reports.php" class="<?= $currentPage == 'reports.php' ? 'active' : '' ?>">Reports</a>
        <?php else: ?>
            <a href="dashboard.php" class="<?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="apply_leave.php" class="<?= $currentPage == 'apply_leave.php' ? 'active' : '' ?>">Apply Leave</a>
            <a href="leave_history.php" class="<?= $currentPage == 'leave_history.php' ? 'active' : '' ?>">History</a>
            <a href="leave_balance.php" class="<?= $currentPage == 'leave_balance.php' ? 'active' : '' ?>">Balance</a>
            <a href="profile.php" class="<?= $currentPage == 'profile.php' ? 'active' : '' ?>">Profile</a>
        <?php endif; ?>
    </nav>
</aside>