<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = trim($_POST['title']);
                $url = trim($_POST['url']);
                $icon = trim($_POST['icon']) ?: 'bi-link';
                $menu_order = (int)$_POST['menu_order'];
                $status = $_POST['status'];
                $target_roles = isset($_POST['target_roles']) ? json_encode($_POST['target_roles']) : null;
                
                $stmt = $pdo->prepare("INSERT INTO custom_menus (title, url, icon, menu_order, status, target_roles, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $url, $icon, $menu_order, $status, $target_roles, $_SESSION['user_id']]);
                
                $_SESSION['success'] = 'Custom menu item added successfully!';
                break;
                
            case 'edit':
                $id = (int)$_POST['id'];
                $title = trim($_POST['title']);
                $url = trim($_POST['url']);
                $icon = trim($_POST['icon']) ?: 'bi-link';
                $menu_order = (int)$_POST['menu_order'];
                $status = $_POST['status'];
                $target_roles = isset($_POST['target_roles']) ? json_encode($_POST['target_roles']) : null;
                
                $stmt = $pdo->prepare("UPDATE custom_menus SET title = ?, url = ?, icon = ?, menu_order = ?, status = ?, target_roles = ? WHERE id = ?");
                $stmt->execute([$title, $url, $icon, $menu_order, $status, $target_roles, $id]);
                
                $_SESSION['success'] = 'Custom menu item updated successfully!';
                break;
                
            case 'delete':
                $id = (int)$_POST['id'];
                $stmt = $pdo->prepare("DELETE FROM custom_menus WHERE id = ?");
                $stmt->execute([$id]);
                
                $_SESSION['success'] = 'Custom menu item deleted successfully!';
                break;
        }
        
        header('Location: custom_menus.php');
        exit();
    }
}

// Get all custom menu items
$stmt = $pdo->query("SELECT cm.*, u.username as created_by_name FROM custom_menus cm LEFT JOIN users u ON cm.created_by = u.id ORDER BY cm.menu_order ASC, cm.id ASC");
$customMenus = $stmt->fetchAll();

// Get available roles
$roles = ['user', 'frontdesk', 'housekeeping', 'admin'];
?>

<?php 
// Only render header if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardHeader('Custom Menu Management', 'Manage custom menu items and their permissions', 'menus', 'admin');
}
?>

<div class="modern-card slide-up">
    <div class="modern-card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Custom Menu Items</h5>
            <button type="button" class="btn-modern primary" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                <i class="bi bi-plus-circle me-2"></i>Add Menu Item
            </button>
        </div>
    </div>
    <div class="modern-card-body">
                    <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Title</th>
                                    <th>URL</th>
                                    <th>Icon</th>
                                    <th>Target Roles</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customMenus as $menu): ?>
                                    <tr>
                                        <td><?php echo $menu['menu_order']; ?></td>
                                        <td><?php echo htmlspecialchars($menu['title']); ?></td>
                                        <td><?php echo htmlspecialchars($menu['url']); ?></td>
                                        <td><i class="<?php echo htmlspecialchars($menu['icon']); ?>"></i> <?php echo htmlspecialchars($menu['icon']); ?></td>
                                        <td>
                                            <?php 
                                            $targetRoles = $menu['target_roles'] ? json_decode($menu['target_roles'], true) : [];
                                            echo $targetRoles ? implode(', ', $targetRoles) : 'All roles';
                                            ?>
                                        </td>
                                        <td>
                                            <span class="badge-modern <?php echo $menu['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                                <?php echo ucfirst($menu['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($menu['created_by_name'] ?? 'Unknown'); ?></td>
                                        <td>
                                            <button type="button" class="btn-modern outline primary btn-sm" 
                                                    onclick="editMenu(<?php echo htmlspecialchars(json_encode($menu)); ?>)">
                                                <i class="bi bi-pencil me-1"></i>Edit
                                            </button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this menu item?')">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $menu['id']; ?>">
                                                <button type="submit" class="btn-modern outline danger btn-sm">
                                                    <i class="bi bi-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
    </div>
</div>

<!-- Add Menu Modal -->
<div class="modal fade" id="addMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Custom Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="url" class="form-label">URL</label>
                        <input type="text" class="form-control" id="url" name="url" required placeholder="/path/to/page.php">
                    </div>
                    
                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Bootstrap Icons)</label>
                        <input type="text" class="form-control" id="icon" name="icon" placeholder="bi-link">
                        <div class="form-text">Use Bootstrap Icons classes (e.g., bi-house, bi-gear, bi-person)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="menu_order" class="form-label">Order</label>
                        <input type="number" class="form-control" id="menu_order" name="menu_order" value="0">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Target Roles</label>
                        <div class="form-text mb-2">Select which user roles can see this menu item (leave empty for all roles)</div>
                        <?php foreach ($roles as $role): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="target_roles[]" value="<?php echo $role; ?>" id="role_<?php echo $role; ?>">
                                <label class="form-check-label" for="role_<?php echo $role; ?>">
                                    <?php echo ucfirst($role); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modern outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-modern primary">Add Menu Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Menu Modal -->
<div class="modal fade" id="editMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Custom Menu Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editMenuForm">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_url" class="form-label">URL</label>
                        <input type="text" class="form-control" id="edit_url" name="url" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_icon" class="form-label">Icon (Bootstrap Icons)</label>
                        <input type="text" class="form-control" id="edit_icon" name="icon">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_menu_order" class="form-label">Order</label>
                        <input type="number" class="form-control" id="edit_menu_order" name="menu_order">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_status" class="form-label">Status</label>
                        <select class="form-select" id="edit_status" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Target Roles</label>
                        <div class="form-text mb-2">Select which user roles can see this menu item</div>
                        <?php foreach ($roles as $role): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="target_roles[]" value="<?php echo $role; ?>" id="edit_role_<?php echo $role; ?>">
                                <label class="form-check-label" for="edit_role_<?php echo $role; ?>">
                                    <?php echo ucfirst($role); ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modern outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-modern primary">Update Menu Item</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editMenu(menu) {
    document.getElementById('edit_id').value = menu.id;
    document.getElementById('edit_title').value = menu.title;
    document.getElementById('edit_url').value = menu.url;
    document.getElementById('edit_icon').value = menu.icon;
    document.getElementById('edit_menu_order').value = menu.menu_order;
    document.getElementById('edit_status').value = menu.status;
    
    // Clear all checkboxes first
    const checkboxes = document.querySelectorAll('#editMenuModal input[type="checkbox"]');
    checkboxes.forEach(cb => cb.checked = false);
    
    // Check the appropriate roles
    if (menu.target_roles) {
        const targetRoles = JSON.parse(menu.target_roles);
        targetRoles.forEach(role => {
            const checkbox = document.getElementById('edit_role_' + role);
            if (checkbox) checkbox.checked = true;
        });
    }
    
    new bootstrap.Modal(document.getElementById('editMenuModal')).show();
}
</script>

<?php 
// Only render footer if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardFooter();
}
?>