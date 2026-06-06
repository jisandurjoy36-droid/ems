# Quick Start Guide
## Get Shrabon Event Management Running in 10 Minutes

---

## Prerequisites Check
```bash
php -v        # Should be 8.0+
mysql --version  # Should be 5.7+
```

---

## 1. Database Setup (2 minutes)

```bash
# Login to MySQL
mysql -u root -p

# Create database
CREATE DATABASE shrabon_event_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Import schema
mysql -u root -p shrabon_event_management < database/schema.sql

# Import sample data
mysql -u root -p shrabon_event_management < database/sample_data.sql
```

---

## 2. Configuration (2 minutes)

Edit `config/config.php`:

```php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'shrabon_event_management');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');  // ← Change this

// Application URL
define('APP_URL', 'http://localhost/shrabon-event-management');  // ← Change if needed
```

---

## 3. Permissions (1 minute)

```bash
chmod 755 assets/uploads assets/uploads/*
mkdir -p logs && chmod 755 logs
```

---

## 4. Access the Application (30 seconds)

Open browser: `http://localhost/shrabon-event-management`

---

## 5. Login with Default Accounts (30 seconds)

### Admin
- URL: `/login.php`
- Email: `jisan@shrabonevent.com`
- Password: `admin123`

### Staff
- Email: `karim@shrabonevent.com`
- Password: `staff123`

### Client
- Email: `client1@example.com`
- Password: `client123`

---

## 6. Test Key Features (4 minutes)

✅ **As Admin**:
1. Login → Should see admin dashboard
2. Check bookings, packages, clients

✅ **As Client**:
1. Register new account
2. Browse packages
3. View services

✅ **As Guest**:
1. Visit home page
2. View about us
3. Check gallery
4. Send contact message

---

## Security Reminder ⚠️

**BEFORE GOING LIVE:**
1. Change ALL default passwords
2. Set `error_reporting(0)` in config
3. Enable HTTPS
4. Configure email settings
5. Set up backups

---

## Quick Links

- **Home**: `/index.php`
- **Login**: `/login.php`
- **Register**: `/register.php`
- **Admin**: `/admin/dashboard/`
- **Staff**: `/staff/dashboard/`
- **Client**: `/client/dashboard/`

---

## Default Login Credentials

| Role | Email | Password | Access |
|------|-------|----------|--------|
| Admin | jisan@shrabonevent.com | admin123 | Full access |
| Admin | shrabon@shrabonevent.com | admin123 | Full access |
| Admin | mithila@shrabonevent.com | admin123 | Full access |
| Staff | karim@shrabonevent.com | staff123 | Limited access |
| Client | client1@example.com | client123 | Client dashboard |

---

## Common Issues

### "Database connection error"
→ Check credentials in `config/config.php`

### "Permission denied"
→ Run: `chmod 755 assets/uploads -R`

### Blank page
→ Check: `/var/log/apache2/error.log`

---

## File Structure Overview

```
shrabon-event-management/
├── index.php              ← Start here
├── login.php              ← Authentication
├── config/
│   ├── config.php         ← Configure this
│   └── database.php
├── database/
│   ├── schema.sql         ← Import this
│   └── sample_data.sql    ← Import this
├── admin/                 ← Admin modules
├── staff/                 ← Staff modules
├── client/                ← Client modules
└── assets/                ← CSS, JS, uploads
```

---

## Next Steps

After installation:
1. ✅ Verify all pages load
2. ✅ Test login with each role
3. ✅ Browse packages
4. ✅ Submit contact form
5. ⚠️ **CHANGE DEFAULT PASSWORDS**
6. 📚 Read full documentation in `README.md`

---

## Need Help?

- **Full Installation Guide**: `INSTALLATION.md`
- **Project Status**: `PROJECT_STATUS.md`
- **README**: `README.md`

---

**You're all set! 🎉**

Visit: `http://localhost/shrabon-event-management` to see your event management system!
