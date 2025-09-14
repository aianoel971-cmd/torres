<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/modern_dashboard_layout.php';

// Check if user is frontdesk
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'frontdesk') {
    header('Location: ../login.php');
    exit;
}

// Get dashboard statistics
$todayBookingsQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM bookings 
    WHERE DATE(check_in_date) = CURDATE() 
    AND status IN ('confirmed', 'checked_in')
");
$todayBookingsQuery->execute();
$todayBookings = $todayBookingsQuery->get_result()->fetch_assoc()['count'];

$todayCheckoutsQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM bookings 
    WHERE DATE(check_out_date) = CURDATE() 
    AND status = 'checked_in'
");
$todayCheckoutsQuery->execute();
$todayCheckouts = $todayCheckoutsQuery->get_result()->fetch_assoc()['count'];

$currentGuestsQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM bookings 
    WHERE status = 'checked_in'
");
$currentGuestsQuery->execute();
$currentGuests = $currentGuestsQuery->get_result()->fetch_assoc()['count'];

$availableRoomsQuery = $conn->prepare("
    SELECT COUNT(*) as count 
    FROM rooms r 
    WHERE r.id NOT IN (
        SELECT DISTINCT room_id 
        FROM bookings 
        WHERE status = 'checked_in'
    )
");
$availableRoomsQuery->execute();
$availableRooms = $availableRoomsQuery->get_result()->fetch_assoc()['count'];

// Get recent bookings
$recentBookingsQuery = $conn->prepare("
    SELECT b.*, g.first_name, g.last_name, r.room_number, r.room_type 
    FROM bookings b 
    JOIN guests g ON b.guest_id = g.id 
    JOIN rooms r ON b.room_id = r.id 
    ORDER BY b.created_at DESC 
    LIMIT 10
");
$recentBookingsQuery->execute();
$recentBookings = $recentBookingsQuery->get_result();

// Get today's check-ins
$todayCheckinsQuery = $conn->prepare("
    SELECT b.*, g.first_name, g.last_name, r.room_number, r.room_type 
    FROM bookings b 
    JOIN guests g ON b.guest_id = g.id 
    JOIN rooms r ON b.room_id = r.id 
    WHERE DATE(b.check_in_date) = CURDATE() 
    AND b.status = 'confirmed'
    ORDER BY b.check_in_date ASC
");
$todayCheckinsQuery->execute();
$todayCheckins = $todayCheckinsQuery->get_result();

// Get today's check-outs
$todayCheckoutsListQuery = $conn->prepare("
    SELECT b.*, g.first_name, g.last_name, r.room_number, r.room_type 
    FROM bookings b 
    JOIN guests g ON b.guest_id = g.id 
    JOIN rooms r ON b.room_id = r.id 
    WHERE DATE(b.check_out_date) = CURDATE() 
    AND b.status = 'checked_in'
    ORDER BY b.check_out_date ASC
");
$todayCheckoutsListQuery->execute();
$todayCheckoutsList = $todayCheckoutsListQuery->get_result();

renderModernDashboardHeader('Front Desk Control Center', 'Manage bookings, check-ins, and guest services', 'dashboard', 'frontdesk');

// Additional styles for frontdesk specific components
?>
<style>
    .room-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 15px;
        padding: 20px;
    }
    
    .room-card {
        border-radius: 10px;
        padding: 15px;
        text-align: center;
        color: white;
        font-weight: bold;
        transition: transform 0.3s ease;
        cursor: pointer;
    }
    
    .room-card:hover {
        transform: scale(1.05);
    }
    
    .room-available {
        background: linear-gradient(135deg, #28a745, #20c997);
    }
    
    .room-occupied {
        background: linear-gradient(135deg, #dc3545, #e74c3c);
    }
    
    .room-maintenance {
        background: linear-gradient(135deg, #ffc107, #fd7e14);
    }
    
    .room-checkout {
        background: linear-gradient(135deg, #6f42c1, #e83e8c);
    }
    
    .guest-item {
        padding: 15px;
        border-bottom: 1px solid #eee;
        transition: background-color 0.3s ease;
    }
    
    .guest-item:hover {
        background-color: #f8f9fa;
    }
    
    .guest-item:last-child {
        border-bottom: none;
    }
    
    .time-badge {
        background: var(--primary-color);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
    }
    
    .btn-primary {
        background: var(--primary-color) !important;
    }
        
        .search-input {
            border-radius: 25px;
            padding: 12px 20px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="col-md-2 sidebar position-fixed">
        <div class="p-3">
            <h4 class="text-white"><?php echo APP_NAME; ?></h4>
            <ul class="nav flex-column mt-4">
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="reservations.php">
                        <i class="bi bi-calendar-check"></i> Reservations
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person"></i> <?php echo $_SESSION['first_name']; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="../logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>

    <div class="col-md-10 main-content">
        <div class="container-fluid">
            <!-- Dashboard Header -->
            <div class="dashboard-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Front Desk Control Center</h1>
                        <p class="mb-0">Real-time reservations & guest management</p>
                    </div>
                    <div class="text-end">
                        <div class="h5 mb-0">Welcome, <?php echo $_SESSION['first_name']; ?></div>
                        <small><?php echo date('l, F j, Y - g:i A'); ?></small>
                    </div>
                </div>
            </div>

            <!-- Quick Search -->
            <div class="search-card">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control search-input border-start-0" 
                                   placeholder="Search guest name, booking reference, room number..." 
                                   id="guestSearch">
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn-modern btn-primary-modern me-2">
                            <i class="bi bi-plus-circle me-2"></i>New Booking
                        </button>
                        <button class="btn-modern btn-glass">
                            <i class="bi bi-calendar-check me-2"></i>Quick Check-in
                        </button>
                    </div>
                </div>
            </div>

            <!-- Enhanced Statistics Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-ocean shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $todayBookings; ?></div>
                            <div class="stat-label">Today's Arrivals</div>
                            <small class="text-white-50">Expected check-ins</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-sunset shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-minus"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $todayCheckouts; ?></div>
                            <div class="stat-label">Today's Departures</div>
                            <small class="text-white-50">Expected check-outs</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-emerald shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $currentGuests; ?></div>
                            <div class="stat-label">Current Guests</div>
                            <small class="text-white-50">In-house</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card stat-card-purple shadow-soft">
                        <div class="stat-icon">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-number"><?php echo $availableRooms; ?></div>
                            <div class="stat-label">Available Rooms</div>
                            <small class="text-white-50">Ready for booking</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Content -->
            <div class="row">
                <!-- Calendar View -->
                <div class="col-lg-8 mb-4">
                    <div class="modern-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title">
                                <i class="fas fa-calendar-alt me-2"></i>Booking Calendar
                            </h5>
                            <div class="btn-group btn-group-sm">
                                <button class="btn-modern btn-primary-modern btn-sm active">Month</button>
                                <button class="btn-modern btn-glass btn-sm">Week</button>
                                <button class="btn-modern btn-glass btn-sm">Day</button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div id="calendar"></div>
                        </div>
                    </div>
                </div>

                <!-- Room Availability Map -->
                <div class="col-lg-4 mb-4">
                    <div class="modern-card">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="fas fa-th me-2"></i>Room Status
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="room-legend mb-3">
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge badge-success">Available</span>
                                    <span class="badge badge-danger">Occupied</span>
                                    <span class="badge badge-warning">Maintenance</span>
                                    <span class="badge badge-secondary">Cleaning</span>
                                </div>
                            </div>
                            <div class="room-grid">
                                <?php for($i = 101; $i <= 120; $i++): ?>
                                    <div class="room-card room-available" data-room="<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Arrivals and Departures -->
            <div class="row">
                <!-- Today's Arrivals -->
                <div class="col-lg-6 mb-4">
                    <div class="modern-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title">
                                <i class="fas fa-sign-in-alt text-success me-2"></i>Today's Arrivals
                            </h5>
                            <span class="badge badge-success"><?php echo $todayCheckins->num_rows; ?> guests</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="arrivals-list">
                                <?php if ($todayCheckins->num_rows > 0): ?>
                                    <?php while ($checkin = $todayCheckins->fetch_assoc()): ?>
                                    <div class="guest-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="guest-info">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($checkin['first_name'] . ' ' . $checkin['last_name']); ?></h6>
                                                <small class="text-muted">
                                                    Room <?php echo $checkin['room_number']; ?> • 
                                                    <span class="time-badge"><?php echo date('g:i A', strtotime($checkin['check_in_date'])); ?></span>
                                                </small>
                                            </div>
                                            <div class="arrival-actions">
                                                <a href="reservations.php?action=checkin&id=<?php echo $checkin['id']; ?>" class="btn btn-sm btn-success me-1">
                                                    <i class="fas fa-check-circle"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-times text-muted fs-1"></i>
                                        <p class="text-muted mt-2">No arrivals scheduled for today</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's Departures -->
                <div class="col-lg-6 mb-4">
                    <div class="modern-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title">
                                <i class="fas fa-sign-out-alt text-warning me-2"></i>Today's Departures
                            </h5>
                            <span class="badge badge-warning"><?php echo $todayCheckoutsList->num_rows; ?> guests</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="departures-list">
                                <?php if ($todayCheckoutsList->num_rows > 0): ?>
                                    <?php while ($checkout = $todayCheckoutsList->fetch_assoc()): ?>
                                    <div class="guest-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="guest-info">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($checkout['first_name'] . ' ' . $checkout['last_name']); ?></h6>
                                                <small class="text-muted">
                                                    Room <?php echo $checkout['room_number']; ?> • 
                                                    <span class="time-badge"><?php echo date('g:i A', strtotime($checkout['check_out_date'])); ?></span>
                                                </small>
                                            </div>
                                            <div class="departure-actions">
                                                <a href="reservations.php?action=checkout&id=<?php echo $checkout['id']; ?>" class="btn btn-sm btn-warning me-1">
                                                    <i class="fas fa-sign-out-alt"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-receipt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-check text-muted fs-1"></i>
                                        <p class="text-muted mt-2">No departures scheduled for today</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <?php 
            $tableData = [];
            while ($booking = $recentBookings->fetch_assoc()) {
                $statusClass = $booking['status'] === 'confirmed' ? 'primary' : 
                              ($booking['status'] === 'checked_in' ? 'success' : 
                              ($booking['status'] === 'checked_out' ? 'secondary' : 'warning'));
                
                $tableData[] = [
                    '#' . $booking['id'],
                    htmlspecialchars($booking['first_name'] . ' ' . $booking['last_name']),
                    $booking['room_number'] . ' (' . ucfirst($booking['room_type']) . ')',
                    date('M d, Y', strtotime($booking['check_in_date'])),
                    date('M d, Y', strtotime($booking['check_out_date'])),
                    '<span class="badge badge-' . $statusClass . '">' . ucfirst($booking['status']) . '</span>',
                    '$' . number_format($booking['total_amount'], 2)
                ];
            }
            
            renderModernTable(
                'Recent Bookings',
                ['Booking ID', 'Guest', 'Room', 'Check-in', 'Check-out', 'Status', 'Total'],
                $tableData,
                'fas fa-list-alt'
            );
            ?>
        </div>
    </div>

    <?php renderModernDashboardFooter(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize FullCalendar
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    events: [
                        // Sample events - replace with actual booking data
                        {
                            title: 'Check-in: John Doe',
                            start: '<?php echo date('Y-m-d'); ?>',
                            color: 'var(--success-color)'
                        },
                        {
                            title: 'Check-out: Jane Smith',
                            start: '<?php echo date('Y-m-d'); ?>',
                            color: 'var(--warning-color)'
                        }
                    ],
                    eventClick: function(info) {
                        alert('Event: ' + info.event.title);
                    },
                    height: 'auto'
                });
                calendar.render();
            }
            
            // Room grid interactions
            document.querySelectorAll('.room-card').forEach(function(room) {
                room.addEventListener('click', function() {
                    const roomNumber = this.dataset.room;
                    // Remove active class from all rooms
                    document.querySelectorAll('.room-card').forEach(r => r.classList.remove('active'));
                    // Add active class to clicked room
                    this.classList.add('active');
                    console.log('Room ' + roomNumber + ' selected');
                });
            });
            
            // Initialize modern dashboard features
            if (typeof initModernDashboard === 'function') {
                initModernDashboard();
            }
        });
    </script>
</body>
</html>