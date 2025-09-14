<?php
/**
 * Feature Permissions Management
 * Allows admins to grant/revoke specific features to individual users
 */

require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_permissions') {
        $user_id = (int)$_POST['user_id'];
        $selected_features = $_POST['features'] ?? [];
        
        try {
            // Start transaction
            $conn->begin_transaction();
            
            // Remove all current permissions for this user
            $stmt = $conn->prepare("UPDATE user_feature_permissions SET is_active = 0 WHERE user_id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            
            // Add new permissions
            if (!empty($selected_features)) {
                $stmt = $conn->prepare("
                    INSERT INTO user_feature_permissions (user_id, feature_id, granted_by, is_active) 
                    VALUES (?, ?, ?, 1)
                    ON DUPLICATE KEY UPDATE is_active = 1, granted_by = ?, granted_at = CURRENT_TIMESTAMP
                ");
                
                foreach ($selected_features as $feature_id) {
                    $feature_id = (int)$feature_id;
                    $stmt->bind_param("iiii", $user_id, $feature_id, $_SESSION['user_id'], $_SESSION['user_id']);
                    $stmt->execute();
                }
            }
            
            $conn->commit();
            $success_message = "Permissions updated successfully!";
            
        } catch (Exception $e) {
            $conn->rollback();
            $error_message = "Error updating permissions: " . $e->getMessage();
        }
    }
}

// Get all users
$users_query = "SELECT id, username, role, email FROM users WHERE role != 'admin' ORDER BY username";
$users_result = $conn->query($users_query);

// Get all features grouped by category
$features_query = "SELECT id, feature_key, feature_name, category FROM features WHERE is_active = 1 ORDER BY category, feature_name";
$features_result = $conn->query($features_query);

$features_by_category = [];
while ($feature = $features_result->fetch_assoc()) {
    $features_by_category[$feature['category']][] = $feature;
}

// Get current permissions for selected user
$selected_user_id = $_GET['user_id'] ?? ($_POST['user_id'] ?? null);
$user_permissions = [];

if ($selected_user_id) {
    $permissions_query = "
        SELECT f.id, f.feature_key 
        FROM features f
        INNER JOIN user_feature_permissions ufp ON f.id = ufp.feature_id
        WHERE ufp.user_id = ? AND ufp.is_active = 1
    ";
    $stmt = $conn->prepare($permissions_query);
    $stmt->bind_param("i", $selected_user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $user_permissions[$row['id']] = true;
    }
}

