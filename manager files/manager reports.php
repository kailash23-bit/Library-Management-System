<?php
require_once '../includes/auth.php';
requireRole('manager');
require_once '../includes/db.php';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Team Reports</h1>
    
    <p>View team leave reports and statistics</p>
</main>

<?php include '../includes/footer.php'; ?>