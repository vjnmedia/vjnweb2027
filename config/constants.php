<?php
/**
 * Application Constants & Enumerations
 *
 * Define all fixed values, enums, and application constants here.
 */

// ============================================================================
// USER ROLES
// ============================================================================

const ROLE_ADMIN = 'admin';
const ROLE_EDITOR = 'editor';
const ROLE_VIEWER = 'viewer';

const USER_ROLES = [
    ROLE_ADMIN => 'Administrator (Full Access)',
    ROLE_EDITOR => 'Editor (Content CRUD)',
    ROLE_VIEWER => 'Viewer (Read-Only)',
];

// Valid bcrypt hash of a value nobody holds. Compared against when the supplied
// email matches no account, so that "no such user" and "wrong password" take
// the same amount of time and cannot be told apart by an attacker.
const DUMMY_PASSWORD_HASH = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

// ============================================================================
// BLOG/NEWS STATUSES
// ============================================================================

const BLOG_STATUS_DRAFT = 'Draft';
const BLOG_STATUS_SCHEDULED = 'Scheduled';
const BLOG_STATUS_PUBLISHED = 'Published';
const BLOG_STATUS_ARCHIVED = 'Archived';

const BLOG_STATUSES = [
    BLOG_STATUS_DRAFT => 'Draft',
    BLOG_STATUS_SCHEDULED => 'Scheduled',
    BLOG_STATUS_PUBLISHED => 'Published',
    BLOG_STATUS_ARCHIVED => 'Archived',
];

// ============================================================================
// EVENT STATUSES
// ============================================================================

const EVENT_STATUS_UPCOMING = 'Upcoming';
const EVENT_STATUS_PAST = 'Past';
const EVENT_STATUS_DRAFT = 'Draft';
const EVENT_STATUS_ARCHIVED = 'Archived';

const EVENT_STATUSES = [
    EVENT_STATUS_UPCOMING => 'Upcoming',
    EVENT_STATUS_PAST => 'Past',
    EVENT_STATUS_DRAFT => 'Draft',
    EVENT_STATUS_ARCHIVED => 'Archived',
];

// ============================================================================
// JOB STATUSES
// ============================================================================

const JOB_STATUS_OPEN = 'Open';
const JOB_STATUS_CLOSED = 'Closed';

const JOB_STATUSES = [
    JOB_STATUS_OPEN => 'Open',
    JOB_STATUS_CLOSED => 'Closed',
];

// ============================================================================
// JOB APPLICATION STATUSES
// ============================================================================

const APP_STATUS_PENDING = 'Pending';
const APP_STATUS_REVIEWING = 'Reviewing';
const APP_STATUS_INTERVIEWED = 'Interviewed';
const APP_STATUS_REJECTED = 'Rejected';
const APP_STATUS_HIRED = 'Hired';

const APPLICATION_STATUSES = [
    APP_STATUS_PENDING => 'Pending Review',
    APP_STATUS_REVIEWING => 'Under Review',
    APP_STATUS_INTERVIEWED => 'Interviewed',
    APP_STATUS_REJECTED => 'Rejected',
    APP_STATUS_HIRED => 'Hired',
];

// ============================================================================
// STORY CATEGORIES
// ============================================================================

const STORY_CAT_EDUCATION = 'education';
const STORY_CAT_HEALTH = 'health';
const STORY_CAT_ECONOMIC = 'economic';
const STORY_CAT_PEACE = 'peace';
const STORY_CAT_CULTURE = 'culture';

const STORY_CATEGORIES = [
    STORY_CAT_EDUCATION => 'Education',
    STORY_CAT_HEALTH => 'Health',
    STORY_CAT_ECONOMIC => 'Economic Empowerment',
    STORY_CAT_PEACE => 'Peace & Community',
    STORY_CAT_CULTURE => 'Sports, Culture & Arts',
];

// ============================================================================
// PROGRAM CATEGORIES
// ============================================================================

const PROGRAM_CAT_EDUCATION = 'education';
const PROGRAM_CAT_ECONOMIC = 'economic';
const PROGRAM_CAT_HEALTH = 'health';
const PROGRAM_CAT_PEACE = 'peace';
const PROGRAM_CAT_SPORTS = 'sports';

const PROGRAM_CATEGORIES = [
    PROGRAM_CAT_EDUCATION => 'Education',
    PROGRAM_CAT_ECONOMIC => 'Economic Empowerment',
    PROGRAM_CAT_HEALTH => 'Health',
    PROGRAM_CAT_PEACE => 'Peace & Community',
    PROGRAM_CAT_SPORTS => 'Sports, Culture & Arts',
];

// ============================================================================
// DONATION TYPES
// ============================================================================

const DONATION_ONE_TIME = 'one_time';
const DONATION_MONTHLY = 'monthly';
const DONATION_QUARTERLY = 'quarterly';
const DONATION_YEARLY = 'yearly';

const DONATION_TYPES = [
    DONATION_ONE_TIME => 'One-Time Donation',
    DONATION_MONTHLY => 'Monthly Donation',
    DONATION_QUARTERLY => 'Quarterly Donation',
    DONATION_YEARLY => 'Yearly Donation',
];

// ============================================================================
// DONATION PROGRAM DESIGNATIONS
// ============================================================================

