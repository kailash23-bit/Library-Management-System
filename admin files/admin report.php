<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/db.php';

$leaveStats = $conn->query("SELECT status, COUNT(*) as count FROM leave_requests GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Reports</h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Pending</h3>
            <p><?= $leaveStats['pending'] ?? 0 ?></p>
        </div>
        <div class="stat-card">
            <h3>Approved</h3>
            <p><?= $leaveStats['approved'] ?? 0 ?></p>
        </div>
        <div class="stat-card">
            <h3>Rejected</h3>
            <p><?= $leaveStats['rejected'] ?? 0 ?></p>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>