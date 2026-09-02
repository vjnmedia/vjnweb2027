# Developer Quick Reference

## Building a New Page (5-minute template)

### Step 1: Create the page file

Create `public/pages/[page-name].php`:

```php
<?php
/**
 * Page Title
 */

if (!defined('APP_ROOT')) {
    die('Configuration not loaded.');
}

// Set SEO metadata (optional)
$pageTitle = 'Page Title';
$pageDescription = 'Meta description here';
$pageKeywords = 'keyword1, keyword2';

// Load templates
require_once INCLUDES_DIR . '/header.php';
require_once INCLUDES_DIR . '/navbar.php';

// Get current language
$lang = $_SESSION['language'] ?? 'en';
?>

<!-- Page content here -->
<div class="container py-5">
    <h1><?php echo $pageTitle; ?></h1>
    <p><?php echo $lang === 'fr' ? 'Français text' : 'English text'; ?></p>
</div>

<?php
require_once INCLUDES_DIR . '/footer.php';
?>
```

### Step 2: Router automatically wires it up

The `.htaccess` and `public/index.php` automatically:
- Route `/[page-name]` → `public/pages/[page-name].php`
- Pass ID if URL is `/[page-name]/[id]`
- Route admin pages via role check

**No router config needed!**

---

## Common Patterns

### Get Current Language

```php
$lang = $_SESSION['language'] ?? 'en';

if ($lang === 'fr') {
    echo 'Français';
} else {
    echo 'English';
}
```

### Show Bilingual Text

```php
echo $lang === 'fr' ? 'Français text' : 'English text';

// Or use ternary shorthand (if variable exists):
echo $variable_fr ?? $variable_en;
```

### Generate URL

```php
// To home
url('')

// To page
url('about')

// To page with ID
url('news/5')

// To admin
url('admin/users')

// With query string
currentPath() . '?lang=fr'
```

### Check User Authentication

```php
// Is user logged in?
if (isLoggedIn()) {
    $user = currentUser();
    echo $user['email'];
    echo $user['name'];
    echo $user['role']; // 'admin', 'editor', 'viewer'
}

// Require login (redirect if not logged in)
requireLogin();

// Require specific role
requireAdmin();
requireEditor();
requireRole('admin');

// Check permission
if (canEdit()) {
    echo 'Can edit content';
}

if (isAdmin()) {
    echo 'Is admin';
}
```

### Database Queries

```php
// Get database instance
$db = Database::getInstance();

// Fetch one row
$user = $db->fetchOne('SELECT * FROM profiles WHERE id = ?', [$id]);
echo $user['name'];

// Fetch all rows
$users = $db->fetchAll('SELECT * FROM profiles WHERE role = ? ORDER BY name', ['editor']);
foreach ($users as $user) {
    echo $user['name'];
}

// Fetch single column
$email = $db->fetchColumn('SELECT email FROM profiles WHERE id = ?', [$id]);

// Count rows
$count = $db->count('blogs', ['status' => 'published']);

// Insert
$db->insert('blogs', [
    'title' => 'New Post',
    'slug' => 'new-post',
    'content' => 'Content here',
    'status' => 'published',
]);

// Update
$db->update('blogs', ['status' => 'archived'], ['id' => $id]);

// Delete
$db->delete('blogs', ['id' => $id]);
```

### Display Search Results / List

```php
// Search
$results = $db->fetchAll(
    "SELECT * FROM blogs 
     WHERE title LIKE ? OR content LIKE ? 
     ORDER BY published_at DESC 
     LIMIT 20",
    ['%' . $search . '%', '%' . $search . '%']
);

if (empty($results)) {
    echo '<p>No results found</p>';
} else {
    foreach ($results as $item) {
        echo '<article>';
        echo '  <h3>' . e($item['title']) . '</h3>';
        echo '  <p>' . e($item['excerpt']) . '</p>';
        echo '  <a href="' . url('news/' . $item['id']) . '">Read more</a>';
        echo '</article>';
    }
}
```

### Forms with CSRF Protection

```php
// In your form template:
<form method="POST" action="<?php echo url('api/contact'); ?>">
    <?php echo csrfField(); ?>
    
    <input type="email" name="email" required>
    <textarea name="message"></textarea>
    <button type="submit">Send</button>
</form>

// In your PHP handler:
requireCsrfToken(); // Dies with 403 if token invalid

$email = sanitizeEmail($_POST['email'] ?? '');
$message = sanitizeString($_POST['message'] ?? '');

// Validate
$errors = [];
if (!isValidEmail($email)) {
    $errors['email'] = 'Invalid email';
}
if (empty($message)) {
    $errors['message'] = 'Message required';
}

if (!empty($errors)) {
    // Show errors
    http_response_code(422);
    echo json_encode(['errors' => $errors]);
    exit;
}

// Process...
```

