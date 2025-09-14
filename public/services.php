<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/user_layout.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: ../login.php');
    exit();
}

$pageTitle = 'Hotel Services';
?>

<?php renderUserHeader($pageTitle, 'custom_1'); ?>

<div class="container-fluid">
    <?php renderUserPageHeader('Hotel Services', 'Discover our premium amenities and services'); ?>
    
    <div class="row">
        <!-- Room Service -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-cup-hot" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Room Service</h5>
                    <p class="card-text">24/7 room service with a variety of delicious meals and beverages delivered directly to your room.</p>
                    <div class="mt-auto">
                        <span class="badge bg-success">Available 24/7</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Spa & Wellness -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-heart-pulse" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Spa & Wellness</h5>
                    <p class="card-text">Relax and rejuvenate with our full-service spa offering massages, facials, and wellness treatments.</p>
                    <div class="mt-auto">
                        <span class="badge bg-info">9:00 AM - 9:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Fitness Center -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-dumbbell" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Fitness Center</h5>
                    <p class="card-text">State-of-the-art fitness equipment and personal training services to keep you in shape during your stay.</p>
                    <div class="mt-auto">
                        <span class="badge bg-primary">5:00 AM - 11:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Concierge Service -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-concierge-bell" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Concierge Service</h5>
                    <p class="card-text">Our experienced concierge team is here to help with reservations, recommendations, and special requests.</p>
                    <div class="mt-auto">
                        <span class="badge bg-warning">7:00 AM - 10:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Business Center -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-laptop" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Business Center</h5>
                    <p class="card-text">Fully equipped business center with computers, printers, and meeting rooms for your professional needs.</p>
                    <div class="mt-auto">
                        <span class="badge bg-secondary">6:00 AM - 10:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Laundry Service -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-droplet" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h5 class="card-title">Laundry Service</h5>
                    <p class="card-text">Professional laundry and dry cleaning services with same-day and next-day delivery options.</p>
                    <div class="mt-auto">
                        <span class="badge bg-success">7:00 AM - 8:00 PM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Information -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-telephone me-2"></i>Contact Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Service Requests</h6>
                            <p><i class="bi bi-telephone me-2"></i>Extension: 100</p>
                            <p><i class="bi bi-envelope me-2"></i>services@torreshotel.com</p>
                        </div>
                        <div class="col-md-6">
                            <h6>Emergency Services</h6>
                            <p><i class="bi bi-telephone me-2"></i>Extension: 911</p>
                            <p><i class="bi bi-shield-check me-2"></i>24/7 Security Available</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php renderUserFooter(); ?>