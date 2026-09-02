# Database Setup & Documentation

## Quick Setup (5 minutes)

### Step 1: Create Database

**Via phpMyAdmin (GUI)**
1. Open: http://localhost/phpmyadmin
2. Click "Databases" tab
3. Enter database name: `vjn_website`
4. Charset: `utf8mb4_unicode_ci`
5. Click "Create"

**Via MySQL Command Line**
```bash
mysql -u root -p
CREATE DATABASE vjn_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SHOW DATABASES;
EXIT;
```

### Step 2: Import Schema

```bash
# From project root
mysql -u root -p vjn_website < database/schema.sql
```

Verify tables were created:
```bash
mysql -u root -p vjn_website
SHOW TABLES;
EXIT;
```

You should see 23 tables.

### Step 3: Update .env

Edit `.env`:
```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=vjn_website
DB_USER=root
DB_PASS=
```

## Database Schema

### Core User Management

#### `profiles`
Stores user accounts and authentication.

```sql
CREATE TABLE profiles (
  id VARCHAR(36) PRIMARY KEY,          -- UUID
  email VARCHAR(255) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','viewer') DEFAULT 'viewer',
  avatar_url VARCHAR(500),
  phone VARCHAR(20),
  bio TEXT,
  is_active BOOLEAN DEFAULT true,
  last_login_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_role (role),
  INDEX idx_is_active (is_active)
);
```

**Key Columns**:
- `id`: Auto-generated UUID
- `email`: Login credential (unique)
- `password_hash`: bcrypt hash (never store plain password)
- `role`: admin/editor/viewer controls access
- `is_active`: Soft-delete via flag

**Sample Data**:
```sql
INSERT INTO profiles (id, email, password_hash, name, role) VALUES
('550e8400-e29b-41d4-a716-446655440000', 'admin@visionjeunessenouvelle.org.rw', '$2y$10$...', 'Administrator', 'admin'),
('550e8400-e29b-41d4-a716-446655440001', 'editor@visionjeunessenouvelle.org.rw', '$2y$10$...', 'Editor', 'editor');
```

#### `activity_logs`
Audit trail of all admin actions.

```sql
CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id VARCHAR(36),
  action VARCHAR(100) NOT NULL,        -- 'create', 'update', 'delete', 'login', etc.
  entity_type VARCHAR(50),             -- 'blog', 'event', 'user', etc.
  entity_id VARCHAR(36),
  description TEXT,
  ip_address VARCHAR(45),
  user_agent VARCHAR(500),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_user_id (user_id),
  INDEX idx_action (action),
  INDEX idx_created_at (created_at)
);
```

---

### Content Tables

#### `blogs`
News/blog articles.

```sql
CREATE TABLE blogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  subtitle VARCHAR(255),
  content LONGTEXT NOT NULL,
  excerpt TEXT,
  image_url VARCHAR(500),
  thumbnail_url VARCHAR(500),
  author_id VARCHAR(36),
  category VARCHAR(50),                -- 'news', 'announcement', 'story', etc.
  tags JSON,                           -- ["tag1", "tag2"]
  status ENUM('draft','scheduled','published','archived') DEFAULT 'draft',
  published_at TIMESTAMP NULL,
  scheduled_at TIMESTAMP NULL,
  language ENUM('en','fr') DEFAULT 'en',
  seo_title VARCHAR(255),
  seo_description VARCHAR(255),
  meta_keywords VARCHAR(255),
  view_count INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (author_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_slug (slug),
  INDEX idx_status (status),
  INDEX idx_published_at (published_at),
  FULLTEXT ft_search (title, content, excerpt)
);
```

**Key Columns**:
- `slug`: URL-friendly identifier (unique per language)
- `status`: Draft/Scheduled/Published/Archived
- `tags`: JSON array for filtering
- `published_at`: Timestamp when published (NULL for drafts)
- `language`: EN or FR version

#### `events`
Event listings.

```sql
CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  description LONGTEXT NOT NULL,
  image_url VARCHAR(500),
  location VARCHAR(255) NOT NULL,
  latitude DECIMAL(10, 8),
  longitude DECIMAL(11, 8),
  start_date DATE NOT NULL,
  end_date DATE,
  start_time TIME,
  end_time TIME,
  capacity INT,
  registered_count INT DEFAULT 0,
  status ENUM('draft','upcoming','in-progress','past','cancelled') DEFAULT 'draft',
  language ENUM('en','fr') DEFAULT 'en',
  seo_title VARCHAR(255),
  seo_description VARCHAR(255),
  meta_keywords VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_start_date (start_date),
  INDEX idx_status (status),
  FULLTEXT ft_search (title, description)
);
```

#### `stories`
Success stories.

```sql
CREATE TABLE stories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  content LONGTEXT NOT NULL,
  featured_image VARCHAR(500),
  category ENUM('education','health','economic','peace','culture') DEFAULT 'education',
  author VARCHAR(255),
  summary TEXT,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  language ENUM('en','fr') DEFAULT 'en',
  featured BOOLEAN DEFAULT false,
  view_count INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_category (category),
  INDEX idx_featured (featured),
  FULLTEXT ft_search (title, content)
);
```

