# Installation Guide
## Shrabon Decorator & Event Management System

This guide will walk you through the complete installation process.

---

## System Requirements

### Minimum Requirements
- **PHP**: 8.0 or higher
- **MySQL**: 5.7 or higher (or MariaDB 10.2+)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: 256MB minimum (512MB recommended)
- **Disk Space**: 500MB minimum (1GB recommended for media storage)

### PHP Extensions Required
- PDO
- PDO_MySQL
- mbstring
- OpenSSL
- JSON
- GD or Imagick (for image processing)
- fileinfo
- cURL (for external API calls)

### Recommended Software
- phpMyAdmin (for database management)
- Composer (for future dependency management)
- Git (for version control)

---

## Installation Steps

### Step 1: Download/Clone the Project

**Option A: Download ZIP**
1. Download the project ZIP file
2. Extract to your web server directory
3. Rename folder to `shrabon-event-management`

**Option B: Using Git**
```bash
cd /var/www/html  # or your web root
git clone <repository-url> shrabon-event-management
cd shrabon-event-management
```

---

### Step 2: Create Database

#### Using phpMyAdmin:
1. Open phpMyAdmin in your browser
2. Click "New" to create a database
3. Database name: `shrabon_event_management`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

#### Using MySQL Command Line:
```bash
mysql -u root -p
```

```sql
CREATE DATABASE shrabon_event_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

---

### Step 3: Import Database Schema

#### Using phpMyAdmin:
1. Select `shrabon_event_management` database
2. Click "Import" tab
3. Choose file: `database/schema.sql`
4. Click "Go"
5. Wait for success message
6. Repeat for `database/sample_data.sql` (optional, for testing)

#### Using Command Line:
```bash
# Navigate to project directory
cd /path/to/shrabon-event-management

# Import schema
mysql -u root -p shrabon_event_management < database/schema.sql

# Import sample data (optional)
mysql -u root -p shrabon_event_management < database/sample_data.sql
```

**Verification:**
```sql
USE shrabon_event_management;
SHOW TABLES;
# Should show 30+ tables
```

---

### Step 4: Configure the Application

Edit `config/config.php`:

#### 1. Database Configuration
```php
define('DB_HOST', 'localhost');           // Your MySQL host
define('DB_NAME', 'shrabon_event_management'); // Database name
define('DB_USER', 'root');                // Your MySQL username
define('DB_PASS', 'your_password');       // Your MySQL password
```

#### 2. Application URL
```php
// For local development
define('APP_URL', 'http://localhost/shrabon-event-management');

// For production
define('APP_URL', 'https://yourdomain.com');
```

#### 3. Email Configuration (for notifications)
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');  // Gmail App Password
define('MAIL_FROM_EMAIL', 'info@shrabonevent.com');
```

#### 4. Business Information
```php
define('BUSINESS_PHONE', '+880 1712-345678');
define('BUSINESS_EMAIL', 'info@shrabonevent.com');
define('BUSINESS_ADDRESS', 'Your Business Address');
define('BUSINESS_WHATSAPP', '+8801712345678');
```

#### 5. Security Settings (for production)
```php
// Set to 0 in production
error_reporting(0);
ini_set('display_errors', 0);

// Enable HTTPS in production
define('SESSION_SECURE', true);
```

---

### Step 5: Set Directory Permissions

#### On Linux/Unix:
```bash
# Navigate to project root
cd /path/to/shrabon-event-management

# Set upload directory permissions
chmod 755 assets/uploads
chmod 755 assets/uploads/gallery
chmod 755 assets/uploads/packages
chmod 755 assets/uploads/profiles
chmod 755 assets/uploads/references
chmod 755 assets/uploads/invoices

# Create logs directory
mkdir -p logs
chmod 755 logs

# Set ownership (replace 'www-data' with your web server user)
sudo chown -R www-data:www-data assets/uploads
sudo chown -R www-data:www-data logs
```

#### On Windows (XAMPP/WAMP):
- No special permissions needed
- Ensure folders are writable by the web server

---

### Step 6: Configure Web Server

#### Apache Configuration

**Option A: Using .htaccess (if mod_rewrite is enabled)**

Create `.htaccess` in project root:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /shrabon-event-management/
    
    # Prevent directory listing
    Options -Indexes
    
    # Protect sensitive files
    <FilesMatch "\.(sql|log|md|gitignore)$">
        Require all denied
    </FilesMatch>
    
    # Redirect to HTTPS (production only)
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
</IfModule>
```

**Option B: VirtualHost Configuration**

Add to Apache config (`/etc/apache2/sites-available/shrabon.conf`):
```apache
<VirtualHost *:80>
    ServerName shrabon.local
    DocumentRoot /var/www/html/shrabon-event-management
    
    <Directory /var/www/html/shrabon-event-management>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/shrabon_error.log
    CustomLog ${APACHE_LOG_DIR}/shrabon_access.log combined
