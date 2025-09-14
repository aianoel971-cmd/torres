<?php
/**
 * POS Cashier Header Component
 * Provides unified header for all POS cashier pages
 */

function renderPosHeader($pageTitle, $description = '') {
    $user_name = $_SESSION['username'] ?? 'Cashier';
    $current_time = date('F j, Y g:i A');
    $user_initials = strtoupper(substr($user_name, 0, 2));
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($pageTitle); ?> - Torres Farm Hotel</title>
        
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
        
        <!-- Google Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- POS Unified CSS -->
        <link href="assets/css/pos-unified.css" rel="stylesheet">
        
        <!-- Custom POS Styles -->
        <style>
            .pos-sidebar-toggle {
                display: none;
                position: fixed;
                top: 20px;
                left: 20px;
                z-index: 1001;
                background: var(--primary-color);
                color: white;
                border: none;
                border-radius: 8px;
                padding: 0.5rem;
                cursor: pointer;
                box-shadow: var(--shadow-md);
            }
            
            @media (max-width: 768px) {
                .pos-sidebar-toggle {
                    display: block;
                }
            }
        </style>
    </head>
    <body>
        <!-- Sidebar Toggle Button (Mobile) -->
        <button class="pos-sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Sidebar -->
        <nav class="pos-sidebar" id="posSidebar">
            <div class="pos-sidebar-header">
                <img src="<?php echo getLogoUrl(); ?>" alt="Torres Farm Hotel" class="pos-logo">
                <h6 class="pos-brand-text">POS Cashier</h6>
            </div>
            
            <div class="pos-nav">
                <div class="pos-nav-item">
                    <a href="dashboard.php" class="pos-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt pos-nav-icon"></i>
                        <span class="pos-nav-text">Dashboard</span>
                    </a>
                </div>
                <div class="pos-nav-item">
                    <a href="sales.php" class="pos-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'sales.php' ? 'active' : ''; ?>">
                        <i class="fas fa-cash-register pos-nav-icon"></i>
                        <span class="pos-nav-text">Point of Sale</span>
                    </a>
                </div>
                <div class="pos-nav-item">
                    <a href="transactions.php" class="pos-nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'transactions.php' ? 'active' : ''; ?>">
                        <i class="fas fa-receipt pos-nav-icon"></i>
                        <span class="pos-nav-text">Transactions</span>
                    </a>
                </div>
                <div class="pos-nav-item">
                    <a href="../logout.php" class="pos-nav-link">
                        <i class="fas fa-sign-out-alt pos-nav-icon"></i>
                        <span class="pos-nav-text">Logout</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="pos-main-content">
            <!-- Header -->
            <header class="pos-header">
                <div class="pos-header-content">
                    <div>
                        <h1 class="pos-page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                        <?php if ($description): ?>
                            <p class="text-muted mb-0"><?php echo htmlspecialchars($description); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="pos-user-info">
                        <div class="pos-user-avatar">
                            <?php echo $user_initials; ?>
                        </div>
                        <div>
                            <div class="fw-semibold"><?php echo htmlspecialchars($user_name); ?></div>
                            <small class="text-muted"><?php echo $current_time; ?></small>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="container-fluid p-4">
    <?php
}

function renderPosFooter() {
    ?>
            </div>
        </main>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <!-- POS JavaScript -->
        <script>
            // Sidebar toggle functionality
            function toggleSidebar() {
                const sidebar = document.getElementById('posSidebar');
                sidebar.classList.toggle('show');
            }
            
            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                const sidebar = document.getElementById('posSidebar');
                const toggle = document.querySelector('.pos-sidebar-toggle');
                
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(e.target) && 
                    !toggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            });
            
            // Notification system
            function showNotification(message, type = 'info', duration = 3000) {
                const notification = document.createElement('div');
                notification.className = `pos-notification alert-${type}`;
                notification.innerHTML = `
                    <div class="d-flex align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'warning' ? 'exclamation-triangle' : type === 'danger' ? 'times-circle' : 'info-circle'} me-2"></i>
                            <span>${message}</span>
                        </div>
                        <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
                    </div>
                `;
                
                document.body.appendChild(notification);
                
                // Auto remove after duration
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.classList.add('slide-out');
                        setTimeout(() => {
                            if (notification.parentNode) {
                                notification.remove();
                            }
                        }, 300);
                    }
                }, duration);
            }
            
            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if (e.ctrlKey) {
                    switch(e.key) {
                        case 'n':
                            e.preventDefault();
                            window.location.href = 'sales.php';
                            break;
                        case 't':
                            e.preventDefault();
                            window.location.href = 'transactions.php';
                            break;
                        case 'd':
                            e.preventDefault();
                            window.location.href = 'dashboard.php';
                            break;
                    }
                }
            });
            
            // Initialize tooltips
            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        </script>
    </body>
    </html>
    <?php
}
?>
