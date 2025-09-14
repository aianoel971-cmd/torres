<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Get dashboard statistics
$todayBookingsQuery = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE DATE(created_at) = CURDATE()");
$todayBookingsQuery->execute();
$todayBookings = $todayBookingsQuery->get_result()->fetch_assoc()['count'] ?? 0;

$monthlyBookingsQuery = $conn->prepare("SELECT COUNT(*) as count FROM bookings WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
$monthlyBookingsQuery->execute();
$monthlyBookings = $monthlyBookingsQuery->get_result()->fetch_assoc()['count'] ?? 0;

$occupancyQuery = $conn->prepare("SELECT COUNT(*) as occupied FROM rooms WHERE status = 'occupied'");
$occupancyQuery->execute();
$occupiedRooms = $occupancyQuery->get_result()->fetch_assoc()['occupied'] ?? 0;

$totalRoomsQuery = $conn->prepare("SELECT COUNT(*) as total FROM rooms");
$totalRoomsQuery->execute();
$totalRooms = $totalRoomsQuery->get_result()->fetch_assoc()['total'] ?? 1;

$occupancyRate = round(($occupiedRooms / $totalRooms) * 100);

$dailyRevenueQuery = $conn->prepare("SELECT COALESCE(SUM(amount), 0) as revenue FROM payments WHERE DATE(transaction_date) = CURDATE() AND payment_status = 'completed'");
$dailyRevenueQuery->execute();
$dailyRevenue = $dailyRevenueQuery->get_result()->fetch_assoc()['revenue'] ?? 0;

// Only render header if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardHeader('Admin Control Center', 'Complete overview of hotel operations', 'dashboard', 'admin');
}
?>

