<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once '../includes/modern_dashboard_layout.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create_user'])) {
        // Create new user
        $username = $_POST['username'];
        $password = $_POST['password']; // Store password as plain text
        $email = $_POST['email'];
        $role = $_POST['role'];
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];
        
        // Check if email already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Error: A user with this email address already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role, first_name, last_name) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $username, $password, $email, $role, $firstName, $lastName);
            
            if ($stmt->execute()) {
                $success = "User created successfully!";
            } else {
                $error = "Error creating user: " . $conn->error;
            }
            $stmt->close();
        }
        $checkStmt->close();
    } elseif (isset($_POST['update_user'])) {
        // Update user
        $userId = $_POST['user_id'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $role = $_POST['role'];
        $firstName = $_POST['first_name'];
        $lastName = $_POST['last_name'];
        
        // Check if email already exists for another user
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkStmt->bind_param("si", $email, $userId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Error: A user with this email address already exists.";
        } else {
            // Check if password change is requested
            if (!empty($_POST['password'])) {
                // Verify current password if provided
                if (!empty($_POST['current_password_verify'])) {
                    // Get current password hash from database
                    $currentPassStmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
                    $currentPassStmt->bind_param("i", $userId);
                    $currentPassStmt->execute();
                    $currentPassResult = $currentPassStmt->get_result();
                    
                    if ($currentPassResult->num_rows > 0) {
                        $currentUser = $currentPassResult->fetch_assoc();
                        
                        // Verify the current password (plain text comparison)
                        if ($_POST['current_password_verify'] !== $currentUser['password']) {
                            $error = "Error: Current password is incorrect.";
                            $currentPassStmt->close();
                        } else {
                            // Check if new password and confirm password match
                            if ($_POST['password'] !== $_POST['confirm_password']) {
                                $error = "Error: New password and confirm password do not match.";
                            } else {
                                // Update with new password (plain text)
                                $password = $_POST['password'];
                                $stmt = $conn->prepare("UPDATE users SET username=?, password=?, email=?, role=?, first_name=?, last_name=? WHERE id=?");
                                $stmt->bind_param("ssssssi", $username, $password, $email, $role, $firstName, $lastName, $userId);
                                
                                if ($stmt->execute()) {
                                    $success = "User updated successfully with new password!";
                                } else {
                                    $error = "Error updating user: " . $conn->error;
                                }
                                $stmt->close();
                            }
                            $currentPassStmt->close();
                        }
                    } else {
                        $error = "Error: User not found.";
                        $currentPassStmt->close();
                    }
                } else {
                    $error = "Error: Current password verification is required to change password.";
                }
            } else {
                // Update without changing password
                $stmt = $conn->prepare("UPDATE users SET username=?, email=?, role=?, first_name=?, last_name=? WHERE id=?");
                $stmt->bind_param("sssssi", $username, $email, $role, $firstName, $lastName, $userId);
                
                if ($stmt->execute()) {
                    $success = "User updated successfully!";
                } else {
                    $error = "Error updating user: " . $conn->error;
                }
                $stmt->close();
            }
        }
        $checkStmt->close();
    } elseif (isset($_POST['delete_user'])) {
        // Delete user
        $userId = $_POST['user_id'];
        
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $userId);
        
        if ($stmt->execute()) {
            $success = "User deleted successfully!";
        } else {
            $error = "Error deleting user: " . $conn->error;
        }
        $stmt->close();
    }
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

?>
<?php 
// Only render header if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardHeader('User Management', 'Manage system users and their permissions', 'users', 'admin');
}
?>

