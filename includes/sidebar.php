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
            <a href="manage employee.php" class="<?= $currentPage == 'manage employee.php' ? 'active' : '' ?>">Employees</a>
            <a href="manage leave.php" class="<?= $currentPage == 'manage leave.php' ? 'active' : '' ?>">Leave Requests</a>
            <a href="admin report.php" class="<?= $currentPage == 'admin report.php' ? 'active' : '' ?>">Reports</a>
            <a href="admin setting.php" class="<?= $currentPage == 'admin setting.php' ? 'active' : '' ?>">Settings</a>
        <?php elseif($role == 'manager'): ?>
            <a href="manager dasboard.php" class="<?= $currentPage == 'manager dasboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="manager manage leave.php" class="<?= $currentPage == 'manager manage leave.php' ? 'active' : '' ?>">Manage Leave</a>
            <a href="manager reports.php" class="<?= $currentPage == 'manager reports.php' ? 'active' : '' ?>">Reports</a>
        <?php else: ?>
            <a href="employee dasboard.php" class="<?= $currentPage == 'employee dasboard.php' ? 'active' : '' ?>">Dashboard</a>
            <a href="apply leave.php" class="<?= $currentPage == 'apply leave.php' ? 'active' : '' ?>">Apply Leave</a>
            <a href="employee leavehistory.php" class="<?= $currentPage == 'employee leavehistory.php' ? 'active' : '' ?>">History</a>
            <a href="employee leavebalance.php" class="<?= $currentPage == 'employee leavebalance.php' ? 'active' : '' ?>">Balance</a>
            <a href="employee profile.php" class="<?= $currentPage == 'employee profile.php' ? 'active' : '' ?>">Profile</a>
        <?php endif; ?>
    </nav>
</aside>