<style>
    .dashboard-tabs {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .dashboard-tab-nav {
        display: flex;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-bottom: 1px solid #dee2e6;
        overflow-x: auto;
    }
    
    .dashboard-tab-item {
        flex: 1;
        min-width: 120px;
    }
    
    .dashboard-tab-link {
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
    
    .dashboard-tab-link:hover {
        color: var(--primary-color);
        background-color: rgba(0,0,0,0.05);
    }
    
    .dashboard-tab-link.active {
        color: var(--primary-color);
        background-color: white;
        border-bottom-color: var(--primary-color);
    }
    
    .dashboard-tab-content {
        padding: 0;
    }
    
    .dashboard-tab-pane {
        display: none;
        padding: 2rem;
    }
    
    .dashboard-tab-pane.active {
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

<div class="dashboard-tabs">
    <div class="dashboard-tab-nav">
        <div class="dashboard-tab-item">
            <a href="#overview" class="dashboard-tab-link active" data-tab="overview">
                <i class="bi bi-speedometer2 tab-icon"></i>
                <span class="tab-label">Overview</span>
            </a>
        </div>
        <div class="dashboard-tab-item">
            <a href="#analytics" class="dashboard-tab-link" data-tab="analytics">
                <i class="bi bi-graph-up tab-icon"></i>
                <span class="tab-label">Analytics</span>
            </a>
        </div>
        <div class="dashboard-tab-item">
            <a href="#staff" class="dashboard-tab-link" data-tab="staff">
                <i class="bi bi-people tab-icon"></i>
                <span class="tab-label">Staff</span>
            </a>
        </div>
        <div class="dashboard-tab-item">
            <a href="#pending" class="dashboard-tab-link" data-tab="pending">
                <i class="bi bi-clock tab-icon"></i>
                <span class="tab-label">Pending</span>
            </a>
        </div>
        <div class="dashboard-tab-item">
            <a href="#recent" class="dashboard-tab-link" data-tab="recent">
                <i class="bi bi-clock-history tab-icon"></i>
                <span class="tab-label">Recent</span>
            </a>
        </div>
    </div>
    
    <div class="dashboard-tab-content">
        <!-- Overview Tab -->
        <div class="dashboard-tab-pane active" data-tab="overview">
            <!-- Enhanced KPI Cards Row -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card purple shadow-soft">
                            <div class="stat-icon purple">
                                <i class="bi bi-calendar-check"></i>
                            </div>
                            <div class="stat-label">Today's Bookings</div>
                            <div class="stat-number"><?php echo $todayBookings; ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card emerald shadow-soft">
                            <div class="stat-icon emerald">
                                <i class="bi bi-graph-up"></i>
                            </div>
                            <div class="stat-label">Monthly Bookings</div>
                            <div class="stat-number"><?php echo $monthlyBookings; ?></div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card sunset shadow-soft">
                            <div class="stat-icon sunset">
                                <i class="bi bi-house"></i>
                            </div>
                            <div class="stat-label">Occupancy Rate</div>
                            <div class="stat-number"><?php echo $occupancyRate; ?>%</div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="stat-card ocean shadow-soft">
                            <div class="stat-icon ocean">
                                <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="stat-label">Daily Revenue</div>
                            <div class="stat-number">$<?php echo number_format($dailyRevenue, 0); ?></div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <?php renderChartCard('Occupancy Rate Trend', 'occupancyChart', 'bi bi-pie-chart'); ?>
                    </div>
                    <div class="col-md-6">
                        <?php renderChartCard('Revenue Overview', 'revenueChart', 'bi bi-graph-up'); ?>
                    </div>
                </div>

                <!-- Staff Performance & Pending Approvals -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="modern-card slide-up">
                            <div class="modern-card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-people text-info me-2"></i>
                                    Staff Performance
                                </h5>
                            </div>
                            <div class="modern-card-body">
                                <div class="performance-metrics">
                                    <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                        <span>Front Desk Efficiency</span>
                                        <span class="badge-modern success">92%</span>
                                    </div>
                                    <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                        <span>Housekeeping Score</span>
                                        <span class="badge-modern success">88%</span>
                                    </div>
                                    <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                        <span>Customer Satisfaction</span>
                                        <span class="badge-modern success">95%</span>
                                    </div>
                                </div>
                                
                                <hr class="my-3">
                                <h6 class="text-muted mb-3">Top Performers Today</h6>
                                <div class="top-performers">
                                    <div class="performer-item d-flex align-items-center mb-2">
                                        <i class="bi bi-star-fill text-warning me-2"></i>
                                        <span class="flex-grow-1">Sarah Johnson</span>
                                        <small class="text-muted">Front Desk</small>
                                    </div>
                                    <div class="performer-item d-flex align-items-center mb-2">
                                        <i class="bi bi-star-fill text-warning me-2"></i>
                                        <span class="flex-grow-1">Mike Chen</span>
                                        <small class="text-muted">Housekeeping</small>
                                    </div>
                                    <div class="performer-item d-flex align-items-center mb-2">
                                        <i class="bi bi-star-fill text-warning me-2"></i>
                                        <span class="flex-grow-1">Lisa Rodriguez</span>
                                        <small class="text-muted">Concierge</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="modern-card slide-up">
                            <div class="modern-card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-clock text-warning me-2"></i>
                                    Pending Approvals
                                </h5>
                            </div>
                            <div class="modern-card-body">
                                <div class="pending-items">
                                    <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                        <div class="item-content">
                                            <strong>Room 205 Maintenance</strong>
                                            <small class="text-muted d-block">Submitted by: Housekeeping</small>
                                        </div>
                                        <div class="item-actions">
                                            <button class="btn-modern success btn-sm me-1">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button class="btn-modern danger btn-sm">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                        <div class="item-content">
                                            <strong>Staff Leave Request</strong>
                                            <small class="text-muted d-block">John Smith - 3 days</small>
                                        </div>
                                        <div class="item-actions">
                                            <button class="btn-modern success btn-sm me-1">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button class="btn-modern danger btn-sm">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                        <div class="item-content">
                                            <strong>Inventory Restock</strong>
                                            <small class="text-muted d-block">Cleaning supplies - $450</small>
                                        </div>
                                        <div class="item-actions">
                                            <button class="btn-modern success btn-sm me-1">
                                                <i class="bi bi-check"></i>
                                            </button>
                                            <button class="btn-modern danger btn-sm">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <a href="#" class="btn-modern primary">
                                        <i class="bi bi-list me-2"></i>
                                        View All Pending Items
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        
        <!-- Analytics Tab -->
        <div class="dashboard-tab-pane" data-tab="analytics">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Performance Analytics</h4>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <?php renderChartCard('Occupancy Rate Trend', 'occupancyChart', 'bi bi-pie-chart'); ?>
                </div>
                <div class="col-md-6">
                    <?php renderChartCard('Revenue Overview', 'revenueChart', 'bi bi-graph-up'); ?>
                </div>
            </div>
            
            <!-- Additional Analytics -->
            <div class="row">
                <div class="col-md-4">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Monthly Trends</h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="trend-item d-flex justify-content-between mb-3">
                                <span>Booking Growth</span>
                                <span class="badge-modern success">+12%</span>
                            </div>
                            <div class="trend-item d-flex justify-content-between mb-3">
                                <span>Revenue Growth</span>
                                <span class="badge-modern success">+8%</span>
                            </div>
                            <div class="trend-item d-flex justify-content-between mb-3">
                                <span>Customer Satisfaction</span>
                                <span class="badge-modern success">+5%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Room Performance</h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="room-performance">
                                <div class="room-item d-flex justify-content-between mb-2">
                                    <span>Deluxe Rooms</span>
                                    <span class="text-success">95%</span>
                                </div>
                                <div class="room-item d-flex justify-content-between mb-2">
                                    <span>Standard Rooms</span>
                                    <span class="text-success">87%</span>
                                </div>
                                <div class="room-item d-flex justify-content-between mb-2">
                                    <span>Suite Rooms</span>
                                    <span class="text-success">92%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">Peak Hours</h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="peak-hours">
                                <div class="hour-item d-flex justify-content-between mb-2">
                                    <span>Check-in Peak</span>
                                    <span class="text-info">2:00 PM - 4:00 PM</span>
                                </div>
                                <div class="hour-item d-flex justify-content-between mb-2">
                                    <span>Check-out Peak</span>
                                    <span class="text-info">10:00 AM - 12:00 PM</span>
                                </div>
                                <div class="hour-item d-flex justify-content-between mb-2">
                                    <span>Booking Peak</span>
                                    <span class="text-info">7:00 PM - 9:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Staff Tab -->
        <div class="dashboard-tab-pane" data-tab="staff">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Staff Management</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-people text-info me-2"></i>
                                Staff Performance
                            </h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="performance-metrics">
                                <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                    <span>Front Desk Efficiency</span>
                                    <span class="badge-modern success">92%</span>
                                </div>
                                <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                    <span>Housekeeping Score</span>
                                    <span class="badge-modern success">88%</span>
                                </div>
                                <div class="metric-item d-flex justify-content-between align-items-center mb-3">
                                    <span>Customer Satisfaction</span>
                                    <span class="badge-modern success">95%</span>
                                </div>
                            </div>
                            
                            <hr class="my-3">
                            <h6 class="text-muted mb-3">Top Performers Today</h6>
                            <div class="top-performers">
                                <div class="performer-item d-flex align-items-center mb-2">
                                    <i class="bi bi-star-fill text-warning me-2"></i>
                                    <span class="flex-grow-1">Sarah Johnson</span>
                                    <small class="text-muted">Front Desk</small>
                                </div>
                                <div class="performer-item d-flex align-items-center mb-2">
                                    <i class="bi bi-star-fill text-warning me-2"></i>
                                    <span class="flex-grow-1">Mike Chen</span>
                                    <small class="text-muted">Housekeeping</small>
                                </div>
                                <div class="performer-item d-flex align-items-center mb-2">
                                    <i class="bi bi-star-fill text-warning me-2"></i>
                                    <span class="flex-grow-1">Lisa Rodriguez</span>
                                    <small class="text-muted">Concierge</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-calendar-check text-success me-2"></i>
                                Staff Schedule
                            </h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="schedule-list">
                                <div class="schedule-item d-flex justify-content-between align-items-center mb-3 p-2 border rounded">
                                    <div>
                                        <strong>Morning Shift</strong>
                                        <small class="text-muted d-block">6:00 AM - 2:00 PM</small>
                                    </div>
                                    <span class="badge-modern primary">5 Staff</span>
                                </div>
                                <div class="schedule-item d-flex justify-content-between align-items-center mb-3 p-2 border rounded">
                                    <div>
                                        <strong>Afternoon Shift</strong>
                                        <small class="text-muted d-block">2:00 PM - 10:00 PM</small>
                                    </div>
                                    <span class="badge-modern primary">4 Staff</span>
                                </div>
                                <div class="schedule-item d-flex justify-content-between align-items-center mb-3 p-2 border rounded">
                                    <div>
                                        <strong>Night Shift</strong>
                                        <small class="text-muted d-block">10:00 PM - 6:00 AM</small>
                                    </div>
                                    <span class="badge-modern primary">2 Staff</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pending Tab -->
        <div class="dashboard-tab-pane" data-tab="pending">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Pending Approvals</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-clock text-warning me-2"></i>
                                Pending Items
                            </h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="pending-items">
                                <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                    <div class="item-content">
                                        <strong>Room 205 Maintenance</strong>
                                        <small class="text-muted d-block">Submitted by: Housekeeping</small>
                                    </div>
                                    <div class="item-actions">
                                        <button class="btn-modern success btn-sm me-1">
                                            <i class="bi bi-check"></i>
                                        </button>
                                        <button class="btn-modern danger btn-sm">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                    <div class="item-content">
                                        <strong>Staff Leave Request</strong>
                                        <small class="text-muted d-block">John Smith - 3 days</small>
                                    </div>
                                    <div class="item-actions">
                                        <button class="btn-modern success btn-sm me-1">
                                            <i class="bi bi-check"></i>
                                        </button>
                                        <button class="btn-modern danger btn-sm">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="pending-item d-flex justify-content-between align-items-center mb-3 p-3 border rounded">
                                    <div class="item-content">
                                        <strong>Inventory Restock</strong>
                                        <small class="text-muted d-block">Cleaning supplies - $450</small>
                                    </div>
                                    <div class="item-actions">
                                        <button class="btn-modern success btn-sm me-1">
                                            <i class="bi bi-check"></i>
                                        </button>
                                        <button class="btn-modern danger btn-sm">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-center mt-3">
                                <a href="#" class="btn-modern primary">
                                    <i class="bi bi-list me-2"></i>
                                    View All Pending Items
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Tab -->
        <div class="dashboard-tab-pane" data-tab="recent">
            <div class="row mb-4">
                <div class="col-12">
                    <h4 class="mb-4">Recent Activity</h4>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-clock-history text-info me-2"></i>
                                Recent Bookings
                            </h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="recent-list">
                                <div class="recent-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-calendar-check text-success me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>Room 301 - Deluxe</strong>
                                        <small class="text-muted d-block">Guest: John Doe - 2 nights</small>
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                                <div class="recent-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-calendar-check text-success me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>Room 205 - Standard</strong>
                                        <small class="text-muted d-block">Guest: Jane Smith - 1 night</small>
                                    </div>
                                    <small class="text-muted">4 hours ago</small>
                                </div>
                                <div class="recent-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-calendar-check text-success me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>Room 102 - Suite</strong>
                                        <small class="text-muted d-block">Guest: Mike Johnson - 3 nights</small>
                                    </div>
                                    <small class="text-muted">6 hours ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="modern-card slide-up">
                        <div class="modern-card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-activity text-warning me-2"></i>
                                System Activity
                            </h5>
                        </div>
                        <div class="modern-card-body">
                            <div class="activity-list">
                                <div class="activity-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-person-plus text-primary me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>New User Registered</strong>
                                        <small class="text-muted d-block">Front Desk Staff - Sarah Wilson</small>
                                    </div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <div class="activity-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-gear text-info me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>System Maintenance</strong>
                                        <small class="text-muted d-block">Database backup completed</small>
                                    </div>
                                    <small class="text-muted">3 hours ago</small>
                                </div>
                                <div class="activity-item d-flex align-items-center mb-3 p-2 border rounded">
                                    <i class="bi bi-credit-card text-success me-3"></i>
                                    <div class="flex-grow-1">
                                        <strong>Payment Processed</strong>
                                        <small class="text-muted d-block">$450.00 - Room 301</small>
                                    </div>
                                    <small class="text-muted">5 hours ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Dashboard tab functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.dashboard-tab-link');
    const tabPanes = document.querySelectorAll('.dashboard-tab-pane');
    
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
});

// Chart.js configurations for admin dashboard
// Chart.js configurations for admin dashboard
document.addEventListener('DOMContentLoaded', function() {
    // Occupancy Rate Chart
    const occupancyCtx = document.getElementById('occupancyChart');
    if (occupancyCtx) {
        new Chart(occupancyCtx, {
            type: 'doughnut',
            data: {
                labels: ['Occupied', 'Available', 'Maintenance'],
                datasets: [{
                    data: [<?php echo $occupancyRate; ?>, <?php echo 100 - $occupancyRate - 5; ?>, 5],
                    backgroundColor: [
                        'var(--primary-color)',
                        'var(--success-color)',
                        'var(--warning-color)'
                    ],
                    borderWidth: 0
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
    
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Daily Revenue',
                    data: [8200, 7800, 9100, 8500, 9200, 10500, <?php echo $dailyRevenue; ?>],
                    borderColor: 'var(--success-color)',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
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
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>

<?php 
// Only render footer if not in tabbed interface
if (!defined('ADMIN_TABBED_INTERFACE')) {
    renderModernDashboardFooter();
}
?>