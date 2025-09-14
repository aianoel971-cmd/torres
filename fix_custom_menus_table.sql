-- SQL script to fix missing custom_menus table in production
-- Execute this in phpMyAdmin or MySQL client on production server
-- Database: u870495195_torres

USE u870495195_torres;

-- Create custom_menus table for admin-managed user menus
CREATE TABLE IF NOT EXISTS custom_menus (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon VARCHAR(50) DEFAULT 'bi-link',
    menu_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    target_roles JSON DEFAULT NULL, -- JSON array of roles that can see this menu
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default custom menu items
INSERT IGNORE INTO custom_menus (title, url, icon, menu_order, status, target_roles, created_by) VALUES
('Hotel Services', '/public/services.php', 'bi-concierge-bell', 1, 'active', '["user", "frontdesk", "housekeeping"]', 1),
('Guest Feedback', '/public/feedback.php', 'bi-chat-square-text', 2, 'active', '["user", "frontdesk"]', 1);

-- Verify table creation
SELECT 'Custom menus table created successfully' as status;
SELECT COUNT(*) as record_count FROM custom_menus;
DESCRIBE custom_menus;