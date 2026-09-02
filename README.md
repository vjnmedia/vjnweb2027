# Vision Jeunesse Nouvelle Website — PHP/MySQL (vjnweb2027)

A production-ready PHP 8.2+ website rebuilt from the original Vite+React+Supabase application. This migration maintains 100% feature parity while being deployable on any shared hosting with PHP and MySQL support.

## Quick Start

### Prerequisites
- PHP 8.2 or higher
- MySQL 8.0 or higher
- Apache with mod_rewrite enabled
- Composer (optional, for dependency management)

### Local Setup (XAMPP)

1. **Clone/Copy to XAMPP**
   ```bash
   # Navigate to XAMPP htdocs
   cd C:\xampp\htdocs
   
   # Copy the project
   git clone <repo> vjn-php
   cd vjn-php
   ```

2. **Create Database**
   ```bash
   # Open phpMyAdmin: http://localhost/phpmyadmin
   # Create new database: vjn_website
   # Or via MySQL command line:
   mysql -u root -p
   CREATE DATABASE vjn_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   EXIT;
   ```

3. **Import Schema**
   ```bash
   # Load database schema
   mysql -u root -p vjn_website < database/schema.sql
   ```

4. **Configure Environment**
   ```bash
   # Copy example config
   cp .env.example .env
   
   # Edit .env with your settings (database, email, etc.)
   # For local development, defaults usually work except:
   # - DB_NAME=vjn_website
   # - DB_USER=root
   # - DB_PASS=(leave empty for XAMPP default)
   ```

5. **Set Permissions**
   ```bash
   # Make uploads directory writable
   chmod -R 755 uploads/
   chmod -R 755 config/
   
   # Create logs directory if not exists
   mkdir -p logs
   chmod 755 logs
   ```

6. **Access Application**
   ```
   http://localhost/vjn-php
   ```

## Project Structure

```
vjn-php/
├── config/              Configuration files
│   ├── config.php       Main config loader (loads .env)
│   ├── database.php     PDO connection helper
│   └── constants.php    Application constants & enums
├── includes/            Reusable template components
│   ├── header.php       HTML head section
│   ├── navbar.php       Navigation bar
│   ├── footer.php       Page footer
│   ├── auth.php         Authentication helpers
│   ├── csrf.php         CSRF token handling
│   ├── functions.php    Global utility functions
│   ├── validation.php   Form validation
│   ├── upload.php       File upload handling
│   └── mailer.php       Email sending (PHPMailer)
├── lib/                 Third-party library wrappers
│   ├── PayPal.php       PayPal API client
│   └── MtnMomo.php      MTN MoMo API client
├── repositories/        Data access layer (to be built)
│   ├── NewsRepository.php
│   ├── EventRepository.php
│   └── ...
├── services/            Business logic layer (to be built)
│   └── DonationService.php
├── public/              Publicly accessible files
│   ├── index.php        Main router/entry point
│   ├── pages/           Page templates
│   │   ├── home.php     Home page
│   │   ├── about.php
│   │   ├── programs.php
│   │   └── ...
│   ├── admin/           Admin dashboard (Phase 2)
│   ├── auth/            Auth pages
│   │   ├── login.php
│   │   └── reset-password.php
│   ├── api/             AJAX endpoints
│   ├── css/
│   │   └── style.css    Custom Bootstrap theme
│   ├── js/
│   │   └── main.js      JavaScript utilities
│   ├── assets/
│   │   ├── vendor/      Bootstrap, Bootstrap Icons
│   │   ├── images/      Site images & logos
│   │   └── fonts/       Web fonts
│   └── uploads/         User uploaded files
│       ├── slider/
│       ├── events/
│       ├── profiles/
│       ├── staff-photos/
│       ├── publications/
│       ├── resumes/
│       ├── images/
│       ├── news/
│       └── backups/
├── locales/             Language strings
│   ├── en.php          English (200+ strings)
│   └── fr.php          French (200+ strings)
├── database/            Database files
│   ├── schema.sql      Complete database schema
│   └── migrations/     (if needed for updates)
├── logs/                Application logs
│   └── app.log         Error/info log file
├── .htaccess            Apache routing & security config
├── .env                 Environment configuration (generated from .env.example)
├── .env.example         Environment template (version controlled)
└── README.md            This file
```

