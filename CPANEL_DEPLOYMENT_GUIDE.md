# 🚀 Vision Jeunesse Nouvelle — cPanel Production Deployment Guide

This guide provides step-by-step instructions for deploying the **Vision Jeunesse Nouvelle (VJN)** website and CMS to any standard **cPanel Linux Shared/VPS Hosting** environment.

---

## 📋 1. Prerequisites & Server Requirements

Before deploying, ensure your cPanel hosting account meets the following specifications:

| Component | Minimum Requirement | Recommended |
| :--- | :--- | :--- |
| **Web Server** | Apache 2.4+ with `mod_rewrite`, `mod_expires`, `mod_headers`, `mod_deflate` | Apache / LiteSpeed |
| **PHP Version** | PHP 8.1.0+ | **PHP 8.2 or 8.3** |
| **Database** | MySQL 5.7+ / MariaDB 10.3+ | MySQL 8.0+ / MariaDB 10.6+ |
| **PHP Extensions** | `pdo_mysql`, `mbstring`, `fileinfo`, `gd` (or `imagick`), `curl`, `json`, `openssl`, `zip` | All enabled by default in cPanel |
| **PHP Settings** | `upload_max_filesize = 32M`, `post_max_size = 32M`, `memory_limit = 256M`, `max_execution_time = 120` | Configurable in cPanel MultiPHP INI Editor |
| **SSL Certificate** | Let's Encrypt / AutoSSL (HTTPS) | Free in cPanel SSL/TLS Status |

---

## 📦 2. Production Deployment Files Overview

The deployment bundle `vjn-cpanel-deployment.zip` includes:

```
├── .env.example                     # Production environment template (rename to .env)
├── .htaccess                        # Production Apache routing, security & caching rules
├── index.php                        # Root application entry wrapper
├── CPANEL_DEPLOYMENT_GUIDE.md       # This deployment guide
│
├── config/                          # Application & database configurations
│   ├── config.php
│   ├── database.php
│   └── constants.php
│
├── database/                        # Database schema and production dump
│   └── vjn_production_complete.sql  # Complete 55-table DB export with all seed data & media
│
├── includes/                        # Layouts, header, navbar, footer, auth & helpers
│   ├── admin_header.php
│   ├── admin_footer.php
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   ├── auth.php
│   ├── csrf.php
│   ├── functions.php
│   ├── media_helpers.php
│   └── validation.php
│
├── locales/                         # Multilingual translations (English & French)
│   ├── en.json
│   └── fr.json
│
├── logs/                            # Application logs (writable by server)
│
├── public/                          # Public document root & static assets
│   ├── .htaccess                    # Asset caching & routing
│   ├── deploy-check.php             # Automated health & configuration diagnostic tool
│   ├── index.php                    # Front controller & router
│   ├── admin/                       # Admin CMS views (Gallery, Blog, Events, Staff, Media...)
│   ├── api/                         # AJAX endpoints (Gallery, Media, Auth...)
│   ├── assets/                      # CSS, JS, brand fonts, vector icons & images
│   └── pages/                       # Public frontend page templates
│
├── repositories/                    # Data access layer (GalleryRepository, MediaRepository...)
├── services/                        # Business logic & integrations
└── uploads/                         # Media library photos, albums, pdfs & documents
```

---

## 🛠️ 3. Step-by-Step Deployment Instructions

### Step 1: Create the MySQL Database & User in cPanel

1. Log into your **cPanel Dashboard**.
2. Under the **Databases** section, click **MySQL® Database Wizard** (or **MySQL® Databases**).
3. **Create Database**:
   - Enter database name (e.g. `vjn_db` → Full name will be `yourcpaneluser_vjn_db`).
   - Click **Next Step**.
4. **Create Database User**:
   - Enter username (e.g. `vjn_user` → Full name will be `yourcpaneluser_vjn_user`).
   - Generate a strong password (copy and save this password safely).
   - Click **Create User**.
5. **Assign Privileges**:
   - Check **ALL PRIVILEGES**.
   - Click **Make Changes** / **Next Step**.

---

### Step 2: Import the Database (`vjn_production_complete.sql`)

> This file is not stored in Git. Create it on a machine that has the data with `php tools/export_production_db.php`.

1. In cPanel, go to **phpMyAdmin** (under Databases section).
2. Select your newly created database from the left sidebar (`yourcpaneluser_vjn_db`).
3. Click the **Import** tab at the top menu.
4. Click **Choose File** and select `database/vjn_production_complete.sql`.
5. Ensure character set is set to **utf-8** (or utf8mb4).
6. Scroll down and click **Import** (or **Go**).
7. You should see a success message: *"Import has been successfully finished, 55 queries executed."*

---

### Step 3: Upload and Extract Application Files

#### Option A: Direct Domain Root (`public_html/`) — Recommended
1. In cPanel, open **File Manager**.
2. Navigate to `public_html/` (or the folder of your addon domain/subdomain).
3. Click **Upload** in the top toolbar.
4. Select `vjn-cpanel-deployment.zip` and wait for the upload progress bar to turn green (100%).
5. Return to File Manager, right-click `vjn-cpanel-deployment.zip` and select **Extract**.
6. Extract directly into `/public_html/`.
7. Once extracted, you may delete the `vjn-cpanel-deployment.zip` file to save disk space.

