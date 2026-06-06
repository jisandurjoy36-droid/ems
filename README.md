# Shrabon Decorator & Event Management System

## Complete Event Management & Booking System

A professional, production-ready event management and booking system built with PHP, MySQL, HTML, CSS, and JavaScript.

---

## 🌟 Features

### Public Website
- **Home Page**: Hero section, featured packages, event categories, testimonials, statistics
- **About Us**: Company story, founders/owners profiles, mission & vision
- **Services**: Complete service listings with pricing
- **Packages**: Browse packages by category, detailed package views
- **Gallery**: Photo and video gallery with category filtering
- **Contact**: Contact form, business information, Google Maps integration

### User Roles & Dashboards

#### Admin Dashboard
- Complete booking management (approve, process, complete, cancel)
- Package & service management (CRUD operations)
- Client management (view, edit, status updates)
- Staff management (create, assign, track performance)
- Vendor management (contracts, ratings, assignments)
- Payment tracking & invoice generation
- Gallery management (upload, categorize, feature)
- Testimonial moderation
- Reports & analytics
- System settings configuration

#### Staff Dashboard
- Assigned events overview
- Task management (view, update status, add notes)
- Client information access
- Vendor coordination
- Event schedule calendar

#### Client Dashboard
- My bookings (view, track status)
- Book new events/packages
- Payment history & invoices
- Profile management
- Notifications
- Request quotations

---

## 💻 Technology Stack

### Frontend
- **HTML5**: Semantic markup
- **CSS3**: Custom responsive styling (no frameworks)
- **JavaScript**: Vanilla JS for interactivity

### Backend
- **PHP 8+**: Server-side logic
- **MySQL**: Relational database

### Security
- Password hashing (bcrypt)
- CSRF protection
- SQL injection prevention (PDO prepared statements)
- XSS protection
- Input validation & sanitization
- Role-based access control (RBAC)
- Secure session management

---

## 📁 Project Structure

```
shrabon-event-management/
├── admin/                      # Admin dashboard modules
│   ├── dashboard/
│   ├── bookings/
│   ├── packages/
│   ├── services/
│   ├── clients/
│   ├── staff/
│   ├── vendors/
│   ├── payments/
│   ├── gallery/
│   ├── testimonials/
│   ├── reports/
│   └── settings/
├── staff/                      # Staff dashboard modules
│   ├── dashboard/
│   ├── events/
│   ├── tasks/
│   ├── clients/
│   └── vendors/
├── client/                     # Client dashboard modules
│   ├── dashboard/
│   ├── bookings/
│   ├── payments/
│   ├── profile/
│   └── notifications/
├── assets/                     # Static assets
│   ├── css/
│   │   ├── main.css           # Main stylesheet
│   │   ├── admin.css          # Admin dashboard styles
│   │   ├── staff.css          # Staff dashboard styles
│   │   └── client.css         # Client dashboard styles
│   ├── js/
│   │   ├── main.js            # Main JavaScript
│   │   ├── admin.js           # Admin dashboard scripts
│   │   ├── staff.js           # Staff dashboard scripts
│   │   └── client.js          # Client dashboard scripts
│   ├── images/                # Image assets
│   └── uploads/               # User uploads
│       ├── gallery/
│       ├── packages/
│       ├── profiles/
│       ├── references/
│       └── invoices/
├── config/                     # Configuration files
│   ├── config.php             # Main configuration
│   └── database.php           # Database class
├── database/                   # Database files
│   ├── schema.sql             # Database schema
│   └── sample_data.sql        # Sample data
├── includes/                   # Include files
│   ├── init.php               # Initialization
│   ├── functions.php          # Helper functions
│   ├── header.php             # Public header
│   ├── footer.php             # Public footer
│   ├── auth_admin.php         # Admin authentication
│   ├── auth_staff.php         # Staff authentication
│   ├── auth_client.php        # Client authentication
│   ├── admin_header.php       # Admin dashboard header
│   ├── admin_footer.php       # Admin dashboard footer
│   ├── staff_header.php       # Staff dashboard header
│   ├── staff_footer.php       # Staff dashboard footer
│   ├── client_header.php      # Client dashboard header
│   └── client_footer.php      # Client dashboard footer
├── index.php                   # Home page
├── about.php                   # About page
├── services.php                # Services page
├── packages.php                # Packages page
├── gallery.php                 # Gallery page
├── contact.php                 # Contact page
├── login.php                   # Login page
├── register.php                # Registration page
├── logout.php                  # Logout handler
├── maintenance.php             # Maintenance mode page
└── README.md                   # This file
```

