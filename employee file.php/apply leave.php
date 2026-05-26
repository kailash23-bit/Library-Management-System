<?php
require_once '../includes/auth.php';
requireRole('employee');
require_once '../includes/db.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $leaveType = intval($_POST['leave_type']);
    $startDate = sanitize($_POST['start_date']);
    $endDate = sanitize($_POST['end_date']);
    $reason = sanitize($_POST['reason']);
    
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $days = $start->diff($end)->days + 1;
    
    if($days > 0) {
        $stmt = $conn->prepare("INSERT INTO leave_requests (user_id, leave_type_id, start_date, end_date, total_days, reason) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $leaveType, $startDate, $endDate, $days, $reason]);
        $success = 'Leave applied successfully';
    } else {
        $error = 'Invalid dates';
    }
}

$leaveTypes = $conn->query("SELECT * FROM leave_types")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Apply for Leave</h1>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label>Leave Type</label>
            <select name="leave_type" required>
                <?php foreach($leaveTypes as $type): ?>
                    <option value="<?= $type['id'] ?>"><?= $type['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" required>
        </div>
        <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" required>
        </div>
        <div class="form-group">
            <label>Reason</label>
            <textarea name="reason" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn">Apply Leave</button>
    </form>
</main>

<?php include '../includes/footer.php'; ?>