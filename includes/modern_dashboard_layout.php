<?php
/**
 * Modern Dashboard Layout Component
 * Provides consistent UI structure for all user dashboards
 */

function renderModernDashboardHeader($title, $subtitle, $currentPage = '', $userRole = '') {
    $username = $_SESSION['username'] ?? 'User';
    $role = $_SESSION['role'] ?? $userRole;
    
    // Role-specific navigation items
    $navItems = getNavigationItems($role);
    $roleDisplayName = getRoleDisplayName($role);
    $roleIcon = getRoleIcon($role);
    
    echo '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($title) . ' | Torres Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/dashboard-modern.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="modern-sidebar">
                    <div class="sidebar-content">
                        <!-- Brand -->
                        <div class="sidebar-brand">
                            <img src="<?php echo getLogoPath(); ?>" alt="Torres Hotel" class="sidebar-logo">
                            <h5 class="sidebar-title">Torres Hotel</h5>
                        </div>
                        
                        <!-- User Info -->
                        <div class="mb-4 p-3 glass-effect rounded-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="stat-icon primary" style="width: 40px; height: 40px; font-size: 1rem;">
                                    <i class="' . $roleIcon . '"></i>
                                </div>
                                <div>
                                    <div class="text-white fw-semibold">' . htmlspecialchars($username) . '</div>
                                    <div class="text-white-50 small">' . $roleDisplayName . '</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Navigation -->
                        <nav>
                            <ul class="sidebar-nav">';
    
    foreach ($navItems as $item) {
        $isActive = ($currentPage === $item['page']) ? 'active' : '';
        echo '
                                <li class="sidebar-nav-item">
                                    <a href="' . $item['url'] . '" class="sidebar-nav-link ' . $isActive . '">
                                        <i class="sidebar-nav-icon ' . $item['icon'] . '"></i>
                                        <span>' . $item['label'] . '</span>
                                    </a>
                                </li>';
    }
    
    echo '
                                <li class="sidebar-nav-item mt-4">
                                    <a href="../logout.php" class="sidebar-nav-link">
                                        <i class="sidebar-nav-icon bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Dashboard Header -->
                    <div class="dashboard-header fade-in">
                        <div class="content">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="stat-icon primary">
                                            <i class="' . $roleIcon . '"></i>
                                        </div>
                                        <div>
                                            <h1 class="dashboard-title mb-0">' . htmlspecialchars($title) . '</h1>
                                            <p class="dashboard-subtitle">' . htmlspecialchars($subtitle) . '</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="dashboard-meta">
                                        <div class="dashboard-user">Welcome back, ' . htmlspecialchars($username) . '</div>
                                        <div class="dashboard-date" id="currentDate">' . date('F j, Y') . '</div>
                                        <div class="dashboard-time" id="currentTime">' . date('g:i A') . '</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dashboard Content -->
                    <div class="dashboard-content">';
}

function renderModernDashboardFooter() {
    echo '
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update time every second
        function updateTime() {
            const now = new Date();
            const timeElement = document.getElementById("currentTime");
            if (timeElement) {
                timeElement.textContent = now.toLocaleTimeString("en-US", {
                    hour: "numeric",
                    minute: "2-digit",
                    hour12: true
                });
            }
        }
        
        // Update time immediately and then every second
        updateTime();
        setInterval(updateTime, 1000);
        
        // Add fade-in animation to cards
        document.addEventListener("DOMContentLoaded", function() {
            const cards = document.querySelectorAll(".modern-card, .stat-card, .chart-card");
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add("fade-in");
                }, index * 100);
            });
        });
    </script>
</body>
</html>';
}

