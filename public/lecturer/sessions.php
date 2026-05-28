<?php
/**
 * Lecturer Sessions List
 * Smart Academic Journal System
 */

session_start();

require_once '../../config/database.php';
require_once '../../config/constants.php';
require_once '../../classes/Database.php';
require_once '../../classes/Auth.php';
require_once '../../includes/auth_check.php';

// Check if user is lecturer
if (!Auth::hasRole(ROLE_LECTURER)) {
    header('Location: ' . APP_URL . '/public/login.php');
    exit();
}

$dbWrapper = new Database($pdo);
$lecturerId = Auth::getUserId();

// Get all sessions for lecturer
$query = "SELECT cs.*, c.code, c.title 
          FROM class_sessions cs
          JOIN courses c ON cs.course_id = c.id
          WHERE cs.lecturer_id = ?
          ORDER BY cs.scheduled_start DESC
          LIMIT 50";
$sessions = $dbWrapper->fetchAll($query, [$lecturerId]);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/sessions.php" class="active">Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/journals.php">My Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/tasks.php">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>📅 My Sessions</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">All Sessions</h3>
                <?php if (count($sessions) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Scheduled Start</th>
                                <th>Scheduled End</th>
                                <th>Status</th>
                                <th>Actual Start</th>
                                <th>Actual End</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessions as $session): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($session['code']); ?></strong></td>
                                    <td><?php echo date(DISPLAY_DATETIME_FORMAT, strtotime($session['scheduled_start'])); ?></td>
                                    <td><?php echo date(DISPLAY_DATETIME_FORMAT, strtotime($session['scheduled_end'])); ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'badge-info';
                                        if ($session['status'] === 'ongoing') $statusClass = 'badge-warning';
                                        if ($session['status'] === 'completed') $statusClass = 'badge-success';
                                        if ($session['status'] === 'missed') $statusClass = 'badge-danger';
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($session['status']); ?></span>
                                    </td>
                                    <td><?php echo $session['actual_start'] ? date(DISPLAY_DATETIME_FORMAT, strtotime($session['actual_start'])) : '-'; ?></td>
                                    <td><?php echo $session['actual_end'] ? date(DISPLAY_DATETIME_FORMAT, strtotime($session['actual_end'])) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">📭 No sessions found</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>