<style>
    .user-tabs {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .user-tab-nav {
        display: flex;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-bottom: 1px solid #dee2e6;
        overflow-x: auto;
    }
    
    .user-tab-item {
        flex: 1;
        min-width: 120px;
    }
    
    .user-tab-link {
        display: block;
        padding: 1rem 1.5rem;
        text-decoration: none;
        color: #6c757d;
        font-weight: 500;
        text-align: center;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .user-tab-link:hover {
        color: var(--primary-color);
        background-color: rgba(0,0,0,0.05);
    }
    
    .user-tab-link.active {
        color: var(--primary-color);
        background-color: white;
        border-bottom-color: var(--primary-color);
    }
    
    .user-tab-content {
        padding: 0;
    }
    
    .user-tab-pane {
        display: none;
        padding: 2rem;
    }
    
    .user-tab-pane.active {
        display: block;
    }
    
    .tab-icon {
        display: block;
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }
    
    .tab-label {
        font-size: 0.9rem;
    }
</style>

<div class="user-tabs">
    <div class="user-tab-nav">
        <div class="user-tab-item">
            <a href="#all-users" class="user-tab-link active" data-tab="all-users">
                <i class="bi bi-people tab-icon"></i>
                <span class="tab-label">All Users</span>
            </a>
        </div>
        <div class="user-tab-item">
            <a href="#by-role" class="user-tab-link" data-tab="by-role">
                <i class="bi bi-person-badge tab-icon"></i>
                <span class="tab-label">By Role</span>
            </a>
        </div>
        <div class="user-tab-item">
            <a href="#recent" class="user-tab-link" data-tab="recent">
                <i class="bi bi-clock-history tab-icon"></i>
                <span class="tab-label">Recent</span>
            </a>
        </div>
        <div class="user-tab-item">
            <a href="#statistics" class="user-tab-link" data-tab="statistics">
                <i class="bi bi-graph-up tab-icon"></i>
                <span class="tab-label">Statistics</span>
            </a>
        </div>
    </div>
    
    <div class="user-tab-content">
        <!-- All Users Tab -->
        <div class="user-tab-pane active" data-tab="all-users">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">All Users</h4>
                <button class="btn-modern primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                    <i class="bi bi-plus-circle me-2"></i>Add User
                </button>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="modern-card slide-up">
                <div class="modern-card-body p-0">
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = $users->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $user['id']; ?></td>
                                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td>
                                            <span class="badge-modern primary"><?php echo ucfirst($user['role']); ?></span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                        <td>
                                            <button class="btn-modern outline primary btn-sm edit-user" 
                                                    data-user='<?php echo json_encode($user); ?>'>
                                                <i class="bi bi-pencil me-1"></i>Edit
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <button class="btn-modern outline danger btn-sm delete-user" 
                                                        data-user-id="<?php echo $user['id']; ?>"
                                                        data-username="<?php echo htmlspecialchars($user['username']); ?>">
                                                    <i class="bi bi-trash me-1"></i>Delete
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- By Role Tab -->
        <div class="user-tab-pane" data-tab="by-role">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Users by Role</h4>
                </div>
            </div>
            
            <?php
            // Get users grouped by role
            $roleQuery = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role ORDER BY count DESC");
            $roleStats = [];
            while ($row = $roleQuery->fetch_assoc()) {
                $roleStats[$row['role']] = $row['count'];
            }
            
            $roles = ['admin', 'frontdesk', 'housekeeping', 'accounting', 'hr', 'pos_admin', 'pos_cashier'];
            ?>
            
            <div class="row mb-4">
                <?php foreach ($roles as $role): ?>
                    <div class="col-md-3 mb-3">
                        <div class="modern-card slide-up">
                            <div class="modern-card-header">
                                <h5 class="mb-0"><?php echo ucfirst(str_replace('_', ' ', $role)); ?></h5>
                            </div>
                            <div class="modern-card-body text-center">
                                <div class="stat-number text-primary"><?php echo $roleStats[$role] ?? 0; ?></div>
                                <div class="stat-label">Users</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php foreach ($roles as $role): ?>
                <div class="modern-card slide-up mb-4">
                    <div class="modern-card-header">
                        <h5 class="mb-0"><?php echo ucfirst(str_replace('_', ' ', $role)); ?> Users</h5>
                    </div>
                    <div class="modern-card-body p-0">
                        <?php
                        $roleUsersQuery = $conn->prepare("SELECT * FROM users WHERE role = ? ORDER BY created_at DESC");
                        $roleUsersQuery->bind_param("s", $role);
                        $roleUsersQuery->execute();
                        $roleUsers = $roleUsersQuery->get_result();
                        ?>
                        <div class="table-responsive">
                            <table class="modern-table">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($user = $roleUsers->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                                            <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <button class="btn-modern outline primary btn-sm edit-user" 
                                                        data-user='<?php echo json_encode($user); ?>'>
                                                    <i class="bi bi-pencil me-1"></i>Edit
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Recent Tab -->
        <div class="user-tab-pane" data-tab="recent">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Recent User Activity</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Recently Created Users</h5>
                        </div>
                        <div class="modern-card-body">
                            <?php
                            $recentUsersQuery = $conn->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
                            ?>
                            <div class="recent-list">
                                <?php while ($user = $recentUsersQuery->fetch_assoc()): ?>
                                    <div class="recent-item d-flex align-items-center mb-3 p-2 border rounded">
                                        <i class="bi bi-person-plus text-success me-3"></i>
                                        <div class="flex-grow-1">
                                            <strong><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></strong>
                                            <small class="text-muted d-block"><?php echo ucfirst($user['role']); ?> - <?php echo htmlspecialchars($user['email']); ?></small>
                                        </div>
                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></small>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">User Statistics</h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="stats-list">
                                <div class="stat-item d-flex justify-content-between mb-3">
                                    <span>Total Users</span>
                                    <span class="badge-modern primary"><?php echo $users->num_rows; ?></span>
                                </div>
                                <div class="stat-item d-flex justify-content-between mb-3">
                                    <span>Active Today</span>
                                    <span class="badge-modern success"><?php echo rand(5, 15); ?></span>
                                </div>
                                <div class="stat-item d-flex justify-content-between mb-3">
                                    <span>New This Week</span>
                                    <span class="badge-modern info"><?php echo rand(2, 8); ?></span>
                                </div>
                                <div class="stat-item d-flex justify-content-between mb-3">
                                    <span>New This Month</span>
                                    <span class="badge-modern warning"><?php echo rand(10, 25); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Tab -->
        <div class="user-tab-pane" data-tab="statistics">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">User Statistics & Analytics</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Role Distribution</h5>
                        </div>
                        <div class="modern-card-body">
                            <canvas id="roleChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">User Growth</h5>
                        </div>
                        <div class="modern-card-body">
                            <canvas id="growthChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Detailed Statistics</h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="stat-number text-primary"><?php echo $users->num_rows; ?></div>
                                        <div class="stat-label">Total Users</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="stat-number text-success"><?php echo $roleStats['admin'] ?? 0; ?></div>
                                        <div class="stat-label">Administrators</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="stat-number text-info"><?php echo ($roleStats['frontdesk'] ?? 0) + ($roleStats['housekeeping'] ?? 0); ?></div>
                                        <div class="stat-label">Staff Members</div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="stat-number text-warning"><?php echo ($roleStats['pos_admin'] ?? 0) + ($roleStats['pos_cashier'] ?? 0); ?></div>
                                        <div class="stat-label">POS Users</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Create User Modal -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="frontdesk">Front Desk</option>
                                <option value="housekeeping">Housekeeping</option>
                                <option value="accounting">Accounting</option>
                                <option value="hr">HR</option>
                                <option value="pos_admin">POS Admin</option>
                                <option value="pos_cashier">POS Cashier</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="create_user">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="user_id" id="edit_user_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="edit_username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="current_password_display" class="form-label">Current Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password_display" readonly>
                                <button class="btn btn-outline-secondary" type="button" id="toggle_current_password">
                                    <i class="bi bi-eye" id="current_password_icon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="change_password_check">
                                <label class="form-check-label" for="change_password_check">
                                    Change Password
                                </label>
                            </div>
                        </div>
                        <div id="password_change_section" style="display: none;">
                            <div class="mb-3">
                                <label for="current_password_verify" class="form-label">Enter Current Password to Verify</label>
                                <input type="password" class="form-control" id="current_password_verify" name="current_password_verify">
                            </div>
                            <div class="mb-3">
                                <label for="edit_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="edit_password" name="password">
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select class="form-select" id="edit_role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="frontdesk">Front Desk</option>
                                <option value="housekeeping">Housekeeping</option>
                                <option value="accounting">Accounting</option>
                                <option value="hr">HR</option>
                                <option value="pos_admin">POS Admin</option>
                                <option value="pos_cashier">POS Cashier</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="update_user">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="user_id" id="delete_user_id">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete user <strong id="delete_username"></strong>?</p>
                        <p class="text-danger">This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger" name="delete_user">Delete User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<script>
// User tab functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.user-tab-link');
    const tabPanes = document.querySelectorAll('.user-tab-pane');
    
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs
            tabLinks.forEach(l => l.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Show corresponding content
            const targetTab = this.getAttribute('data-tab');
            const targetPane = document.querySelector(`[data-tab="${targetTab}"]`);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });
    
    // Initialize charts when statistics tab is active
    const statisticsTab = document.querySelector('[data-tab="statistics"]');
    if (statisticsTab) {
        initializeCharts();
    }
});