const DONATION_GENERAL = 'general';
const DONATION_EDUCATION = 'education';
const DONATION_HEALTH = 'health';
const DONATION_PEACE = 'peace';
const DONATION_SPORTS = 'sports';
const DONATION_ECONOMIC = 'economic';
const DONATION_CULTURE = 'culture';

const DONATION_DESIGNATIONS = [
    DONATION_GENERAL => 'General Fund',
    DONATION_EDUCATION => 'Education Program',
    DONATION_HEALTH => 'Health Program',
    DONATION_PEACE => 'Peace & Community',
    DONATION_SPORTS => 'Sports, Culture & Arts',
    DONATION_ECONOMIC => 'Economic Empowerment',
    DONATION_CULTURE => 'Cultural Programs',
];

// ============================================================================
// PAYMENT METHODS
// ============================================================================

const PAYMENT_PAYPAL = 'paypal';
const PAYMENT_MTN_MOMO = 'mtn_momo';
const PAYMENT_AIRTEL_MONEY = 'airtel_money';
const PAYMENT_BANK_TRANSFER = 'bank_transfer';

const PAYMENT_METHODS = [
    PAYMENT_PAYPAL => 'PayPal',
    PAYMENT_MTN_MOMO => 'MTN Mobile Money',
    PAYMENT_AIRTEL_MONEY => 'Airtel Money',
    PAYMENT_BANK_TRANSFER => 'Bank Transfer',
];

// ============================================================================
// PAYMENT STATUSES
// ============================================================================

const PAYMENT_PENDING = 'pending';
const PAYMENT_COMPLETED = 'completed';
const PAYMENT_FAILED = 'failed';
const PAYMENT_REFUNDED = 'refunded';

const PAYMENT_STATUSES = [
    PAYMENT_PENDING => 'Pending',
    PAYMENT_COMPLETED => 'Completed',
    PAYMENT_FAILED => 'Failed',
    PAYMENT_REFUNDED => 'Refunded',
];

// ============================================================================
// BACKUP TYPES
// ============================================================================

const BACKUP_FULL = 'full';
const BACKUP_PARTIAL = 'partial';

const BACKUP_TYPES = [
    BACKUP_FULL => 'Full Database Backup',
    BACKUP_PARTIAL => 'Partial Backup',
];

// ============================================================================
// BACKUP STATUSES
// ============================================================================

const BACKUP_COMPLETED = 'completed';
const BACKUP_FAILED = 'failed';
const BACKUP_IN_PROGRESS = 'in_progress';

const BACKUP_STATUSES = [
    BACKUP_COMPLETED => 'Completed',
    BACKUP_FAILED => 'Failed',
    BACKUP_IN_PROGRESS => 'In Progress',
];

// ============================================================================
// LANGUAGES
// ============================================================================

const LANG_EN = 'en';
const LANG_FR = 'fr';

const LANGUAGES = [
    LANG_EN => 'English',
    LANG_FR => 'Français',
];

// ============================================================================
// PAGINATION
// ============================================================================

const ITEMS_PER_PAGE_DEFAULT = 20;
const ITEMS_PER_PAGE_NEWS = 10;
const ITEMS_PER_PAGE_EVENTS = 15;
const ITEMS_PER_PAGE_ADMIN = 20;

// ============================================================================
// FILE UPLOAD LIMITS
// ============================================================================

const UPLOAD_MAX_SIZE_IMAGE = 5242880; // 5MB
const UPLOAD_MAX_SIZE_PDF = 20971520; // 20MB
const UPLOAD_MAX_SIZE_RESUME = 5242880; // 5MB

const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
const ALLOWED_IMAGE_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
const ALLOWED_DOC_EXT = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

// ============================================================================
// REGEX PATTERNS
// ============================================================================

const REGEX_EMAIL = '/^[^\s@]+@[^\s@]+\.[^\s@]+$/';
const REGEX_PHONE = '/^[\d\s\+\-\(\)]{7,}$/';
const REGEX_URL = '/^https?:\/\/.+/';
const REGEX_SLUG = '/^[a-z0-9\-]+$/';

// ============================================================================
// EMAIL TEMPLATES
// ============================================================================

const EMAIL_TEMPLATE_WELCOME = 'welcome';
const EMAIL_TEMPLATE_PASSWORD_RESET = 'password-reset';
const EMAIL_TEMPLATE_CONTACT_CONFIRMATION = 'contact-confirmation';
const EMAIL_TEMPLATE_VOLUNTEER_CONFIRMATION = 'volunteer-confirmation';
const EMAIL_TEMPLATE_CAREER_CONFIRMATION = 'career-confirmation';
const EMAIL_TEMPLATE_DONATION_RECEIPT = 'donation-receipt';

// ============================================================================
// ACTIVITY LOG ACTIONS
// ============================================================================

const ACTION_LOGIN = 'login';
const ACTION_LOGOUT = 'logout';
const ACTION_CREATE = 'create';
const ACTION_UPDATE = 'update';
const ACTION_DELETE = 'delete';
const ACTION_PUBLISH = 'publish';
const ACTION_ARCHIVE = 'archive';
const ACTION_BACKUP = 'backup';
const ACTION_RESTORE = 'restore';
const ACTION_EXPORT = 'export';
