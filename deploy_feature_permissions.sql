-- Feature Permissions System Deployment
-- Run this SQL script on your production database to fix the missing tables error

-- Create features table to define all available system features
CREATE TABLE IF NOT EXISTS features (
    id INT PRIMARY KEY AUTO_INCREMENT,
    feature_key VARCHAR(100) NOT NULL UNIQUE,
    feature_name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50) DEFAULT 'general',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create user_feature_permissions table for individual user permissions
CREATE TABLE IF NOT EXISTS user_feature_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    feature_id INT NOT NULL,
    granted_by INT NOT NULL,
    granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (feature_id) REFERENCES features(id) ON DELETE CASCADE,
    FOREIGN KEY (granted_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_feature (user_id, feature_id)
);

-- Insert default system features
INSERT IGNORE INTO features (feature_key, feature_name, description, category) VALUES
-- Admin Features
('admin_dashboard', 'Admin Dashboard', 'Access to admin dashboard and overview', 'admin'),
('user_management', 'User Management', 'Create, edit, and manage user accounts', 'admin'),
('custom_menus', 'Custom Menu Management', 'Manage custom menu items and permissions', 'admin'),
('content_management', 'Content Management', 'Manage website content and pages', 'admin'),
('reports_admin', 'Admin Reports', 'Access to administrative reports', 'admin'),
('qr_generator', 'QR Code Generator', 'Generate QR codes for various purposes', 'admin'),
('leave_management', 'Leave Management', 'Manage employee leave requests', 'admin'),
('room_management', 'Room Management', 'Manage hotel rooms and availability', 'admin'),

-- Front Desk Features
('frontdesk_dashboard', 'Front Desk Dashboard', 'Access to front desk operations', 'frontdesk'),
('reservations', 'Reservations Management', 'Handle room reservations and bookings', 'frontdesk'),
('guest_checkin', 'Guest Check-in', 'Process guest check-ins', 'frontdesk'),
('guest_checkout', 'Guest Check-out', 'Process guest check-outs', 'frontdesk'),

-- Housekeeping Features
('housekeeping_dashboard', 'Housekeeping Dashboard', 'Access to housekeeping operations', 'housekeeping'),
('room_cleaning', 'Room Cleaning Management', 'Manage room cleaning schedules', 'housekeeping'),
('maintenance_requests', 'Maintenance Requests', 'Submit and track maintenance requests', 'housekeeping'),

-- HR Features
('hr_dashboard', 'HR Dashboard', 'Access to HR operations', 'hr'),
('employee_management', 'Employee Management', 'Manage employee records', 'hr'),
('attendance_tracking', 'Attendance Tracking', 'Track employee attendance', 'hr'),
('payroll_management', 'Payroll Management', 'Manage employee payroll', 'hr'),
('leave_requests', 'Leave Requests', 'Handle employee leave requests', 'hr'),

-- Accounting Features
('accounting_dashboard', 'Accounting Dashboard', 'Access to accounting operations', 'accounting'),
('invoices', 'Invoice Management', 'Create and manage invoices', 'accounting'),
('payments', 'Payment Processing', 'Process and track payments', 'accounting'),
('financial_reports', 'Financial Reports', 'Generate financial reports', 'accounting'),

-- POS Features
('pos_admin', 'POS Administration', 'Administer POS system', 'pos'),
('pos_cashier', 'POS Cashier', 'Operate POS as cashier', 'pos'),
('inventory_management', 'Inventory Management', 'Manage POS inventory', 'pos'),
('sales_reports', 'Sales Reports', 'View POS sales reports', 'pos'),
('rfid_management', 'RFID Card Management', 'Manage RFID cards', 'pos'),

-- Public/Guest Features
('guest_services', 'Guest Services', 'Access to guest service pages', 'public'),
('guest_feedback', 'Guest Feedback', 'Submit feedback and reviews', 'public'),
('service_requests', 'Service Requests', 'Request hotel services', 'public');

-- Create a view for easy permission checking
CREATE OR REPLACE VIEW user_permissions_view AS
SELECT 
    u.id as user_id,
    u.username,
    u.role,
    f.id as feature_id,
    f.feature_key,
    f.feature_name,
    f.category,
    CASE 
        WHEN ufp.is_active = 1 THEN 'granted'
        WHEN ufp.id IS NULL THEN 'not_granted'
        ELSE 'revoked'
    END as permission_status,
    ufp.granted_at,
    granter.username as granted_by_username
FROM users u
CROSS JOIN features f
LEFT JOIN user_feature_permissions ufp ON u.id = ufp.user_id AND f.id = ufp.feature_id AND ufp.is_active = 1
LEFT JOIN users granter ON ufp.granted_by = granter.id
WHERE f.is_active = 1
ORDER BY u.username, f.category, f.feature_name;

-- Verify the deployment
SELECT 'Feature permissions system deployed successfully!' as status;
SELECT COUNT(*) as total_features FROM features;
SELECT COUNT(*) as total_permissions FROM user_feature_permissions;
