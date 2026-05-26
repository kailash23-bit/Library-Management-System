<?php
require_once '../includes/auth.php';
requireRole('admin');
require_once '../includes/db.php';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main class="main-content">
    <h1>Settings</h1>
    
    <div class="settings-section">
        <h2>System Settings</h2>
        <form method="POST">
            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="company_name" value="My Company">
            </div>
            <button type="submit" class="btn">Save Settings</button>
        </form>
    </div>
</main>

<?php include '../includes/footer.php'; ?>