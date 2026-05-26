<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/db.php';

$user = getUserData($conn, $_SESSION['user_id']);

// Get statistics
$totalEmployees = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'employee'")->fetchColumn();
$pendingLeaves = $conn->query("SELECT COUNT(*) FROM leave_requests WHERE status = 'pending'")->fetchColumn();
$approvedLeaves = $conn->query("SELECT COUNT(*) FROM leave_requests WHERE status = 'approved'")->fetchColumn();
$totalLeaves = $conn->query("SELECT COUNT(*) FROM leave_requests")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <header>
        <h1>Admin Dashboard</h1>
        <p>Welcome, <?= $user['full_name'] ?></p>
    </header>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Employees</h3>
            <p class="stat-number"><?= $totalEmployees ?></p>
        </div>
        <div class="stat-card">
            <h3>Pending Leaves</h3>
            <p class="stat-number"><?= $pendingLeaves ?></p>
        </div>
        <div class="stat-card">
            <h3>Approved Leaves</h3>
            <p class="stat-number"><?= $approvedLeaves ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Leaves</h3>
            <p class="stat-number"><?= $totalLeaves ?></p>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>