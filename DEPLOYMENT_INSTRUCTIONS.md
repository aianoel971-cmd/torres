# Deployment Instructions for Torres Hotel Management System

## Database Connection Error Fix

If you're getting a "Database connection error" after uploading online, follow these steps:

### Option 1: Use the Updated config.php (Current Setup)
Your `includes/config.php` file has been updated with your production database credentials:
- **Host:** localhost
- **Username:** u870495195_torres
- **Password:** SsSVeM+z0
- **Database:** u870495195_torres

### Option 2: Switch Between Development and Production

#### For Local Development (XAMPP):
1. Open `includes/config.php`
2. Comment out the production settings and uncomment the development settings:
```php
// For local development (XAMPP):
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hotel_management');

// For production hosting:
// define('DB_HOST', 'localhost');
// define('DB_USER', 'u870495195_torres');
// define('DB_PASS', 'SsSVeM+z0');
// define('DB_NAME', 'u870495195_torres');
```

#### For Production Deployment:
1. Use the current settings in `config.php` (already configured)
2. Or copy `config_production.php` to `config.php`

## Deployment Checklist

### Before Uploading:
1. ✅ Update database credentials in `config.php`
2. ✅ Set error reporting for production (already done)
3. ✅ Ensure all files are uploaded to your hosting directory

### After Uploading:
1. **Import Database Schema:**
   - Upload and run `db/schema.sql` in your hosting control panel's phpMyAdmin
   - Or import the database backup from your local development

2. **Set File Permissions:**
   - Set `logs/` directory to 755 or 777 (writable)
   - Set `assets/` directory to 755 (readable)

3. **Test Database Connection:**
   - Visit `your-domain.com/db/test_connection.php`
   - Should show "Database connection successful!"

4. **Test Login:**
   - Visit `your-domain.com/login.php`
   - Use your admin credentials

## Common Issues and Solutions

### "Database connection error"
- ✅ **Fixed:** Database credentials updated in config.php
- Verify your hosting provider's database details match the config
- Check if the database exists in your hosting control panel

### "File not found" errors
- Ensure all files are uploaded to the correct directory
- Check file paths are correct (case-sensitive on Linux servers)

### Permission errors
- Set proper file permissions (755 for directories, 644 for files)
- Ensure `logs/` directory is writable

## Next Steps

1. **Upload Files**: Upload all project files to your hosting provider
2. **Import Database**: Import the database schema from `db/schema.sql`
3. **Test Connection**: Visit `yoursite.com/test_connection.php` to verify database connectivity
4. **Create Admin User**: Use the admin panel or run SQL commands to create your first admin user
5. **Configure Settings**: Update any additional settings as needed
6. **Remove Debug Files**: Delete `test_connection.php` after successful deployment

## Troubleshooting Server Errors

If you see "This page isn't working right now" or similar server errors:

### 1. Check File Permissions
```bash
# Set proper permissions for web files
chmod 644 *.php
chmod 755 directories/
chmod 600 includes/config.php  # More restrictive for config
```

### 2. Verify Database Connection
- Visit `yoursite.com/test_connection.php` to test database connectivity
- Check if `includes/config.php` exists and has correct credentials
- Verify database server is running and accessible

### 3. Check Server Logs
- Look for PHP errors in your hosting control panel
- Check Apache/Nginx error logs
- Enable error logging in `config.php` if needed

### 4. Common Issues
- **Missing config.php**: Ensure the file was uploaded
- **Wrong database credentials**: Double-check username, password, database name
- **PHP version**: Ensure PHP 7.4+ is being used
- **Missing extensions**: Ensure mysqli extension is enabled
- **File permissions**: Ensure web server can read PHP files

### 5. Server Configuration Files
- `.htaccess`: Handles URL rewriting and security settings
- `404.php`: Custom 404 error page
- `500.php`: Custom 500 error page

## Security Notes

- Never commit database credentials to version control
- Use strong passwords for database and admin accounts
- Regularly backup your database
- Keep PHP and server software updated
- Consider using HTTPS in production
- Delete `test_connection.php` after deployment
- Ensure `.htaccess` is properly configured to protect sensitive files
- ✅ Error display disabled for production
- ✅ Errors logged to file instead of displayed
- Keep your database credentials secure
- Consider using environment variables for sensitive data

## Support

If you continue to have issues:
1. Check your hosting provider's error logs
2. Verify database credentials in your hosting control panel
3. Ensure the database user has proper permissions
4. Contact your hosting provider for database connection issues