#### `jobs`
Job postings.

```sql
CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  description LONGTEXT NOT NULL,
  requirements TEXT,
  salary_range VARCHAR(100),
  location VARCHAR(255),
  employment_type ENUM('full-time','part-time','contract','temporary') DEFAULT 'full-time',
  status ENUM('draft','open','closed','filled') DEFAULT 'open',
  posted_by_id VARCHAR(36),
  deadline_date DATE,
  language ENUM('en','fr') DEFAULT 'en',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (posted_by_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_status (status),
  INDEX idx_deadline_date (deadline_date),
  FULLTEXT ft_search (title, description, requirements)
);
```

#### `job_applications`
Career applications from users.

```sql
CREATE TABLE job_applications (
  id VARCHAR(36) PRIMARY KEY,          -- UUID
  job_id INT NOT NULL,
  applicant_name VARCHAR(255) NOT NULL,
  applicant_email VARCHAR(255) NOT NULL,
  applicant_phone VARCHAR(20),
  cover_letter TEXT,
  resume_url VARCHAR(500) NOT NULL,
  status ENUM('pending','reviewing','interviewed','rejected','hired') DEFAULT 'pending',
  reviewed_by_id VARCHAR(36),
  reviewed_at TIMESTAMP NULL,
  feedback TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (reviewed_by_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_job_id (job_id),
  INDEX idx_status (status),
  INDEX idx_applicant_email (applicant_email)
);
```

#### `publications`
Publications and resources.

```sql
CREATE TABLE publications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) UNIQUE NOT NULL,
  description TEXT,
  file_url VARCHAR(500) NOT NULL,      -- PDF or document
  thumbnail_url VARCHAR(500),
  category VARCHAR(100),
  year INT,
  status ENUM('draft','published','archived') DEFAULT 'draft',
  language ENUM('en','fr') DEFAULT 'en',
  downloads INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_category (category),
  INDEX idx_year (year)
);
```

#### `pages`
Static CMS pages (About, Privacy, Terms, etc).

```sql
CREATE TABLE pages (
  id VARCHAR(36) PRIMARY KEY,          -- UUID
  slug VARCHAR(255) UNIQUE NOT NULL,
  title VARCHAR(255) NOT NULL,
  content LONGTEXT NOT NULL,
  meta_description VARCHAR(255),
  meta_keywords VARCHAR(255),
  published BOOLEAN DEFAULT false,
  language ENUM('en','fr') DEFAULT 'en',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_slug (slug),
  INDEX idx_language (language)
);
```

---

### Administrative Tables

#### `staff`
Team members directory.

```sql
CREATE TABLE staff (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  title VARCHAR(255) NOT NULL,
  bio TEXT,
  email VARCHAR(255),
  phone VARCHAR(20),
  photo_url VARCHAR(500),
  order INT DEFAULT 0,
  featured BOOLEAN DEFAULT false,
  status ENUM('active','inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_order (order),
  INDEX idx_featured (featured)
);
```

#### `donations`
Donation records.

```sql
CREATE TABLE donations (
  id VARCHAR(36) PRIMARY KEY,          -- UUID
  donor_name VARCHAR(255) NOT NULL,
  donor_email VARCHAR(255) NOT NULL,
  donor_phone VARCHAR(20),
  amount DECIMAL(12, 2) NOT NULL,
  currency VARCHAR(3) DEFAULT 'USD',
  type ENUM('one_time','monthly','quarterly','yearly') DEFAULT 'one_time',
  designation ENUM('general','education','health','peace','economic','culture','sports') DEFAULT 'general',
  payment_method ENUM('paypal','mtn_momo','airtel_money','bank_transfer') DEFAULT 'paypal',
  status ENUM('pending','completed','failed','refunded') DEFAULT 'pending',
  transaction_id VARCHAR(255),
  reference_number VARCHAR(100),
  receipt_sent BOOLEAN DEFAULT false,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (donor_email) REFERENCES profiles(email),
  INDEX idx_status (status),
  INDEX idx_payment_method (payment_method),
  INDEX idx_created_at (created_at)
);
```

#### `volunteers`
Volunteer applications.

```sql
CREATE TABLE volunteers (
  id VARCHAR(36) PRIMARY KEY,          -- UUID
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  interest_area VARCHAR(100),
  availability TEXT,
  message TEXT,
  status ENUM('pending','approved','rejected','active','inactive') DEFAULT 'pending',
  reviewed_by_id VARCHAR(36),
  reviewed_at TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (reviewed_by_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_status (status),
  INDEX idx_email (email)
);
```

#### `slider`
Homepage carousel images.

```sql
CREATE TABLE slider (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  image_url VARCHAR(500) NOT NULL,
  link_url VARCHAR(500),
  caption TEXT,
  order INT DEFAULT 0,
  active BOOLEAN DEFAULT true,
  language ENUM('en','fr') DEFAULT 'en',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_order (order),
  INDEX idx_active (active)
);
```

