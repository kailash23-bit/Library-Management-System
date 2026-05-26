<?php
require_once 'includes/auth.php';

if(isLoggedIn()) {
    if($_SESSION['role'] == 'admin') {
        redirect('admin/dashboard.php');
    } elseif($_SESSION['role'] == 'manager') {
        redirect('manager files/manager dasboard.php');
    } else {
        redirect('employee file.php/employee dasboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Office Leave Management</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="landing-page">
        <h1>Office Leave Management System</h1>
        <p>Streamline your leave management process</p>
        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn btn-secondary">Register</a>
    </div>
</body>
</html>