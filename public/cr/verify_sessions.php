<?php
/**
 * CR Verify Sessions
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

// Get pending verifications for this CR
$query = "SELECT cs.*, c.code, c.title, u.name as lecturer_name, j.id as journal_id
          FROM class_sessions cs
          JOIN courses c ON cs.course_id = c.id
          JOIN users u ON cs.lecturer_id = u.id
          LEFT JOIN journals j ON cs.id = j.session_id
          LEFT JOIN cr_verifications cv ON cs.id = cv.session_id
          WHERE cs.status = 'completed' AND cv.id IS NULL
          ORDER BY cs.scheduled_start DESC
          LIMIT 50";
$sessionsToVerify = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/cr/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/cr/verify_sessions.php" class="active">Verify Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>✅ Verify Sessions</h2>
            <div>
                <span>Welcome, CR</span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">Sessions Pending Verification</h3>
                
                <?php if (count($sessionsToVerify) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Lecturer</th>
                                <th>Date</th>
                                <th>Start</th>
                                <th>End</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sessionsToVerify as $session): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($session['code']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($session['lecturer_name']); ?></td>
                                    <td><?php echo date(DISPLAY_DATE_FORMAT, strtotime($session['scheduled_start'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($session['actual_start'] ?? $session['scheduled_start'])); ?></td>
                                    <td><?php echo date('H:i', strtotime($session['actual_end'] ?? $session['scheduled_end'])); ?></td>
                                    <td><span class="badge badge-warning">Pending</span></td>
                                    <td>
                                        <a href="#verifyModal<?php echo $session['id']; ?>" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;" onclick="openModal('verifyModal<?php echo $session['id']; ?>')">Verify</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">✅ No pending verifications</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>