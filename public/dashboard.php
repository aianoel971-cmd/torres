<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/user_layout.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: ../login.php');
    exit();
}

$pageTitle = 'Dashboard';
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['first_name'] . ' ' . $_SESSION['last_name'];
$user_role = $_SESSION['role'];

// Get user statistics
try {
    // Get recent bookings for this user (if applicable)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_bookings = $stmt->fetchColumn();
    
    // Get recent feedback count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM guest_feedback WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $feedback_count = $stmt->fetchColumn();
    
    // Get recent activity (last 5 bookings)
    $stmt = $pdo->prepare("
        SELECT b.*, r.room_number, r.room_type 
        FROM bookings b 
        LEFT JOIN rooms r ON b.room_id = r.id 
        WHERE b.user_id = ? 
        ORDER BY b.created_at DESC 
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $recent_bookings = $stmt->fetchAll();
    
} catch (Exception $e) {
    $total_bookings = 0;
    $feedback_count = 0;
    $recent_bookings = [];
}
?>

<?php renderUserHeader($pageTitle, 'dashboard'); ?>

<div class="container-fluid">
    <?php renderUserPageHeader('Welcome Back, ' . htmlspecialchars($_SESSION['first_name']), 'Here\'s your personalized dashboard with quick access to hotel services'); ?>
    
    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-calendar-check text-primary" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-2"><?php echo $total_bookings; ?></h3>
                    <p class="text-muted mb-0">Total Bookings</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-chat-square-text text-success" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-2"><?php echo $feedback_count; ?></h3>
                    <p class="text-muted mb-0">Feedback Submitted</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-person-badge text-info" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-2"><?php echo ucfirst($user_role); ?></h3>
                    <p class="text-muted mb-0">Your Role</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-clock text-warning" style="font-size: 2.5rem;"></i>
                    <h3 class="mt-2"><?php echo date('H:i'); ?></h3>
                    <p class="text-muted mb-0">Current Time</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Quick Actions -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-lightning me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <a href="services.php" class="btn btn-outline-primary w-100">
                                <i class="bi bi-concierge-bell d-block mb-2" style="font-size: 1.5rem;"></i>
                                Hotel Services
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="guest_feedback.php" class="btn btn-outline-success w-100">
                                <i class="bi bi-chat-square-text d-block mb-2" style="font-size: 1.5rem;"></i>
                                Give Feedback
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="#" class="btn btn-outline-info w-100">
                                <i class="bi bi-telephone d-block mb-2" style="font-size: 1.5rem;"></i>
                                Contact Front Desk
                            </a>
                        </div>
                        <div class="col-6 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100">
                                <i class="bi bi-gear d-block mb-2" style="font-size: 1.5rem;"></i>
                                Account Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Recent Activity</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recent_bookings)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recent_bookings as $booking): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Room <?php echo htmlspecialchars($booking['room_number'] ?? 'N/A'); ?></h6>
                                            <p class="mb-1 text-muted"><?php echo htmlspecialchars($booking['room_type'] ?? 'Standard'); ?></p>
                                            <small class="text-muted"><?php echo date('M j, Y', strtotime($booking['created_at'])); ?></small>
                                        </div>
                                        <span class="badge bg-<?php echo ($booking['status'] == 'confirmed') ? 'success' : 'warning'; ?>">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-2">No recent activity</p>
                            <a href="services.php" class="btn btn-primary btn-sm">Explore Services</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Welcome Message -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h2 class="mb-3">Welcome to Torres Hotel</h2>
                    <p class="lead mb-4">We're delighted to have you stay with us. Explore our services and amenities through the sidebar menu.</p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="text-center">
                                        <i class="bi bi-wifi text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="mt-2">Free WiFi</h5>
                                        <p class="text-muted">High-speed internet throughout the hotel</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="text-center">
                                        <i class="bi bi-cup-hot text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="mt-2">24/7 Room Service</h5>
                                        <p class="text-muted">Delicious meals delivered to your room</p>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="text-center">
                                        <i class="bi bi-headset text-primary" style="font-size: 2rem;"></i>
                                        <h5 class="mt-2">24/7 Support</h5>
                                        <p class="text-muted">Our staff is always here to help</p>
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

<?php renderUserFooter(); ?>