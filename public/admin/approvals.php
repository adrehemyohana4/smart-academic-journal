<?php
/**
 * Admin Journal Approvals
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

// Get pending journals
$query = "SELECT j.*, cs.scheduled_start, c.code, c.title, u.name as lecturer_name
          FROM journals j
          JOIN class_sessions cs ON j.session_id = cs.id
          JOIN courses c ON cs.course_id = c.id
          JOIN users u ON j.lecturer_id = u.id
          WHERE j.admin_status = 'pending' AND j.cr_status = 'verified'
          ORDER BY j.submitted_at DESC
          LIMIT 50";
$pendingJournals = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php" class="active">Approvals</a></li>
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
            <h2>📋 Journal Approvals</h2>
            <div>
                <span>Welcome, Admin</span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">Pending Approvals (<?php echo count($pendingJournals); ?>)</h3>
                
                <?php if (count($pendingJournals) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Lecturer</th>
                                <th>Topic</th>
                                <th>Submitted</th>
                                <th>CR Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingJournals as $journal): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($journal['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($journal['lecturer_name']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($journal['topic'], 0, 30)); ?></td>
                                    <td><?php echo date(DISPLAY_DATETIME_FORMAT, strtotime($journal['submitted_at'])); ?></td>
                                    <td><span class="badge badge-success">Verified</span></td>
                                    <td>
                                        <a href="#" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Approve</a>
                                        <a href="#" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Reject</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">✅ All journals approved!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>