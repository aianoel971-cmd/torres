<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is accounting
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'accounting') {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Accounting Dashboard';

// Get financial statistics
$totalRevenueQuery = $conn->prepare("
    SELECT COALESCE(SUM(p.amount), 0) as total 
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    WHERE p.payment_status = 'completed'
    AND MONTH(p.transaction_date) = MONTH(CURDATE())
    AND YEAR(p.transaction_date) = YEAR(CURDATE())
");
$totalRevenueQuery->execute();
$monthlyRevenue = $totalRevenueQuery->get_result()->fetch_assoc()['total'];

$pendingPaymentsQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM payments 
    WHERE payment_status = 'pending'
");
$pendingPaymentsQuery->execute();
$pendingPayments = $pendingPaymentsQuery->get_result()->fetch_assoc()['count'];

$todayRevenueQuery = $conn->prepare("
    SELECT COALESCE(SUM(p.amount), 0) as total 
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    WHERE p.payment_status = 'completed'
    AND DATE(p.transaction_date) = CURDATE()
");
$todayRevenueQuery->execute();
$todayRevenue = $todayRevenueQuery->get_result()->fetch_assoc()['total'];

$recentTransactionsQuery = $conn->prepare("
    SELECT p.id, p.amount, p.payment_status, p.transaction_date,
           CONCAT(g.first_name, ' ', g.last_name) as guest_name,
           r.room_number
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    JOIN guests g ON b.guest_id = g.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY p.transaction_date DESC
    LIMIT 10
");
$recentTransactionsQuery->execute();
$recentTransactions = $recentTransactionsQuery->get_result();
?>
<?php renderModernDashboardHeader($pageTitle, 'Monitor revenue, track expenses & manage financial operations'); ?>
<body>
<div class="dashboard-wrapper">
    <div class="main-content">
        <?php renderDashboardHeader('Financial Management Center', 'Monitor revenue, track expenses & manage financial operations', 'fas fa-chart-line'); ?>

        <!-- Enhanced Financial Overview Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card emerald shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">$<?php echo number_format($monthlyRevenue, 0); ?></div>
                        <div class="stat-label">Monthly Revenue</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-up"></i> +12.5% from last month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card danger shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line-down"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">$<?php echo number_format($monthlyRevenue * 0.65, 0); ?></div>
                        <div class="stat-label">Monthly Expenses</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-down"></i> -3.2% from last month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card ocean shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">$<?php echo number_format($monthlyRevenue * 0.35, 0); ?></div>
                        <div class="stat-label">Net Profit</div>
                        <div class="mt-2">
                            <small class="text-success">
                                <i class="fas fa-arrow-up"></i> +18.7% from last month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="stat-card sunset shadow-soft">
                    <div class="stat-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $pendingPayments; ?></div>
                        <div class="stat-label">Pending Payments</div>
                        <div class="mt-2">
                            <small class="text-warning">
                                <i class="fas fa-clock"></i> <?php echo $pendingPayments; ?> transactions
                            </small>
                        </div>
                    </div>
                    <?php if($pendingPayments > 0): ?>
                    <div class="notification-badge"><?php echo $pendingPayments; ?></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Revenue vs Expenses Chart -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-chart-bar"></i> Revenue vs Expenses Trend</h5>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn-modern btn-primary-modern btn-sm active">7D</button>
                            <button type="button" class="btn-modern btn-glass btn-sm">30D</button>
                            <button type="button" class="btn-modern btn-glass btn-sm">90D</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height: 300px; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.02); border-radius: 10px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-chart-line" style="font-size: 3rem; opacity: 0.3;"></i>
                                <p class="mt-2 mb-0">Chart will be rendered here</p>
                                <small>Integration with Chart.js pending</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-credit-card"></i> Payment Status Overview</h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-success">Completed</span>
                                <div class="small text-muted">This month</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">$<?php echo number_format($monthlyRevenue * 0.85, 0); ?></div>
                                <div class="small text-muted">85%</div>
                            </div>
                        </div>
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-warning">Pending</span>
                                <div class="small text-muted">Awaiting payment</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-warning">$<?php echo number_format($monthlyRevenue * 0.12, 0); ?></div>
                                <div class="small text-muted">12%</div>
                            </div>
                        </div>
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-danger">Overdue</span>
                                <div class="small text-muted">Past due date</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-danger">$<?php echo number_format($monthlyRevenue * 0.03, 0); ?></div>
                                <div class="small text-muted">3%</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                                <div class="progress-bar bg-warning" style="width: 12%"></div>
                                <div class="progress-bar bg-danger" style="width: 3%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Management & POS Integration -->
        <div class="row mb-4">
            <div class="col-lg-8 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-list"></i> Recent Transactions</h5>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <button class="btn btn-outline-success btn-sm">
                                <i class="fas fa-download"></i> Export
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                    <?php if ($recentTransactions->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Type</th>
                                        <th>Guest/Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($transaction = $recentTransactions->fetch_assoc()): ?>
                                    <tr class="transaction-item">
                                        <td>
                                            <div class="fw-semibold">#<?php echo $transaction['id']; ?></div>
                                            <small class="text-muted">Room <?php echo $transaction['room_number']; ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <i class="bi bi-building"></i> Hotel
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="bi bi-person text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold"><?php echo htmlspecialchars($transaction['guest_name']); ?></div>
                                                    <small class="text-muted">Guest</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-success">$<?php echo number_format($transaction['amount'], 2); ?></div>
                                        </td>
                                        <td>
                                            <?php 
                            $statusClass = '';
                            $statusIcon = '';
                            switch($transaction['payment_status']) {
                                case 'completed':
                                    $statusClass = 'badge-success';
                                    $statusIcon = 'fas fa-check-circle';
                                    break;
                                case 'pending':
                                    $statusClass = 'badge-warning';
                                    $statusIcon = 'fas fa-clock';
                                    break;
                                case 'failed':
                                    $statusClass = 'badge-danger';
                                    $statusIcon = 'fas fa-times-circle';
                                    break;
                                default:
                                    $statusClass = 'badge-secondary';
                                    $statusIcon = 'fas fa-question-circle';
                            }
                            ?>
                            <span class="badge <?php echo $statusClass; ?>">
                                <i class="<?php echo $statusIcon; ?>"></i>
                                <?php echo ucfirst($transaction['payment_status']); ?>
                            </span>
                                        </td>
                                        <td>
                                            <div><?php echo date('M j, Y', strtotime($transaction['transaction_date'])); ?></div>
                                            <small class="text-muted"><?php echo date('g:i A', strtotime($transaction['transaction_date'])); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success" title="Print Receipt">
                                                    <i class="bi bi-printer"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <!-- Sample POS Transaction -->
                                    <tr class="transaction-item">
                                        <td>
                                            <div class="fw-semibold">#POS-001</div>
                                            <small class="text-muted">Restaurant</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">
                                                <i class="bi bi-cup-hot"></i> POS
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="bi bi-person text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">Walk-in Customer</div>
                                                    <small class="text-muted">Table 5</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-success">$1,250.00</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle"></i>
                                                Paid
                                            </span>
                                        </td>
                                        <td>
                                            <div><?php echo date('M j, Y'); ?></div>
                                            <small class="text-muted"><?php echo date('g:i A'); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="View Details">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success" title="Print Receipt">
                                                    <i class="bi bi-printer"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
                            <p class="mt-2 mb-0">No transactions found</p>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-store"></i> POS Sales Summary</h5>
                    </div>
                    <div class="card-body">
                    <div class="payment-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">Restaurant Sales</span>
                            <div class="small text-muted">Today</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success">$15,750</div>
                            <div class="small text-success">+8.5%</div>
                        </div>
                    </div>
                    <div class="payment-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">Bar Sales</span>
                            <div class="small text-muted">Today</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success">$8,920</div>
                            <div class="small text-success">+12.3%</div>
                        </div>
                    </div>
                    <div class="payment-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-semibold">Room Service</span>
                            <div class="small text-muted">Today</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success">$4,330</div>
                            <div class="small text-warning">-2.1%</div>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total POS Sales</span>
                        <span class="fw-bold text-primary fs-5">$29,000</span>
                    </div>
                    <div class="mt-3">
                        <a href="../pos/reports.php" class="btn btn-primary w-100">
                            <i class="fas fa-chart-line"></i> View POS Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Tools & Quick Actions -->
        <div class="row mt-4">
            <div class="col-lg-8 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-tools"></i> Financial Tools & Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <a href="invoices.php" class="quick-action-btn">
                                    <i class="fas fa-file-invoice"></i>
                                    <div>
                                        <div class="fw-semibold">Generate Invoice</div>
                                        <small class="text-muted">Create new invoices for bookings</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="payments.php" class="quick-action-btn">
                                    <i class="fas fa-credit-card"></i>
                                    <div>
                                        <div class="fw-semibold">Process Payment</div>
                                        <small class="text-muted">Handle payment transactions</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="reports.php" class="quick-action-btn">
                                    <i class="fas fa-chart-bar"></i>
                                    <div>
                                        <div class="fw-semibold">Financial Reports</div>
                                        <small class="text-muted">Access detailed financial reports</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="../pos/admin/dashboard.php" class="quick-action-btn">
                                    <i class="fas fa-store"></i>
                                    <div>
                                        <div class="fw-semibold">POS Management</div>
                                        <small class="text-muted">Manage POS operations</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="#" class="quick-action-btn" onclick="exportFinancialData()">
                                    <i class="fas fa-download"></i>
                                    <div>
                                        <div class="fw-semibold">Export Data</div>
                                        <small class="text-muted">Download financial data</small>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 mb-3">
                                <a href="#" class="quick-action-btn" onclick="reconcileAccounts()">
                                    <i class="fas fa-balance-scale"></i>
                                    <div>
                                        <div class="fw-semibold">Reconcile Accounts</div>
                                        <small class="text-muted">Balance account records</small>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 mb-3">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title mb-0"><i class="fas fa-calculator"></i> Financial Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-success">Total Collected</span>
                                <div class="small text-muted">This month</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-success">$<?php echo number_format($monthlyRevenue * 0.85, 0); ?></div>
                                <div class="small text-success">85% of revenue</div>
                            </div>
                        </div>
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-warning">Outstanding</span>
                                <div class="small text-muted">Pending collection</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-warning">$<?php echo number_format($monthlyRevenue * 0.15, 0); ?></div>
                                <div class="small text-warning">15% of revenue</div>
                            </div>
                        </div>
                        <div class="payment-item d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-semibold text-info">Cash Flow</span>
                                <div class="small text-muted">Net movement</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-info">$<?php echo number_format($monthlyRevenue * 0.25, 0); ?></div>
                                <div class="small text-info">Positive trend</div>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Collection Rate</span>
                            <span class="fw-bold text-success fs-5">85%</span>
                        </div>
                        <div class="mt-2">
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button class="btn btn-outline-primary w-100" onclick="generateFinancialReport()">
                                <i class="fas fa-file-alt"></i> Generate Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Dashboard Wrapper -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function exportFinancialData() {
            alert('Financial data export functionality will be implemented here.');
        }
        
        function reconcileAccounts() {
            alert('Account reconciliation functionality will be implemented here.');
        }
        
        function generateFinancialReport() {
            window.location.href = 'reports.php';
        }
        
        // Update current time
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            });
            const timeElement = document.getElementById('current-time');
            if (timeElement) {
                timeElement.textContent = timeString;
            }
        }
        
        // Update time every minute
        setInterval(updateTime, 60000);
    </script>
</body>
</html>