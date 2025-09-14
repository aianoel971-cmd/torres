<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is HR
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'hr') {
    header('Location: ../login.php');
    exit;
}



// Get employee statistics
$totalEmployeesQuery = $conn->prepare("
    SELECT COUNT(*) as total 
    FROM employees e
    JOIN users u ON e.user_id = u.id
    WHERE u.role != 'admin'
");
$totalEmployeesQuery->execute();
$totalEmployees = $totalEmployeesQuery->get_result()->fetch_assoc()['total'];

$presentTodayQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    WHERE DATE(a.check_in) = CURDATE()
    AND a.status = 'present'
");
$presentTodayQuery->execute();
$presentToday = $presentTodayQuery->get_result()->fetch_assoc()['count'];

$pendingLeaveQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM leave_requests 
    WHERE status = 'pending'
");
$pendingLeaveQuery->execute();
$pendingLeave = $pendingLeaveQuery->get_result()->fetch_assoc()['count'];

// Get recent leave requests
$recentLeaveQuery = $conn->prepare("
    SELECT lr.id, lr.start_date, lr.end_date, lr.type, lr.status, lr.reason,
           CONCAT(u.first_name, ' ', u.last_name) as employee_name,
           e.position, e.department
    FROM leave_requests lr
    JOIN employees e ON lr.employee_id = e.id
    JOIN users u ON e.user_id = u.id
    ORDER BY lr.id DESC
    LIMIT 10
");
$recentLeaveQuery->execute();
$recentLeave = $recentLeaveQuery->get_result();

// Get today's attendance
$todayAttendanceQuery = $conn->prepare("
    SELECT a.check_in, a.check_out, a.status,
           CONCAT(u.first_name, ' ', u.last_name) as employee_name,
           e.position, e.department
    FROM attendance a
    JOIN employees e ON a.employee_id = e.id
    JOIN users u ON e.user_id = u.id
    WHERE DATE(a.check_in) = CURDATE() OR DATE(CURDATE()) = DATE(CURDATE())
    ORDER BY a.check_in DESC
    LIMIT 10
");
$todayAttendanceQuery->execute();
$todayAttendance = $todayAttendanceQuery->get_result();
?>
<?php renderModernDashboardHeader('HR Dashboard - Torres Hotel', 'hr'); ?>
    <style>
        .employee-item {
            background: white;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 3px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .department-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border-left: 4px solid var(--gold-color);
            transition: all 0.3s ease;
        }
        
        .department-card:hover {
            transform: translateX(5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="main-content">
            <!-- Dashboard Header -->
            <?php 
            renderDashboardHeader(
                'HR Management Center',
                'Employee management & workforce analytics',
                'fas fa-users'
            );
            ?>
            <!-- Enhanced Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-ocean shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $totalEmployees; ?></div>
                            <div class="stat-label">Total Employees</div>
                            <small class="text-white-50">Active workforce</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-emerald shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $presentToday; ?></div>
                            <div class="stat-label">Present Today</div>
                            <small class="text-white-50">Currently working</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-sunset shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $pendingLeave; ?><?php if($pendingLeave > 0): ?><span class="notification-badge"><?php echo $pendingLeave; ?></span><?php endif; ?></div>
                            <div class="stat-label">Pending Leave</div>
                            <small class="text-white-50">Awaiting approval</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-purple shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number">12</div>
                            <div class="stat-label">Payroll Due</div>
                            <small class="text-white-50">This month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="modern-card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-building me-2"></i>Department Overview</h5>
                            <span class="badge-primary">6 Departments</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-concierge-bell fs-2 text-primary mb-2"></i>
                                        <div class="fw-bold">8</div>
                                        <div class="small text-muted">Front Desk</div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-broom fs-2 text-success mb-2"></i>
                                        <div class="fw-bold">12</div>
                                        <div class="small text-muted">Housekeeping</div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-tools fs-2 text-warning mb-2"></i>
                                        <div class="fw-bold">6</div>
                                        <div class="small text-muted">Maintenance</div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-utensils fs-2 text-info mb-2"></i>
                                        <div class="fw-bold">15</div>
                                        <div class="small text-muted">Restaurant</div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-shield-alt fs-2 text-danger mb-2"></i>
                                        <div class="fw-bold">4</div>
                                        <div class="small text-muted">Security</div>
                                    </div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <div class="department-card text-center">
                                        <i class="fas fa-user-tie fs-2 text-secondary mb-2"></i>
                                        <div class="fw-bold">3</div>
                                        <div class="small text-muted">Management</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attendance Summary & Leave Management -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="modern-card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-clock me-2"></i>Today's Attendance Summary</h5>
                            <div class="d-flex gap-2">
                                <span class="badge-success">On Time: <?php echo $presentToday; ?></span>
                                <span class="badge-warning">Late: 2</span>
                                <span class="badge-danger">Absent: <?php echo $totalEmployees - $presentToday; ?></span>
                            </div>
                        </div>
                        <div class="card-body">
                    
                    <?php if ($todayAttendance->num_rows > 0): ?>
                        <div class="employee-list">
                            <?php 
                            $todayAttendance->data_seek(0);
                            $count = 0;
                            while ($attendance = $todayAttendance->fetch_assoc() && $count < 6): 
                                $count++;
                            ?>
                                <div class="employee-item d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="employee-avatar me-3">
                                            <i class="fas fa-user-circle fs-4"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium"><?php echo htmlspecialchars($attendance['employee_name']); ?></div>
                                            <div class="small text-muted"><?php echo $attendance['position']; ?></div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small">
                                            <span class="text-muted">In:</span> <?php echo $attendance['check_in'] ? date('H:i', strtotime($attendance['check_in'])) : '-'; ?>
                                            <span class="text-muted ms-2">Out:</span> <?php echo $attendance['check_out'] ? date('H:i', strtotime($attendance['check_out'])) : '-'; ?>
                                        </div>
                                        <?php
                                        $statusClass = '';
                                        switch($attendance['status']) {
                                            case 'present':
                                                $statusClass = 'badge-success';
                                                break;
                                            case 'late':
                                                $statusClass = 'badge-warning';
                                                break;
                                            case 'absent':
                                                $statusClass = 'badge-danger';
                                                break;
                                            default:
                                                $statusClass = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="<?php echo $statusClass; ?> mt-1"><?php echo ucfirst($attendance['status']); ?></span>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                            <?php if ($todayAttendance->num_rows > 6): ?>
                                <div class="text-center mt-3">
                                    <a href="attendance.php" class="btn btn-outline-primary btn-sm">View All Attendance</a>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No attendance records for today.</p>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="modern-card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-calendar-times me-2"></i>Leave Requests</h5>
                            <span class="badge-warning"><?php echo $pendingLeave; ?> Pending</span>
                        </div>
                        <div class="card-body">
                    
                    <?php if ($recentLeave->num_rows > 0): ?>
                        <div class="leave-requests">
                            <?php 
                            $recentLeave->data_seek(0);
                            $count = 0;
                            while ($leave = $recentLeave->fetch_assoc() && $count < 4): 
                                $count++;
                            ?>
                                <div class="leave-request-item mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-medium"><?php echo htmlspecialchars($leave['employee_name']); ?></div>
                                            <div class="small text-muted"><?php echo htmlspecialchars($leave['type']); ?></div>
                                            <div class="small text-muted"><?php echo date('M d', strtotime($leave['start_date'])) . ' - ' . date('M d', strtotime($leave['end_date'])); ?></div>
                                        </div>
                                        <div>
                                            <?php
                                            $statusClass = '';
                                            switch ($leave['status']) {
                                                case 'approved':
                                                    $statusClass = 'badge-success';
                                                    break;
                                                case 'rejected':
                                                    $statusClass = 'badge-danger';
                                                    break;
                                                default:
                                                    $statusClass = 'badge-warning';
                                            }
                                            ?>
                                            <span class="<?php echo $statusClass; ?>"><?php echo ucfirst($leave['status']); ?></span>
                                        </div>
                                    </div>
                                    <?php if ($leave['status'] == 'pending'): ?>
                                        <div class="mt-2">
                                            <button class="btn-modern btn-success-modern btn-sm me-1">Approve</button>
                                            <button class="btn-modern btn-sm" style="background: var(--danger-gradient); color: white; border: none;">Reject</button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                            <div class="text-center mt-3">
                                <a href="leave_requests.php" class="btn-modern btn-glass btn-sm"><i class="fas fa-list me-2"></i>Manage All Requests</a>
                            </div>
                        </div>
                        <?php else: ?>
                            <p class="text-muted mb-0">No recent leave requests.</p>
                        <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payroll Processing Queue & Quick Actions -->
            <div class="row">
                <div class="col-md-8">
                    <div class="modern-card">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fas fa-money-bill-wave me-2"></i>Payroll Processing Queue</h5>
                            <div class="d-flex gap-2">
                                <span class="badge-warning">12 Pending</span>
                                <span class="badge-info">Due: Dec 31</span>
                            </div>
                        </div>
                        <div class="card-body">
                    
                    <div class="payroll-progress mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">Processing Progress</span>
                            <span class="small fw-medium">75% Complete</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                    </div>
                    
                    <div class="payroll-items">
                        <div class="payroll-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-building text-primary me-3 fs-5"></i>
                                <div>
                                    <div class="fw-medium">Front Desk Department</div>
                                    <div class="small text-muted">8 employees • $12,400 total</div>
                                </div>
                            </div>
                            <span class="badge-success">Processed</span>
                        </div>
                        
                        <div class="payroll-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-broom text-success me-3 fs-5"></i>
                                <div>
                                    <div class="fw-medium">Housekeeping Department</div>
                                    <div class="small text-muted">12 employees • $18,600 total</div>
                                </div>
                            </div>
                            <span class="badge-success">Processed</span>
                        </div>
                        
                        <div class="payroll-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-utensils text-info me-3 fs-5"></i>
                                <div>
                                    <div class="fw-medium">Restaurant Department</div>
                                    <div class="small text-muted">15 employees • $22,500 total</div>
                                </div>
                            </div>
                            <span class="badge-warning">Pending</span>
                        </div>
                        
                        <div class="payroll-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-tools text-warning me-3 fs-5"></i>
                                <div>
                                    <div class="fw-medium">Maintenance Department</div>
                                    <div class="small text-muted">6 employees • $9,600 total</div>
                                </div>
                            </div>
                            <span class="badge-warning">Pending</span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <button class="btn btn-primary me-2">Process Pending</button>
                        <a href="payroll.php" class="btn btn-outline-primary">View Full Payroll</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="modern-card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions">
                            <a href="employees.php" class="quick-action-btn">
                                <i class="fas fa-user-plus"></i>
                                <div>
                                    <div class="fw-medium">Add Employee</div>
                                    <div class="small text-muted">Register new staff member</div>
                                </div>
                            </a>
                            
                            <a href="attendance.php" class="quick-action-btn">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <div class="fw-medium">Attendance Report</div>
                                    <div class="small text-muted">View detailed attendance</div>
                                </div>
                            </a>
                            
                            <a href="leave_requests.php" class="quick-action-btn">
                                <i class="fas fa-calendar-check"></i>
                                <div>
                                    <div class="fw-medium">Approve Leaves</div>
                                    <div class="small text-muted"><?php echo $pendingLeave; ?> requests pending</div>
                                </div>
                            </a>
                            
                            <a href="payroll.php" class="quick-action-btn">
                                <i class="fas fa-calculator"></i>
                                <div>
                                    <div class="fw-medium">Generate Payslips</div>
                                    <div class="small text-muted">Create monthly payslips</div>
                                </div>
                            </a>
                            
                            <a href="employees.php?action=performance" class="quick-action-btn">
                                <i class="fas fa-chart-line"></i>
                                <div>
                                    <div class="fw-medium">Performance Review</div>
                                    <div class="small text-muted">Evaluate staff performance</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Update time display
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('en-US', {
                hour12: true,
                hour: '2-digit',
                minute: '2-digit'
            });
            const dateString = now.toLocaleDateString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            });
            
            const timeElement = document.getElementById('current-time');
            const dateElement = document.getElementById('current-date');
            
            if (timeElement) timeElement.textContent = timeString;
            if (dateElement) timeElement.textContent = dateString;
        }
        
        // Show notification
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }
        
        // Handle leave request actions
        function handleLeaveAction(action, requestId) {
            if (confirm(`Are you sure you want to ${action} this leave request?`)) {
                // Here you would make an AJAX call to process the leave request
                showNotification(`Leave request ${action}d successfully!`, 'success');
                
                // Update the UI
                const requestElement = document.querySelector(`[data-request-id="${requestId}"]`);
                if (requestElement) {
                    const badge = requestElement.querySelector('.badge');
                    if (badge) {
                        badge.className = `badge bg-${action === 'approve' ? 'success' : 'danger'}`;
                        badge.textContent = action === 'approve' ? 'Approved' : 'Rejected';
                    }
                    
                    const buttons = requestElement.querySelectorAll('.btn');
                    buttons.forEach(btn => btn.remove());
                }
            }
        }
        
        // Handle payroll processing
        function processPayroll() {
            if (confirm('Are you sure you want to process pending payroll items?')) {
                showNotification('Processing payroll... This may take a few minutes.', 'info');
                
                // Simulate processing
                setTimeout(() => {
                    showNotification('Payroll processed successfully!', 'success');
                    
                    // Update progress bar
                    const progressBar = document.querySelector('.progress-bar');
                    if (progressBar) {
                        progressBar.style.width = '100%';
                    }
                    
                    // Update pending badges
                    const pendingBadges = document.querySelectorAll('.badge.bg-warning');
                    pendingBadges.forEach(badge => {
                        if (badge.textContent.includes('Pending')) {
                            badge.className = 'badge bg-success';
                            badge.textContent = 'Processed';
                        }
                    });
                }, 2000);
            }
        }
        
        // Refresh dashboard data
        function refreshDashboard() {
            showNotification('Refreshing dashboard data...', 'info');
            
            // In a real application, you would fetch updated data from the server
            setTimeout(() => {
                showNotification('Dashboard updated successfully!', 'success');
            }, 1000);
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'r':
                        e.preventDefault();
                        refreshDashboard();
                        break;
                    case 'n':
                        e.preventDefault();
                        window.location.href = 'employees.php';
                        break;
                }
            }
        });
        
        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            updateTime();
            setInterval(updateTime, 60000); // Update every minute
            
            // Add event listeners for leave request buttons
            document.querySelectorAll('.btn-success').forEach(btn => {
                if (btn.textContent.includes('Approve')) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const requestId = this.closest('.leave-request-item').dataset.requestId || Math.random();
                        handleLeaveAction('approve', requestId);
                    });
                }
            });
            
            document.querySelectorAll('.btn-danger').forEach(btn => {
                if (btn.textContent.includes('Reject')) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const requestId = this.closest('.leave-request-item').dataset.requestId || Math.random();
                        handleLeaveAction('reject', requestId);
                    });
                }
            });
            
            // Add event listener for payroll processing
            const processBtn = document.querySelector('button:contains("Process Pending")');
            if (processBtn) {
                processBtn.addEventListener('click', processPayroll);
            }
            
            // Auto-refresh every 10 minutes
            setInterval(refreshDashboard, 600000);
            
            console.log('HR Dashboard initialized successfully!');
        });
    </script>
</body>
</html>