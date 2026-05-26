<?php
require_once '../includes/auth.php';
requireRole('employee');
require_once '../includes/db.php';

$balances = $conn->prepare("SELECT lb.*, lt.name as leave_type 
                            FROM leave_balance lb 
                            JOIN leave_types lt ON lb.leave_type_id = lt.id 
                            WHERE lb.user_id = ? AND lb.year = ?");
$balances->execute([$_SESSION['user_id'], date('Y')]);
$leaveBalances = $balances->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Leave Balance</h1>
    
    <table class="table">
        <thead>
            <tr>
                <th>Leave Type</th>
                <th>Total Days</th>
                <th>Used Days</th>
                <th>Remaining</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($leaveBalances as $balance): ?>
            <tr>
                <td><?= $balance['leave_type'] ?></td>
                <td><?= $balance['total_days'] ?></td>
                <td><?= $balance['used_days'] ?></td>
                <td><?= $balance['remaining_days'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>