<?php
/**
 * Admin Users Management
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

// Get all users
$query = "SELECT * FROM users ORDER BY name ASC LIMIT 100";
$users = $dbWrapper->fetchAll($query);

?>

<?php include '../../includes/header.php'; ?>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">📚 <?php echo APP_NAME; ?></div>
        <ul class="sidebar-menu">
            <li><a href="<?php echo APP_URL; ?>/public/admin/dashboard.php">Dashboard</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/users.php" class="active">Users</a></li>
            <li><a href="<?php echo APP_URL; ?>/public/admin/approvals.php">Approvals</a></li>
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
            <h2>👥 User Management</h2>
            <div>
                <span>Welcome, Admin</span>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <div class="card">
                <h3 class="card-title">All Users</h3>
                <a href="#addUserModal" class="btn btn-success" onclick="openModal('addUserModal')">+ Add New User</a>
                
                <?php if (count($users) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><span class="badge badge-primary"><?php echo ucfirst($user['role']); ?></span></td>
                                    <td>
                                        <?php 
                                        $statusClass = 'badge-success';
                                        if ($user['status'] === 'inactive') $statusClass = 'badge-danger';
                                        ?>
                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst($user['status']); ?></span>
                                    </td>
                                    <td><?php echo date(DISPLAY_DATE_FORMAT, strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <a href="#" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                                        <a href="#" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #6b7280; padding: 30px;">👥 No users found</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal('addUserModal')">&times;</span>
        <div class="modal-header">Add New User</div>
        <div class="modal-body">
            <form>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select required>
                        <option>lecturer</option>
                        <option>class_representative</option>
                        <option>student</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" required>
                </div>
                <button type="submit" class="btn btn-success">Create User</button>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>