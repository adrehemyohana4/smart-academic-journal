<?php
/**
 * Student Dashboard (Read-Only)
 * Smart Academic Journal System
 */

session_start();

require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../classes/Database.php';
require_once '../../classes/Auth.php';
require_once '../../includes/auth_check.php';

// Check if user is student
if (!Auth::hasRole(ROLE_STUDENT)) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit();
}

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/student/dashboard.php" class="active">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/journals.php">Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/tasks.php">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>🎓 Student Dashboard</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'Student'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">📚 My Learning Resources</h3>
                <p>Welcome to your student portal. Here you can view course materials, journals, and tasks assigned by your instructors.</p>
                
                <div class="btn-group" style="margin-top: 20px;">
                    <a href="<?php echo APP_URL; ?>/public/student/journals.php" class="btn btn-primary">View Course Journals</a>
                    <a href="<?php echo APP_URL; ?>/public/student/tasks.php" class="btn btn-primary">View Assigned Tasks</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>