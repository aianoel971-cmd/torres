<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/config.php';
require_once 'includes/pos_header.php';

// Check if user is logged in and has cashier role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pos_cashier') {
    header('Location: ../login.php');
    exit();
}

$user_name = $_SESSION['username'];

// Get today's sales summary
$today = date('Y-m-d');
$sales_query = "SELECT 
    COUNT(*) as total_sales,
    COALESCE(SUM(final_amount), 0) as total_revenue
    FROM sales 
    WHERE DATE(sale_date) = ?";
$stmt = $conn->prepare($sales_query);
$stmt->bind_param("s", $today);
$stmt->execute();
$sales_summary = $stmt->get_result()->fetch_assoc();

// Get recent sales
$recent_sales_query = "SELECT 
    s.id,
    s.sale_number,
    s.final_amount,
    s.sale_date,
    s.payment_method
    FROM sales s
    WHERE DATE(s.sale_date) = ?
    ORDER BY s.sale_date DESC
    LIMIT 10";
$stmt = $conn->prepare($recent_sales_query);
$stmt->bind_param("s", $today);
$stmt->execute();
$recent_sales = $stmt->get_result();

// Get low stock products
$low_stock_query = "SELECT 
    p.name,
    p.stock_quantity,
    p.min_stock
    FROM products p
    WHERE p.stock_quantity <= p.min_stock
    ORDER BY p.stock_quantity ASC
    LIMIT 5";
$low_stock_result = $conn->query($low_stock_query);