### Output Escaping (SECURITY)

```php
// For HTML content
echo e($variable);
// Equivalent to: echo htmlspecialchars($variable, ENT_QUOTES, 'UTF-8');

// For HTML attributes
echo attr($variable);
// Equivalent to: echo htmlspecialchars($variable, ENT_QUOTES | ENT_HTML5, 'UTF-8');

// For JavaScript context
echo js($variable);
// Equivalent to: echo json_encode($variable);

// NEVER output user input without escaping:
// BAD:  echo $user_input;
// GOOD: echo e($user_input);
```

### File Upload

```php
// In form:
<form method="POST" enctype="multipart/form-data">
    <?php echo csrfField(); ?>
    <input type="file" name="image" accept="image/*" required>
    <button type="submit">Upload</button>
</form>

// In handler:
if (isset($_FILES['image'])) {
    $result = handleImageUpload($_FILES['image'], 'events', [
        'maxSize' => UPLOAD_MAX_SIZE_IMAGE,
        'allowedMimes' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowedExts' => ['jpg', 'jpeg', 'png', 'webp'],
    ]);

    if ($result['success']) {
        echo 'Uploaded: ' . $result['url'];
        $image_url = $result['url'];
    } else {
        echo 'Error: ' . $result['error'];
    }
}
```

### Send Email

```php
require_once INCLUDES_DIR . '/mailer.php';

$result = sendEmail(
    'user@example.com',
    'Welcome to VJN',
    '<h1>Welcome!</h1><p>You have been registered.</p>',
    'Welcome! You have been registered.',
    [
        'cc' => ['admin@vjn.org'],
        'attachments' => ['/path/to/file.pdf'],
    ]
);

if ($result['success']) {
    echo 'Email sent!';
} else {
    echo 'Error: ' . $result['message'];
}
```

### Validation

```php
require_once INCLUDES_DIR . '/validation.php';

// Validate form
$rules = [
    'email' => 'required|email|unique:profiles,email',
    'password' => 'required|min:8|password_strength',
    'name' => 'required|min:2|max:100',
    'age' => 'numeric|range:18,99',
];

$errors = validateForm($_POST, $rules);

if (!empty($errors)) {
    foreach ($errors as $field => $message) {
        echo "<span class='error'>$field: $message</span>";
    }
} else {
    // Form is valid
    $email = sanitizeEmail($_POST['email']);
    // Process...
}
```

### Redirect User

```php
// Redirect to URL
redirect('/');
redirect('/login?redirect=/dashboard');

// With status code
redirect('/login', 301);

// Based on condition
if (!isLoggedIn()) {
    redirect('/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}
```

### Log Activity (Audit Trail)

```php
logActivity(
    'create',           // Action
    'blog',            // Entity type
    'Created: "New Post"'  // Description
);

// Later query:
$logs = $db->fetchAll(
    'SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 50',
    [currentUserId()]
);
```

### Display Bootstrap Alert

```php
// In template:
<div class="alert alert-success" role="alert">
    <?php echo $lang === 'fr' ? 'Succès!' : 'Success!'; ?>
</div>

<div class="alert alert-danger alert-dismissible fade show" role="alert">
    Error message here
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>

// Auto-dismiss after 5 seconds:
<div class="alert alert-info" data-dismiss-auto="true">
    This message disappears in 5 seconds
</div>
```

### Pagination

```php
// Get page from URL
$page = (int)($_GET['page'] ?? 1);
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Query with limit/offset
$items = $db->fetchAll(
    "SELECT * FROM blogs WHERE status = 'published' ORDER BY published_at DESC LIMIT ? OFFSET ?",
    [$perPage, $offset]
);

// Get total count
$total = $db->count('blogs', ['status' => 'published']);
$totalPages = ceil($total / $perPage);

// Render pagination
if ($page > 1) {
    echo '<a href="?page=' . ($page - 1) . '">Previous</a>';
}

for ($i = 1; $i <= $totalPages; $i++) {
    $class = $i === $page ? 'active' : '';
    echo "<a href='?page=$i' class='$class'>$i</a>";
}

if ($page < $totalPages) {
    echo '<a href="?page=' . ($page + 1) . '">Next</a>';
}
```

---

## File Structure for New Features

### Adding a new database entity

