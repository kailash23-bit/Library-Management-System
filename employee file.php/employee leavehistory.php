<?php
require_once '../includes/auth.php';
requireRole('employee');
require_once '../includes/db.php';

$leaves = $conn->prepare("SELECT lr.*, lt.name as leave_type 
                          FROM leave_requests lr 
                          JOIN leave_types lt ON lr.leave_type_id = lt.id 
                          WHERE lr.user_id = ? 
                          ORDER BY lr.applied_at DESC");
$leaves->execute([$_SESSION['user_id']]);
$leaveHistory = $leaves->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Leave History</h1>
    
    <table class="table">
        <thead>
            <tr>
                <th>Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Applied</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($leaveHistory as $leave): ?>
            <tr>
                <td><?= $leave['leave_type'] ?></td>
                <td><?= $leave['start_date'] ?></td>
                <td><?= $leave['end_date'] ?></td>
                <td><?= $leave['total_days'] ?></td>
                <td><?= $leave['reason'] ?></td>
                <td><?= $leave['status'] ?></td>
                <td><?= $leave['applied_at'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>