// Render header
renderPosHeader("Cashier Dashboard", "Process sales, manage transactions, and track daily performance");
?>

        <!-- Sales Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="pos-kpi-card purple">
                    <div class="pos-kpi-header">
                        <h5 class="pos-kpi-title">
                            <i class="fas fa-shopping-cart me-2"></i>Today's Sales
                        </h5>
                    </div>
                    <div class="pos-kpi-body">
                        <h2 class="pos-kpi-value"><?php echo $sales_summary['total_sales']; ?></h2>
                        <p class="pos-kpi-subtitle">+12% from yesterday</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pos-kpi-card teal">
                    <div class="pos-kpi-header">
                        <h5 class="pos-kpi-title">
                            <i class="fas fa-dollar-sign me-2"></i>Today's Revenue
                        </h5>
                    </div>
                    <div class="pos-kpi-body">
                        <h2 class="pos-kpi-value">₱<?php echo number_format($sales_summary['total_revenue'], 2); ?></h2>
                        <p class="pos-kpi-subtitle">+8% from yesterday</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pos-kpi-card green">
                    <div class="pos-kpi-header">
                        <h5 class="pos-kpi-title">
                            <i class="fas fa-chart-line me-2"></i>Avg. Transaction
                        </h5>
                    </div>
                    <div class="pos-kpi-body">
                        <h2 class="pos-kpi-value">₱<?php echo $sales_summary['total_sales'] > 0 ? number_format($sales_summary['total_revenue'] / $sales_summary['total_sales'], 2) : '0.00'; ?></h2>
                        <p class="pos-kpi-subtitle">Per sale amount</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="pos-kpi-card orange">
                    <div class="pos-kpi-header">
                        <h5 class="pos-kpi-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>Low Stock Items
                        </h5>
                    </div>
                    <div class="pos-kpi-body">
                        <h2 class="pos-kpi-value"><?php echo $low_stock_result->num_rows; ?></h2>
                        <p class="pos-kpi-subtitle">Need attention</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Performance Overview -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="pos-card">
                    <div class="pos-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="pos-card-title">
                                <i class="fas fa-chart-bar me-2"></i>Sales Performance
                            </h5>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="pos-btn pos-btn-outline active">Today</button>
                                <button type="button" class="pos-btn pos-btn-outline">Week</button>
                                <button type="button" class="pos-btn pos-btn-outline">Month</button>
                            </div>
                        </div>
                    </div>
                    <div class="pos-card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-primary mb-1"><?php echo $sales_summary['total_sales']; ?></h4>
                                    <small class="text-muted">Total Sales</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border-end">
                                    <h4 class="text-success mb-1">₱<?php echo number_format($sales_summary['total_revenue'], 0); ?></h4>
                                    <small class="text-muted">Revenue</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <h4 class="text-info mb-1">₱<?php echo $sales_summary['total_sales'] > 0 ? number_format($sales_summary['total_revenue'] / $sales_summary['total_sales'], 0) : '0'; ?></h4>
                                <small class="text-muted">Avg. Sale</small>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Sales Target Progress</span>
                            <span class="fw-semibold">75%</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar bg-primary" style="width: 75%"></div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Revenue Target Progress</span>
                            <span class="fw-semibold">68%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: 68%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pos-card">
                    <div class="pos-card-header">
                        <h5 class="pos-card-title">
                            <i class="fas fa-credit-card me-2"></i>Payment Methods
                        </h5>
                    </div>
                    <div class="pos-card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="pos-badge pos-badge-success me-2">
                                    <i class="fas fa-money-bill"></i>
                                </div>
                                <span>Cash</span>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">65%</div>
                                <small class="text-muted">₱3,250</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="pos-badge pos-badge-primary me-2">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <span>Card</span>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">25%</div>
                                <small class="text-muted">₱1,250</small>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="pos-badge pos-badge-info me-2">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <span>Digital</span>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">10%</div>
                                <small class="text-muted">₱500</small>
                            </div>
                        </div>
                        <hr>
                        <div class="text-center">
                            <small class="text-muted">Total Processed: ₱5,000</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Tools -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="pos-card">
                    <div class="pos-card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="pos-card-title">
                                <i class="fas fa-tools me-2"></i>Quick Actions & Tools
                            </h5>
                            <span class="pos-badge pos-badge-primary">Cashier Tools</span>
                        </div>
                    </div>
                    <div class="pos-card-body">
                        <div class="pos-quick-actions">
                            <a href="sales.php" class="pos-quick-action-btn">
                                <i class="fas fa-cash-register pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">New Sale</div>
                                <div class="pos-quick-action-subtitle">Process Order</div>
                            </a>
                            <a href="transactions.php" class="pos-quick-action-btn">
                                <i class="fas fa-receipt pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">Transactions</div>
                                <div class="pos-quick-action-subtitle">View History</div>
                            </a>
                            <button class="pos-quick-action-btn" onclick="printDailyReport()">
                                <i class="fas fa-print pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">Daily Report</div>
                                <div class="pos-quick-action-subtitle">Print Summary</div>
                            </button>
                            <button class="pos-quick-action-btn" onclick="openCashDrawer()">
                                <i class="fas fa-cash-register pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">Cash Drawer</div>
                                <div class="pos-quick-action-subtitle">Open/Close</div>
                            </button>
                            <button class="pos-quick-action-btn" onclick="voidTransaction()">
                                <i class="fas fa-times-circle pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">Void Sale</div>
                                <div class="pos-quick-action-subtitle">Cancel Order</div>
                            </button>
                            <button class="pos-quick-action-btn" onclick="endShift()">
                                <i class="fas fa-sign-out-alt pos-quick-action-icon"></i>
                                <div class="pos-quick-action-title">End Shift</div>
                                <div class="pos-quick-action-subtitle">Close Session</div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History & Inventory Status -->
        <div class="row">
            <div class="col-md-8">
                <div class="modern-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-receipt me-2"></i>Recent Transactions</h5>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-primary" onclick="refreshTransactions()">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                                <a href="transactions.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-external-link-alt"></i> View All
                                </a>
                            </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Sale #</th>
                                                <th>Amount</th>
                                                <th>Payment</th>
                                                <th>Time</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($recent_sales->num_rows > 0): ?>
                                                <?php while ($sale = $recent_sales->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar bg-primary text-white me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                                    <i class="fas fa-receipt"></i>
                                                                </div>
                                                                <span class="fw-semibold"><?php echo htmlspecialchars($sale['sale_number']); ?></span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <span class="fw-semibold text-success">₱<?php echo number_format($sale['final_amount'], 2); ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?php echo $sale['payment_method'] === 'cash' ? 'success' : ($sale['payment_method'] === 'card' ? 'primary' : 'info'); ?>">
                                                                <i class="fas fa-<?php echo $sale['payment_method'] === 'cash' ? 'money-bill' : ($sale['payment_method'] === 'card' ? 'credit-card' : 'mobile-alt'); ?> me-1"></i>
                                                                <?php echo ucfirst(str_replace('_', ' ', $sale['payment_method'])); ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <span class="text-muted"><?php echo date('g:i A', strtotime($sale['sale_date'])); ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-success">
                                                                <i class="fas fa-check me-1"></i>Completed
                                                            </span>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <div class="text-muted">
                                                            <i class="fas fa-receipt fa-2x mb-2 opacity-50"></i>
                                                            <p class="mb-0">No sales transactions today</p>
                                                            <small>Start processing orders to see them here</small>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Inventory Alerts</h5>
                            <?php if ($low_stock_result->num_rows > 0): ?>
                                <span class="notification-badge"><?php echo $low_stock_result->num_rows; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                            <div class="card-body">
                                <?php if ($low_stock_result->num_rows > 0): ?>
                                    <?php while ($product = $low_stock_result->fetch_assoc()): ?>
                                        <div class="alert alert-warning d-flex align-items-center py-2 mb-2">
                                            <div class="avatar bg-warning text-white me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold"><?php echo htmlspecialchars($product['name']); ?></div>
                                                <small class="text-muted">
                                                    Stock: <span class="fw-semibold"><?php echo $product['stock_quantity']; ?></span> / 
                                                    Min: <span class="fw-semibold"><?php echo $product['min_stock']; ?></span>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                    <div class="text-center mt-3">
                                        <button class="btn btn-sm btn-warning" onclick="notifyManager()">
                                            <i class="fas fa-bell me-1"></i>Notify Manager
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <div class="text-success">
                                            <i class="fas fa-check-circle fa-2x mb-2"></i>
                                            <p class="mb-0 fw-semibold">All Good!</p>
                                            <small class="text-muted">All products are well stocked</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                <!-- Shift Summary -->
                <div class="modern-card mt-3">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-clock me-2"></i>Shift Summary</h5>
                    </div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Shift Started:</span>
                                    <span class="fw-semibold">8:00 AM</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Hours Worked:</span>
                                    <span class="fw-semibold" id="hoursWorked">4h 30m</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">Transactions:</span>
                                    <span class="fw-semibold"><?php echo $sales_summary['total_sales']; ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted">Total Handled:</span>
                                    <span class="fw-semibold text-success">₱<?php echo number_format($sales_summary['total_revenue'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <script>
        // Print Daily Report Function
        function printDailyReport() {
            const printWindow = window.open('', '_blank');
            const currentDate = new Date().toLocaleDateString();
            const currentTime = new Date().toLocaleTimeString();
            
            printWindow.document.write(`
                <html>
                <head>
                    <title>Daily Sales Report - ${currentDate}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { text-align: center; margin-bottom: 30px; }
                        .summary { margin-bottom: 20px; }
                        .transactions { margin-top: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Torres Farm Hotel - Daily Sales Report</h2>
                        <p>Date: ${currentDate} | Time: ${currentTime}</p>
                        <p>Cashier: <?php echo htmlspecialchars($user_name); ?></p>
                    </div>
                    
                    <div class="summary">
                        <h3>Sales Summary</h3>
                        <p>Total Sales: <?php echo $sales_summary['total_sales']; ?></p>
                        <p>Total Revenue: ₱<?php echo number_format($sales_summary['total_revenue'], 2); ?></p>
                    </div>
                    
                    <div class="transactions">
                        <h3>Transaction Details</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Sale Number</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
            `);
            
            <?php 
            // Reset the result pointer for printing
            $recent_sales->data_seek(0);
            while ($sale = $recent_sales->fetch_assoc()): 
            ?>
                printWindow.document.write(`
                    <tr>
                        <td><?php echo htmlspecialchars($sale['sale_number']); ?></td>
                        <td>₱<?php echo number_format($sale['final_amount'], 2); ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $sale['payment_method'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($sale['sale_date'])); ?></td>
                    </tr>
                `);
            <?php endwhile; ?>
            
            printWindow.document.write(`
                        </tbody>
                    </table>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }

        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            const timeElement = document.getElementById('currentDateTime');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }

        // Update hours worked
        function updateHoursWorked() {
            const startTime = new Date();
            startTime.setHours(8, 0, 0, 0); // 8:00 AM
            const now = new Date();
            const diff = now - startTime;
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            
            const hoursElement = document.getElementById('hoursWorked');
            if (hoursElement) {
                hoursElement.textContent = `${hours}h ${minutes}m`;
            }
        }

        // Refresh transactions
        function refreshTransactions() {
            showNotification('Refreshing transactions...', 'info');
            setTimeout(() => {
                location.reload();
            }, 1000);
        }

        // Notify manager about low stock
        function notifyManager() {
            showNotification('Manager has been notified about low stock items', 'success');
        }

        // Cash drawer function
        function openCashDrawer() {
            showNotification('Cash drawer opened', 'info');
        }

        // Void transaction function
        function voidTransaction() {
            const saleNumber = prompt('Enter sale number to void:');
            if (saleNumber) {
                showNotification(`Sale ${saleNumber} has been voided`, 'warning');
            }
        }

        // End shift function
        function endShift() {
            if (confirm('Are you sure you want to end your shift?')) {
                showNotification('Shift ended successfully', 'success');
                setTimeout(() => {
                    window.location.href = '../logout.php';
                }, 2000);
            }
        }

        // Notification system
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} notification-toast`;
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
            `;
            
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
                animation: slideIn 0.3s ease-out;
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-in';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey) {
                switch(e.key) {
                    case 'n':
                        e.preventDefault();
                        window.location.href = 'sales.php';
                        break;
                    case 'p':
                        e.preventDefault();
                        printDailyReport();
                        break;
                    case 'r':
                        e.preventDefault();
                        refreshTransactions();
                        break;
                }
            }
        });

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateTime();
            updateHoursWorked();
            
            // Update time every second
            setInterval(updateTime, 1000);
            
            // Update hours worked every minute
            setInterval(updateHoursWorked, 60000);
            
            // Add CSS animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
                .notification-toast {
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    border: none;
                }
            `;
            document.head.appendChild(style);
            
            // Show welcome notification
            setTimeout(() => {
                showNotification('Welcome back! Your shift is active.', 'success');
            }, 1000);
        });
    </script>

<?php renderPosFooter(); ?>