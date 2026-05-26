<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/db.php';

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if($_POST['action'] == 'add') {
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $fullName = sanitize($_POST['full_name']);
        $role = sanitize($_POST['role']);
        $department = sanitize($_POST['department']);
        $position = sanitize($_POST['position']);
        
        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role, department, position) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$username, $email, $password, $fullName, $role, $department, $position]);
            $success = 'Employee added successfully';
        } catch(PDOException $e) {
            $error = 'Username or email exists';
        }
    }
}

$employees = $conn->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Manage Employees</h1>
    
    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    
    <button class="btn" onclick="document.getElementById('addModal').style.display='block'">Add Employee</button>
    
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Department</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($employees as $emp): ?>
            <tr>
                <td><?= $emp['full_name'] ?></td>
                <td><?= $emp['username'] ?></td>
                <td><?= $emp['email'] ?></td>
                <td><?= $emp['role'] ?></td>
                <td><?= $emp['department'] ?></td>
                <td><?= $emp['status'] ?></td>
                <td>
                    <button class="btn btn-small">Edit</button>
                    <button class="btn btn-small btn-danger">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php include '../includes/footer.php'; ?>