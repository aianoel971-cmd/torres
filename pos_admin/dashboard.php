<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is pos_admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'pos_admin') {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'POS Admin Dashboard';
?>
<?php renderModernDashboardHeader($pageTitle, 'Monitor sales performance, manage inventory, and track business metrics'); ?>


        <!-- Enhanced Sales Overview Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stat-card ocean shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">247</div>
                        <div class="stat-label">Total Products</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-up"></i> +12 this month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card emerald shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">89</div>
                        <div class="stat-label">Today's Orders</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-up"></i> +15% vs yesterday
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card sunset shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">₱24,580</div>
                        <div class="stat-label">Today's Revenue</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-up"></i> +8.5% vs yesterday
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card danger shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">7</div>
                        <div class="stat-label">Low Stock Alerts</div>
                        <div class="mt-2">
                            <small class="text-info">
                                <i class="fas fa-arrow-down"></i> -3 resolved today
                            </small>
                        </div>
                    </div>
                    <div class="notification-badge">7</div>
                </div>
            </div>
        </div>

        <!-- Sales Analytics & Category Performance -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="modern-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title"><i class="fas fa-chart-line me-2"></i>Sales Analytics</h5>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn-modern btn-primary-modern btn-sm active">Today</button>
                                <button type="button" class="btn-modern btn-glass btn-sm">Week</button>
                                <button type="button" class="btn-modern btn-glass btn-sm">Month</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <h4 class="text-success">₱24,580</h4>
                                <small class="text-muted">Total Sales</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-info">89</h4>
                                <small class="text-muted">Orders</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-warning">₱276</h4>
                                <small class="text-muted">Avg. Order</small>
                            </div>
                        </div>
                        <div class="chart-placeholder bg-light rounded p-4 text-center">
                            <i class="fas fa-chart-bar display-1 text-muted"></i>
                            <p class="text-muted mt-2">Sales chart will be displayed here</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-chart-pie me-2"></i>Top Categories</h5>
                    </div>
                    <div class="card-body">
                                <div class="category-item d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-primary me-3">F</div>
                                        <div>
                                            <h6 class="mb-0">Food & Beverages</h6>
                                            <small class="text-muted">45 orders</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong>₱12,450</strong>
                                        <div class="progress mt-1" style="width: 80px;">
                                            <div class="progress-bar bg-primary" style="width: 65%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="category-item d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success me-3">R</div>
                                        <div>
                                            <h6 class="mb-0">Room Service</h6>
                                            <small class="text-muted">28 orders</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong>₱8,920</strong>
                                        <div class="progress mt-1" style="width: 80px;">
                                            <div class="progress-bar bg-success" style="width: 45%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="category-item d-flex justify-content-between align-items-center mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-warning me-3">B</div>
                                        <div>
                                            <h6 class="mb-0">Bar & Drinks</h6>
                                            <small class="text-muted">16 orders</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong>₱3,210</strong>
                                        <div class="progress mt-1" style="width: 80px;">
                                            <div class="progress-bar bg-warning" style="width: 25%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="reports.php" class="btn btn-outline-primary btn-sm">View Detailed Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Inventory Management & Staff Performance -->
        <div class="row">
            <div class="col-md-8">
                <div class="modern-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-boxes me-2"></i>Inventory Status & Recent Transactions</h5>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary active">Stock Alerts</button>
                                <button class="btn btn-outline-primary">Recent Sales</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="alert alert-warning d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <div>
                                        <strong>7 items</strong> are running low on stock
                                        <br><small>Requires immediate attention</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="fas fa-chart-line me-2"></i>
                                    <div>
                                        <strong>15 products</strong> are top sellers
                                        <br><small>Consider restocking soon</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                                
                                <div class="table-responsive">
                                    <table class="table sales-table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Category</th>
                                                <th>Stock Level</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar me-3">C</div>
                                                        <div>
                                                            <h6 class="mb-0">Classic Burger</h6>
                                                            <small class="text-muted">SKU: FB001</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Food & Beverages</td>
                                                <td><span class="badge bg-danger">5 left</span></td>
                                                <td><span class="badge bg-warning">Low Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Restock</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar me-3">P</div>
                                                        <div>
                                                            <h6 class="mb-0">Pizza Margherita</h6>
                                                            <small class="text-muted">SKU: FB002</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Food & Beverages</td>
                                                <td><span class="badge bg-success">45 left</span></td>
                                                <td><span class="badge bg-success">In Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-secondary">View</button>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar me-3">C</div>
                                                        <div>
                                                            <h6 class="mb-0">Coffee Latte</h6>
                                                            <small class="text-muted">SKU: BD001</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Bar & Drinks</td>
                                                <td><span class="badge bg-warning">12 left</span></td>
                                                <td><span class="badge bg-warning">Low Stock</span></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary">Restock</button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <a href="inventory.php" class="btn btn-primary">View Full Inventory</a>
                                    <a href="products.php" class="btn btn-outline-primary ms-2">Manage Products</a>
                                </div>
                            </div>
                        </div>
                    </div>
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Staff Performance</h5>
                    </div>
                    <div class="card-body">
                                <div class="staff-member d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-success me-3">M</div>
                                        <div>
                                            <h6 class="mb-0">Maria Santos</h6>
                                            <small class="text-muted">Cashier</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-success">₱8,450</strong>
                                        <br><small class="text-muted">32 orders</small>
                                    </div>
                                </div>
                                
                                <div class="staff-member d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-info me-3">J</div>
                                        <div>
                                            <h6 class="mb-0">Juan Dela Cruz</h6>
                                            <small class="text-muted">Cashier</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-info">₱6,720</strong>
                                        <br><small class="text-muted">28 orders</small>
                                    </div>
                                </div>
                                
                                <div class="staff-member d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar bg-warning me-3">A</div>
                                        <div>
                                            <h6 class="mb-0">Ana Rodriguez</h6>
                                            <small class="text-muted">Cashier</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-warning">₱5,890</strong>
                                        <br><small class="text-muted">24 orders</small>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="quick-actions">
                                    <h6 class="mb-3">Quick Actions</h6>
                                    <div class="d-grid gap-2">
                                        <a href="products.php" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Add Product
                                        </a>
                                        <a href="categories.php" class="btn btn-outline-primary">
                                            <i class="bi bi-tags me-2"></i>Manage Categories
                                        </a>
                                        <a href="inventory.php" class="btn btn-outline-secondary">
                                            <i class="bi bi-boxes me-2"></i>Check Inventory
                                        </a>
                                        <a href="reports.php" class="btn btn-outline-info">
                                            <i class="bi bi-file-earmark-text me-2"></i>View Reports
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            document.getElementById('current-time').textContent = timeString;
        }
        
        // Chart period toggle functionality
        function initChartToggles() {
            const chartButtons = document.querySelectorAll('.btn-group .btn');
            chartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons in the same group
                    this.parentNode.querySelectorAll('.btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Here you would typically update the chart data
                    console.log('Chart period changed to:', this.textContent);
                });
            });
        }
        
        // Inventory tab toggle
        function initInventoryTabs() {
            const tabButtons = document.querySelectorAll('.card-header .btn-group .btn');
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from siblings
                    this.parentNode.querySelectorAll('.btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Toggle content based on selection
                    const isStockAlerts = this.textContent.includes('Stock Alerts');
                    console.log('Inventory tab changed to:', this.textContent);
                });
            });
        }
        
        // Restock button functionality
        function initRestockButtons() {
            const restockButtons = document.querySelectorAll('button:contains("Restock")');
            document.querySelectorAll('button').forEach(button => {
                if (button.textContent.includes('Restock')) {
                    button.addEventListener('click', function() {
                        const productName = this.closest('tr').querySelector('h6').textContent;
                        if (confirm(`Restock ${productName}?`)) {
                            // Here you would typically make an API call
                            alert(`Restock request submitted for ${productName}`);
                        }
                    });
                }
            });
        }
        
        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(notification);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Dashboard refresh functionality
        function refreshDashboard() {
            showNotification('Dashboard data refreshed successfully!', 'success');
            // Here you would typically reload the dashboard data
        }
        
        // Keyboard shortcuts
        function initKeyboardShortcuts() {
            document.addEventListener('keydown', function(e) {
                // Ctrl/Cmd + R for refresh
                if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                    e.preventDefault();
                    refreshDashboard();
                }
                
                // Ctrl/Cmd + N for new product
                if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                    e.preventDefault();
                    window.location.href = 'products.php';
                }
            });
        }
        
        // Initialize all functionality when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            updateTime();
            setInterval(updateTime, 1000); // Update time every second
            
            initChartToggles();
            initInventoryTabs();
            initRestockButtons();
            initKeyboardShortcuts();
            
            // Show welcome notification
            setTimeout(() => {
                showNotification('Welcome to POS Admin Dashboard! Use Ctrl+R to refresh data.', 'info');
            }, 1000);
            
            console.log('POS Admin Dashboard initialized successfully');
        });
    </script>

<?php renderModernDashboardFooter(); ?>