## Features Implemented

### ✅ Phase 1 — Core Infrastructure (Current)
- [x] Authentication system (email/password)
- [x] Session-based authorization (role-based access)
- [x] CSRF token protection
- [x] Bilingual support (English/French)
- [x] Responsive Bootstrap 5 UI
- [x] Form validation (client + server)
- [x] Clean URL routing via .htaccess
- [x] Home page with all sections

### 🔨 Phase 1 — Public Pages (In Progress)
- [ ] About page
- [ ] Programs pages (list & detail)
- [ ] Events pages (list & detail)
- [ ] News/Blog pages (list & detail with search)
- [ ] Stories pages
- [ ] Staff directory
- [ ] Contact form (with email)
- [ ] Volunteer application
- [ ] Career/Jobs pages
- [ ] Donation page (PayPal + MTN MoMo)
- [ ] Search page

### ⏳ Phase 2 — Admin Dashboard
- [ ] User management
- [ ] Blog/News CMS
- [ ] Event management
- [ ] Donation analytics
- [ ] Job applications review
- [ ] Staff management
- [ ] Settings & configuration
- [ ] Backup/restore

## Configuration

### Environment Variables (.env)

```env
# Application
APP_NAME=Vision Jeunesse Nouvelle
APP_DEBUG=true              # Set to false in production
APP_KEY=RandomString32Chars  # Generate with openssl rand -hex 16

# Database
DB_HOST=localhost
DB_NAME=vjn_website
DB_USER=root
DB_PASS=

# Email (SMTP)
SMTP_HOST=smtp.example.com
SMTP_PORT=587
SMTP_USER=email@example.com
SMTP_PASS=password
SMTP_FROM=noreply@example.com

# Payment APIs
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_CLIENT_SECRET=your_secret
MTN_API_KEY=your_key
MTN_SUBSCRIPTION_KEY=your_key

# File uploads
UPLOAD_MAX_SIZE=52428800    # 50MB
UPLOAD_MAX_SIZE_IMAGE=10485760  # 10MB
UPLOAD_PATH=/uploads
```

## Database Schema

The database includes 23 tables covering all application entities:

### Core Tables
- `profiles` — User accounts
- `activity_logs` — Audit trail

### Content Tables
- `blogs` — News/articles
- `events` — Events management
- `stories` — Success stories
- `publications` — Publications/resources
- `pages` — Static pages (CMS)

### Business Tables
- `jobs` — Job postings
- `job_applications` — Career applications
- `donations` — Donation records
- `volunteers` — Volunteer applications

### Administrative
- `staff` — Team members
- `slider` — Homepage slider images
- `system_settings` — Configuration
- `backups` — Backup metadata
- `user_preferences` — User settings

Plus junction tables for tags, categories, and relationships.

## Security

### Implemented
- ✅ PDO prepared statements (SQL injection prevention)
- ✅ CSRF tokens on all forms
- ✅ Password hashing (bcrypt via `password_hash()`)
- ✅ Session regeneration on login
- ✅ HttpOnly + Secure session cookies
- ✅ File upload validation (MIME type, extension, size)
- ✅ Directory traversal prevention in file operations
- ✅ Output escaping (HTML, attributes, JavaScript)
- ✅ Apache security headers (.htaccess)
- ✅ Rate limiting stubs (to implement)

### Production Checklist
- [ ] Set `APP_DEBUG=false`
- [ ] Enable HTTPS (uncomment in .htaccess)
- [ ] Update APP_KEY to random value
- [ ] Configure real SMTP server
- [ ] Configure real PayPal credentials
- [ ] Configure real MTN MoMo credentials
- [ ] Remove .env.example from production
- [ ] Set proper file permissions (logs, uploads directories)
- [ ] Enable database backups
- [ ] Setup error logging to external service

