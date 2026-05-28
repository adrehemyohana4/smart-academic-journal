<?php
/**
 * Student View Tasks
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
$query = "SELECT t.*, c.code, c.title
          FROM tasks t
          JOIN class_sessions cs ON t.session_id = cs.id
          JOIN courses c ON cs.course_id = c.id
          WHERE t.status = 'active'
          ORDER BY t.due_date ASC
          LIMIT 50";
$tasks = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/student/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/journals.php">Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/student/tasks.php" class="active">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="navbar">
            <h2>📝 Assigned Tasks</h2>
        </nav>

        <div class="content">
            <div class="card">
                <h3 class="card-title">My Assignments & Quizzes</h3>
                
                <?php if (count($tasks) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Due Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tasks as $task): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($task['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($task['title']); ?></td>
                                    <td><span class="badge badge-primary"><?php echo ucfirst($task['task_type']); ?></span></td>
                                    <td><?php echo date(DISPLAY_DATETIME_FORMAT, strtotime($task['due_date'])); ?></td>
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