1. Add table to `database/schema.sql`
2. Create `repositories/XyzRepository.php` with query methods
3. Create `services/XyzService.php` with business logic
4. Create page(s): `public/pages/xyz.php`, `public/pages/xyz-detail.php`
5. Create admin CRUD: `public/admin/xyz/index.php`, `create.php`, `edit.php`
6. Create API endpoint: `public/api/xyz.php`

### Admin Dashboard CRUD Example

**Admin List Page** (`public/admin/users/index.php`):
```php
<?php
requireAdmin();

$page = (int)($_GET['page'] ?? 1);
$users = $db->fetchAll(
    "SELECT * FROM profiles ORDER BY name LIMIT 20 OFFSET ?",
    [($page - 1) * 20]
);
?>
<!-- Table with users -->
<table class="table">
    <?php foreach ($users as $user) { ?>
        <tr>
            <td><?php echo e($user['name']); ?></td>
            <td><?php echo e($user['email']); ?></td>
            <td>
                <a href="<?php echo url('admin/users/edit/' . $user['id']); ?>">Edit</a>
                <a href="<?php echo url('admin/users/delete/' . $user['id']); ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>
```

**Admin Edit Page** (`public/admin/users/edit.php`):
```php
<?php
requireAdmin();

$id = $segments[0] ?? null;
if (!$id) redirect('/admin/users');

$user = $db->fetchOne('SELECT * FROM profiles WHERE id = ?', [$id]);
if (!$user) redirect('/admin/users');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();
    
    $name = sanitizeString($_POST['name'] ?? '');
    $email = sanitizeEmail($_POST['email'] ?? '');
    
    $db->update('profiles', ['name' => $name, 'email' => $email], ['id' => $id]);
    logActivity('update', 'user', "Updated: $name");
    redirect('/admin/users?success=1');
}
?>
<form method="POST">
    <?php echo csrfField(); ?>
    <input type="text" name="name" value="<?php echo attr($user['name']); ?>" required>
    <input type="email" name="email" value="<?php echo attr($user['email']); ?>" required>
    <button type="submit">Save</button>
</form>
```

---

## Testing Your Code

### Manual Testing Checklist

- [ ] Page loads (no PHP errors)
- [ ] All text renders
- [ ] Language toggle works
- [ ] Forms validate (required fields)
- [ ] Links go to correct pages
- [ ] Mobile responsive (test at 375px width)
- [ ] Database queries work (check logs)
- [ ] Images load correctly

### Security Testing

- [ ] SQL injection attempt: `'); DROP TABLE users; --` (should fail)
- [ ] XSS attempt: `<script>alert('xss')</script>` (should be escaped)
- [ ] CSRF: Remove CSRF token from form (should fail)
- [ ] Auth bypass: Access `/admin` without login (should redirect)
- [ ] File upload: Try uploading .php file (should fail)

### Browser Testing

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (if available)
- Mobile Chrome (Android)
- Mobile Safari (iPhone)

---

## Helpful Code Snippets

### Get current page URL
```php
$currentPath = currentPath(); // Returns: 'news/5' or 'home'
```

### Check if on specific page
```php
if (isPath('about')) {
    echo 'On about page';
}
```

### Generate CSS class for active link
```php
<a class="nav-link <?php echo isPath('about') ? 'active' : ''; ?>" href="...">
```

### Loop through array safely
```php
foreach ($items as $item) {
    echo e($item['name']);
}
```

### Date formatting
```php
echo formatDate($date);           // Feb 27, 2026
echo formatDateTime($timestamp);  // Feb 27, 2026 2:30 PM
echo relativeTime($timestamp);    // 5 minutes ago
```

### Random string generation
```php
$token = randomString(32);
```

### UUID generation
```php
$id = generateUuid();
```

### Slug generation
```php
$slug = slugify($title); // "Hello World" → "hello-world"
```

---

## Debugging Tips

### Enable Debug Mode

Edit `.env`:
```env
APP_DEBUG=true
```

### View Error Log

```bash
tail -f logs/app.log
```

### Dump Variable for Inspection

```php
var_dump($variable);
print_r($array);
dd($value); // Die and dump
```

### Check Database Queries

Enable query logging in `config/database.php`:
```php
// In query() method, add:
error_log("Query: $sql | Params: " . json_encode($params));
```

### Test API Endpoint Locally

```bash
curl -X POST http://localhost/vjn-php/api/contact \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","message":"Hello"}'
```

---

**Happy coding!** 🚀

For questions, refer to:
- `README.md` — Setup & deployment
- `DATABASE.md` — Schema documentation
- `PHASE1_PROGRESS.md` — What's built & what's next
- `.env.example` — Configuration options
