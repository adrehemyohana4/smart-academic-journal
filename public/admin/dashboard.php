<?php
/**
 * Admin Dashboard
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

$dbWrapper = new Database($pdo);

// Get statistics
$query = "SELECT COUNT(*) as total FROM users WHERE role = 'lecturer'";
$lecturers = $dbWrapper->fetch($query);

$query = "SELECT COUNT(*) as total FROM class_sessions WHERE status = 'completed'";
$completedSessions = $dbWrapper->fetch($query);

$query = "SELECT COUNT(*) as total FROM journals WHERE admin_status = 'pending'";
$pendingApprovals = $dbWrapper->fetch($query);

$query = "SELECT COUNT(*) as total FROM journals WHERE admin_status = 'approved'";
$approvedJournals = $dbWrapper->fetch($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php" class="active">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php">Approvals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/courses.php">Courses</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/timetable.php">Timetable</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/reports.php">Reports</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>🏛️ Admin Dashboard</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'Admin'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <h1>System Overview</h1>

            <!-- Statistics -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $lecturers['total'] ?? 0; ?></div>
                    <div class="stat-label">Total Lecturers</div>
                </div>
                <div class="stat-card" style="border-left-color: #10b981;">
                    <div class="stat-number" style="color: #10b981;"><?php echo $completedSessions['total'] ?? 0; ?></div>
                    <div class="stat-label">Completed Sessions</div>
                </div>
                <div class="stat-card" style="border-left-color: #f59e0b;">
                    <div class="stat-number" style="color: #f59e0b;"><?php echo $pendingApprovals['total'] ?? 0; ?></div>
                    <div class="stat-label">Pending Approvals</div>
                </div>
                <div class="stat-card" style="border-left-color: #06b6d4;">
                    <div class="stat-number" style="color: #06b6d4;"><?php echo $approvedJournals['total'] ?? 0; ?></div>
                    <div class="stat-label">Approved Journals</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3 class="card-title">⚡ Quick Actions</h3>
                <div class="btn-group">
                    <a href="<?php echo APP_URL; ?>/public/admin/users.php" class="btn btn-primary">Manage Users</a>
                    <a href="<?php echo APP_URL; ?>/public/admin/approvals.php" class="btn btn-warning">Review Approvals</a>
                    <a href="<?php echo APP_URL; ?>/public/admin/reports.php" class="btn btn-primary">Generate Reports</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>