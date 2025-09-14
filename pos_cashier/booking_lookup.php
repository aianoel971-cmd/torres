<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/auth.php';

// Check if user is logged in and has cashier role
if (!is_logged_in() || !in_array($_SESSION['role'], ['pos_cashier', 'pos_admin'])) {
    header('Location: ../login.php');
    exit();
}

// Handle AJAX requests for booking lookup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'search_bookings') {
        $search_term = trim($_POST['search_term']);
        $search_type = $_POST['search_type']; // 'room', 'guest', 'booking_id'
        
        $bookings = [];
        
        try {
            if ($search_type === 'room') {
                // Search by room number
                $stmt = $conn->prepare("
                    SELECT b.*, g.first_name, g.last_name, g.email, g.phone, 
                           r.room_number, r.room_type, r.price_per_night
                    FROM bookings b 
                    JOIN guests g ON b.guest_id = g.id 
                    JOIN rooms r ON b.room_id = r.id 
                    WHERE r.room_number LIKE ? 
                    AND b.status IN ('confirmed', 'checked_in')
                    ORDER BY b.check_in_date DESC
                    LIMIT 10
                ");
                $search_param = "%{$search_term}%";
                $stmt->bind_param("s", $search_param);
                
            } elseif ($search_type === 'guest') {
                // Search by guest name
                $stmt = $conn->prepare("
                    SELECT b.*, g.first_name, g.last_name, g.email, g.phone, 
                           r.room_number, r.room_type, r.price_per_night
                    FROM bookings b 
                    JOIN guests g ON b.guest_id = g.id 
                    JOIN rooms r ON b.room_id = r.id 
                    WHERE (g.first_name LIKE ? OR g.last_name LIKE ? OR CONCAT(g.first_name, ' ', g.last_name) LIKE ?)
                    AND b.status IN ('confirmed', 'checked_in')
                    ORDER BY b.check_in_date DESC
                    LIMIT 10
                ");
                $search_param = "%{$search_term}%";
                $stmt->bind_param("sss", $search_param, $search_param, $search_param);
                
            } elseif ($search_type === 'booking_id') {
                // Search by booking ID
                $stmt = $conn->prepare("
                    SELECT b.*, g.first_name, g.last_name, g.email, g.phone, 
                           r.room_number, r.room_type, r.price_per_night
                    FROM bookings b 
                    JOIN guests g ON b.guest_id = g.id 
                    JOIN rooms r ON b.room_id = r.id 
                    WHERE b.id = ?
                    AND b.status IN ('confirmed', 'checked_in')
                ");
                $stmt->bind_param("i", $search_term);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            while ($row = $result->fetch_assoc()) {
                $bookings[] = [
                    'id' => $row['id'],
                    'guest_name' => $row['first_name'] . ' ' . $row['last_name'],
                    'guest_email' => $row['email'],
                    'guest_phone' => $row['phone'],
                    'room_number' => $row['room_number'],
                    'room_type' => $row['room_type'],
                    'check_in_date' => $row['check_in_date'],
                    'check_out_date' => $row['check_out_date'],
                    'adults' => $row['adults'],
                    'children' => $row['children'],
                    'status' => $row['status'],
                    'special_requests' => $row['special_requests'],
                    'price_per_night' => $row['price_per_night']
                ];
            }
            
            echo json_encode(['success' => true, 'bookings' => $bookings]);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
    }
    
    if ($_POST['action'] === 'get_booking_details') {
        $booking_id = intval($_POST['booking_id']);
        
        try {
            $stmt = $conn->prepare("
                SELECT b.*, g.first_name, g.last_name, g.email, g.phone, g.address,
                       r.room_number, r.room_type, r.price_per_night
                FROM bookings b 
                JOIN guests g ON b.guest_id = g.id 
                JOIN rooms r ON b.room_id = r.id 
                WHERE b.id = ?
            ");
            $stmt->bind_param("i", $booking_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($booking = $result->fetch_assoc()) {
                // Calculate total nights and amount
                $check_in = new DateTime($booking['check_in_date']);
                $check_out = new DateTime($booking['check_out_date']);
                $nights = $check_in->diff($check_out)->days;
                $total_amount = $nights * $booking['price_per_night'];
                
                $booking_details = [
                    'id' => $booking['id'],
                    'guest_name' => $booking['first_name'] . ' ' . $booking['last_name'],
                    'guest_email' => $booking['email'],
                    'guest_phone' => $booking['phone'],
                    'guest_address' => $booking['address'],
                    'room_number' => $booking['room_number'],
                    'room_type' => $booking['room_type'],
                    'check_in_date' => $booking['check_in_date'],
                    'check_out_date' => $booking['check_out_date'],
                    'adults' => $booking['adults'],
                    'children' => $booking['children'],
                    'status' => $booking['status'],
                    'special_requests' => $booking['special_requests'],
                    'price_per_night' => $booking['price_per_night'],
                    'nights' => $nights,
                    'total_amount' => $total_amount
                ];
                
                echo json_encode(['success' => true, 'booking' => $booking_details]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Booking not found']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
    }
}

// If not AJAX request, return error
if (!isset($_POST['action'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>