function getNavigationItems($role) {
    $baseItems = [];
    
    // For admin users, use the unified dashboard
    if ($role === 'admin') {
        $baseItems = [
            [
                'label' => 'Dashboard',
                'url' => 'index.php',
                'icon' => 'bi bi-speedometer2',
                'page' => 'dashboard'
            ]
        ];
    } else {
        $baseItems = [
            [
                'label' => 'Dashboard',
                'url' => 'dashboard.php',
                'icon' => 'bi bi-speedometer2',
                'page' => 'dashboard'
            ]
        ];
    }
    
    switch ($role) {
        case 'admin':
            return array_merge($baseItems, [
                ['label' => 'Admin Control Center', 'url' => 'index.php', 'icon' => 'bi bi-gear-wide-connected', 'page' => 'admin'],
                ['label' => 'Users', 'url' => 'index.php?tab=users', 'icon' => 'bi bi-people', 'page' => 'users'],
                ['label' => 'Content Management', 'url' => 'index.php?tab=content', 'icon' => 'bi bi-file-text', 'page' => 'content'],
                ['label' => 'Custom Menus', 'url' => 'index.php?tab=menus', 'icon' => 'bi bi-menu-button-wide', 'page' => 'menus'],
                ['label' => 'Feature Permissions', 'url' => 'index.php?tab=permissions', 'icon' => 'bi bi-shield-check', 'page' => 'permissions'],
                ['label' => 'Rooms', 'url' => 'index.php?tab=rooms', 'icon' => 'bi bi-door-open', 'page' => 'rooms'],
                ['label' => 'Reports', 'url' => 'index.php?tab=reports', 'icon' => 'bi bi-graph-up', 'page' => 'reports'],
                ['label' => 'QR Generator', 'url' => 'index.php?tab=qr', 'icon' => 'bi bi-qr-code', 'page' => 'qr'],
                ['label' => 'Leave Management', 'url' => 'index.php?tab=leave', 'icon' => 'bi bi-calendar-x', 'page' => 'leave'],
                ['label' => 'Settings', 'url' => 'index.php?tab=settings', 'icon' => 'bi bi-gear', 'page' => 'settings']
            ]);
            
        case 'frontdesk':
            return array_merge($baseItems, [
                ['label' => 'Reservations', 'url' => 'reservations.php', 'icon' => 'bi bi-calendar-check', 'page' => 'reservations']
            ]);
            
        case 'housekeeping':
            return array_merge($baseItems, [
                ['label' => 'Room Status', 'url' => 'rooms.php', 'icon' => 'bi bi-house', 'page' => 'rooms']
            ]);
            
        case 'hr':
            return array_merge($baseItems, [
                ['label' => 'Employees', 'url' => 'employees.php', 'icon' => 'bi bi-people', 'page' => 'employees'],
                ['label' => 'Attendance', 'url' => 'attendance.php', 'icon' => 'bi bi-clock', 'page' => 'attendance'],
                ['label' => 'Leave Requests', 'url' => 'leave_requests.php', 'icon' => 'bi bi-calendar-x', 'page' => 'leave'],
                ['label' => 'Payroll', 'url' => 'payroll.php', 'icon' => 'bi bi-cash-stack', 'page' => 'payroll']
            ]);
            
        case 'accounting':
            return array_merge($baseItems, [
                ['label' => 'Invoices', 'url' => 'invoices.php', 'icon' => 'bi bi-receipt', 'page' => 'invoices'],
                ['label' => 'Payments', 'url' => 'payments.php', 'icon' => 'bi bi-credit-card', 'page' => 'payments'],
                ['label' => 'Reports', 'url' => 'reports.php', 'icon' => 'bi bi-graph-up', 'page' => 'reports']
            ]);
            
        case 'pos_admin':
            return array_merge($baseItems, [
                ['label' => 'Products', 'url' => 'products.php', 'icon' => 'bi bi-box', 'page' => 'products'],
                ['label' => 'Categories', 'url' => 'categories.php', 'icon' => 'bi bi-tags', 'page' => 'categories'],
                ['label' => 'Inventory', 'url' => 'inventory.php', 'icon' => 'bi bi-boxes', 'page' => 'inventory'],
                ['label' => 'RFID Cards', 'url' => 'rfid_cards.php', 'icon' => 'bi bi-credit-card-2-front', 'page' => 'rfid'],
                ['label' => 'Sales Reports', 'url' => 'reports.php', 'icon' => 'bi bi-graph-up', 'page' => 'reports'],
                ['label' => 'Settings', 'url' => 'settings.php', 'icon' => 'bi bi-gear', 'page' => 'settings']
            ]);
            
        case 'pos_cashier':
            return array_merge($baseItems, [
                ['label' => 'Sales', 'url' => 'sales.php', 'icon' => 'bi bi-cash-register', 'page' => 'sales'],
                ['label' => 'Transactions', 'url' => 'transactions.php', 'icon' => 'bi bi-receipt', 'page' => 'transactions']
            ]);
            
        default:
            return $baseItems;
    }
}

function getRoleDisplayName($role) {
    $roleNames = [
        'admin' => 'Administrator',
        'frontdesk' => 'Front Desk',
        'housekeeping' => 'Housekeeping',
        'hr' => 'Human Resources',
        'accounting' => 'Accounting',
        'pos_admin' => 'POS Administrator',
        'pos_cashier' => 'POS Cashier'
    ];
    
    return $roleNames[$role] ?? ucfirst($role);
}

