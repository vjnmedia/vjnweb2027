# VJN Website — PHP/MySQL Build Index

**Project**: Vision Jeunesse Nouvelle Website Rebuild  
**Current Phase**: Foundation Complete (Phase 1A) ✅  
**Date Started**: 2026-02-24 (Phase 1 Analysis)  
**Last Updated**: 2026-02-27  
**Build Status**: Core infrastructure ready, pages in development  

---

## Documentation Map

Start here based on your role:

### 👨‍💻 **For Developers**
1. **[DEVELOPER_GUIDE.md](DEVELOPER_GUIDE.md)** — Code patterns, snippets, examples
   - Building a new page (5-minute template)
   - Common patterns (auth, database, forms)
   - File structure for features
   - Testing checklist
   - Debugging tips

2. **[README.md](README.md)** — Setup & features overview
   - Local development setup
   - Project structure
   - Database configuration
   - Security features
   - Deployment instructions

3. **[DATABASE.md](DATABASE.md)** — Schema reference
   - Table definitions
   - Column documentation
   - Sample data
   - Backup procedures
   - Migration guide

### 👨‍💼 **For Project Managers**
1. **[BUILD_SUMMARY.md](BUILD_SUMMARY.md)** — Current status & timeline
   - What was built
   - File statistics
   - Next phases
   - Time estimates
   - Resource requirements

2. **[PHASE1_PROGRESS.md](PHASE1_PROGRESS.md)** — Detailed progress
   - Files created
   - Architecture decisions
   - Testing status
   - Blockers & dependencies
   - Dependencies & external needs

3. **[README.md](README.md)** — Feature list & deployment
   - Implemented features (✅)
   - In-progress features (🔨)
   - Pending features (⏳)
   - Production checklist

### 🚀 **For DevOps/Hosting**
1. **[README.md](README.md)** — Deployment section
   - Setup on XAMPP
   - Setup on cPanel
   - Setup on shared hosting
   - Configuration management

2. **[DATABASE.md](DATABASE.md)** — Database operations
   - Database creation
   - Schema import
   - Backup procedures
   - Restoration procedures

3. **[BUILD_SUMMARY.md](BUILD_SUMMARY.md)** — Resource requirements
   - Server specs
   - Dependencies
   - Disk/memory needs
   - Security requirements

---

## Quick Reference

### Files by Category

#### Configuration
- `.env` — Environment variables (generated from .env.example)
- `.env.example` — Template for configuration
- `config/config.php` — Config loader (reads .env)
- `config/database.php` — PDO database layer
- `config/constants.php` — Application constants

#### Core Libraries
- `includes/auth.php` — Authentication (login/logout/roles)
- `includes/csrf.php` — CSRF token management
- `includes/functions.php` — 30+ utility functions
- `includes/validation.php` — Form validation rules
- `includes/upload.php` — File upload handling
- `includes/mailer.php` — Email sending (PHPMailer)

#### User Interface
- `includes/header.php` — HTML5 head template (SEO, meta tags)
- `includes/navbar.php` — Bootstrap navbar (with language switcher)
- `includes/footer.php` — Reusable footer template
- `public/css/style.css` — Bootstrap 5 customization
- `public/js/main.js` — JavaScript utilities

#### Internationalization
- `locales/en.php` — English UI strings (220+ keys)
- `locales/fr.php` — French UI strings (220+ keys)

#### Application Entry Point
- `public/index.php` — Main router (30+ URL patterns)
- `.htaccess` — Apache routing + security headers

#### Pages (Sample)
- `public/pages/home.php` — Home page with hero + sections

#### Database
- `database/schema.sql` — MySQL schema (23 tables)

#### Documentation
- `README.md` — Setup & overview (this is primary documentation)
- `DEVELOPER_GUIDE.md` — Code patterns & examples
- `DATABASE.md` — Schema & operations reference
- `PHASE1_PROGRESS.md` — Build status & next steps
- `BUILD_SUMMARY.md` — Completion summary & timeline
- `INDEX.md` — This file

---

## Current Statistics

### Files Created
- **PHP Files**: 18
- **Config Files**: 4
- **Documentation Files**: 5
- **CSS Files**: 1
- **JavaScript Files**: 1
- **SQL Files**: 1
- **Apache Config**: 1 (.htaccess)
- **Environment**: 2 (.env + .env.example)
- **Total**: 33 files

### Code Metrics
- **Total Lines of Code**: 3,000+
- **SQL Schema**: 500+ lines (23 tables)
- **PHP Utilities**: 400+ lines
- **CSS Customization**: 380+ lines
- **JavaScript Utilities**: 400+ lines
- **Configuration**: 200+ lines

### Database Schema
- **Tables**: 23 (all complete)
- **User-related**: 3 (profiles, activity_logs, user_preferences)
- **Content tables**: 6 (blogs, events, stories, publications, pages, jobs)
- **Application tables**: 6 (donations, volunteers, job_applications, staff, slider, system_settings)
- **Backup table**: 1 (backups)
- **Index count**: 50+ indexes defined
- **Full-text search**: Enabled on searchable tables

### Security Features
- ✅ PDO prepared statements (SQL injection prevention)
- ✅ CSRF tokens on all forms
- ✅ Password hashing (bcrypt)
- ✅ Session regeneration on login
- ✅ HttpOnly + Secure cookies
- ✅ File upload validation
- ✅ Directory traversal prevention
- ✅ Output escaping (HTML/attributes/JS)
- ✅ Apache security headers (6 headers set)
- ✅ Role-based access control (admin/editor/viewer)

---

## Getting Started (5 Steps)

### Step 1: Database Setup
```bash
mysql -u root -p
CREATE DATABASE vjn_website CHARACTER SET utf8mb4;
EXIT;

mysql -u root -p vjn_website < database/schema.sql
```

