<?php
require_once '../includes/auth.php';
requireRole('manager');
require_once '../includes/db.php';

if (isset($_GET['action'], $_GET['id'])) {
    $leaveId = intval($_GET['id']);
    $status = $_GET['action'] === 'approve' ? 'approved' : 'rejected';

    $stmt = $conn->prepare("UPDATE leave_requests SET status = ?, reviewed_at = NOW(), reviewed_by = ? WHERE id = ?");
    $stmt->execute([$status, $_SESSION['user_id'], $leaveId]);

    redirect('manager manage leave.php');
}

$leaves = $conn->query("SELECT lr.*, u.full_name, u.department, lt.name AS leave_type
                        FROM leave_requests lr
                        JOIN users u ON lr.user_id = u.id
                        JOIN leave_types lt ON lr.leave_type_id = lt.id
                        ORDER BY lr.applied_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <header>
        <h1>Manager Leave Approval</h1>
        <p>Review and approve or reject leave requests from your team.</p>
    </header>

    <table class="table">
        <thead>
            <tr>
                <th>Employee</th>
                <th>Department</th>
                <th>Leave Type</th>
                <th>From</th>
                <th>To</th>
                <th>Days</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leaves as $leave): ?>
            <tr>
                <td><?= htmlspecialchars($leave['full_name']) ?></td>
                <td><?= htmlspecialchars($leave['department']) ?></td>
                <td><?= htmlspecialchars($leave['leave_type']) ?></td>
                <td><?= htmlspecialchars($leave['start_date']) ?></td>
                <td><?= htmlspecialchars($leave['end_date']) ?></td>
                <td><?= htmlspecialchars($leave['total_days']) ?></td>
                <td><?= htmlspecialchars($leave['status']) ?></td>
                <td>
                    <?php if ($leave['status'] === 'pending'): ?>
                        <button class="btn btn-small" onclick="confirmLeaveAction('approve', <?= htmlspecialchars($leave['id']) ?>)">Approve</button>
                        <button class="btn btn-small btn-danger" onclick="confirmLeaveAction('reject', <?= htmlspecialchars($leave['id']) ?>)">Reject</button>
                    <?php else: ?>
                        <em>No action</em>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>