<?php
/**
 * Lecturer Tasks Management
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

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/sessions.php">Sessions</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/journals.php">My Journals</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/lecturer/tasks.php" class="active">Tasks</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/logout.php">Logout</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar">
            <h2>📝 Tasks & Assignments</h2>
            <div>
                <span>Welcome, <?php echo Auth::getUserId() ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?></span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">Create New Task</h3>
                <form method="POST">
                    <div class="form-group">
                        <label>Task Title</label>
                        <input type="text" name="title" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Task Type</label>
                        <select name="task_type" required>
                            <option>Assignment</option>
                            <option>Quiz</option>
                            <option>Project</option>
                            <option>Discussion</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Due Date</label>
                        <input type="datetime-local" name="due_date" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Create Task</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>