function getRoleIcon($role) {
    $roleIcons = [
        'admin' => 'bi bi-shield-check',
        'frontdesk' => 'bi bi-reception-4',
        'housekeeping' => 'bi bi-house',
        'hr' => 'bi bi-people',
        'accounting' => 'bi bi-calculator',
        'pos_admin' => 'bi bi-shop',
        'pos_cashier' => 'bi bi-cash-register'
    ];
    
    return $roleIcons[$role] ?? 'bi bi-person';
}

/**
 * Get the logo path with cache busting and proper URL resolution
 */
function getLogoPath() {
    // Check if we're in a subdirectory (admin, pos_admin, etc.)
    $current_dir = dirname($_SERVER['PHP_SELF']);
    $depth = substr_count($current_dir, '/') - 1; // Subtract 1 for the root
    
    // Build relative path based on current directory depth
    $relative_path = str_repeat('../', $depth) . APP_LOGO_PATH;
    
    // Check if file exists
    if (file_exists($relative_path)) {
        return $relative_path . '?v=' . filemtime($relative_path);
    }
    
    // Fallback to absolute path for better cross-device compatibility
    $base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
                '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
    $base_url = rtrim($base_url, '/');
    
    // Remove subdirectories from base URL to get root
    for ($i = 0; $i < $depth; $i++) {
        $base_url = dirname($base_url);
    }
    
    return $base_url . '/' . APP_LOGO_PATH . '?v=' . time();
}

/**
 * Render a modern stat card
 */
function renderStatCard($title, $value, $change = null, $changeType = 'positive', $icon = 'bi bi-graph-up', $color = 'primary') {
    $changeClass = $changeType === 'positive' ? 'positive' : 'negative';
    $changeIcon = $changeType === 'positive' ? 'bi bi-arrow-up' : 'bi bi-arrow-down';
    
    echo '
    <div class="stat-card ' . $color . ' slide-up">
        <div class="stat-icon ' . $color . '">
            <i class="' . $icon . '"></i>
        </div>
        <div class="stat-label">' . htmlspecialchars($title) . '</div>
        <div class="stat-number">' . htmlspecialchars($value) . '</div>';
    
    if ($change) {
        echo '
        <div class="stat-change ' . $changeClass . '">
            <i class="' . $changeIcon . ' me-1"></i>
            ' . htmlspecialchars($change) . '
        </div>';
    }
    
    echo '
    </div>';
}

/**
 * Render a modern chart card
 */
function renderChartCard($title, $chartId, $icon = 'bi bi-graph-up') {
    echo '
    <div class="chart-card modern-card slide-up">
        <div class="chart-header">
            <h5 class="chart-title">
                <i class="' . $icon . '"></i>
                ' . htmlspecialchars($title) . '
            </h5>
        </div>
        <div class="chart-body">
            <div class="chart-container">
                <canvas id="' . $chartId . '"></canvas>
            </div>
        </div>
    </div>';
}

/**
 * Render a modern table
 */
function renderModernTable($headers, $rows, $title = null) {
    echo '
    <div class="modern-card slide-up">';
    
    if ($title) {
        echo '
        <div class="modern-card-header">
            <h5 class="mb-0">' . htmlspecialchars($title) . '</h5>
        </div>';
    }
    
    echo '
        <div class="modern-card-body p-0">
            <table class="modern-table">
                <thead>
                    <tr>';
    
    foreach ($headers as $header) {
        echo '
                        <th>' . htmlspecialchars($header) . '</th>';
    }
    
    echo '
                    </tr>
                </thead>
                <tbody>';
    
    foreach ($rows as $row) {
        echo '
                    <tr>';
        foreach ($row as $cell) {
            echo '
                        <td>' . $cell . '</td>';
        }
        echo '
                    </tr>';
    }
    
    echo '
                </tbody>
            </table>
        </div>
    </div>';
}

function renderDashboardHeader($title, $subtitle = '', $icon = 'fas fa-tachometer-alt') {
    echo '
        <div class="dashboard-header-section mb-4">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon primary">
                    <i class="' . $icon . '"></i>
                </div>
                <div>
                    <h2 class="dashboard-section-title mb-1">' . htmlspecialchars($title) . '</h2>
                    ' . ($subtitle ? '<p class="dashboard-section-subtitle mb-0">' . htmlspecialchars($subtitle) . '</p>' : '') . '
                </div>
            </div>
        </div>';
}
?>