---

## 🗄️ Database Schema

### Core Tables
- **users**: Main authentication table
- **admins**: Admin profiles
- **staff**: Staff profiles
- **clients**: Client profiles

### Event Management
- **event_categories**: Wedding, Birthday, Corporate, etc.
- **services**: Individual services offered
- **packages**: Service packages
- **package_services**: Package-service relationships

### Booking System
- **bookings**: Event bookings
- **booking_status_history**: Status tracking
- **quotations**: Price quotes

### Financial
- **payments**: Payment records
- **invoices**: Invoice generation

### Operations
- **vendors**: Vendor management
- **booking_vendors**: Vendor assignments
- **tasks**: Task assignments
- **task_comments**: Task discussions

### Content
- **gallery**: Photos and videos
- **testimonials**: Client reviews
- **contact_messages**: Contact inquiries

### System
- **notifications**: User notifications
- **settings**: System settings
- **activity_logs**: Audit trail
- **email_templates**: Email templates
- **sessions**: Session management

---

## 🚀 Installation Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (optional, for dependencies)

### Step 1: Clone/Download Files
```bash
# If using Git
git clone <repository-url> shrabon-event-management

# Or download and extract ZIP file
```

### Step 2: Database Setup
1. Create a new MySQL database:
```sql
CREATE DATABASE shrabon_event_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import the database schema:
```bash
mysql -u root -p shrabon_event_management < database/schema.sql
```

3. Import sample data (optional):
```bash
mysql -u root -p shrabon_event_management < database/sample_data.sql
```

### Step 3: Configuration
1. Edit `config/config.php` and update database credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'shrabon_event_management');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');
```

2. Update application URL:
```php
define('APP_URL', 'http://your-domain.com/shrabon-event-management');
```

3. Configure email settings (for notifications):
```php
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
```

### Step 4: Set Permissions
```bash
chmod 755 assets/uploads
chmod 755 assets/uploads/*
chmod 755 logs
```

### Step 5: Apache Configuration (Optional)
Create `.htaccess` file in root directory:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /shrabon-event-management/
    
    # Redirect to HTTPS (production)
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Prevent directory listing
    Options -Indexes
    
    # Protect sensitive files
    <FilesMatch "\.(sql|log|md)$">
        Require all denied
    </FilesMatch>
</IfModule>
```

### Step 6: Access the Application
1. Open browser and navigate to: `http://your-domain.com/shrabon-event-management`
2. Default admin login credentials (from sample data):
   - Email: `jisan@shrabonevent.com`
   - Password: `admin123`

---

## 👥 Default User Accounts (Sample Data)

### Admin Accounts
| Name | Email | Password | Role |
|------|-------|----------|------|
| Jisan Durjoy | jisan@shrabonevent.com | admin123 | Co-Founder & CEO |
| Shrabon | shrabon@shrabonevent.com | admin123 | Co-Founder & Creative Director |
| Mithila | mithila@shrabonevent.com | admin123 | Co-Founder & Operations Manager |

### Staff Accounts
| Name | Email | Password | Position |
|------|-------|----------|----------|
| Abdul Karim | karim@shrabonevent.com | staff123 | Event Coordinator |
| Abdur Rahim | rahim@shrabonevent.com | staff123 | Decoration Manager |
| Sadia Rahman | sadia@shrabonevent.com | staff123 | Customer Relations |

