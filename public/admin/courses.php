<?php
/**
 * Admin Courses Management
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
$query = "SELECT * FROM courses ORDER BY code ASC";
$courses = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php">Approvals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/courses.php" class="active">Courses</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/timetable.php">Timetable</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/reports.php">Reports</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="navbar">
            <h2>📖 Course Management</h2>
        </nav>

        <div class="content">
            <div class="card">
                <h3 class="card-title">All Courses</h3>
                <button class="btn btn-success" onclick="openModal('addCourseModal')">+ Add Course</button>
                
                <?php if (count($courses) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Title</th>
                                <th>Credits</th>
                                <th>Semester</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($course['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($course['title']); ?></td>
                                    <td><?php echo $course['credit_hours']; ?></td>
                                    <td>Semester <?php echo $course['semester']; ?></td>
                                    <td><span class="badge badge-success"><?php echo ucfirst($course['status']); ?></span></td>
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