<?php
/**
 * Admin Timetable Management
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
$query = "SELECT t.*, c.code, c.title, u.name as lecturer_name
          FROM timetable t
          JOIN courses c ON t.course_id = c.id
          JOIN users u ON t.lecturer_id = u.id
          ORDER BY t.day, t.start_time";
$timetables = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php">Approvals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/courses.php">Courses</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/timetable.php" class="active">Timetable</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/reports.php">Reports</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <div class="main-content">
        <nav class="navbar">
            <h2>⏰ Timetable Management</h2>
        </nav>

        <div class="content">
            <div class="card">
                <h3 class="card-title">Weekly Schedule</h3>
                <button class="btn btn-success" onclick="openModal('addTimetableModal')">+ Add Timetable Entry</button>
                
                <?php if (count($timetables) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Lecturer</th>
                                <th>Day</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($timetables as $tt): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($tt['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($tt['lecturer_name']); ?></td>
                                    <td><?php echo ucfirst($tt['day']); ?></td>
                                    <td><?php echo date('H:i', strtotime($tt['start_time'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($tt['end_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($tt['room']); ?></td>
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