</VirtualHost>
```

Enable site:
```bash
sudo a2ensite shrabon.conf
sudo systemctl reload apache2
```

#### Nginx Configuration

Add to Nginx config (`/etc/nginx/sites-available/shrabon`):
```nginx
server {
    listen 80;
    server_name shrabon.local;
    root /var/www/html/shrabon-event-management;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(sql|log|md|gitignore)$ {
        deny all;
    }
    
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/shrabon /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

### Step 7: Test the Installation

1. **Open your browser** and navigate to:
   ```
   http://localhost/shrabon-event-management
   ```
   or your configured URL

2. **You should see** the home page with:
   - Header navigation
   - Hero section
   - Featured packages
   - Event categories
   - Footer

3. **Test login** with sample admin account:
   - Go to: `http://localhost/shrabon-event-management/login.php`
   - Email: `jisan@shrabonevent.com`
   - Password: `admin123`
   - Should redirect to Admin Dashboard

4. **Test registration**:
   - Go to: `http://localhost/shrabon-event-management/register.php`
   - Create a new client account
   - Should redirect to Client Dashboard

---

### Step 8: Post-Installation Security

#### 1. Change Default Passwords
**CRITICAL**: Change all default passwords immediately!

```sql
USE shrabon_event_management;

-- Generate new password hash (use PHP)
-- php -r "echo password_hash('YourNewPassword', PASSWORD_BCRYPT);"

UPDATE users SET password = '$2y$10$your_new_hash_here' WHERE email = 'jisan@shrabonevent.com';
UPDATE users SET password = '$2y$10$your_new_hash_here' WHERE email = 'shrabon@shrabonevent.com';
UPDATE users SET password = '$2y$10$your_new_hash_here' WHERE email = 'mithila@shrabonevent.com';
```

#### 2. Disable Error Display (Production)
In `config/config.php`:
```php
error_reporting(0);
ini_set('display_errors', 0);
```

#### 3. Enable HTTPS
- Obtain SSL certificate (Let's Encrypt recommended)
- Configure web server for HTTPS
- Update `SESSION_SECURE` to `true` in config

#### 4. Restrict Database Access
```sql
-- Create dedicated MySQL user
CREATE USER 'shrabon_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT SELECT, INSERT, UPDATE, DELETE ON shrabon_event_management.* TO 'shrabon_user'@'localhost';
FLUSH PRIVILEGES;
```

Update `config/config.php`:
```php
define('DB_USER', 'shrabon_user');
define('DB_PASS', 'strong_password');
```

#### 5. Set Restrictive File Permissions
```bash
# Read-only for config files
chmod 644 config/*.php

# Prevent direct access
# Add this to top of config files:
# <?php defined('APP_PATH') or die('Access denied'); ?>
```

---

## Troubleshooting

### Database Connection Failed
**Error**: "Database connection error"

**Solutions**:
1. Verify database credentials in `config/config.php`
2. Check if MySQL is running: `sudo systemctl status mysql`
3. Test connection manually: `mysql -u root -p`
4. Verify database exists: `SHOW DATABASES;`

### Permission Denied Errors
**Error**: "Permission denied" when uploading files

**Solutions**:
1. Check upload directory permissions: `ls -la assets/uploads/`
2. Set correct ownership: `sudo chown -R www-data:www-data assets/uploads`
3. Verify web server user (Apache: `www-data`, Nginx: `nginx` or `www-data`)

### Page Not Found (404)
**Error**: All pages except index return 404

**Solutions**:
1. Enable mod_rewrite (Apache): `sudo a2enmod rewrite`
2. Verify .htaccess is being read
3. Check `AllowOverride All` in Apache config
4. Restart web server: `sudo systemctl restart apache2`

### Blank White Page
**Error**: Page loads but shows nothing

**Solutions**:
1. Check PHP error log: `/var/log/apache2/error.log` or `/var/log/nginx/error.log`
2. Enable error display temporarily in `config/config.php`:
   ```php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```
3. Check file permissions
4. Verify PHP version: `php -v`

### Login Redirect Loop
**Error**: Login keeps redirecting back to login page

**Solutions**:
1. Check session configuration in `php.ini`
2. Verify session directory is writable: `ls -la /var/lib/php/sessions/`
3. Clear browser cookies
4. Check `session_start()` is called before any output

### Upload Not Working
**Error**: File upload fails silently

**Solutions**:
1. Check upload limits in `php.ini`:
   ```ini
   upload_max_filesize = 10M
   post_max_size = 12M
   memory_limit = 128M
   ```
2. Restart PHP-FPM: `sudo systemctl restart php8.0-fpm`
3. Check upload directory exists and is writable
4. Verify file type is allowed in `config/config.php`

---

## Verification Checklist

- [ ] Database created and schema imported
- [ ] Sample data imported (optional)
- [ ] Configuration file updated with correct credentials
- [ ] Upload directories have proper permissions
- [ ] Web server configured correctly
- [ ] Home page loads successfully
- [ ] Login works with admin credentials
- [ ] Registration creates new client account
- [ ] Default passwords changed
- [ ] Error display disabled for production
- [ ] HTTPS configured (production)
- [ ] Backup system implemented

---

## Next Steps

After successful installation:

1. **Login as admin** and explore the dashboard
2. **Customize settings** through Admin > Settings
3. **Add your event categories** and packages
4. **Upload gallery images** to showcase your work
5. **Test the booking flow** with a client account
6. **Configure email notifications**
7. **Set up regular database backups**

---

## Support

If you encounter issues not covered in this guide:

1. Check `logs/database_errors_*.log` for error messages
2. Review web server error logs
3. Verify all installation steps were completed
4. Ensure all system requirements are met

For further assistance, contact the development team.

---

**Installation Guide Version**: 1.0.0  
**Last Updated**: June 6, 2026
