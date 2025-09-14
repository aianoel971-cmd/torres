<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Get current tab from URL parameter
$current_tab = $_GET['tab'] ?? 'dashboard';
$allowed_tabs = ['dashboard', 'users', 'content', 'menus', 'permissions', 'rooms', 'reports', 'qr', 'leave', 'settings'];

// Validate tab
if (!in_array($current_tab, $allowed_tabs)) {
    $current_tab = 'dashboard';
}

// Define admin tabs with enhanced information
$admin_tabs = [
    'dashboard' => [
        'title' => 'Dashboard',
        'icon' => 'bi bi-speedometer2',
        'file' => 'dashboard.php',
        'description' => 'Overview and statistics'
    ],
    'users' => [
        'title' => 'Users',
        'icon' => 'bi bi-people',
        'file' => 'users.php',
        'description' => 'User management'
    ],
    'content' => [
        'title' => 'Content',
        'icon' => 'bi bi-file-text',
        'file' => 'content_management.php',
        'description' => 'Content management'
    ],
    'menus' => [
        'title' => 'Menus',
        'icon' => 'bi bi-menu-button-wide',
        'file' => 'custom_menus.php',
        'description' => 'Custom menu management'
    ],
    'permissions' => [
        'title' => 'Permissions',
        'icon' => 'bi bi-shield-check',
        'file' => 'feature_permissions.php',
        'description' => 'Feature permissions'
    ],
    'rooms' => [
        'title' => 'Rooms',
        'icon' => 'bi bi-door-open',
        'file' => 'rooms.php',
        'description' => 'Room management'
    ],
    'reports' => [
        'title' => 'Reports',
        'icon' => 'bi bi-graph-up',
        'file' => 'reports.php',
        'description' => 'Analytics and reports'
    ],
    'qr' => [
        'title' => 'QR Codes',
        'icon' => 'bi bi-qr-code',
        'file' => 'qr_generator.php',
        'description' => 'QR code generator'
    ],
    'leave' => [
        'title' => 'Leave',
        'icon' => 'bi bi-calendar-x',
        'file' => 'leave_management.php',
        'description' => 'Leave management'
    ],
    'settings' => [
        'title' => 'Settings',
        'icon' => 'bi bi-gear',
        'file' => 'settings.php',
        'description' => 'System settings'
    ]
];

// Handle legacy page redirects
if (isset($_GET['page'])) {
    $page = $_GET['page'];
    $tab_mapping = [
        'dashboard' => 'dashboard',
        'users' => 'users',
        'content_management' => 'content',
        'custom_menus' => 'menus',
        'feature_permissions' => 'permissions',
        'rooms' => 'rooms',
        'reports' => 'reports',
        'qr_generator' => 'qr',
        'leave_management' => 'leave',
        'settings' => 'settings'
    ];
    
    if (isset($tab_mapping[$page])) {
        header('Location: index.php?tab=' . $tab_mapping[$page]);
        exit();
    }
}
?>

<?php renderModernDashboardHeader('Unified Admin Control Center', 'Complete hotel management system administration', 'admin', 'admin'); ?>

