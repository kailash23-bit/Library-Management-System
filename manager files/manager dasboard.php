<?php
require_once '../includes/auth.php';
requireRole('manager');
require_once '../includes/db.php';

$user = getUserData($conn, $_SESSION['user_id']);

$pendingLeaves = $conn->prepare("SELECT COUNT(*) FROM leave_requests WHERE status = 'pending'");
$pendingLeaves->execute();
$pendingCount = $pendingLeaves->fetchColumn();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <header>
        <h1>Manager Dashboard</h1>
        <p>Welcome, <?= $user['full_name'] ?></p>
    </header>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Pending Leave Requests</h3>
            <p class="stat-number"><?= $pendingCount ?></p>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>