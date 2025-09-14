<?php
session_start();
require_once '../includes/auth.php';
require_once '../includes/config.php';
require_once 'includes/pos_header.php';

// Set test session data
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'pos_cashier';
$_SESSION['username'] = 'test_cashier';

// Render header
renderPosHeader("POS Test", "Testing POS Cashier interface");
?>

<div class="row">
    <div class="col-12">
        <div class="pos-card">
            <div class="pos-card-header">
                <h5 class="pos-card-title">
                    <i class="fas fa-check-circle me-2"></i>POS Cashier Test
                </h5>
            </div>
            <div class="pos-card-body">
                <div class="alert alert-success">
                    <h4>✅ POS Cashier Interface Working!</h4>
                    <p>The unified design system is now properly loaded and functioning.</p>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="pos-kpi-card purple">
                            <div class="pos-kpi-header">
                                <h5 class="pos-kpi-title">Test Card</h5>
                            </div>
                            <div class="pos-kpi-body">
                                <h2 class="pos-kpi-value">123</h2>
                                <p class="pos-kpi-subtitle">Test Value</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="pos-kpi-card teal">
                            <div class="pos-kpi-header">
                                <h5 class="pos-kpi-title">Test Card 2</h5>
                            </div>
                            <div class="pos-kpi-body">
                                <h2 class="pos-kpi-value">456</h2>
                                <p class="pos-kpi-subtitle">Another Test</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="pos-kpi-card green">
                            <div class="pos-kpi-header">
                                <h5 class="pos-kpi-title">Test Card 3</h5>
                            </div>
                            <div class="pos-kpi-body">
                                <h2 class="pos-kpi-value">789</h2>
                                <p class="pos-kpi-subtitle">Final Test</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h5>Quick Actions Test</h5>
                    <div class="pos-quick-actions">
                        <a href="dashboard.php" class="pos-quick-action-btn">
                            <i class="fas fa-tachometer-alt pos-quick-action-icon"></i>
                            <div class="pos-quick-action-title">Dashboard</div>
                            <div class="pos-quick-action-subtitle">Go to Dashboard</div>
                        </a>
                        <a href="sales.php" class="pos-quick-action-btn">
                            <i class="fas fa-cash-register pos-quick-action-icon"></i>
                            <div class="pos-quick-action-title">Sales</div>
                            <div class="pos-quick-action-subtitle">Process Sales</div>
                        </a>
                        <a href="transactions.php" class="pos-quick-action-btn">
                            <i class="fas fa-receipt pos-quick-action-icon"></i>
                            <div class="pos-quick-action-title">Transactions</div>
                            <div class="pos-quick-action-subtitle">View History</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php renderPosFooter(); ?>
