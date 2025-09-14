# Feature Permissions Production Deployment Guide

## Issue
The feature permissions system is missing required database tables on the production server, causing this error:
```
Fatal error: Table 'u870495195_torres.features' doesn't exist
```

## Solution
Run the production setup script to create the missing tables.

## Steps to Deploy

### 1. Upload Files
Ensure these files are uploaded to your production server:
- `setup_feature_permissions_prod.php`
- `database/migrations/create_user_feature_permissions.sql`
- `admin/feature_permissions.php`
- `includes/admin_auth.php`

### 2. Run the Setup Script

**Option A: Production Setup Script (Recommended)**
1. Access your production server via web browser
2. Navigate to: `https://icsni-ict.com/torres/setup_feature_permissions_prod.php`

**Option B: Alternative Setup Script (If Option A fails)**
1. Navigate to: `https://icsni-ict.com/torres/setup_feature_permissions_alt.php`
2. This uses your regular config.php file instead of production-specific credentials

**Both scripts will:**
- Connect to the production database
- Create the `features` table with 30+ predefined features
- Create the `user_feature_permissions` table
- Create a database view for easy permission checking
- Display a summary of created features

### 3. Verify Installation
After running the setup script:
1. Visit: `https://icsni-ict.com/torres/admin/feature_permissions.php`
2. You should see the Feature Permissions Management interface
3. Select a user and grant them specific features
4. Test that the system works without errors

### 4. Clean Up (Optional)
After successful deployment, you can delete:
- `setup_feature_permissions_prod.php`
- `FEATURE_PERMISSIONS_DEPLOYMENT.md`

## Features Created
The system will create 30+ features across these categories:
- **Admin**: Dashboard, Custom Menus, Content Management, Reports, etc.
- **Front Desk**: Reservations, Check-in/out, Guest Management
- **Housekeeping**: Room Cleaning, Maintenance Requests
- **HR**: Employee Management, Payroll, Leave Requests
- **Accounting**: Invoices, Payments, Financial Reports
- **POS**: Administration, Cashier Operations, Inventory
- **Public**: Guest Services, Feedback, Service Requests

## Security Notes
- The setup script includes production database credentials
- Only run this script once to avoid duplicate data
- Delete the setup script after successful deployment
- Ensure proper admin authentication before accessing feature permissions

## Troubleshooting

### Database Access Denied Error
If you get "Access denied for user 'u870495195_torres'@'localhost'":
1. **Try the alternative setup script**: Use `setup_feature_permissions_alt.php` instead
2. **Check your hosting panel**: Verify database user permissions in cPanel/hosting control panel
3. **Verify credentials**: Ensure the database password hasn't changed
4. **Check database user privileges**: The user needs CREATE, INSERT, SELECT permissions
5. **Contact hosting support**: They can verify database access permissions

### Other Common Issues
If you encounter other issues:
1. Check that the migration SQL file exists in `database/migrations/`
2. Verify database connection credentials in your config files
3. Ensure the admin user has proper permissions to access the setup script
4. Check server error logs for detailed error messages
5. Verify that your hosting provider allows CREATE TABLE operations

## Support
If you need assistance, check the migration summary output for specific error details.