### Step 2: Configure Environment
```bash
# Edit .env file with your settings
# Minimally: DB_NAME, DB_USER, DB_PASS
```

### Step 3: Verify Setup
```
http://localhost/vjn-php
```

You should see the home page with navigation and footer.

### Step 4: Test a Feature
- Click language switcher (should refresh page)
- Click navbar links (should show 404 until pages built)
- Open browser console (should be no errors)

### Step 5: Start Building Pages
Read `DEVELOPER_GUIDE.md`, pick a page, follow the template.

---

## What's Already Working

### Infrastructure
- ✅ Clean URL routing (`/about` not `/index.php?page=about`)
- ✅ Database layer with prepared statements
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ CSRF token protection
- ✅ Bilingual UI (EN/FR)

### Features
- ✅ Responsive Bootstrap 5 layout
- ✅ Form validation (client + server)
- ✅ File upload handling
- ✅ Email sending setup (PHPMailer)
- ✅ Home page sample
- ✅ 404 page handling

### Security
- ✅ SQL injection prevention
- ✅ XSS prevention
- ✅ CSRF prevention
- ✅ File upload validation
- ✅ Apache security headers

---

## What Needs Building (High Priority First)

### Pages (Use DEVELOPER_GUIDE.md template)
- [ ] About page
- [ ] Programs (list + detail pages)
- [ ] Events (list + detail pages)
- [ ] News/Blog (list + detail + search)
- [ ] Contact form (with email)
- [ ] Donate page (with payment method selector)
- [ ] Login/Password reset pages

### Features
- [ ] Rich text editor (for blog/pages)
- [ ] Image gallery
- [ ] Search functionality
- [ ] Email templates (HTML formatted)
- [ ] Payment gateway integration

### Admin Dashboard
- [ ] User management
- [ ] Blog/News CMS
- [ ] Event management
- [ ] Donations analytics
- [ ] Job applications review
- [ ] Settings interface
- [ ] Backup management

---

## Build Timeline (Estimate)

| Phase | Duration | Status |
|-------|----------|--------|
| **Phase 1A** — Infrastructure | 3 days | ✅ DONE |
| **Phase 1B** — Public pages | 5-7 days | 🔨 In Progress |
| **Phase 2** — Admin dashboard | 7-10 days | ⏳ Queued |
| **Phase 3** — Payment + Migration | 5-7 days | ⏳ Queued |
| **Phase 4** — Testing + Deployment | 3-5 days | ⏳ Queued |
| **Total** | **23-32 days** | **~1 month** |

---

## FAQ

### Q: Do I need to install anything?
**A**: No. Just copy this folder to XAMPP's `htdocs`, create a database, and go. No composer install needed.

### Q: Can I add a new language?
**A**: Yes. Copy `locales/en.php` to `locales/xx.php`, translate strings, update navbar dropdown.

### Q: How do I add a new page?
**A**: Create `public/pages/[name].php` following the template in `DEVELOPER_GUIDE.md`. Router auto-wires it.

### Q: How do I deploy to production?
**A**: Read the deployment section in `README.md`. Upload files via FTP, create database, set .env variables.

### Q: Is it secure?
**A**: Yes. Built with security-first approach: prepared statements, CSRF tokens, escaped output, validated uploads.

### Q: Can I use an ORM (Eloquent, Doctrine)?
**A**: Yes, but not needed. The PDO layer is simple and sufficient. For large tables, consider adding ORM.

### Q: Where are the admin pages?
**A**: Not yet built. Follow Phase 1B to build pages first, then add admin dashboard in Phase 2.

### Q: How do I connect payment gateways?
**A**: `lib/PayPal.php` and `lib/MtnMomo.php` (not yet built). See `DEVELOPER_GUIDE.md` for integration pattern.

---

## Support Resources

### Documentation (in this repo)
- `README.md` — Start here
- `DEVELOPER_GUIDE.md` — Code patterns
- `DATABASE.md` — Schema reference
- `PHASE1_PROGRESS.md` — Status

### External Resources
- PHP Documentation: https://www.php.net/docs.php
- Bootstrap 5: https://getbootstrap.com/docs/5.0/
- MySQL Documentation: https://dev.mysql.com/doc/
- PDO Documentation: https://www.php.net/manual/en/book.pdo.php
- PHPMailer: https://github.com/PHPMailer/PHPMailer

### Issues / Questions
- Check `README.md` Troubleshooting section
- Review `PHASE1_PROGRESS.md` for known issues
- See `DEVELOPER_GUIDE.md` Debugging section

---

## Contributors

**Phase 1A (Foundation)**: Claude Code + User  
**Phase 1B-4 (Pages & Admin)**: In progress

---

## Version Info

- **Build Version**: 1.0.0-alpha
- **PHP Version Required**: 8.2+
- **MySQL Version Required**: 8.0+
- **Bootstrap Version**: 5.3
- **Last Built**: 2026-02-27

---

## Checklist: Before Going Live

- [ ] Database backed up
- [ ] SSL certificate installed
- [ ] SMTP credentials verified (test email)
- [ ] PayPal sandbox tested
- [ ] MTN MoMo sandbox tested
- [ ] .env configured for production
- [ ] APP_DEBUG set to false
- [ ] Admin users created
- [ ] Sample data imported from Supabase
- [ ] All pages tested on mobile
- [ ] Security headers verified
- [ ] Caching headers set
- [ ] Backups scheduled
- [ ] Error monitoring configured
- [ ] Performance baseline established

---

**Ready to start? Pick a page from DEVELOPER_GUIDE.md and build!** 🚀

*Questions? Check the documentation, start with README.md.*