---

### Step 4: Configure the Environment File (`.env`)

1. In cPanel File Manager, make sure **Show Hidden Files (dotfiles)** is enabled:
   - Click **Settings** (top right of File Manager) → Check **Show Hidden Files (dotfiles)** → Click **Save**.
2. Locate the file `.env.example` in `public_html/`.
3. Right-click `.env.example` → **Rename** → Change the name to `.env`.
4. Right-click `.env` → **Edit**.
5. Update the values with your live server credentials:

```ini
# Application Environment
APP_ENV=production
APP_DEBUG=false

# Database Configuration (from Step 1)
DB_HOST=localhost
DB_PORT=3306
DB_NAME=yourcpaneluser_vjn_db
DB_USER=yourcpaneluser_vjn_user
DB_PASS=your_strong_db_password_here
DB_CHARSET=utf8mb4

# Live Site Configuration
SITE_URL=https://visionjeunessenouvelle.org.rw
SITE_NAME="Vision Jeunesse Nouvelle"
ADMIN_EMAIL=info@visionjeunessenouvelle.org.rw
TIMEZONE=Africa/Kigali

# Session & Security
SESSION_LIFETIME=2592000
SESSION_SECURE=true
SESSION_HTTPONLY=true
SESSION_SAMESITE=Lax
APP_KEY=generate_a_random_32_characters_secret_string_here

# SMTP Email Configuration (cPanel Webmail or custom SMTP)
SMTP_HOST=mail.visionjeunessenouvelle.org.rw
SMTP_PORT=465
SMTP_SECURE=ssl
SMTP_USER=info@visionjeunessenouvelle.org.rw
SMTP_PASS=your_email_account_password
SMTP_FROM=info@visionjeunessenouvelle.org.rw
SMTP_FROM_NAME="Vision Jeunesse Nouvelle"
```

6. Click **Save Changes**.

---

### Step 5: Verify Permissions on `uploads/` and `logs/`

1. In cPanel File Manager, locate the `uploads/` and `logs/` directories.
2. Check their permission attributes:
   - `uploads/` directory: **755** (or `775`)
   - `logs/` directory: **755** (or `775`)
   - All PHP files: **644**
   - `.env` file: **600** or **640** (for extra security)

---

### Step 6: Verify PHP Version & Extensions in cPanel

1. In cPanel, search for **Select PHP Version** (or **MultiPHP Manager**).
2. Set your domain to **PHP 8.1**, **PHP 8.2**, or **PHP 8.3**.
3. Under **PHP Extensions** (in PHP Selector), ensure the following are checked:
   - `pdo_mysql`
   - `mbstring`
   - `fileinfo`
   - `gd` or `imagick`
   - `curl`
   - `json`
   - `openssl`
   - `zip`
4. Under **Options / MultiPHP INI Editor**, ensure:
   - `upload_max_filesize` = `32M` (or higher)
   - `post_max_size` = `32M` (or higher)
   - `memory_limit` = `256M`
   - `max_execution_time` = `120`

---

### Step 7: Run the Deployment Health Check

Open your browser and navigate to:
```
https://yourdomain.com/deploy-check.php
```

This automated tool will verify:
- ✅ PHP Version compatibility
- ✅ Required PHP Extensions
- ✅ `.env` file presence & format
- ✅ `uploads/` and `logs/` write permissions
- ✅ Live MySQL Database connectivity and table counts

**⚠️ SECURITY STEP**: Once all items show green **PASSED**, click the **"Delete deploy-check.php"** button at the bottom of the page (or delete `public/deploy-check.php` in File Manager).

---

### Step 8: Enable SSL (HTTPS)

1. In cPanel, search for **SSL/TLS Status**.
2. Check your domain name and click **Run AutoSSL**.
3. Once the certificate is issued, all HTTP requests will be automatically and securely routed to `https://`.

---

## 🔑 4. Default Admin Login & Initial Access

- **Admin Login URL**: `https://yourdomain.com/admin/login`
- **Default Super Admin**:
  - **Email**: `admin@vjn.local` (or your initial administrator account)
  - **Password**: *(Password configured during initial setup)*

> [!TIP]
> **Post-Launch Recommendation:** Immediately log in to `/admin/users` or `/admin/profile` and update your email and password to a secure personal password.

---

## 🔄 5. Maintenance & Troubleshooting

| Issue | Root Cause | Solution |
| :--- | :--- | :--- |
| **500 Internal Server Error** | Missing `.env`, DB credentials typo, or missing PHP extension | Run `/deploy-check.php` to diagnose; check `logs/error.log` and cPanel **Errors** log. |
| **404 Not Found on internal pages** | `mod_rewrite` not enabled or `.htaccess` missing | Make sure `.htaccess` is present in root `public_html/`. |
| **Database Connection Error (Access Denied)** | Wrong `DB_USER` / `DB_PASS` or user not added to DB with ALL PRIVILEGES | Check cPanel **MySQL Databases**; ensure user is added to the database with All Privileges. |
| **Images or Photos not uploading** | `uploads/` directory permissions or `upload_max_filesize` limit | Set `uploads/` to `755`; increase `upload_max_filesize = 32M` in cPanel MultiPHP INI Editor. |

---

*Vision Jeunesse Nouvelle — Production Deployment Guide*
