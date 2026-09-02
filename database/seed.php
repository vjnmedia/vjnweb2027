<?php
/**
 * Database Seed Script
 *
 * Creates test data for development and testing
 * Run once: php database/seed.php
 */

// Setup paths
define('APP_ROOT', dirname(dirname(__FILE__)));
define('CONFIG_DIR', APP_ROOT . '/config');

// Load config
require_once CONFIG_DIR . '/config.php';

// Colors for CLI output
$colors = [
    'reset' => "\033[0m",
    'success' => "\033[92m",
    'error' => "\033[91m",
    'info' => "\033[94m",
];

function log_info($msg) {
    global $colors;
    echo $colors['info'] . "ℹ " . $msg . $colors['reset'] . "\n";
}

function log_success($msg) {
    global $colors;
    echo $colors['success'] . "✓ " . $msg . $colors['reset'] . "\n";
}

function log_error($msg) {
    global $colors;
    echo $colors['error'] . "✗ " . $msg . $colors['reset'] . "\n";
}

try {
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "Database Seeding Script\n";
    echo str_repeat("=", 60) . "\n\n";

    // Test database connection
    log_info("Testing database connection...");
    Database::getInstance();
    log_success("Database connection successful");

    // Clear existing data (optional)
    log_info("Preparing database...");

    // Create test users
    log_info("Creating test users...");

    $users = [
        [
            'id' => generateUuid(),
            'email' => 'admin@vjn.org',
            'password_hash' => password_hash('Admin@123', PASSWORD_BCRYPT),
            'name' => 'Administrator',
            'role' => ROLE_ADMIN,
        ],
        [
            'id' => generateUuid(),
            'email' => 'editor@vjn.org',
            'password_hash' => password_hash('Editor@123', PASSWORD_BCRYPT),
            'name' => 'Editor User',
            'role' => ROLE_EDITOR,
        ],
        [
            'id' => generateUuid(),
            'email' => 'viewer@vjn.org',
            'password_hash' => password_hash('Viewer@123', PASSWORD_BCRYPT),
            'name' => 'Viewer User',
            'role' => ROLE_VIEWER,
        ],
    ];

    foreach ($users as $user) {
        try {
            Database::insert('profiles', $user);
            log_success("Created user: {$user['email']} (Role: {$user['role']})");
        } catch (Exception $e) {
            log_error("Failed to create user {$user['email']}: " . $e->getMessage());
        }
    }

    // Create sample blogs
    log_info("Creating sample blog posts...");

    $blogs = [
        [
            'id' => 1,
            'title' => 'Breaking Barriers: 100 Scholarships Awarded',
            'slug' => 'breaking-barriers-100-scholarships',
            'subtitle' => 'VJN announces scholarship awards',
            'content' => 'Vision Jeunesse Nouvelle is thrilled to announce the award of 100 scholarships...',
            'excerpt' => 'VJN announces the award of 100 scholarships to deserving students across Rwanda.',
            'image_url' => '/assets/images/news-1.jpg',
            'author' => 'John Doe',
            'category' => 'Education',
            'tags' => json_encode(['education', 'scholarships', 'youth']),
            'status' => 'published',
            'language' => 'en',
            'publish_date' => date('Y-m-d H:i:s', strtotime('2026-02-15')),
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'id' => 2,
            'title' => 'Youth Entrepreneurship Program Launches in Gisenyi',
            'slug' => 'youth-entrepreneurship-gisenyi',
            'subtitle' => 'New initiative to support young entrepreneurs',
            'content' => 'VJN launches an exciting new entrepreneurship program in Gisenyi...',
            'excerpt' => 'A new initiative to support young entrepreneurs with training and startup capital.',
            'image_url' => '/assets/images/news-2.jpg',
            'author' => 'Jane Smith',
            'category' => 'Economic',
            'tags' => json_encode(['entrepreneurship', 'economic', 'youth']),
            'status' => 'published',
            'language' => 'en',
            'publish_date' => date('Y-m-d H:i:s', strtotime('2026-02-10')),
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];

    foreach ($blogs as $blog) {
        try {
            Database::insert('blogs', $blog);
            log_success("Created blog: {$blog['title']}");
        } catch (Exception $e) {
            log_error("Failed to create blog: " . $e->getMessage());
        }
    }

    // Create sample events
    log_info("Creating sample events...");

    $events = [
        [
            'title' => 'Youth Leadership Summit 2026',
            'slug' => 'youth-leadership-summit-2026',
            'description' => 'Join 500+ youth leaders for a transformative summit...',
            'location' => 'Kigali Convention Center',
            'event_date' => date('Y-m-d', strtotime('2026-03-15')),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'status' => 'upcoming',
            'lang' => 'en',
        ],
        [
            'title' => 'Skills Training Workshop',
            'slug' => 'skills-training-workshop',
            'description' => 'Learn digital marketing, coding, and business skills...',
            'location' => 'Gisenyi Training Center',
            'event_date' => date('Y-m-d', strtotime('2026-03-20')),
            'start_time' => '10:00:00',
            'end_time' => '16:00:00',
            'status' => 'upcoming',
            'lang' => 'en',
        ],
    ];

    foreach ($events as $event) {
        try {
            Database::insert('events', $event);
            log_success("Created event: {$event['title']}");
        } catch (Exception $e) {
            log_error("Failed to create event: " . $e->getMessage());
        }
    }

    // Create sample donations
    log_info("Creating sample donations...");

    $donations = [
        [
            'id' => generateUuid(),
            'donor_name' => 'Jane Doe',
            'donor_email' => 'jane.doe@example.com',
            'donor_phone' => '+250784847219',
            'amount' => 150.00,
            'currency' => 'USD',
            'type' => 'one_time',
            'designation' => 'general',
            'payment_method' => 'paypal',
            'status' => 'completed',
            'transaction_id' => 'PP-TXN-001',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'id' => generateUuid(),
            'donor_name' => 'John Smith',
            'donor_email' => 'john.smith@example.com',
            'donor_phone' => '+250784847220',
            'amount' => 50.00,
            'currency' => 'USD',
            'type' => 'one_time',
            'designation' => 'education',
            'payment_method' => 'mtn_momo',
            'status' => 'completed',
            'transaction_id' => 'MTN-TXN-001',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ];

    foreach ($donations as $donation) {
        try {
            Database::insert('donations', $donation);
            log_success("Created donation: {$donation['donor_name']} - {$donation['amount']} {$donation['currency']}");
        } catch (Exception $e) {
            log_error("Failed to create donation: " . $e->getMessage());
        }
    }

    echo "\n" . str_repeat("=", 60) . "\n";
    echo "Database Seeding Complete!\n";
    echo str_repeat("=", 60) . "\n\n";

    echo "Test Credentials:\n";
    echo "Admin User: admin@vjn.org / Admin@123\n";
    echo "Editor User: editor@vjn.org / Editor@123\n";
    echo "Viewer User: viewer@vjn.org / Viewer@123\n\n";

} catch (Exception $e) {
    log_error("Fatal error: " . $e->getMessage());
    exit(1);
}