// Only render header if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardHeader('Feature Permissions Management', 'Manage individual user feature permissions', 'permissions', 'admin');
}
?>

            <div class="modern-card slide-up">
                <div class="modern-card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Feature Permissions Management</h5>
                    <a href="run_migration.php" class="btn-modern info btn-sm">Run Migration</a>
                </div>
                <div class="modern-card-body">
                    <?php if (isset($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <!-- User Selection -->
                        <div class="col-md-4">
                            <div class="modern-card">
                                <div class="modern-card-header">
                                    <h6 class="mb-0">Select User</h6>
                                </div>
                                <div class="modern-card-body">
                                    <form method="GET" id="userSelectionForm">
                                        <div class="mb-3">
                                            <select name="user_id" class="form-select" onchange="this.form.submit()">
                                                <option value="">Choose a user...</option>
                                                <?php while ($user = $users_result->fetch_assoc()): ?>
                                                    <option value="<?php echo $user['id']; ?>" 
                                                        <?php echo ($selected_user_id == $user['id']) ? 'selected' : ''; ?>>
                                                        <?php echo htmlspecialchars($user['username']); ?> 
                                                        (<?php echo ucfirst($user['role']); ?>)
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </form>
                                    
                                    <?php if ($selected_user_id): ?>
                                        <?php
                                        // Get selected user info
                                        $user_info_query = "SELECT username, role, email FROM users WHERE id = ?";
                                        $stmt = $conn->prepare($user_info_query);
                                        $stmt->bind_param("i", $selected_user_id);
                                        $stmt->execute();
                                        $user_info = $stmt->get_result()->fetch_assoc();
                                        ?>
                                        
                                        <div class="mt-3 p-3 bg-light rounded">
                                            <h6>Selected User:</h6>
                                            <strong><?php echo htmlspecialchars($user_info['username']); ?></strong><br>
                                            <small class="text-muted">
                                                Role: <?php echo ucfirst($user_info['role']); ?><br>
                                                Email: <?php echo htmlspecialchars($user_info['email']); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Feature Permissions -->
                        <div class="col-md-8">
                            <?php if ($selected_user_id): ?>
                                <div class="modern-card">
                                    <div class="modern-card-header">
                                        <h6 class="mb-0">Grant Features to User</h6>
                                        <small class="text-muted">Check the features you want to grant to this user</small>
                                    </div>
                                    <div class="modern-card-body">
                                        <form method="POST">
                                            <input type="hidden" name="action" value="update_permissions">
                                            <input type="hidden" name="user_id" value="<?php echo $selected_user_id; ?>">
                                            
                                            <?php foreach ($features_by_category as $category => $features): ?>
                                                <div class="mb-4">
                                                    <h6 class="text-primary border-bottom pb-2">
                                                        <i class="bi bi-folder"></i> <?php echo ucfirst($category); ?> Features
                                                    </h6>
                                                    
                                                    <div class="row">
                                                        <?php foreach ($features as $feature): ?>
                                                            <div class="col-md-6 mb-2">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" 
                                                                           type="checkbox" 
                                                                           name="features[]" 
                                                                           value="<?php echo $feature['id']; ?>"
                                                                           id="feature_<?php echo $feature['id']; ?>"
                                                                           <?php echo isset($user_permissions[$feature['id']]) ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="feature_<?php echo $feature['id']; ?>">
                                                                        <strong><?php echo htmlspecialchars($feature['feature_name']); ?></strong>
                                                                        <br><small class="text-muted"><?php echo htmlspecialchars($feature['feature_key']); ?></small>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                            
                                            <div class="mt-4">
                                                <button type="submit" class="btn-modern primary">
                                                    <i class="bi bi-check-circle"></i> Update Permissions
                                                </button>
                                                <button type="button" class="btn-modern outline" onclick="selectAllFeatures()">
                                                    <i class="bi bi-check-all"></i> Select All
                                                </button>
                                                <button type="button" class="btn-modern outline" onclick="clearAllFeatures()">
                                                    <i class="bi bi-x-circle"></i> Clear All
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="card">
                                    <div class="card-body text-center text-muted">
                                        <i class="bi bi-person-plus" style="font-size: 3rem;"></i>
                                        <h5 class="mt-3">Select a User</h5>
                                        <p>Choose a user from the dropdown to manage their feature permissions.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Current Permissions Summary -->
                    <?php if ($selected_user_id): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Current Permissions Summary</h5>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $summary_query = "
                                            SELECT f.feature_name, f.category, ufp.granted_at, u.username as granted_by
                                            FROM user_feature_permissions ufp
                                            INNER JOIN features f ON ufp.feature_id = f.id
                                            LEFT JOIN users u ON ufp.granted_by = u.id
                                            WHERE ufp.user_id = ? AND ufp.is_active = 1
                                            ORDER BY f.category, f.feature_name
                                        ";
                                        $stmt = $conn->prepare($summary_query);
                                        $stmt->bind_param("i", $selected_user_id);
                                        $stmt->execute();
                                        $summary_result = $stmt->get_result();
                                        
                                        if ($summary_result->num_rows > 0):
                                        ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm">
                                                    <thead>
                                                        <tr>
                                                            <th>Category</th>
                                                            <th>Feature</th>
                                                            <th>Granted Date</th>
                                                            <th>Granted By</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php while ($perm = $summary_result->fetch_assoc()): ?>
                                                            <tr>
                                                                <td><span class="badge bg-secondary"><?php echo ucfirst($perm['category']); ?></span></td>
                                                                <td><?php echo htmlspecialchars($perm['feature_name']); ?></td>
                                                                <td><?php echo date('M j, Y g:i A', strtotime($perm['granted_at'])); ?></td>
                                                                <td><?php echo htmlspecialchars($perm['granted_by'] ?? 'System'); ?></td>
                                                            </tr>
                                                        <?php endwhile; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted">No permissions granted to this user yet.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function selectAllFeatures() {
    const checkboxes = document.querySelectorAll('input[name="features[]"]');
    checkboxes.forEach(cb => cb.checked = true);
}

function clearAllFeatures() {
    const checkboxes = document.querySelectorAll('input[name="features[]"]');
    checkboxes.forEach(cb => cb.checked = false);
}
</script>

<?php 
// Only render footer if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardFooter();
}
?>