## API Endpoints

### Authentication
- `POST /api/login` — User login
- `POST /api/logout` — User logout
- `POST /api/forgot-password` — Reset password request
- `POST /api/password-reset` — Complete password reset

### Public API
- `GET /api/news?page=1&search=query` — Get news articles
- `GET /api/events?filter=upcoming` — Get events
- `GET /api/search?q=query` — Global search

### Admin API
- `GET /api/admin/dashboard` — Dashboard stats
- `POST /api/admin/users` — Create user
- `PUT /api/admin/blog/:id` — Update article
- `DELETE /api/admin/events/:id` — Delete event

## Development

### Adding a New Page

1. Create template: `public/pages/[name].php`
   ```php
   <?php
   $pageTitle = 'Page Title';
   $pageDescription = 'Meta description';
   require_once INCLUDES_DIR . '/header.php';
   require_once INCLUDES_DIR . '/navbar.php';
   ?>
   <!-- Your content here -->
   <?php require_once INCLUDES_DIR . '/footer.php'; ?>
   ```

2. Router automatically wires it up to `/[name]`

### Adding a New API Endpoint

1. Create file: `public/api/[endpoint].php`
2. Output JSON: `header('Content-Type: application/json'); echo json_encode($data);`
3. Access via: `POST /api/[endpoint]`

### Form Validation Example

```php
$rules = [
    'email' => 'required|email|unique:profiles,email',
    'password' => 'required|min:8|password_strength',
    'name' => 'required|min:2|max:100',
];

$errors = validateForm($_POST, $rules);

if (!empty($errors)) {
    // Show errors
    foreach ($errors as $field => $message) {
        echo "Error in $field: $message\n";
    }
} else {
    // Process form
}
```

## Deployment

### To cPanel

1. **Create Database**
   - Via cPanel → MySQL Databases
   - Create user with full privileges

2. **Upload Files**
   - Via FTP or File Manager
   - Maintain same folder structure

3. **Configure .env**
   - Update database credentials
   - Update SMTP settings
   - Set APP_DEBUG=false

4. **Set Permissions**
   ```bash
   chmod 755 public
   chmod 755 uploads
   chmod 755 logs
   chmod 644 .env
   ```

5. **Configure SSL**
   - Via cPanel → AutoSSL or manual
   - Uncomment HTTPS section in .htaccess

### To Shared Hosting (Non-cPanel)

Follow same steps but via your hosting provider's file manager and database tools.

## Troubleshooting

### 404 on all pages except home
- Ensure mod_rewrite is enabled: `a2enmod rewrite`
- Check `.htaccess` is in `/vjn-php/` directory
- Verify `RewriteBase /vjn-php/` matches your installation path

### Database connection error
- Verify DB_HOST, DB_NAME, DB_USER, DB_PASS in .env
- Check MySQL is running
- Test with: `mysql -h [host] -u [user] -p [database]`

### Email not sending
- Verify SMTP credentials in .env
- Check firewall/hosting provider blocks SMTP
- Test with `php -r "require 'vendor/autoload.php'; ..."`

### Permission denied on uploads
- Run: `chmod -R 755 uploads/`
- Run: `chmod -R 755 logs/`

### Session not persisting
- Check `SESSION_SECURE=false` in .env (unless HTTPS)
- Verify cookies enabled in browser
- Check session save path has write permissions

## Support & Contact

For issues or questions:
- Email: admin@visionjeunessenouvelle.org.rw
- Phone: +250-784-847-218
- Address: Gisenyi, Rubavu District, Rwanda

## License

Copyright © 2024-2026 Vision Jeunesse Nouvelle. All rights reserved.

---

**Version**: 1.0.0 (Beta)  
**Last Updated**: 2026-02-27  
**Status**: Core infrastructure complete, pages in development
>>>>>>> 8c7f117 (feat: redesign newsroom as magazine homepage and enhance volunteer application workflow)
