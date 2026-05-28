<?php
/**
 * Admin Reports
 * Smart Academic Journal System
 */

session_start();

require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../classes/Database.php';
require_once '../../classes/Auth.php';
require_once '../../includes/auth_check.php';

// Check if user is admin
if (!Auth::hasRole(ROLE_ADMIN)) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit();
}

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php">Approvals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/courses.php">Courses</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/timetable.php">Timetable</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/reports.php" class="active">Reports</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="navbar">
            <h2>📊 Reports & Analytics</h2>
        </nav>

        <div class="content">
            <div class="card">
                <h3 class="card-title">Available Reports</h3>
                <div class="btn-group">
                    <button class="btn btn-primary">Lecturer Performance</button>
                    <button class="btn btn-primary">Course Coverage</button>
                    <button class="btn btn-primary">Attendance Report</button>
                    <button class="btn btn-primary">Export as PDF</button>
                    <button class="btn btn-primary">Export as CSV</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>