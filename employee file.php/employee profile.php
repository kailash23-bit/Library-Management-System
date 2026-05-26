<?php
require_once '../includes/auth.php';
requireRole('employee');
require_once '../includes/db.php';

$user = getUserData($conn, $_SESSION['user_id']);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $department = sanitize($_POST['department']);
    $position = sanitize($_POST['position']);
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($password !== '' && $password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        try {
            if ($password !== '') {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, department = ?, position = ?, password = ? WHERE id = ?");
                $stmt->execute([$fullName, $email, $department, $position, $hashedPassword, $_SESSION['user_id']]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, department = ?, position = ? WHERE id = ?");
                $stmt->execute([$fullName, $email, $department, $position, $_SESSION['user_id']]);
            }

            $_SESSION['full_name'] = $fullName;
            $success = 'Your profile was updated successfully.';
            $user = getUserData($conn, $_SESSION['user_id']);
        } catch (PDOException $e) {
            $error = 'Unable to update profile: ' . $e->getMessage();
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <header>
        <h1>My Profile</h1>
        <p>Update your contact details and account settings.</p>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form id="profile-form" class="form" method="POST" action="">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department" value="<?= htmlspecialchars($user['department']) ?>" required>
        </div>

        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position" value="<?= htmlspecialchars($user['position']) ?>" required>
        </div>

        <div class="form-group">
            <label>New Password</label>
            <input type="password" name="password" placeholder="Leave blank to keep current password">
        </div>

        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" name="confirm_password" placeholder="Leave blank to keep current password">
        </div>

        <button type="submit" class="btn">Save Profile</button>
    </form>
</main>

<?php include '../includes/footer.php'; ?>