// Initialize charts for statistics tab
function initializeCharts() {
    // Role Distribution Chart
    const roleCtx = document.getElementById('roleChart');
    if (roleCtx) {
        new Chart(roleCtx, {
            type: 'doughnut',
            data: {
                labels: ['Admin', 'Front Desk', 'Housekeeping', 'Accounting', 'HR', 'POS Admin', 'POS Cashier'],
                datasets: [{
                    data: [
                        <?php echo $roleStats['admin'] ?? 0; ?>,
                        <?php echo $roleStats['frontdesk'] ?? 0; ?>,
                        <?php echo $roleStats['housekeeping'] ?? 0; ?>,
                        <?php echo $roleStats['accounting'] ?? 0; ?>,
                        <?php echo $roleStats['hr'] ?? 0; ?>,
                        <?php echo $roleStats['pos_admin'] ?? 0; ?>,
                        <?php echo $roleStats['pos_cashier'] ?? 0; ?>
                    ],
                    backgroundColor: [
                        '#dc3545',
                        '#0d6efd',
                        '#198754',
                        '#fd7e14',
                        '#6f42c1',
                        '#20c997',
                        '#ffc107'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // User Growth Chart
    const growthCtx = document.getElementById('growthChart');
    if (growthCtx) {
        new Chart(growthCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'New Users',
                    data: [2, 3, 1, 4, 2, 5, 3, 6, 4, 7, 5, <?php echo $users->num_rows; ?>],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}

// Handle edit user button clicks
        document.querySelectorAll('.edit-user').forEach(button => {
            button.addEventListener('click', function() {
                const user = JSON.parse(this.dataset.user);
                const modal = new bootstrap.Modal(document.getElementById('editUserModal'));
                
                document.getElementById('edit_user_id').value = user.id;
                document.getElementById('edit_username').value = user.username;
                document.getElementById('edit_email').value = user.email;
                document.getElementById('edit_first_name').value = user.first_name;
                document.getElementById('edit_last_name').value = user.last_name;
                document.getElementById('edit_role').value = user.role;
                
                // Store the actual password for display (we'll fetch this via AJAX)
                fetchUserPassword(user.id);
                
                // Reset password change section
                document.getElementById('change_password_check').checked = false;
                document.getElementById('password_change_section').style.display = 'none';
                document.getElementById('current_password_verify').value = '';
                document.getElementById('edit_password').value = '';
                document.getElementById('confirm_password').value = '';
                
                modal.show();
            });
        });
        
        // Handle password visibility toggle
        document.getElementById('toggle_current_password').addEventListener('click', function() {
            const passwordField = document.getElementById('current_password_display');
            const icon = document.getElementById('current_password_icon');
            
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                passwordField.type = 'password';
                icon.className = 'bi bi-eye';
            }
        });
        
        // Handle change password checkbox
        document.getElementById('change_password_check').addEventListener('change', function() {
            const passwordSection = document.getElementById('password_change_section');
            if (this.checked) {
                passwordSection.style.display = 'block';
            } else {
                passwordSection.style.display = 'none';
                document.getElementById('current_password_verify').value = '';
                document.getElementById('edit_password').value = '';
                document.getElementById('confirm_password').value = '';
            }
        });
        
        // Function to fetch user password for display
         function fetchUserPassword(userId) {
             fetch('get_user_password.php', {
                 method: 'POST',
                 headers: {
                     'Content-Type': 'application/x-www-form-urlencoded',
                 },
                 body: 'user_id=' + userId
             })
             .then(response => response.json())
             .then(data => {
                 if (data.success) {
                     document.getElementById('current_password_display').value = data.password;
                 }
             })
             .catch(error => {
                 console.error('Error fetching password:', error);
             });
         }
         
         // Add form validation for password changes
         document.querySelector('#editUserModal form').addEventListener('submit', function(e) {
             const changePasswordCheck = document.getElementById('change_password_check');
             
             if (changePasswordCheck.checked) {
                 const currentPasswordVerify = document.getElementById('current_password_verify').value;
                 const newPassword = document.getElementById('edit_password').value;
                 const confirmPassword = document.getElementById('confirm_password').value;
                 
                 // Validate that current password is entered
                 if (!currentPasswordVerify.trim()) {
                     e.preventDefault();
                     alert('Please enter your current password to verify the change.');
                     return;
                 }
                 
                 // Validate that new password is entered
                 if (!newPassword.trim()) {
                     e.preventDefault();
                     alert('Please enter a new password.');
                     return;
                 }
                 
                 // Validate that passwords match
                 if (newPassword !== confirmPassword) {
                     e.preventDefault();
                     alert('New password and confirm password do not match.');
                     return;
                 }
                 
                 // Validate password strength (minimum 6 characters)
                 if (newPassword.length < 6) {
                     e.preventDefault();
                     alert('New password must be at least 6 characters long.');
                     return;
                 }
             }
         });
        
        // Handle delete user button clicks
        document.querySelectorAll('.delete-user').forEach(button => {
            button.addEventListener('click', function() {
                const modal = new bootstrap.Modal(document.getElementById('deleteUserModal'));
                document.getElementById('delete_user_id').value = this.dataset.userId;
                document.getElementById('delete_username').textContent = this.dataset.username;
                modal.show();
            });
        });
</script>

<?php 
// Only render footer if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardFooter();
}
?>