<?php
/**
 * Class Representative Dashboard
 * Smart Academic Journal System
 */

session_start();

require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../classes/Database.php';
require_once '../../classes/Auth.php';
require_once '../../includes/auth_check.php';

// Check if user is CR
if (!Auth::hasRole(ROLE_CR)) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit();
}

$dbWrapper = new Database($pdo);
$crId = Auth::getUserId();

// Get pending verifications
$query = "SELECT COUNT(*) as total FROM cr_verifications 
          WHERE cr_id = ? AND status = 'pending'";
$pendingVerifications = $dbWrapper->fetch($query, [$crId]);

$query = "SELECT COUNT(*) as total FROM cr_verifications 
          WHERE cr_id = ? AND status = 'verified'";
$verifiedCount = $dbWrapper->fetch($query, [$crId]);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/cr/dashboard.php" class="active">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/cr/verify_sessions.php">Verify Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>🧑‍🎓 Class Representative Dashboard</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'CR'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <h1>Your Responsibilities</h1>

            <!-- Statistics -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $pendingVerifications['total'] ?? 0; ?></div>
                    <div class="stat-label">Pending Verifications</div>
                </div>
                <div class="stat-card" style="border-left-color: #10b981;">
                    <div class="stat-number" style="color: #10b981;"><?php echo $verifiedCount['total'] ?? 0; ?></div>
                    <div class="stat-label">Verified Sessions</div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3 class="card-title">⚡ Quick Actions</h3>
                <div class="btn-group">
                    <a href="<?php echo APP_URL; ?>/public/cr/verify_sessions.php" class="btn btn-primary">Verify Sessions</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>