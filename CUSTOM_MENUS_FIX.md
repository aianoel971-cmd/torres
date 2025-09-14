# Custom Menus Table Fix - Production Deployment

## Problem
The production server is showing this error:
```
Fatal error: Uncaught PDOException: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'u870495195_torres.custom_menus' doesn't exist
```

## Root Cause
The `custom_menus` table was not created during the initial production deployment. The migration file exists but was not executed on the production database.

## Solution Options

### Option 1: Using phpMyAdmin (Recommended)
1. Log into your hosting control panel
2. Open phpMyAdmin
3. Select the database `u870495195_torres`
4. Go to the "SQL" tab
5. Copy and paste the contents of `fix_custom_menus_table.sql`
6. Click "Go" to execute

### Option 2: Using the PHP Fix Script
1. Upload `fix_custom_menus_table.php` to your production server
2. Access it via browser: `https://icsni-ict.com/torres/fix_custom_menus_table.php`
3. Follow the on-screen instructions
4. Delete the fix script after successful execution

### Option 3: Manual SQL Execution
If you have direct MySQL access, run:
```sql
USE u870495195_torres;

CREATE TABLE IF NOT EXISTS custom_menus (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon VARCHAR(50) DEFAULT 'bi-link',
    menu_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    target_roles JSON DEFAULT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

INSERT IGNORE INTO custom_menus (title, url, icon, menu_order, status, target_roles, created_by) VALUES
('Hotel Services', '/public/services.php', 'bi-concierge-bell', 1, 'active', '["user", "frontdesk", "housekeeping"]', 1),
('Guest Feedback', '/public/feedback.php', 'bi-chat-square-text', 2, 'active', '["user", "frontdesk"]', 1);
```

## Verification
After executing the fix:
1. Visit: `https://icsni-ict.com/torres/admin/custom_menus.php`
2. You should see the custom menus management page without errors
3. The page should display the default menu items

## Prevention
To prevent similar issues in future deployments:
1. Always run all migration files in the `database/migrations/` folder
2. Use the deployment scripts provided
3. Test all admin pages after deployment
4. Keep a checklist of required database tables

## Files Created for This Fix
- `fix_custom_menus_table.php` - Interactive PHP script
- `fix_custom_menus_table.sql` - Direct SQL script
- `CUSTOM_MENUS_FIX.md` - This documentation

## Clean Up
After successful fix, you can safely delete:
- `fix_custom_menus_table.php`
- `fix_custom_menus_table.sql`
- `CUSTOM_MENUS_FIX.md`

The original migration file `database/migrations/create_custom_menus_table.sql` should be kept for future reference.