#### `system_settings`
Application configuration (stored as JSON key-value).

```sql
CREATE TABLE system_settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  `key` VARCHAR(100) UNIQUE NOT NULL,
  value LONGTEXT,
  type ENUM('string','boolean','integer','json','array') DEFAULT 'string',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

**Example Settings**:
```sql
INSERT INTO system_settings (`key`, value, type) VALUES
('site_title', 'Vision Jeunesse Nouvelle', 'string'),
('site_description', 'Empowering youth...', 'string'),
('maintenance_mode', 'false', 'boolean'),
('email_notifications_enabled', 'true', 'boolean'),
('backup_schedule', '{"day":"sunday","time":"02:00"}', 'json');
```

#### `backups`
Backup metadata and logs.

```sql
CREATE TABLE backups (
  id INT AUTO_INCREMENT PRIMARY KEY,
  filename VARCHAR(255) UNIQUE NOT NULL,
  size BIGINT,                         -- Bytes
  backup_type ENUM('database','full','manual') DEFAULT 'database',
  status ENUM('pending','success','failed') DEFAULT 'pending',
  backup_date TIMESTAMP,
  backed_up_by_id VARCHAR(36),
  retention_until DATE,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (backed_up_by_id) REFERENCES profiles(id) ON DELETE SET NULL,
  INDEX idx_backup_date (backup_date),
  INDEX idx_status (status)
);
```

#### `user_preferences`
User-specific settings.

```sql
CREATE TABLE user_preferences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id VARCHAR(36) UNIQUE NOT NULL,
  theme VARCHAR(20) DEFAULT 'light',   -- light/dark
  language VARCHAR(2) DEFAULT 'en',    -- en/fr
  notifications_enabled BOOLEAN DEFAULT true,
  email_digest ENUM('daily','weekly','never') DEFAULT 'weekly',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES profiles(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id)
);
```

---

## Data Migration from Supabase

### Export from Supabase

```bash
# Install pg_dump if not available
# macOS: brew install postgresql
# Linux: sudo apt install postgresql-client

# Export database
pg_dump -h db.xxxxx.supabase.co -U postgres -d postgres > supabase_export.sql
```

### Convert & Import to MySQL

```bash
# Convert PostgreSQL dump to MySQL
# (Use a converter tool or manually adjust)

# Then import:
mysql -u root -p vjn_website < supabase_export_converted.sql
```

### Sample Data for Testing

If you don't have access to Supabase, here's sample data:

```sql
-- Sample users
INSERT INTO profiles (id, email, password_hash, name, role) VALUES
('550e8400-e29b-41d4-a716-446655440000', 'admin@test.org', '$2y$10$Vy2RKf0f0zCvJu2.4RKPhe5p9WQ3VNvH5Z1V2K8c/H5KZrKTGz0Lq', 'Admin User', 'admin');

-- Sample blog posts
INSERT INTO blogs (title, slug, content, status, language) VALUES
('Welcome to VJN', 'welcome-to-vjn', 'This is our first blog post...', 'published', 'en');

-- Sample events
INSERT INTO events (title, slug, description, location, start_date, status, language) VALUES
('Community Meeting', 'community-meeting', 'Join us for a community meeting...', 'Gisenyi', '2026-03-15', 'upcoming', 'en');
```

## Backup & Restore

### Manual Database Backup

```bash
# Backup
mysqldump -u root -p vjn_website > backup_$(date +%Y%m%d_%H%M%S).sql

# Restore
mysql -u root -p vjn_website < backup_20260227_120000.sql
```

### Automated Backups (Linux Cron)

```bash
# Add to crontab: crontab -e
0 2 * * * mysqldump -u root -p'password' vjn_website > /backups/vjn_$(date +\%Y\%m\%d).sql
```

## Performance Optimization

### Indexes (Already in Schema)
- Primary keys on all tables
- Foreign key indexes
- Status/date/slug indexes
- FULLTEXT indexes for search

### Query Optimization Tips
```php
// Use prepared statements (DONE in PDO wrapper)
$stmt = $db->prepare("SELECT * FROM blogs WHERE slug = ?");
$stmt->execute([$slug]);

// Load only needed columns
$stmt = $db->prepare("SELECT id, title, slug FROM blogs LIMIT 10");

// Use pagination
LIMIT 20 OFFSET 0
```

## Connection Testing

```bash
# Test from command line
mysql -h localhost -u root -p vjn_website -e "SELECT 1;"

# Test from PHP
php -r "
  \$db = new PDO('mysql:host=localhost;dbname=vjn_website', 'root', '');
  echo 'Connected!';
  foreach (\$db->query('SHOW TABLES') as \$table) {
    echo \$table[0] . PHP_EOL;
  }
"
```

---

**Status**: Schema complete and ready for data import  
**Next Step**: Populate with sample/real data, then start building page queries
