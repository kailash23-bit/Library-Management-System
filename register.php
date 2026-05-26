<?php
require_once 'includes/db.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $fullName = sanitize($_POST['full_name']);
    $department = sanitize($_POST['department']);
    $position = sanitize($_POST['position']);
    
    if($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role, department, position) VALUES (?, ?, ?, ?, 'employee', ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword, $fullName, $department, $position]);
            
            $userId = $conn->lastInsertId();
            
            $stmt = $conn->prepare("SELECT id FROM leave_types");
            $stmt->execute();
            $leaveTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $year = date('Y');
            foreach($leaveTypes as $typeId) {
                $conn->prepare("INSERT INTO leave_balance (user_id, leave_type_id, year) VALUES (?, ?, ?)")
                     ->execute([$userId, $typeId, $year]);
            }
            
            $success = 'Registration successful! <a href="login.php">Login here</a>';
        } catch(PDOException $e) {
            $error = 'Username or email already exists';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Leave Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-box">
            <h2>Register</h2>
            <?php if($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" required>
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="text" name="position" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</body>
</html>