<style>
    .unified-admin-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        margin-bottom: 2rem;
        overflow: hidden;
    }
    
    .admin-header {
        background: linear-gradient(135deg, var(--primary-color), #667eea);
        color: white;
        padding: 2rem;
        text-align: center;
    }
    
    .admin-header h2 {
        margin: 0;
        font-weight: 600;
        font-size: 1.8rem;
    }
    
    .admin-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
    
    .admin-tabs-nav {
        display: flex;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-bottom: 1px solid #dee2e6;
        overflow-x: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 0.5rem;
    }
    
    .admin-tabs-nav::-webkit-scrollbar {
        display: none;
    }
    
    .admin-tab-item {
        flex: 1;
        min-width: 140px;
        margin: 0 0.25rem;
    }
    
    .admin-tab-link {
        display: block;
        padding: 1rem;
        text-decoration: none;
        color: #6c757d;
        font-weight: 500;
        text-align: center;
        border-radius: 12px;
        transition: all 0.3s ease;
        white-space: nowrap;
        position: relative;
        overflow: hidden;
    }
    
    .admin-tab-link:hover {
        color: var(--primary-color);
        background-color: rgba(255,255,255,0.8);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .admin-tab-link.active {
        color: var(--primary-color);
        background: white;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    .admin-tab-link.active::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--primary-color);
    }
    
    .tab-icon {
        display: block;
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
    }
    
    .tab-label {
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    .tab-description {
        font-size: 0.7rem;
        opacity: 0.7;
        margin-top: 0.25rem;
    }
    
    .admin-tab-content {
        padding: 0;
        min-height: 600px;
    }
    
    .admin-tab-pane {
        display: none;
        animation: fadeIn 0.3s ease-in-out;
    }
    
    .admin-tab-pane.active {
        display: block;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .loading-spinner {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 200px;
        font-size: 1.2rem;
        color: #6c757d;
    }
    
    @media (max-width: 768px) {
        .admin-tabs-nav {
            flex-direction: column;
            padding: 1rem;
        }
        
        .admin-tab-item {
            flex: none;
            margin: 0.25rem 0;
        }
        
        .admin-tab-link {
            text-align: left;
            padding: 1rem 1.5rem;
        }
        
        .tab-icon {
            display: inline-block;
            margin-right: 0.75rem;
            margin-bottom: 0;
        }
        
        .tab-label {
            display: inline;
        }
        
        .tab-description {
            display: block;
            margin-top: 0.25rem;
        }
    }
</style>

<div class="unified-admin-container">
    <!-- Admin Header -->
    <div class="admin-header">
        <h2><i class="bi bi-shield-check me-2"></i>Unified Admin Control Center</h2>
        <p>Complete hotel management system administration in one place</p>
    </div>
    
    <!-- Enhanced Tab Navigation -->
    <div class="admin-tabs-nav">
        <?php foreach ($admin_tabs as $tab_key => $tab_info): ?>
        <div class="admin-tab-item">
            <a href="?tab=<?php echo $tab_key; ?>" class="admin-tab-link <?php echo $current_tab === $tab_key ? 'active' : ''; ?>" data-tab="<?php echo $tab_key; ?>">
                <i class="<?php echo $tab_info['icon']; ?> tab-icon"></i>
                <span class="tab-label"><?php echo $tab_info['title']; ?></span>
                <div class="tab-description"><?php echo $tab_info['description']; ?></div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Tab Content -->
    <div class="admin-tab-content">
        <div class="admin-tab-pane active" id="tab-content-<?php echo $current_tab; ?>">
            <?php
            // Include the appropriate page content
            if (isset($admin_tabs[$current_tab])) {
                $page_file = $admin_tabs[$current_tab]['file'];
                if (file_exists($page_file)) {
                    // Set a flag to indicate this page is being included in the tabbed interface
                    define('ADMIN_TABBED_INTERFACE', true);
                    
                    // Include the page content directly
                    include $page_file;
                } else {
                    echo '<div class="loading-spinner">';
                    echo '<div><i class="bi bi-exclamation-triangle me-2"></i>Page not found: ' . htmlspecialchars($page_file) . '</div>';
                    echo '</div>';
                }
            } else {
                echo '<div class="loading-spinner">';
                echo '<div><i class="bi bi-exclamation-triangle me-2"></i>Invalid tab selected</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
</div>

<script>
// Enhanced Unified Admin Dashboard JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('.admin-tab-link');
    const tabContent = document.querySelector('.admin-tab-content');
    let currentActiveTab = '<?php echo $current_tab; ?>';
    
    // Initialize tooltips for better UX
    initializeTooltips();
    
    // Handle tab switching with enhanced animations
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetTab = this.getAttribute('data-tab');
            if (targetTab === currentActiveTab) return;
            
            // Update active states
            updateActiveTab(targetTab);
            
            // Load content with smooth transition
            loadTabContent(targetTab);
            
            // Update URL
            updateURL(targetTab);
            
            currentActiveTab = targetTab;
        });
    });
    
    // Handle browser navigation
    window.addEventListener('popstate', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const targetTab = urlParams.get('tab') || 'dashboard';
        
        if (targetTab !== currentActiveTab) {
            updateActiveTab(targetTab);
            loadTabContent(targetTab);
            currentActiveTab = targetTab;
        }
    });
    
    function updateActiveTab(targetTab) {
        tabLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('data-tab') === targetTab) {
                link.classList.add('active');
            }
        });
    }
    
    function loadTabContent(targetTab) {
        // Show loading state
        tabContent.innerHTML = `
            <div class="admin-tab-pane active">
                <div class="loading-spinner">
                    <div>
                        <i class="bi bi-arrow-clockwise me-2" style="animation: spin 1s linear infinite;"></i>
                        Loading ${getTabTitle(targetTab)}...
                    </div>
                </div>
            </div>
        `;
        
        // Simulate loading delay for better UX (remove in production if not needed)
        setTimeout(() => {
            window.location.href = `?tab=${targetTab}`;
        }, 300);
    }
    
    function updateURL(targetTab) {
        const url = new URL(window.location);
        url.searchParams.set('tab', targetTab);
        window.history.pushState({tab: targetTab}, '', url);
    }
    
    function getTabTitle(tabKey) {
        const tabTitles = {
            'dashboard': 'Dashboard',
            'users': 'Users',
            'content': 'Content Management',
            'menus': 'Custom Menus',
            'permissions': 'Feature Permissions',
            'rooms': 'Room Management',
            'reports': 'Reports & Analytics',
            'qr': 'QR Code Generator',
            'leave': 'Leave Management',
            'settings': 'System Settings'
        };
        return tabTitles[tabKey] || 'Content';
    }
    
    function initializeTooltips() {
        // Add hover effects and tooltips
        tabLinks.forEach(link => {
            const tabKey = link.getAttribute('data-tab');
            const title = getTabTitle(tabKey);
            link.setAttribute('title', title);
            
            // Add ripple effect on click
            link.addEventListener('click', function(e) {
                createRipple(e, this);
            });
        });
    }
    
    function createRipple(event, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        `;
        
        element.style.position = 'relative';
        element.style.overflow = 'hidden';
        element.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes ripple {
            to {
                transform: scale(2);
                opacity: 0;
            }
        }
        
        .admin-tab-link {
            position: relative;
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);
});
</script>

<?php renderModernDashboardFooter(); ?>
