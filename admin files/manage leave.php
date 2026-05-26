<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/db.php';

if(isset($_GET['action']) && isset($_GET['id'])) {
    $leaveId = $_GET['id'];
    $status = $_GET['action'] == 'approve' ? 'approved' : 'rejected';
    
    $conn->prepare("UPDATE leave_requests SET status = ?, reviewed_at = NOW(), reviewed_by = ? WHERE id = ?")
         ->execute([$status, $_SESSION['user_id'], $leaveId]);
    
    redirect('manage_leave.php');
}

$leaves = $conn->query("SELECT lr.*, u.full_name, u.department, lt.name as leave_type 
                        FROM leave_requests lr 
                        JOIN users u ON lr.user_id = u.id 
                        JOIN leave_types lt ON lr.leave_type_id = lt.id 
                        ORDER BY lr.applied_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Manage Leave Requests</h1>
    
    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Leave Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($leaves as $leave): ?>
            <tr>
                <td><?= $leave['full_name'] ?></td>
                <td><?= $leave['leave_type'] ?></td>
                <td><?= $leave['start_date'] ?></td>
                <td><?= $leave['end_date'] ?></td>
                <td><?= $leave['total_days'] ?></td>
                <td><?= $leave['status'] ?></td>
                <td>
                    <?php if($leave['status'] == 'pending'): ?>
                        <a href="?action=approve&id=<?= $leave['id'] ?>" class="btn btn-small">Approve</a>
                        <a href="?action=reject&id=<?= $leave['id'] ?>" class="btn btn-small btn-danger">Reject</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>