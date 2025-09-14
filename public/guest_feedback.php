<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/user_layout.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: ../login.php');
    exit();
}

$pageTitle = 'Guest Feedback';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int)$_POST['rating'];
    $category = $_POST['category'];
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $user_id = $_SESSION['user_id'];
    
    try {
        // Create feedback table if it doesn't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS guest_feedback (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT,
                rating INT NOT NULL,
                category VARCHAR(50) NOT NULL,
                subject VARCHAR(200) NOT NULL,
                message TEXT NOT NULL,
                status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");
        
        $stmt = $pdo->prepare("INSERT INTO guest_feedback (user_id, rating, category, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $rating, $category, $subject, $message]);
        
        $_SESSION['success'] = 'Thank you for your feedback! We appreciate your input and will review it shortly.';
        header('Location: guest_feedback.php');
        exit();
    } catch (Exception $e) {
        $_SESSION['error'] = 'There was an error submitting your feedback. Please try again.';
    }
}

// Get user's previous feedback
$stmt = $pdo->prepare("SELECT * FROM guest_feedback WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$_SESSION['user_id']]);
$previousFeedback = $stmt->fetchAll();
?>

<?php renderUserHeader($pageTitle, 'custom_2'); ?>

<div class="container-fluid">
    <?php renderUserPageHeader('Guest Feedback', 'Share your experience and help us improve our services'); ?>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Feedback Form -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-chat-square-text me-2"></i>Submit Feedback</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="rating" class="form-label">Overall Rating</label>
                                <select class="form-select" id="rating" name="rating" required>
                                    <option value="">Select Rating</option>
                                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                                    <option value="4">⭐⭐⭐⭐ Very Good</option>
                                    <option value="3">⭐⭐⭐ Good</option>
                                    <option value="2">⭐⭐ Fair</option>
                                    <option value="1">⭐ Poor</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="category" class="form-label">Feedback Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="room_service">Room Service</option>
                                    <option value="housekeeping">Housekeeping</option>
                                    <option value="front_desk">Front Desk</option>
                                    <option value="facilities">Hotel Facilities</option>
                                    <option value="dining">Dining Experience</option>
                                    <option value="spa_wellness">Spa & Wellness</option>
                                    <option value="business_center">Business Center</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject" name="subject" required maxlength="200" placeholder="Brief description of your feedback">
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Detailed Feedback</label>
                            <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Please share your detailed feedback, suggestions, or concerns..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-send me-2"></i>Submit Feedback
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Feedback Guidelines -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Feedback Guidelines</h5>
                </div>
                <div class="card-body">
                    <h6>What to Include:</h6>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success me-2"></i>Specific details about your experience</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Staff names (if applicable)</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Date and time of incident</li>
                        <li><i class="bi bi-check-circle text-success me-2"></i>Suggestions for improvement</li>
                    </ul>
                    
                    <h6 class="mt-3">Response Time:</h6>
                    <p class="small text-muted">We typically respond to feedback within 24-48 hours. For urgent matters, please contact the front desk directly.</p>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-lightbulb me-2"></i>
                        <strong>Tip:</strong> Constructive feedback helps us improve our services for all guests!
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Previous Feedback -->
    <?php if (!empty($previousFeedback)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Your Recent Feedback</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Subject</th>
                                    <th>Category</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($previousFeedback as $feedback): ?>
                                    <tr>
                                        <td><?php echo date('M j, Y', strtotime($feedback['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($feedback['subject']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo ucwords(str_replace('_', ' ', $feedback['category'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php 
                                            $stars = str_repeat('⭐', $feedback['rating']);
                                            echo $stars . ' (' . $feedback['rating'] . '/5)';
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'reviewed' => 'info', 
                                                'resolved' => 'success'
                                            ];
                                            $class = $statusClass[$feedback['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $class; ?>">
                                                <?php echo ucfirst($feedback['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php renderUserFooter(); ?>