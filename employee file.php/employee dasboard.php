<?php
require_once '../includes/auth.php';
requireRole('employee');
require_once '../includes/db.php';

$user = getUserData($conn, $_SESSION['user_id']);

$myLeaves = $conn->prepare("SELECT * FROM leave_requests WHERE user_id = ? ORDER BY applied_at DESC LIMIT 5");
$myLeaves->execute([$_SESSION['user_id']]);
$recentLeaves = $myLeaves->fetchAll(PDO::FETCH_ASSOC);

$pendingCount = $conn->prepare("SELECT COUNT(*) FROM leave_requests WHERE user_id = ? AND status = 'pending'");
$pendingCount->execute([$_SESSION['user_id']]);
$pendingLeaves = $pendingCount->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <header>
        <h1>Employee Dashboard</h1>
        <p>Welcome, <?= $user['full_name'] ?></p>
    </header>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Pending Leaves</h3>
            <p class="stat-number"><?= $pendingLeaves ?></p>
        </div>
    </div>
    
    <h2>Recent Leave Requests</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($recentLeaves as $leave): ?>
            <tr>
                <td><?= $leave['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>