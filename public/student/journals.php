<?php
/**
 * Student View Journals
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

$dbWrapper = new Database($pdo);
$query = "SELECT j.*, c.code, c.title, u.name as lecturer_name
          FROM journals j
          JOIN class_sessions cs ON j.session_id = cs.id
          JOIN courses c ON cs.course_id = c.id
          JOIN users u ON j.lecturer_id = u.id
          WHERE j.admin_status = 'approved'
          ORDER BY j.created_at DESC
          LIMIT 50";
$journals = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/student/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/journals.php" class="active">Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/tasks.php">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="navbar">
            <h2>📖 Course Journals</h2>
        </nav>

        <div class="content">
            <div class="card">
                <h3 class="card-title">Available Course Materials</h3>
                
                <?php if (count($journals) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Lecturer</th>
                                <th>Topic</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($journals as $j): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($j['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($j['lecturer_name']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($j['topic'], 0, 50)); ?></td>
                                    <td><?php echo date(DISPLAY_DATE_FORMAT, strtotime($j['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>