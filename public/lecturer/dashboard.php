<?php
/**
 * Lecturer Dashboard
 * Smart Academic Journal System
 */

session_start();

require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../classes/Database.php';
require_once '../../classes/Auth.php';
require_once '../../classes/Session.php';
require_once '../../includes/auth_check.php';

// Check if user is lecturer
if (!Auth::hasRole(ROLE_LECTURER)) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit();
}

$dbWrapper = new Database($pdo);
$sessionManager = new SessionManager($dbWrapper);
$lecturerId = Auth::getUserId();

// Get today's sessions
$todaySessions = $sessionManager->getTodaySessions($lecturerId);

// Get recent journals
$query = "SELECT COUNT(*) as total FROM class_sessions WHERE lecturer_id = ? AND status = 'completed'";
$completed = $dbWrapper->fetch($query, [$lecturerId]);

$query = "SELECT COUNT(*) as total FROM journals WHERE lecturer_id = ?";
$totalJournals = $dbWrapper->fetch($query, [$lecturerId]);

$query = "SELECT COUNT(*) as total FROM journals WHERE lecturer_id = ? AND admin_status = 'approved'";
$approvedJournals = $dbWrapper->fetch($query, [$lecturerId]);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/dashboard.php" class="active">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/sessions.php">Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/journals.php">My Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/tasks.php">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>👨‍🏫 Lecturer Dashboard</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <h1>Today's Sessions</h1>

            <!-- Statistics -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($todaySessions); ?></div>
                    <div class="stat-label">Today's Classes</div>
                </div>
                <div class="stat-card" style="border-left-color: #10b981;">
                    <div class="stat-number" style="color: #10b981;"><?php echo $completed['total'] ?? 0; ?></div>
                    <div class="stat-label">Completed Sessions</div>
                </div>
                <div class="stat-card" style="border-left-color: #f59e0b;">
                    <div class="stat-number" style="color: #f59e0b;"><?php echo $totalJournals['total'] ?? 0; ?></div>
                    <div class="stat-label">Total Journals</div>
                </div>
                <div class="stat-card" style="border-left-color: #06b6d4;">
                    <div class="stat-number" style="color: #06b6d4;"><?php echo $approvedJournals['total'] ?? 0; ?></div>
                    <div class="stat-label">Approved Journals</div>
                </div>
            </div>

            <!-- Today's Sessions Table -->
            <div class="card">
                <h3 class="card-title">📅 Today's Scheduled Sessions</h3>
                <?php if (count($todaySessions) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($todaySessions as $session): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($session['code'] . ' - ' . $session['title']); ?></strong></td>
                                    <td><?php echo date('H:i', strtotime($session['scheduled_start'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($session['scheduled_end'])); ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'badge-info';
                                        if ($session['status'] === 'ongoing') $statusClass = 'badge-warning';
                                        if ($session['status'] === 'completed') $statusClass = 'badge-success';
                                        if ($session['status'] === 'missed') $statusClass = 'badge-danger';
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($session['status']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($session['status'] === 'scheduled'): ?>
                                            <a href="<?php echo APP_URL; ?>/public/lecturer/start_session.php?id=<?php echo $session['id']; ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Start</a>
                                        <?php elseif ($session['status'] === 'ongoing'): ?>
                                            <a href="<?php echo APP_URL; ?>/public/lecturer/end_session.php?id=<?php echo $session['id']; ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">End</a>
                                        <?php elseif ($session['status'] === 'completed'): ?>
                                            <a href="<?php echo APP_URL; ?>/public/lecturer/journal.php?session=<?php echo $session['id']; ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Journal</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">📭 No sessions scheduled for today</p>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3 class="card-title">⚡ Quick Actions</h3>
                <div class="btn-group">
                    <a href="<?php echo APP_URL; ?>/public/lecturer/sessions.php" class="btn btn-primary">View All Sessions</a>
                    <a href="<?php echo APP_URL; ?>/public/lecturer/journals.php" class="btn btn-primary">View Journals</a>
                    <a href="<?php echo APP_URL; ?>/public/lecturer/tasks.php" class="btn btn-primary">Create Task</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>