### Client Accounts
| Name | Email | Password |
|------|-------|----------|
| Anika Islam | client1@example.com | client123 |
| Fahim Ahmed | client2@example.com | client123 |

**⚠️ IMPORTANT**: Change all default passwords immediately after installation!

---

## 🔐 Security Features

1. **Authentication**: Secure login with password hashing
2. **Authorization**: Role-based access control (Admin, Staff, Client)
3. **CSRF Protection**: Token-based protection for forms
4. **SQL Injection Prevention**: PDO prepared statements
5. **XSS Protection**: Input sanitization and output escaping
6. **Session Security**: Secure session configuration
7. **Password Policy**: Minimum length and complexity requirements
8. **Activity Logging**: Audit trail for all actions
9. **File Upload Validation**: Type and size restrictions

---

## 📋 Key Functionalities

### Booking Process
1. Client browses packages
2. Client creates booking request
3. Admin reviews and approves/rejects
4. Staff members assigned to event
5. Tasks created and tracked
6. Vendors coordinated
7. Payments processed
8. Event executed
9. Status updated to completed

### Payment Flow
1. Client selects package
2. System calculates advance payment (default 30%)
3. Client makes advance payment
4. Invoice generated
5. Remaining payments tracked
6. Receipts issued
7. Payment history maintained

### Notification System
- New booking alerts
- Payment confirmations
- Status change notifications
- Task assignments
- Event reminders
- System announcements

---

## 🎨 Customization

### Styling
- Main styles: `assets/css/main.css`
- Admin dashboard: `assets/css/admin.css`
- Staff dashboard: `assets/css/staff.css`
- Client dashboard: `assets/css/client.css`

### Event Categories
Add/Edit categories through Admin Dashboard → Settings → Event Categories

### Packages
Manage packages through Admin Dashboard → Packages

### Email Templates
Configure through Admin Dashboard → Settings → Email Templates

---

## 📱 Responsive Design
- Mobile-friendly navigation
- Responsive grid layouts
- Touch-friendly interface
- Adaptive images
- Mobile-optimized forms

---

## 🐛 Troubleshooting

### Database Connection Error
- Verify database credentials in `config/config.php`
- Ensure MySQL server is running
- Check database name spelling

### Permission Denied Errors
- Ensure upload directories have write permissions (755)
- Check file ownership

### Login Issues
- Clear browser cookies/cache
- Verify user exists in database
- Check password is correct

### Email Not Sending
- Configure SMTP settings in `config/config.php`
- Use app-specific password for Gmail
- Check firewall settings

---

## 🔄 Future Enhancements

### Planned Features
- [ ] Online payment gateway integration (bKash, Nagad, SSL Commerz)
- [ ] SMS notifications
- [ ] Mobile app (React Native)
- [ ] Calendar integration (Google Calendar)
- [ ] Advanced reporting with charts
- [ ] Multi-language support
- [ ] Dark mode
- [ ] Progressive Web App (PWA)
- [ ] Export data to Excel/PDF
- [ ] Email marketing integration
- [ ] Social media integration
- [ ] Real-time chat support
- [ ] Customer loyalty program
- [ ] Referral system

---

## 📞 Support & Contact

For support, customization requests, or inquiries:
- **Email**: info@shrabonevent.com
- **Phone**: +880 1712-345678
- **WhatsApp**: +880 1712-345678
- **Website**: http://shrabonevent.com

---

## 📄 License

Copyright © 2024 Shrabon Decorator & Event Management. All rights reserved.

This software is proprietary and confidential. Unauthorized copying, distribution, or use is strictly prohibited.

---

## 👨‍💻 Development Team

- **Jisan Durjoy** - Co-Founder & CEO
- **Shrabon** - Co-Founder & Creative Director
- **Mithila** - Co-Founder & Operations Manager

---

## 🙏 Acknowledgments

Built with ❤️ for Shrabon Decorator & Event Management

---

**Version**: 1.0.0  
**Last Updated**: 2024  
**Status**: Production Ready
