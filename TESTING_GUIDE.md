# Testing Guide — Login & Database

## 🚀 Quick Start

### Step 1: Seed Database with Test Data

Run the seed script to create test users and sample data:

```bash
php database/seed.php
```

**Output:**
```
ℹ Testing database connection...
✓ Database connection successful
ℹ Creating test users...
✓ Created user: admin@vjn.org (Role: admin)
✓ Created user: editor@vjn.org (Role: editor)
✓ Created user: viewer@vjn.org (Role: viewer)
ℹ Creating sample blog posts...
✓ Created blog: Breaking Barriers: 100 Scholarships Awarded
...
```

### Step 2: Test Login

Navigate to: `http://localhost/vjn-php/login`

**Test Credentials:**

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@vjn.org | Admin@123 |
| Editor | editor@vjn.org | Editor@123 |
| Viewer | viewer@vjn.org | Viewer@123 |

### Step 3: Access Admin Dashboard

After logging in, visit: `http://localhost/vjn-php/admin`

You should see:
- ✅ Dashboard with stats (users, articles, events, donations)
- ✅ Quick access menu for Blog, Users, Events, Donations
- ✅ Recent activity log
- ✅ Role-based access control (Admin sees all, Editor sees fewer options)

---

## 🧪 Test Scenarios

### Scenario 1: Admin Login & Dashboard Access
1. Login with `admin@vjn.org` / `Admin@123`
2. Verify dashboard loads
3. Verify all management sections are accessible
4. Logout from profile dropdown
5. Verify session clears and redirect to login

**Expected:** ✅ All admin features available

### Scenario 2: Editor Login with Limited Access
1. Login with `editor@vjn.org` / `Editor@123`
2. Try to access `/admin/users` (admin-only)
3. Verify access denied or redirect
4. Verify blog management IS accessible

**Expected:** ✅ Editor can manage content, cannot manage users

### Scenario 3: Password Reset Flow
1. Click "Forgot your password?" on login page
2. Enter email: `admin@vjn.org`
3. Verify success message
4. Click reset link (in future: send via email)
5. Set new password
6. Login with new password

**Expected:** ✅ Password reset works end-to-end

### Scenario 4: Database Queries
1. Login with admin credentials
2. Visit `/admin/blog`
3. Verify blog list loads from database (not hardcoded)
4. Search for "Barriers"
5. Verify results from database

**Expected:** ✅ Data loads from MySQL, not sample data

---

## 📊 Database Status Check

Run this to verify database connection:

```bash
mysql -u root -p vjn_website -e "SELECT COUNT(*) as users FROM profiles; SELECT COUNT(*) as blogs FROM blogs; SELECT COUNT(*) as events FROM events;"
```

Expected output:
```
+-------+
| users |
+-------+
|     3 |
+-------+

+-------+
| blogs |
+-------+
|     2 |
+-------+

+-------+
| events|
+-------+
|     2 |
+-------+
```

---

## 🔒 Security Tests

### Test CSRF Protection
1. Login to admin
2. Open browser DevTools → Network
3. Try to submit any form
4. Verify CSRF token is included in POST request

### Test SQL Injection Prevention
1. On blog search, try entering: `' OR '1'='1`
2. Verify no error and search returns no results (safe prepared statement)

### Test Session Security
1. Login successfully
2. Check cookies (DevTools → Storage → Cookies)
3. Verify PHPSESSID is HttpOnly and Secure flags
4. Try manual session ID theft (impossible if HttpOnly set)

---

## 📝 Repository Usage in Pages

The repositories are automatically loaded. Use them in your pages:

```php
// In any page
$newsRepo = new NewsRepository();
$blogs = $newsRepo->getPublished($page, 10);
$total = $newsRepo->getPublishedCount();

$eventRepo = new EventRepository();
$upcoming = $eventRepo->getUpcoming();

$donationRepo = new DonationRepository();
$totalRaised = $donationRepo->getTotalAmount();
```

---

## 🚨 Troubleshooting

### "Database connection failed"
- Verify MySQL is running: `mysql -u root -p`
- Check `.env` file has correct DB_HOST, DB_NAME, DB_USER, DB_PASS
- Run: `mysql -u root -p vjn_website -e "SELECT 1;"`

### "Table doesn't exist"
- Verify schema imported: `mysql -u root -p vjn_website < database/schema.sql`
- Check tables: `SHOW TABLES;` in MySQL

### "Login always fails"
- Verify test users exist: `SELECT email, role FROM profiles;`
- Check password hashing works: `php -r "echo password_hash('test', PASSWORD_BCRYPT);"`

### "Admin dashboard shows 404"
- Verify `.htaccess` is in place
- Check `mod_rewrite` enabled: `apache2ctl -M | grep rewrite`
- Verify router in `public/index.php` has admin route

---

## ✅ Completion Checklist

- [ ] Database seed script runs successfully
- [ ] Test user accounts created
- [ ] Can login with admin@vjn.org
- [ ] Admin dashboard loads
- [ ] Blog list shows database data (not hardcoded)
- [ ] CSRF token appears in forms
- [ ] Password reset flow works
- [ ] Session clears on logout
- [ ] Editor role has limited access
- [ ] SQL injection attempts fail safely

---

**Everything working?** You're ready for production! Next step: wire up email notifications and payment processing.
