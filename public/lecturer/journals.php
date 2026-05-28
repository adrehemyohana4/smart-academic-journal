<?php
/**
 * Lecturer Journals List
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

// Get all journals for lecturer
$query = "SELECT j.*, cs.scheduled_start, c.code, c.title 
          FROM journals j
          JOIN class_sessions cs ON j.session_id = cs.id
          JOIN courses c ON cs.course_id = c.id
          WHERE j.lecturer_id = ?
          ORDER BY j.created_at DESC
          LIMIT 50";
$journals = $dbWrapper->fetchAll($query, [$lecturerId]);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/sessions.php">Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/journals.php" class="active">My Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/tasks.php">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>📔 My Journals</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">All Journals</h3>
                <?php if (count($journals) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Topic</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>CR Status</th>
                                <th>Admin Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($journals as $journal): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($journal['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars(substr($journal['topic'], 0, 50)); ?></td>
                                    <td><?php echo date(DISPLAY_DATE_FORMAT, strtotime($journal['created_at'])); ?></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'badge-info';
                                        if ($journal['status'] === 'submitted') $statusClass = 'badge-warning';
                                        if ($journal['status'] === 'admin_approved') $statusClass = 'badge-success';
                                        if ($journal['status'] === 'admin_rejected') $statusClass = 'badge-danger';
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo str_replace('_', ' ', ucfirst($journal['status'])); ?></span>
                                    </td>
                                    <td><span class="badge badge-info"><?php echo ucfirst($journal['cr_status']); ?></span></td>
                                    <td><span class="badge badge-info"><?php echo ucfirst($journal['admin_status']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">📭 No journals found</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>