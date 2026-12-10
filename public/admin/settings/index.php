<?php
/**
 * Admin - Comprehensive Website Settings & CMS Configuration Center
 * Vision Jeunesse Nouvelle (VJN)
 *
 * Central configuration area for General, Branding, Colors, Contact, Social Media,
 * SEO, Homepage, Navigation, Footer, Email/SMTP, Media, Content Modules, Security,
 * System Diagnostics, Maintenance Mode, and Database Backups.
 */

declare(strict_types=1);

if (!defined('APP_ROOT')) die('Configuration not loaded.');

// Security: Require Administrator privileges
requireAdmin();

$currentUser = currentUser();
$lang = $_SESSION['language'] ?? 'en';
$pageTitle = 'Website Settings | VJN Admin';
$breadcrumbTitle = 'Settings';
$activeNav = 'settings';

$flashMessage = '';
$flashType = 'success';
$activeTab = $_GET['tab'] ?? 'general';

// ============================================================================
// HANDLE SECURE BACKUP DOWNLOAD (GET action)
// ============================================================================
if (isset($_GET['download_backup'])) {
    $filename = basename($_GET['download_backup']);
    $backupPath = APP_ROOT . '/uploads/backups/' . $filename;

    if (file_exists($backupPath) && str_ends_with($filename, '.sql')) {
        logActivity('download', 'backup', "Downloaded database backup: {$filename}");
        header('Content-Description: File Transfer');
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($backupPath));
        readfile($backupPath);
        exit;
    } else {
        $flashMessage = "Requested backup file not found.";
        $flashType = 'danger';
    }
}

// ============================================================================
// HANDLE POST ACTIONS
// ============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF verification
    if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
        $flashMessage = "Security token expired or invalid. Please refresh the page and try again.";
        $flashType = 'danger';
    } else {
        $action = $_POST['action'] ?? 'save_settings';
        $submittedTab = $_POST['tab'] ?? 'general';
        $activeTab = $submittedTab;

        switch ($action) {
            // ----------------------------------------------------------------
            // 1. SAVE GENERAL SETTINGS
            // ----------------------------------------------------------------
            case 'save_general':
                $settings = [
                    'organization_name'        => trim($_POST['organization_name'] ?? 'Vision Jeunesse Nouvelle'),
                    'organization_short_name'  => trim($_POST['organization_short_name'] ?? 'VJN'),
                    'organization_tagline'     => trim($_POST['organization_tagline'] ?? ''),
                    'organization_tagline_fr'  => trim($_POST['organization_tagline_fr'] ?? ''),
                    'organization_description' => trim($_POST['organization_description'] ?? ''),
                    'organization_description_fr' => trim($_POST['organization_description_fr'] ?? ''),
                    'organization_founded_year'=> trim($_POST['organization_founded_year'] ?? '2002'),
                    'site_url'                 => rtrim(trim($_POST['site_url'] ?? SITE_URL), '/'),
                    'timezone'                 => trim($_POST['timezone'] ?? 'Africa/Kigali'),
                    'default_language'         => in_array($_POST['default_language'] ?? 'en', ['en', 'fr']) ? $_POST['default_language'] : 'en',
                    'date_format'              => trim($_POST['date_format'] ?? 'M d, Y'),
                    'time_format'              => trim($_POST['time_format'] ?? 'H:i'),
                ];
                if (SettingRepository::setMultiple($settings, 'general', currentUserId())) {
                    $flashMessage = "General settings updated successfully.";
                } else {
                    $flashMessage = "Error saving general settings.";
                    $flashType = 'danger';
                }
                break;

            // ----------------------------------------------------------------
            // 2. SAVE BRANDING, LOGOS, COLORS & TYPOGRAPHY
            // ----------------------------------------------------------------
            case 'save_branding':
                $settings = [
                    'brand_primary_color'   => trim($_POST['brand_primary_color'] ?? '#0d47a1'),
                    'brand_secondary_color' => trim($_POST['brand_secondary_color'] ?? '#00695c'),
                    'brand_accent_color'    => trim($_POST['brand_accent_color'] ?? '#f59e0b'),
                    'brand_text_color'      => trim($_POST['brand_text_color'] ?? '#1e293b'),
                    'brand_heading_color'   => trim($_POST['brand_heading_color'] ?? '#0f172a'),
                    'brand_bg_color'        => trim($_POST['brand_bg_color'] ?? '#ffffff'),
                    'font_heading'          => trim($_POST['font_heading'] ?? 'Poppins'),
                    'font_body'             => trim($_POST['font_body'] ?? 'Inter'),
                ];

                // Direct file uploads for logos & icons
                $uploadFields = [
                    'primary_logo_file'   => 'primary_logo',
                    'light_logo_file'     => 'light_logo',
                    'footer_logo_file'    => 'footer_logo',
                    'favicon_file'        => 'favicon',
                    'apple_touch_icon_file' => 'apple_touch_icon',
                    'default_og_image_file' => 'default_og_image',
                ];

                foreach ($uploadFields as $fileInput => $settingKey) {
                    if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === UPLOAD_ERR_OK) {
                        $uploadResult = uploadFile($_FILES[$fileInput], 'images', ALLOWED_IMAGE_TYPES, 5242880);
                        if ($uploadResult['success']) {
                            $settings[$settingKey] = 'uploads/images/' . $uploadResult['filename'];
                        } else {
                            $flashMessage = "Upload error for {$settingKey}: " . $uploadResult['error'];
                            $flashType = 'warning';
                        }
                    } elseif (!empty($_POST[$settingKey . '_path'])) {
                        // Preserved or manual text path
                        $settings[$settingKey] = trim($_POST[$settingKey . '_path']);
                    }
                }

                if (SettingRepository::setMultiple($settings, 'branding', currentUserId())) {
                    $flashMessage = "Branding, logos, and color theme updated successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 3. SAVE CONTACT SETTINGS
            // ----------------------------------------------------------------
            case 'save_contact':
                $settings = [
                    'contact_address'          => trim($_POST['contact_address'] ?? ''),
                    'contact_city'             => trim($_POST['contact_city'] ?? 'Gisenyi'),
                    'contact_district'         => trim($_POST['contact_district'] ?? 'Rubavu'),
                    'contact_province'         => trim($_POST['contact_province'] ?? 'Western Province'),
                    'contact_country'          => trim($_POST['contact_country'] ?? 'Rwanda'),
                    'contact_phone'            => trim($_POST['contact_phone'] ?? ''),
                    'contact_phone_secondary'  => trim($_POST['contact_phone_secondary'] ?? ''),
                    'contact_phone_reception'   => trim($_POST['contact_phone_reception'] ?? ''),
                    'contact_phone_secretariat' => trim($_POST['contact_phone_secretariat'] ?? ''),
                    'contact_hours'             => trim($_POST['contact_hours'] ?? ''),
                    'contact_hours_fr'          => trim($_POST['contact_hours_fr'] ?? ''),
                    'contact_email'            => trim($_POST['contact_email'] ?? ''),
                    'contact_email_general'    => trim($_POST['contact_email_general'] ?? ''),
                    'contact_email_inquiries'  => trim($_POST['contact_email_inquiries'] ?? ''),
                    'contact_email_donations'  => trim($_POST['contact_email_donations'] ?? ''),
                    'contact_phone_donations'  => trim($_POST['contact_phone_donations'] ?? ''),
                    'contact_map_url'          => trim($_POST['contact_map_url'] ?? ''),
                    'contact_latitude'         => trim($_POST['contact_latitude'] ?? ''),
                    'contact_longitude'        => trim($_POST['contact_longitude'] ?? ''),
                ];
                if (SettingRepository::setMultiple($settings, 'contact', currentUserId())) {
                    $flashMessage = "Contact information updated successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 4. SAVE SOCIAL MEDIA LINKS & X INTEGRATION SETTINGS
            // ----------------------------------------------------------------
            case 'save_social':
                if (isset($_POST['social_links']) && is_array($_POST['social_links'])) {
                    foreach ($_POST['social_links'] as $id => $data) {
                        $id = (int)$id;
                        $url = trim($data['url'] ?? '');
                        $icon = trim($data['icon'] ?? 'bi-link-45deg');
                        $order = (int)($data['display_order'] ?? 0);
                        $isActive = isset($data['is_active']) ? 1 : 0;

                        Database::query(
                            "UPDATE social_links SET url = ?, icon = ?, display_order = ?, is_active = ?, updated_at = NOW() WHERE id = ?",
                            [$url, $icon, $order, $isActive, $id]
                        );
                    }
                }

                // Save X specific settings
                $xSettings = [
                    'social_x_url'     => trim($_POST['social_x_url'] ?? 'https://x.com/visionjeunesse2'),
                    'social_x_handle'  => trim(ltrim($_POST['social_x_handle'] ?? 'visionjeunesse2', '@')),
                    'x_fetch_count'    => in_array((int)($_POST['x_fetch_count'] ?? 20), [10, 20, 50], true) ? (int)$_POST['x_fetch_count'] : 20,
                    'x_sync_interval'  => max(30, (int)($_POST['x_sync_interval'] ?? 60)),
                ];

                // Only update Bearer Token if a new non-empty token is provided
                $submittedToken = trim($_POST['x_bearer_token'] ?? '');
                if (!empty($submittedToken) && strpos($submittedToken, '•••') === false) {
                    $xSettings['x_bearer_token'] = $submittedToken;
                }

                SettingRepository::setMultiple($xSettings, 'social', currentUserId());
                logActivity('update', 'social_links', "Updated social media channels and X discovery configuration");
                $flashMessage = "Social media channels and X (Twitter) discovery configuration saved successfully.";
                break;

            // ----------------------------------------------------------------
            // 5. SAVE SEO & ANALYTICS SETTINGS
            // ----------------------------------------------------------------
            case 'save_seo':
                $settings = [
                    'seo_site_title'                      => trim($_POST['seo_site_title'] ?? ''),
                    'seo_default_description'             => trim($_POST['seo_default_description'] ?? ''),
                    'seo_default_keywords'                => trim($_POST['seo_default_keywords'] ?? ''),
                    'seo_og_title'                        => trim($_POST['seo_og_title'] ?? ''),
                    'seo_og_description'                  => trim($_POST['seo_og_description'] ?? ''),
                    'seo_canonical_base_url'              => trim($_POST['seo_canonical_base_url'] ?? ''),
                    'seo_robots'                          => trim($_POST['seo_robots'] ?? 'index, follow'),
                    'analytics_google_id'                 => trim($_POST['analytics_google_id'] ?? ''),
                    'analytics_gtm_id'                    => trim($_POST['analytics_gtm_id'] ?? ''),
                    'search_console_google_verification'  => trim($_POST['search_console_google_verification'] ?? ''),
                    'search_console_bing_verification'    => trim($_POST['search_console_bing_verification'] ?? ''),
                ];
                if (SettingRepository::setMultiple($settings, 'seo', currentUserId())) {
                    $flashMessage = "Global SEO and Analytics preferences updated successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 6. SAVE HOMEPAGE & HERO SLIDER SETTINGS
            // ----------------------------------------------------------------
            case 'save_homepage':
                $settings = [
                    'homepage_hero_enabled'     => isset($_POST['homepage_hero_enabled']) ? 1 : 0,
                    'homepage_stats_enabled'    => isset($_POST['homepage_stats_enabled']) ? 1 : 0,
                    'homepage_partners_enabled' => isset($_POST['homepage_partners_enabled']) ? 1 : 0,
                    'homepage_events_enabled'   => isset($_POST['homepage_events_enabled']) ? 1 : 0,
                    'homepage_news_enabled'     => isset($_POST['homepage_news_enabled']) ? 1 : 0,
                    'homepage_programs_count'   => max(1, (int)($_POST['homepage_programs_count'] ?? 5)),
                    'homepage_news_count'       => max(1, (int)($_POST['homepage_news_count'] ?? 3)),
                    'homepage_events_count'     => max(1, (int)($_POST['homepage_events_count'] ?? 3)),
                    'homepage_staff_count'      => max(1, (int)($_POST['homepage_staff_count'] ?? 6)),
                    'homepage_partners_count'   => max(1, (int)($_POST['homepage_partners_count'] ?? 10)),
                    'hero_autoplay'             => isset($_POST['hero_autoplay']) ? 1 : 0,
                    'hero_slide_duration'       => max(2000, (int)($_POST['hero_slide_duration'] ?? 6000)),
                    'hero_show_navigation'      => isset($_POST['hero_show_navigation']) ? 1 : 0,
                    'hero_show_progress'        => isset($_POST['hero_show_progress']) ? 1 : 0,
                    'hero_show_cta'             => isset($_POST['hero_show_cta']) ? 1 : 0,
                    'hero_animation_style'      => in_array($_POST['hero_animation_style'] ?? 'fade', ['fade', 'slide']) ? $_POST['hero_animation_style'] : 'fade',
                ];
                if (SettingRepository::setMultiple($settings, 'homepage', currentUserId())) {
                    $flashMessage = "Homepage and Hero Slider presentation settings saved.";
                }
                break;

            // ----------------------------------------------------------------
            // 7. SAVE FOOTER SETTINGS
            // ----------------------------------------------------------------
            case 'save_footer':
                $settings = [
                    'footer_tagline'             => trim($_POST['footer_tagline'] ?? ''),
                    'footer_tagline_fr'          => trim($_POST['footer_tagline_fr'] ?? ''),
                    'footer_since_text'          => trim($_POST['footer_since_text'] ?? 'Serving Rwandan youth since 2002'),
                    'footer_since_text_fr'       => trim($_POST['footer_since_text_fr'] ?? 'Au service de la jeunesse depuis 2002'),
                    'footer_copyright_template'  => trim($_POST['footer_copyright_template'] ?? '© {year} Vision Jeunesse Nouvelle. All rights reserved.'),
                    'footer_copyright_template_fr'=> trim($_POST['footer_copyright_template_fr'] ?? '© {year} Vision Jeunesse Nouvelle. Tous droits réservés.'),
                    'footer_show_programs'       => isset($_POST['footer_show_programs']) ? 1 : 0,
                    'footer_show_quick_links'    => isset($_POST['footer_show_quick_links']) ? 1 : 0,
                    'footer_show_contact'        => isset($_POST['footer_show_contact']) ? 1 : 0,
                    'footer_show_social'         => isset($_POST['footer_show_social']) ? 1 : 0,
                    'footer_show_back_to_top'    => isset($_POST['footer_show_back_to_top']) ? 1 : 0,
                ];
                if (SettingRepository::setMultiple($settings, 'footer', currentUserId())) {
                    $flashMessage = "Footer configuration saved successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 8. SAVE EMAIL & SMTP SETTINGS
            // ----------------------------------------------------------------
            case 'save_email':
                // Team notification recipients: one or more addresses separated by commas
                $recipientList = [];
                foreach (preg_split('/[\s,;]+/', (string)($_POST['contact_form_recipient'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $addr) {
                    if (filter_var($addr, FILTER_VALIDATE_EMAIL)) {
                        $recipientList[] = $addr;
                    }
                }

                $settings = [
                    'mail_from_name'                  => trim($_POST['mail_from_name'] ?? 'Vision Jeunesse Nouvelle'),
                    'mail_from_email'                 => trim($_POST['mail_from_email'] ?? ''),
                    'mail_reply_to'                   => trim($_POST['mail_reply_to'] ?? ''),
                    'smtp_host'                       => trim($_POST['smtp_host'] ?? 'localhost'),
                    'smtp_port'                       => (int)($_POST['smtp_port'] ?? 587),
                    'smtp_encryption'                 => in_array($_POST['smtp_encryption'] ?? 'tls', ['tls', 'ssl', 'none']) ? $_POST['smtp_encryption'] : 'tls',
                    'smtp_username'                   => trim($_POST['smtp_username'] ?? ''),
                    'contact_form_recipient'          => implode(', ', array_unique($recipientList)),
                    'contact_form_auto_reply'         => isset($_POST['contact_form_auto_reply']) ? 1 : 0,
                    'contact_form_auto_reply_subject' => trim($_POST['contact_form_auto_reply_subject'] ?? ''),
                    'contact_form_success_message'    => trim($_POST['contact_form_success_message'] ?? ''),
                ];

                // Only update password if a new one was typed (not blank and not masked placeholder)
                $passwordInput = trim($_POST['smtp_password'] ?? '');
                if (!empty($passwordInput) && $passwordInput !== '••••••••' && $passwordInput !== '********') {
                    $settings['smtp_password'] = $passwordInput;
                }

                if (SettingRepository::setMultiple($settings, 'email', currentUserId())) {
                    $flashMessage = "Email and SMTP configuration updated successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 9. TEST SMTP EMAIL
            // ----------------------------------------------------------------
            case 'test_smtp_email':
                $testRecipient = trim($_POST['test_recipient_email'] ?? '');
                if (isValidEmail($testRecipient)) {
                    require_once INCLUDES_DIR . '/mailer.php';
                    $subject = "VJN SMTP Test Email - " . date('Y-m-d H:i:s');
                    $html = emailLayout('en', 'SMTP test successful',
                        emailP('This test email confirms that the SMTP mail server settings configured in the VJN Settings Center are working.')
                        . emailP('<span style="font-size:12px; color:#64748b;">Sent on ' . e(date('r')) . ' to ' . e($testRecipient) . '.</span>'));
                    $result = sendEmail($testRecipient, $subject, $html);
                    if ($result['success']) {
                        $flashMessage = "Test email sent successfully to {$testRecipient}!";
                    } else {
                        $flashMessage = "SMTP Test Failed: " . ($result['message'] ?? 'Could not connect to SMTP server.');
                        $flashType = 'danger';
                    }
                } else {
                    $flashMessage = "Please enter a valid email address for the SMTP test.";
                    $flashType = 'warning';
                }
                break;

            // ----------------------------------------------------------------
            // 10. SAVE CONTENT MODULES (News, Publications, Staff, Donations)
            // ----------------------------------------------------------------
            case 'save_content':
                $settings = [
                    'news_per_page'                  => max(1, (int)($_POST['news_per_page'] ?? 9)),
                    'news_show_author'               => isset($_POST['news_show_author']) ? 1 : 0,
                    'news_show_date'                 => isset($_POST['news_show_date']) ? 1 : 0,
                    'news_show_reading_time'         => isset($_POST['news_show_reading_time']) ? 1 : 0,
                    'news_show_related'              => isset($_POST['news_show_related']) ? 1 : 0,
                    'news_show_social_share'         => isset($_POST['news_show_social_share']) ? 1 : 0,
                    'news_enable_comments'           => isset($_POST['news_enable_comments']) ? 1 : 0,
                    'publications_per_page'          => max(1, (int)($_POST['publications_per_page'] ?? 12)),
                    'publications_show_downloads'    => isset($_POST['publications_show_downloads']) ? 1 : 0,
                    'publications_show_filesize'     => isset($_POST['publications_show_filesize']) ? 1 : 0,
                    'publications_show_type_filter'  => isset($_POST['publications_show_type_filter']) ? 1 : 0,
                    'programs_per_page'              => max(1, (int)($_POST['programs_per_page'] ?? 10)),
                    'programs_show_brochure_cta'     => isset($_POST['programs_show_brochure_cta']) ? 1 : 0,
                    'programs_show_areas'            => isset($_POST['programs_show_areas']) ? 1 : 0,
                    'staff_per_page'                 => max(1, (int)($_POST['staff_per_page'] ?? 12)),
                    'staff_show_departments'         => isset($_POST['staff_show_departments']) ? 1 : 0,
                    'staff_show_positions'           => isset($_POST['staff_show_positions']) ? 1 : 0,
                    'staff_show_leadership'          => isset($_POST['staff_show_leadership']) ? 1 : 0,
                    'donations_momo_code'            => trim($_POST['donations_momo_code'] ?? ''),
                    'donations_airtel_code'          => trim($_POST['donations_airtel_code'] ?? ''),
                    'donations_paypal_email'         => trim($_POST['donations_paypal_email'] ?? ''),
                    'donations_bank_details'         => trim($_POST['donations_bank_details'] ?? ''),
                ];
                if (SettingRepository::setMultiple($settings, 'content', currentUserId())) {
                    $flashMessage = "Content modules and payment gateway settings updated.";
                }
                break;

            // ----------------------------------------------------------------
            // 11. SAVE MEDIA SETTINGS
            // ----------------------------------------------------------------
            case 'save_media':
                $settings = [
                    'media_max_image_size_mb'    => max(1, (int)($_POST['media_max_image_size_mb'] ?? 5)),
                    'media_max_document_size_mb' => max(1, (int)($_POST['media_max_document_size_mb'] ?? 20)),
                    'media_allowed_image_types'  => trim($_POST['media_allowed_image_types'] ?? 'jpg,jpeg,png,webp,gif'),
                    'media_allowed_doc_types'    => trim($_POST['media_allowed_doc_types'] ?? 'pdf,doc,docx,xls,xlsx'),
                    'media_image_quality'        => min(100, max(50, (int)($_POST['media_image_quality'] ?? 85))),
                    'media_generate_webp'        => isset($_POST['media_generate_webp']) ? 1 : 0,
                ];
                if (SettingRepository::setMultiple($settings, 'media', currentUserId())) {
                    $flashMessage = "Media library and file upload constraints updated.";
                }
                break;

            // ----------------------------------------------------------------
            // 12. SAVE SECURITY POLICIES
            // ----------------------------------------------------------------
            case 'save_security':
                $settings = [
                    'session_lifetime_minutes' => max(15, (int)($_POST['session_lifetime_minutes'] ?? 120)),
                    'login_max_attempts'       => max(3, (int)($_POST['login_max_attempts'] ?? 5)),
                    'login_lockout_minutes'    => max(5, (int)($_POST['login_lockout_minutes'] ?? 15)),
                    'password_min_length'      => max(6, (int)($_POST['password_min_length'] ?? 8)),
                    'password_require_special' => isset($_POST['password_require_special']) ? 1 : 0,
                ];
                if (SettingRepository::setMultiple($settings, 'security', currentUserId())) {
                    $flashMessage = "Security policy configuration updated.";
                }
                break;

            // ----------------------------------------------------------------
            // 13. SAVE MAINTENANCE MODE
            // ----------------------------------------------------------------
            case 'save_maintenance':
                $settings = [
                    'maintenance_mode'             => isset($_POST['maintenance_mode']) ? 1 : 0,
                    'maintenance_title'            => trim($_POST['maintenance_title'] ?? 'Website Under Maintenance'),
                    'maintenance_title_fr'         => trim($_POST['maintenance_title_fr'] ?? 'Site Web en Maintenance'),
                    'maintenance_message'          => trim($_POST['maintenance_message'] ?? ''),
                    'maintenance_message_fr'       => trim($_POST['maintenance_message_fr'] ?? ''),
                    'maintenance_estimated_return' => trim($_POST['maintenance_estimated_return'] ?? ''),
                ];
                if (SettingRepository::setMultiple($settings, 'maintenance', currentUserId())) {
                    $modeStr = $settings['maintenance_mode'] ? 'ACTIVATED' : 'DEACTIVATED';
                    $flashMessage = "Maintenance mode {$modeStr} successfully.";
                }
                break;

            // ----------------------------------------------------------------
            // 14. CLEAR CACHE
            // ----------------------------------------------------------------
            case 'clear_cache':
                $cacheResult = SettingRepository::clearSystemCache();
                $flashMessage = "System and settings cache cleared successfully.";
                break;

            // ----------------------------------------------------------------
            // 15. CREATE DATABASE BACKUP
            // ----------------------------------------------------------------
            case 'create_backup':
                $backupResult = SettingRepository::createBackup();
                if ($backupResult['success']) {
                    $flashMessage = "Database backup created successfully: {$backupResult['filename']} ({$backupResult['formatted_size']}).";
                } else {
                    $flashMessage = "Backup creation failed: " . ($backupResult['error'] ?? 'Unknown error');
                    $flashType = 'danger';
                }
                break;

            // ----------------------------------------------------------------
            // 16. DELETE DATABASE BACKUP
            // ----------------------------------------------------------------
            case 'delete_backup':
                $filename = trim($_POST['backup_filename'] ?? '');
                if (SettingRepository::deleteBackup($filename)) {
                    $flashMessage = "Backup {$filename} deleted.";
                } else {
                    $flashMessage = "Could not delete backup file.";
                    $flashType = 'danger';
                }
                break;

            // ----------------------------------------------------------------
            // 17. RESET SECTION TO DEFAULTS
            // ----------------------------------------------------------------
            case 'reset_section':
                $resetGroup = trim($_POST['reset_group'] ?? '');
                if (!empty($resetGroup)) {
                    if (SettingRepository::resetGroup($resetGroup, currentUserId())) {
                        $flashMessage = "Section '{$resetGroup}' reset to factory defaults.";
                    } else {
                        $flashMessage = "Error resetting section.";
                        $flashType = 'danger';
                    }
                }
                break;

            // ----------------------------------------------------------------
            // 18. NAVIGATION MENU ITEMS
            // ----------------------------------------------------------------
            case 'add_menu_item': {
                $title = trim($_POST['title'] ?? '');
                if ($title === '') {
                    $flashMessage = "A menu label is required.";
                    $flashType = 'danger';
                    break;
                }
                $newId = MenuRepository::create([
                    'parent_id' => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
                    'title'     => $title,
                    'title_fr'  => trim($_POST['title_fr'] ?? '') ?: null,
                    'url'       => ltrim(trim($_POST['url'] ?? ''), '/'),
                    'target'    => ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self',
                    'icon'      => trim($_POST['icon'] ?? '') ?: null,
                    'is_active' => 1,
                ]);
                logActivity('create', 'menu_item', "Added navigation item: {$title}", $newId);
                $flashMessage = "Menu item '{$title}' added.";
                break;
            }

            case 'update_menu_item': {
                $itemId = (int)($_POST['id'] ?? 0);
                $title = trim($_POST['title'] ?? '');
                if (!$itemId || $title === '') {
                    $flashMessage = "A menu label is required.";
                    $flashType = 'danger';
                    break;
                }
                MenuRepository::update($itemId, [
                    'parent_id' => !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null,
                    'title'     => $title,
                    'title_fr'  => trim($_POST['title_fr'] ?? '') ?: null,
                    'url'       => ltrim(trim($_POST['url'] ?? ''), '/'),
                    'target'    => ($_POST['target'] ?? '_self') === '_blank' ? '_blank' : '_self',
                    'icon'      => trim($_POST['icon'] ?? '') ?: null,
                ]);
                logActivity('update', 'menu_item', "Updated navigation item: {$title}", $itemId);
                $flashMessage = "Menu item '{$title}' updated.";
                break;
            }

            case 'delete_menu_item': {
                $itemId = (int)($_POST['id'] ?? 0);
                $item = MenuRepository::getById($itemId);
                if ($item) {
                    MenuRepository::delete($itemId);
                    logActivity('delete', 'menu_item', "Deleted navigation item: {$item['title']}", $itemId);
                    $flashMessage = "Menu item deleted.";
                }
                break;
            }

            case 'toggle_menu_item':
                MenuRepository::toggleActive((int)($_POST['id'] ?? 0));
                $flashMessage = "Menu item visibility updated.";
                break;

            case 'nudge_menu_item':
                MenuRepository::nudge((int)($_POST['id'] ?? 0), $_POST['direction'] ?? 'up');
                $flashMessage = "Menu order updated.";
                break;
        }
    }
}

// Load fresh settings, social channels, navigation, backups, diagnostics
$allSettings = SettingRepository::getAll(true);
$socialChannels = Database::fetchAll("SELECT * FROM social_links ORDER BY display_order ASC");
$menuItems = MenuRepository::getAllFlat();
$menuTopLevel = MenuRepository::getTopLevel();
$backups = SettingRepository::listBackups();
$diagnostics = SettingRepository::getDiagnostics();

require_once INCLUDES_DIR . '/admin_header.php';
?>

<style>
/* Custom styling for settings configuration center */
.settings-nav-card {
    background: #fff;
    border-radius: var(--card-radius);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    position: sticky;
    top: 80px;
}
.settings-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 18px;
    color: #475569;
    font-size: 13.5px;
    font-weight: 500;
    text-decoration: none;
    border-left: 3px solid transparent;
    transition: all 0.15s ease;
    cursor: pointer;
}
.settings-nav-item:hover {
    background: #f8fafc;
    color: var(--accent);
}
.settings-nav-item.active {
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 600;
    border-left-color: #2563eb;
}
.settings-nav-item i {
    font-size: 16px;
    width: 20px;
    text-align: center;
}
.color-preview-circle {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 2px solid #e2e8f0;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    display: inline-block;
    flex-shrink: 0;
}
.serp-preview-box {
    background: #ffffff;
    border: 1px solid #dfe1e5;
    border-radius: 12px;
    padding: 18px;
    font-family: Arial, sans-serif;
    max-width: 650px;
}
.serp-url {
    color: #202124;
    font-size: 13px;
    line-height: 1.3;
    display: flex;
    align-items: center;
    gap: 6px;
}
.serp-title {
    color: #1a0dab;
    font-size: 19px;
    line-height: 1.3;
    text-decoration: none;
    font-weight: 400;
    display: block;
    margin: 4px 0 6px;
}
.serp-desc {
    color: #4d5156;
    font-size: 13.5px;
    line-height: 1.58;
}
.og-card-preview {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    max-width: 480px;
}
.og-card-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    background: #cbd5e1;
}
.og-card-content {
    padding: 14px 16px;
}
.danger-zone-card {
    border: 1px solid #fecaca;
    background: #fff5f5;
}
.danger-zone-card .dash-card-header {
    background: #fee2e2;
    border-bottom: 1px solid #fecaca;
    color: #991b1b;
}
</style>

<!-- Header & Quick Actions -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: 22px; color: #0f172a;">
            <i class="bi bi-gear-wide-connected text-primary me-2"></i>Website Settings & Configuration
        </h1>
        <p class="text-muted mb-0 small">Manage website configuration, branding, communication, SEO, social media and system preferences.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        <form method="POST" class="d-inline" onsubmit="return confirm('Clear cached settings, query cache, and opcode cache?');">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="action" value="clear_cache">
            <input type="hidden" name="tab" value="<?php echo attr($activeTab); ?>">
            <button type="submit" class="btn btn-sm btn-light border rounded-pill px-3 shadow-sm">
                <i class="bi bi-arrow-clockwise me-1 text-primary"></i> Clear Cache
            </button>
        </form>
        <form method="POST" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <input type="hidden" name="action" value="create_backup">
            <input type="hidden" name="tab" value="maintenance">
            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                <i class="bi bi-database-down me-1"></i> Quick Backup
            </button>
        </form>
        <a href="<?php echo url(''); ?>" target="_blank" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" style="background: var(--accent); border-color: var(--accent);">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Live Site
        </a>
    </div>
</div>

<?php if (!empty($flashMessage)): ?>
<div class="alert alert-<?php echo $flashType; ?> alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
    <i class="bi <?php echo $flashType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'; ?> me-2"></i> <?php echo e($flashMessage); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Settings Search Bar -->
<div class="dash-card mb-4 p-3 bg-white">
    <div class="input-group">
        <span class="input-group-text bg-light border-0 text-muted"><i class="bi bi-search"></i></span>
        <input type="text" id="settingsSearchInput" class="form-control border-0 bg-light" placeholder="Type to search settings (e.g., logo, smtp, colors, phone, cache, analytics)...">
        <button class="btn btn-light border-0 text-muted" type="button" onclick="document.getElementById('settingsSearchInput').value=''; filterSettings('');"><i class="bi bi-x-circle"></i></button>
    </div>
</div>

<div class="row g-4">

    <!-- ══════════════════════════ LEFT SIDEBAR: TABS ══════════════════════════ -->
    <div class="col-lg-3">
        <div class="settings-nav-card shadow-sm">
            <div class="p-3 border-bottom bg-light">
                <span class="small fw-bold text-uppercase text-muted tracking-wider">Configuration Menu</span>
            </div>
            <nav class="nav flex-column py-2" id="settingsTabNav">
                <a class="settings-nav-item <?php echo $activeTab === 'general' ? 'active' : ''; ?>" onclick="switchTab('general', this)">
                    <i class="bi bi-building"></i> General Settings
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'branding' ? 'active' : ''; ?>" onclick="switchTab('branding', this)">
                    <i class="bi bi-palette-fill"></i> Branding & Colors
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'contact' ? 'active' : ''; ?>" onclick="switchTab('contact', this)">
                    <i class="bi bi-geo-alt-fill"></i> Contact Information
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'social' ? 'active' : ''; ?>" onclick="switchTab('social', this)">
                    <i class="bi bi-share-fill"></i> Social Media Channels
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'seo' ? 'active' : ''; ?>" onclick="switchTab('seo', this)">
                    <i class="bi bi-graph-up-arrow"></i> SEO & Analytics
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'homepage' ? 'active' : ''; ?>" onclick="switchTab('homepage', this)">
                    <i class="bi bi-house-door-fill"></i> Homepage & Hero
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'navigation' ? 'active' : ''; ?>" onclick="switchTab('navigation', this)">
                    <i class="bi bi-list-nested"></i> Navigation Menu
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'footer' ? 'active' : ''; ?>" onclick="switchTab('footer', this)">
                    <i class="bi bi-layout-sidebar-reverse"></i> Footer Configuration
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'email' ? 'active' : ''; ?>" onclick="switchTab('email', this)">
                    <i class="bi bi-envelope-at-fill"></i> Email & SMTP
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'content' ? 'active' : ''; ?>" onclick="switchTab('content', this)">
                    <i class="bi bi-collection-fill"></i> Content & Modules
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'media' ? 'active' : ''; ?>" onclick="switchTab('media', this)">
                    <i class="bi bi-images"></i> Media & Upload Limits
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'security' ? 'active' : ''; ?>" onclick="switchTab('security', this)">
                    <i class="bi bi-shield-check"></i> Security Policies
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'system' ? 'active' : ''; ?>" onclick="switchTab('system', this)">
                    <i class="bi bi-cpu-fill"></i> System Diagnostics
                </a>
                <a class="settings-nav-item <?php echo $activeTab === 'maintenance' ? 'active' : ''; ?>" onclick="switchTab('maintenance', this)">
                    <i class="bi bi-tools"></i> Maintenance & Backups
                </a>
            </nav>
        </div>
    </div>

    <!-- ══════════════════════════ RIGHT CONTENT: SETTINGS PANELS ══════════════════════════ -->
    <div class="col-lg-9">

        <!-- 1. GENERAL SETTINGS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'general' ? '' : 'd-none'; ?>" id="panel-general" data-tab-name="general">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-building"></i> General Organization Settings</span>
                    <small class="text-muted">Core identity and localization preferences</small>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_general">
                        <input type="hidden" name="tab" value="general">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Organization Name <span class="text-danger">*</span></label>
                                <input type="text" name="organization_name" class="form-control" value="<?php echo attr(getSetting('organization_name', 'Vision Jeunesse Nouvelle')); ?>" required>
                                <div class="form-text small">Full legal name of the organization</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Short Acronym / Name</label>
                                <input type="text" name="organization_short_name" class="form-control" value="<?php echo attr(getSetting('organization_short_name', 'VJN')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tagline (English)</label>
                                <input type="text" name="organization_tagline" class="form-control" value="<?php echo attr(getSetting('organization_tagline')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Tagline (French)</label>
                                <input type="text" name="organization_tagline_fr" class="form-control" value="<?php echo attr(getSetting('organization_tagline_fr')); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Organization Mission / Description (English)</label>
                                <textarea name="organization_description" class="form-control" rows="3"><?php echo e(getSetting('organization_description')); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Organization Mission / Description (French)</label>
                                <textarea name="organization_description_fr" class="form-control" rows="3"><?php echo e(getSetting('organization_description_fr')); ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Founding Year</label>
                                <input type="text" name="organization_founded_year" class="form-control" value="<?php echo attr(getSetting('organization_founded_year', '2002')); ?>">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold">Website Canonical URL</label>
                                <input type="url" name="site_url" class="form-control" value="<?php echo attr(getSetting('site_url', SITE_URL)); ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Timezone</label>
                                <select name="timezone" class="form-select">
                                    <?php 
                                    $currentTimezone = getSetting('timezone', 'Africa/Kigali');
                                    $timezones = ['Africa/Kigali' => 'Africa/Kigali (CAT UTC+2)', 'UTC' => 'UTC', 'Europe/Paris' => 'Europe/Paris (CET)', 'America/New_York' => 'America/New_York (EST)'];
                                    foreach ($timezones as $tzVal => $tzLabel):
                                    ?>
                                    <option value="<?php echo attr($tzVal); ?>" <?php echo $currentTimezone === $tzVal ? 'selected' : ''; ?>><?php echo e($tzLabel); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Default Language</label>
                                <select name="default_language" class="form-select">
                                    <option value="en" <?php echo getSetting('default_language') === 'en' ? 'selected' : ''; ?>>English (Default)</option>
                                    <option value="fr" <?php echo getSetting('default_language') === 'fr' ? 'selected' : ''; ?>>Français</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Date Format</label>
                                <input type="text" name="date_format" class="form-control" value="<?php echo attr(getSetting('date_format', 'M d, Y')); ?>">
                                <div class="form-text small">e.g., M d, Y (Aug 28, 2026)</div>
                            </div>
                            <div class="col-12 pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="text-muted small"><i class="bi bi-info-circle me-1"></i> Changes apply across header, footer, and emails.</span>
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save General Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. BRANDING & COLORS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'branding' ? '' : 'd-none'; ?>" id="panel-branding" data-tab-name="branding">
            
            <!-- Logos & Brand Imagery -->
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-images"></i> Brand Logos & Favicons</span>
                </div>
                <div class="p-4">
                    <form method="POST" enctype="multipart/form-data" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_branding">
                        <input type="hidden" name="tab" value="branding">

                        <div class="row g-4 mb-4">
                            <!-- Primary Logo -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Primary Logo (Navbar / Header)</label>
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3 mb-2">
                                    <img src="<?php echo media_url(getSetting('primary_logo', 'assets/images/VJN_LOGO.jpg')); ?>" alt="Primary Logo" height="48" class="rounded border shadow-sm">
                                    <div>
                                        <input type="file" name="primary_logo_file" class="form-control form-control-sm" accept="image/*">
                                        <input type="hidden" name="primary_logo_path" value="<?php echo attr(getSetting('primary_logo')); ?>">
                                        <small class="text-muted d-block mt-1">Recommended: PNG / JPG, min 200px wide</small>
                                    </div>
                                </div>
                            </div>

                            <!-- White / Light Logo (Footer / Dark Backgrounds) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Light / White Logo (Footer)</label>
                                <div class="p-3 bg-dark rounded-3 border d-flex align-items-center gap-3 mb-2">
                                    <img src="<?php echo media_url(getSetting('light_logo', 'assets/images/logo-white.png')); ?>" alt="Light Logo" height="48">
                                    <div>
                                        <input type="file" name="light_logo_file" class="form-control form-control-sm" accept="image/*">
                                        <input type="hidden" name="light_logo_path" value="<?php echo attr(getSetting('light_logo')); ?>">
                                        <small class="text-white-50 d-block mt-1">Transparent PNG for dark headers/footers</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Favicon & Apple Icon -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Browser Favicon (.ico / .png)</label>
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                                    <img src="<?php echo media_url(getSetting('favicon', 'assets/images/favicon.png')); ?>" alt="Favicon" width="32" height="32" class="rounded">
                                    <div class="flex-grow-1">
                                        <input type="file" name="favicon_file" class="form-control form-control-sm" accept="image/*">
                                        <input type="hidden" name="favicon_path" value="<?php echo attr(getSetting('favicon')); ?>">
                                        <small class="text-muted">32x32px or 64x64px square image</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Apple Touch Icon -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Apple Touch Icon</label>
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                                    <img src="<?php echo media_url(getSetting('apple_touch_icon', 'assets/images/apple-touch-icon.png')); ?>" alt="Apple Icon" width="40" height="40" class="rounded">
                                    <div class="flex-grow-1">
                                        <input type="file" name="apple_touch_icon_file" class="form-control form-control-sm" accept="image/*">
                                        <input type="hidden" name="apple_touch_icon_path" value="<?php echo attr(getSetting('apple_touch_icon')); ?>">
                                        <small class="text-muted">180x180px PNG icon</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Brand Colors -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-palette me-2 text-primary"></i>Brand Colors & Design Tokens (CSS Variables)</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Primary Brand Color (<code>--vjn-primary</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_primary" value="<?php echo attr(getSetting('brand_primary_color', '#0d47a1')); ?>" onchange="document.getElementById('input_primary').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_primary_color" id="input_primary" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_primary_color', '#0d47a1')); ?>" oninput="document.getElementById('picker_primary').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Secondary Color (<code>--vjn-secondary</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_secondary" value="<?php echo attr(getSetting('brand_secondary_color', '#00695c')); ?>" onchange="document.getElementById('input_secondary').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_secondary_color" id="input_secondary" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_secondary_color', '#00695c')); ?>" oninput="document.getElementById('picker_secondary').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Accent Color (<code>--vjn-accent</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_accent" value="<?php echo attr(getSetting('brand_accent_color', '#f59e0b')); ?>" onchange="document.getElementById('input_accent').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_accent_color" id="input_accent" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_accent_color', '#f59e0b')); ?>" oninput="document.getElementById('picker_accent').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Body Text Color (<code>--vjn-text</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_text" value="<?php echo attr(getSetting('brand_text_color', '#1e293b')); ?>" onchange="document.getElementById('input_text').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_text_color" id="input_text" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_text_color', '#1e293b')); ?>" oninput="document.getElementById('picker_text').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Heading Color (<code>--vjn-heading</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_heading" value="<?php echo attr(getSetting('brand_heading_color', '#0f172a')); ?>" onchange="document.getElementById('input_heading').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_heading_color" id="input_heading" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_heading_color', '#0f172a')); ?>" oninput="document.getElementById('picker_heading').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Background Color (<code>--vjn-bg</code>)</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color" id="picker_bg" value="<?php echo attr(getSetting('brand_bg_color', '#ffffff')); ?>" onchange="document.getElementById('input_bg').value = this.value; updateColorPreview();">
                                    <input type="text" name="brand_bg_color" id="input_bg" class="form-control font-monospace" value="<?php echo attr(getSetting('brand_bg_color', '#ffffff')); ?>" oninput="document.getElementById('picker_bg').value = this.value; updateColorPreview();">
                                </div>
                            </div>
                        </div>

                        <!-- Live Palette Preview Box -->
                        <div class="p-3 rounded-3 border mb-4" id="liveColorPreviewBox" style="background: #ffffff;">
                            <div class="small fw-bold text-muted mb-2"><i class="bi bi-eye me-1"></i> Live Color Palette & Readability Preview</div>
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <span class="badge px-3 py-2 rounded-pill fw-bold" id="previewBadgePrimary" style="background: <?php echo getSetting('brand_primary_color', '#0d47a1'); ?>; color: #ffffff;">Primary Badge</span>
                                <span class="badge px-3 py-2 rounded-pill fw-bold" id="previewBadgeSecondary" style="background: <?php echo getSetting('brand_secondary_color', '#00695c'); ?>; color: #ffffff;">Secondary Badge</span>
                                <span class="badge px-3 py-2 rounded-pill fw-bold text-dark" id="previewBadgeAccent" style="background: <?php echo getSetting('brand_accent_color', '#f59e0b'); ?>;">Accent Button</span>
                                <span class="small fw-bold ms-2" id="previewTextHeading" style="color: <?php echo getSetting('brand_heading_color', '#0f172a'); ?>;">Heading Preview</span>
                                <span class="small" id="previewTextBody" style="color: <?php echo getSetting('brand_text_color', '#1e293b'); ?>;">Body text snippet for contrast testing.</span>
                            </div>
                        </div>

                        <!-- Typography -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-fonts me-2 text-primary"></i>Typography</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Heading Font</label>
                                <select name="font_heading" class="form-select">
                                    <?php foreach (['Poppins' => 'Poppins (Recommended for Headings)', 'Inter' => 'Inter', 'Outfit' => 'Outfit', 'Roboto' => 'Roboto'] as $fVal => $fLabel): ?>
                                    <option value="<?php echo attr($fVal); ?>" <?php echo getSetting('font_heading', 'Poppins') === $fVal ? 'selected' : ''; ?>><?php echo e($fLabel); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Body Font</label>
                                <select name="font_body" class="form-select">
                                    <?php foreach (['Inter' => 'Inter (Clean & Highly Readable)', 'Open Sans' => 'Open Sans', 'Roboto' => 'Roboto'] as $fVal => $fLabel): ?>
                                    <option value="<?php echo attr($fVal); ?>" <?php echo getSetting('font_body', 'Inter') === $fVal ? 'selected' : ''; ?>><?php echo e($fLabel); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Branding & Design
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. CONTACT INFORMATION TAB -->
        <div class="settings-panel <?php echo $activeTab === 'contact' ? '' : 'd-none'; ?>" id="panel-contact" data-tab-name="contact">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-geo-alt-fill"></i> Official Contact Information</span>
                    <small class="text-muted">Displayed in footer, contact page, and official notifications</small>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_contact">
                        <input type="hidden" name="tab" value="contact">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Physical Headquarters Address</label>
                                <input type="text" name="contact_address" class="form-control" value="<?php echo attr(getSetting('contact_address', 'Gisenyi, Rubavu District, Western Province, Rwanda')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">City / Town</label>
                                <input type="text" name="contact_city" class="form-control" value="<?php echo attr(getSetting('contact_city', 'Gisenyi')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">District</label>
                                <input type="text" name="contact_district" class="form-control" value="<?php echo attr(getSetting('contact_district', 'Rubavu')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Province</label>
                                <input type="text" name="contact_province" class="form-control" value="<?php echo attr(getSetting('contact_province', 'Western Province')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Country</label>
                                <input type="text" name="contact_country" class="form-control" value="<?php echo attr(getSetting('contact_country', 'Rwanda')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Primary Official Phone</label>
                                <input type="text" name="contact_phone" class="form-control" value="<?php echo attr(getSetting('contact_phone', '+250 784 847 218')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Secondary / Alternative Phone</label>
                                <input type="text" name="contact_phone_secondary" class="form-control" value="<?php echo attr(getSetting('contact_phone_secondary', '+250 788 123 456')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Reception Phone <span class="text-muted fw-normal">(site footer)</span></label>
                                <input type="text" name="contact_phone_reception" class="form-control" placeholder="+250 7XX XXX XXX" value="<?php echo attr(getSetting('contact_phone_reception', '+250 783 932 360')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Central Secretariat Phone <span class="text-muted fw-normal">(site footer)</span></label>
                                <input type="text" name="contact_phone_secretariat" class="form-control" placeholder="+250 7XX XXX XXX" value="<?php echo attr(getSetting('contact_phone_secretariat', '+250 780 587 072')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Office Hours, English <span class="text-muted fw-normal">(site footer)</span></label>
                                <input type="text" name="contact_hours" class="form-control" value="<?php echo attr(getSetting('contact_hours', 'Monday to Friday, 08h00 – 17h00')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Office Hours, French <span class="text-muted fw-normal">(site footer)</span></label>
                                <input type="text" name="contact_hours_fr" class="form-control" value="<?php echo attr(getSetting('contact_hours_fr', 'Du lundi au vendredi, de 08h00 à 17h00')); ?>">
                            </div>
                            <div class="col-12 small text-muted mt-0">Leave a footer field empty to hide that line.</div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">General Official Email</label>
                                <input type="email" name="contact_email" class="form-control" value="<?php echo attr(orgEmail()); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Inquiries / Support Email</label>
                                <input type="email" name="contact_email_general" class="form-control" value="<?php echo attr(getSetting('contact_email_general', 'visionjeunesse2050@gmail.com')); ?>">
                            </div>
                            <?php $donationSupportForm = donationSupportContact(); ?>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Partnerships & Donations Email <span class="text-muted fw-normal">(Donate page support card)</span></label>
                                <input type="email" name="contact_email_donations" class="form-control" value="<?php echo attr($donationSupportForm['email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Donation Support Phone <span class="text-muted fw-normal">(Donate page support card)</span></label>
                                <input type="text" name="contact_phone_donations" class="form-control" placeholder="+250 7XX XXX XXX" value="<?php echo attr(getSetting('contact_phone_donations', '+250 785 726 750')); ?>">
                                <div class="form-text">Leave empty to show the Reception phone instead.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Google Maps Embed or Link</label>
                                <input type="url" name="contact_map_url" class="form-control" value="<?php echo attr(getSetting('contact_map_url')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Latitude</label>
                                <input type="text" name="contact_latitude" class="form-control" value="<?php echo attr(getSetting('contact_latitude', '-1.6975')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Longitude</label>
                                <input type="text" name="contact_longitude" class="form-control" value="<?php echo attr(getSetting('contact_longitude', '29.2564')); ?>">
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Contact Info
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 4. SOCIAL MEDIA CHANNELS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'social' ? '' : 'd-none'; ?>" id="panel-social" data-tab-name="social">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-share-fill"></i> Centralized Social Media Accounts</span>
                    <small class="text-muted">Public header and footer pull directly from this table</small>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_social">
                        <input type="hidden" name="tab" value="social">

                        <div class="table-responsive mb-4">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 140px;">Platform</th>
                                        <th style="width: 130px;">Bootstrap Icon</th>
                                        <th>Target URL</th>
                                        <th style="width: 90px;">Order</th>
                                        <th style="width: 90px;" class="text-center">Active</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($socialChannels as $channel): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2 fw-semibold">
                                                <i class="bi <?php echo attr($channel['icon'] ?: 'bi-link-45deg'); ?> fs-5 text-primary"></i>
                                                <?php echo e($channel['platform']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" name="social_links[<?php echo $channel['id']; ?>][icon]" class="form-control form-control-sm font-monospace" value="<?php echo attr($channel['icon']); ?>">
                                        </td>
                                        <td>
                                            <input type="url" name="social_links[<?php echo $channel['id']; ?>][url]" class="form-control form-control-sm" value="<?php echo attr($channel['url']); ?>" placeholder="https://...">
                                        </td>
                                        <td>
                                            <input type="number" name="social_links[<?php echo $channel['id']; ?>][display_order]" class="form-control form-control-sm" value="<?php echo (int)$channel['display_order']; ?>">
                                        </td>
                                        <td class="text-center">
                                            <div class="form-check form-switch d-inline-block">
                                                <input class="form-check-input" type="checkbox" name="social_links[<?php echo $channel['id']; ?>][is_active]" value="1" <?php echo !empty($channel['is_active']) ? 'checked' : ''; ?>>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- X (Twitter) Content Discovery & API Integration -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3 d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-twitter-x me-2 text-dark"></i>Official X (Twitter) Content Discovery Settings</span>
                            <a href="<?php echo url('admin/blog/x-updates'); ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                <i class="bi bi-box-arrow-up-right me-1"></i> Open X Updates Discovery
                            </a>
                        </h6>
                        <p class="text-muted small mb-3">
                            Configure the official Vision Jeunesse Nouvelle X account and API authentication used by the News CMS discovery feed.
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Official X Profile URL <span class="text-danger">*</span></label>
                                <input type="url" name="social_x_url" class="form-control" value="<?php echo attr(getSetting('social_x_url', 'https://x.com/visionjeunesse2')); ?>" placeholder="https://x.com/visionjeunesse2" required>
                                <div class="form-text small">Full web link to the official VJN profile.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Official X Handle (Username)</label>
                                <div class="input-group">
                                    <span class="input-group-text">@</span>
                                    <input type="text" name="social_x_handle" class="form-control" value="<?php echo attr(ltrim(getSetting('social_x_handle', 'visionjeunesse2'), '@')); ?>" placeholder="visionjeunesse2">
                                </div>
                                <div class="form-text small">Account handle without the @ symbol.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">X API Bearer Token (Secure)</label>
                                <input type="password" name="x_bearer_token" class="form-control font-monospace" placeholder="<?php echo !empty(getSetting('x_bearer_token')) ? '••••••••••••••••••••••••••••••••' : 'Enter X Bearer Token for automated sync'; ?>" autocomplete="new-password">
                                <div class="form-text small">
                                    <?php if (!empty(getSetting('x_bearer_token'))): ?>
                                        <span class="text-success fw-bold"><i class="bi bi-check-circle-fill me-1"></i> Token is securely stored. Leave blank to preserve.</span>
                                    <?php else: ?>
                                        <span class="text-muted">Required for automatic API sync. Stored securely and never displayed.</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Batch Fetch Count</label>
                                <select name="x_fetch_count" class="form-select">
                                    <option value="10" <?php echo getSetting('x_fetch_count') == 10 ? 'selected' : ''; ?>>Last 10 Posts</option>
                                    <option value="20" <?php echo getSetting('x_fetch_count', 20) == 20 ? 'selected' : ''; ?>>Last 20 Posts (Default)</option>
                                    <option value="50" <?php echo getSetting('x_fetch_count') == 50 ? 'selected' : ''; ?>>Last 50 Posts</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Sync Cooldown / Interval</label>
                                <select name="x_sync_interval" class="form-select">
                                    <option value="60" <?php echo getSetting('x_sync_interval', 60) == 60 ? 'selected' : ''; ?>>60 Seconds</option>
                                    <option value="300" <?php echo getSetting('x_sync_interval') == 300 ? 'selected' : ''; ?>>5 Minutes</option>
                                    <option value="3600" <?php echo getSetting('x_sync_interval') == 3600 ? 'selected' : ''; ?>>1 Hour</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <span class="text-muted small"><i class="bi bi-shield-check me-1"></i> Active social icons automatically open with secure <code>rel="noopener noreferrer"</code>.</span>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                <i class="bi bi-save me-1"></i> Save Social Media & X Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 5. SEO & ANALYTICS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'seo' ? '' : 'd-none'; ?>" id="panel-seo" data-tab-name="seo">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-graph-up-arrow"></i> Global Search Engine Optimization (SEO) & Analytics</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_seo">
                        <input type="hidden" name="tab" value="seo">

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Default Site Title</label>
                                <input type="text" name="seo_site_title" id="seo_title_input" class="form-control" value="<?php echo attr(getSetting('seo_site_title', 'Vision Jeunesse Nouvelle | Empowering Youth in Rwanda')); ?>" oninput="updateSerpPreview();">
                                <div class="form-text small">Used as default title when pages don't define a custom title</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Default Meta Description</label>
                                <textarea name="seo_default_description" id="seo_desc_input" class="form-control" rows="3" oninput="updateSerpPreview();"><?php echo e(getSetting('seo_default_description')); ?></textarea>
                                <div class="form-text small">Optimal length: 150-160 characters</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Default Meta Keywords</label>
                                <input type="text" name="seo_default_keywords" class="form-control" value="<?php echo attr(getSetting('seo_default_keywords')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Search Robots Directive</label>
                                <select name="seo_robots" class="form-select">
                                    <option value="index, follow" <?php echo getSetting('seo_robots') === 'index, follow' ? 'selected' : ''; ?>>index, follow (Standard Public)</option>
                                    <option value="noindex, nofollow" <?php echo getSetting('seo_robots') === 'noindex, nofollow' ? 'selected' : ''; ?>>noindex, nofollow (Disallow Indexing)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Live Search Engine Result Snippet Preview -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted text-uppercase tracking-wider"><i class="bi bi-google me-1"></i> Live Google Search Result Preview</label>
                            <div class="serp-preview-box">
                                <div class="serp-url">
                                    <span>https://visionjeunessenouvelle.org.rw</span> <i class="bi bi-three-dots-vertical" style="font-size: 11px;"></i>
                                </div>
                                <a href="#" class="serp-title" id="serp_preview_title" onclick="return false;"><?php echo e(getSetting('seo_site_title', 'Vision Jeunesse Nouvelle | Empowering Youth in Rwanda')); ?></a>
                                <div class="serp-desc" id="serp_preview_desc"><?php echo e(getSetting('seo_default_description', 'Vision Jeunesse Nouvelle empowers young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.')); ?></div>
                            </div>
                        </div>

                        <!-- Open Graph / Social Card Meta -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-share me-2 text-primary"></i>OpenGraph (Facebook / WhatsApp / LinkedIn Sharing)</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Default OG Title</label>
                                <input type="text" name="seo_og_title" class="form-control" value="<?php echo attr(getSetting('seo_og_title', 'Vision Jeunesse Nouvelle - Empowering Rwandan Youth')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Default OG Description</label>
                                <input type="text" name="seo_og_description" class="form-control" value="<?php echo attr(getSetting('seo_og_description')); ?>">
                            </div>
                        </div>

                        <!-- Analytics & Verification Identifiers -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-activity me-2 text-primary"></i>Tracking & Webmaster Verification (Safe Identifiers)</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Google Analytics 4 Measurement ID</label>
                                <input type="text" name="analytics_google_id" class="form-control" value="<?php echo attr(getSetting('analytics_google_id')); ?>" placeholder="G-XXXXXXXXXX">
                                <div class="form-text small">e.g., G-A1B2C3D4E5</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Google Tag Manager (GTM) Container ID</label>
                                <input type="text" name="analytics_gtm_id" class="form-control" value="<?php echo attr(getSetting('analytics_gtm_id')); ?>" placeholder="GTM-XXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Google Search Console Verification Code</label>
                                <input type="text" name="search_console_google_verification" class="form-control" value="<?php echo attr(getSetting('search_console_google_verification')); ?>" placeholder="String from meta tag">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Bing Webmaster Verification Code</label>
                                <input type="text" name="search_console_bing_verification" class="form-control" value="<?php echo attr(getSetting('search_console_bing_verification')); ?>" placeholder="Bing auth code">
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save SEO & Analytics
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 6. HOMEPAGE & HERO SETTINGS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'homepage' ? '' : 'd-none'; ?>" id="panel-homepage" data-tab-name="homepage">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-house-door-fill"></i> Homepage Section Visibility & Counts</span>
                    <a href="<?php echo url('admin/hero'); ?>" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-images me-1"></i> Manage Hero Slides</a>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_homepage">
                        <input type="hidden" name="tab" value="homepage">

                        <h6 class="fw-bold text-dark mb-3">Homepage Section Presentation Toggles</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="homepage_hero_enabled" id="sw_hero" value="1" <?php echo getSetting('homepage_hero_enabled', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_hero">Enable Homepage Hero Slider</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="homepage_stats_enabled" id="sw_stats" value="1" <?php echo getSetting('homepage_stats_enabled', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_stats">Display Impact Statistics Bar</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="homepage_partners_enabled" id="sw_partners" value="1" <?php echo getSetting('homepage_partners_enabled', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_partners">Display Partner Institutions Carousel</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="homepage_events_enabled" id="sw_events" value="1" <?php echo getSetting('homepage_events_enabled', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_events">Display Upcoming Events Section</label>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-top pt-4 mb-3">Item Limits on Homepage</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Programs to Highlight</label>
                                <input type="number" name="homepage_programs_count" class="form-control" value="<?php echo (int)getSetting('homepage_programs_count', 5); ?>" min="1" max="10">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Latest News Articles Count</label>
                                <input type="number" name="homepage_news_count" class="form-control" value="<?php echo (int)getSetting('homepage_news_count', 3); ?>" min="1" max="9">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Upcoming Events Count</label>
                                <input type="number" name="homepage_events_count" class="form-control" value="<?php echo (int)getSetting('homepage_events_count', 3); ?>" min="1" max="6">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Featured Staff Members</label>
                                <input type="number" name="homepage_staff_count" class="form-control" value="<?php echo (int)getSetting('homepage_staff_count', 6); ?>" min="1" max="12">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Partner Logos in Carousel</label>
                                <input type="number" name="homepage_partners_count" class="form-control" value="<?php echo (int)getSetting('homepage_partners_count', 10); ?>" min="1" max="30">
                            </div>
                        </div>

                        <!-- Hero Slider Global Behavior -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-sliders me-2 text-primary"></i>Hero Slider Playback Behavior</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="hero_autoplay" id="sw_autoplay" value="1" <?php echo getSetting('hero_autoplay', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_autoplay">Autoplay Slides</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Slide Duration (Milliseconds)</label>
                                <input type="number" name="hero_slide_duration" class="form-control" value="<?php echo (int)getSetting('hero_slide_duration', 6000); ?>" step="500" min="2000">
                                <div class="form-text small">e.g. 6000ms = 6 seconds</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Animation Transition Style</label>
                                <select name="hero_animation_style" class="form-select">
                                    <option value="fade" <?php echo getSetting('hero_animation_style') === 'fade' ? 'selected' : ''; ?>>Fade (Smooth Dissolve)</option>
                                    <option value="slide" <?php echo getSetting('hero_animation_style') === 'slide' ? 'selected' : ''; ?>>Slide (Horizontal Scroll)</option>
                                </select>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Homepage Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 7. NAVIGATION MANAGEMENT TAB -->
        <div class="settings-panel <?php echo $activeTab === 'navigation' ? '' : 'd-none'; ?>" id="panel-navigation" data-tab-name="navigation">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-list-nested"></i> Main Header Navigation</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary rounded-pill"><?php echo count($menuItems); ?> Items</span>
                        <button type="button" class="btn btn-sm btn-primary rounded-pill px-3" onclick="openMenuItemModal()">
                            <i class="bi bi-plus-lg me-1"></i> Add Item
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <div class="p-3 bg-light rounded-3 border small text-muted mb-4">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        This controls the main content links in the site header (Home, About Us and its dropdown, Programs, Events, News, Publications, Gallery, Contact).
                        The Donate button, admin link, language switcher and account menu are fixed and not edited here.
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">Order</th>
                                    <th>Label</th>
                                    <th>URL Path</th>
                                    <th>Target</th>
                                    <th style="width: 90px;">Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($menuItems as $item): ?>
                                <tr>
                                    <td><span class="badge bg-light text-dark border"><?php echo (int)$item['display_order']; ?></span></td>
                                    <td>
                                        <div class="fw-semibold text-dark">
                                            <?php if (!empty($item['parent_id'])): ?>
                                                <span class="text-muted me-1">└──</span>
                                            <?php endif; ?>
                                            <i class="bi <?php echo attr($item['icon'] ?: 'bi-link'); ?> me-1 text-primary"></i>
                                            <?php echo e($item['title']); ?>
                                            <?php if (!empty($item['title_fr'])): ?><span class="text-muted small">/ <?php echo e($item['title_fr']); ?></span><?php endif; ?>
                                        </div>
                                    </td>
                                    <td><code>/<?php echo e($item['url']); ?></code></td>
                                    <td><span class="badge bg-light text-secondary border"><?php echo e($item['target']); ?></span></td>
                                    <td>
                                        <form method="post" class="d-inline">
                                            <?php echo csrfField(); ?>
                                            <input type="hidden" name="action" value="toggle_menu_item">
                                            <input type="hidden" name="tab" value="navigation">
                                            <input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                            <button type="submit" class="badge border-0 rounded-pill <?php echo $item['is_active'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'; ?>" style="cursor: pointer;">
                                                <?php echo $item['is_active'] ? 'Active' : 'Hidden'; ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge_menu_item"><input type="hidden" name="tab" value="navigation"><input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>"><button name="direction" value="up" class="btn btn-sm btn-light border" title="Move up"><i class="bi bi-chevron-up"></i></button></form>
                                            <form method="post" class="d-inline"><?php echo csrfField(); ?><input type="hidden" name="action" value="nudge_menu_item"><input type="hidden" name="tab" value="navigation"><input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>"><button name="direction" value="down" class="btn btn-sm btn-light border" title="Move down"><i class="bi bi-chevron-down"></i></button></form>
                                            <button type="button" class="btn btn-sm btn-light border" title="Edit"
                                                onclick='openMenuItemModal(<?php echo json_encode($item, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this menu item? <?php echo !empty($item['parent_id']) ? '' : 'Its dropdown children (if any) will be deleted too. '; ?>This cannot be undone.');">
                                                <?php echo csrfField(); ?><input type="hidden" name="action" value="delete_menu_item"><input type="hidden" name="tab" value="navigation"><input type="hidden" name="id" value="<?php echo (int)$item['id']; ?>">
                                                <button class="btn btn-sm btn-light border text-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Menu Item Modal -->
        <div class="modal fade" id="menuItemModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <form method="post" id="menuItemForm">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="tab" value="navigation">
                        <input type="hidden" name="action" id="menuItemAction" value="add_menu_item">
                        <input type="hidden" name="id" id="menuItemId" value="">
                        <div class="modal-body p-4">
                            <h5 class="fw-bold mb-3" id="menuItemModalTitle">Add Menu Item</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Label (English)</label>
                                    <input type="text" name="title" id="menuItemTitle" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Label (French)</label>
                                    <input type="text" name="title_fr" id="menuItemTitleFr" class="form-control">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-semibold">URL Path</label>
                                    <input type="text" name="url" id="menuItemUrl" class="form-control" placeholder="programs or leave blank for Home">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Icon</label>
                                    <input type="text" name="icon" id="menuItemIcon" class="form-control" placeholder="bi-star">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Parent (dropdown group)</label>
                                    <select name="parent_id" id="menuItemParent" class="form-select">
                                        <option value="">None — top-level link</option>
                                        <?php foreach ($menuTopLevel as $top): ?>
                                            <option value="<?php echo (int)$top['id']; ?>"><?php echo e($top['title']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-semibold">Opens in</label>
                                    <select name="target" id="menuItemTarget" class="form-select">
                                        <option value="_self">Same tab</option>
                                        <option value="_blank">New tab</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-4 pt-0">
                            <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-3 fw-semibold">Save Menu Item</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
        function openMenuItemModal(item) {
            const form = document.getElementById('menuItemForm');
            form.reset();
            if (item) {
                document.getElementById('menuItemModalTitle').textContent = 'Edit Menu Item';
                document.getElementById('menuItemAction').value = 'update_menu_item';
                document.getElementById('menuItemId').value = item.id;
                document.getElementById('menuItemTitle').value = item.title || '';
                document.getElementById('menuItemTitleFr').value = item.title_fr || '';
                document.getElementById('menuItemUrl').value = item.url || '';
                document.getElementById('menuItemIcon').value = item.icon || '';
                document.getElementById('menuItemParent').value = item.parent_id || '';
                document.getElementById('menuItemTarget').value = item.target || '_self';
            } else {
                document.getElementById('menuItemModalTitle').textContent = 'Add Menu Item';
                document.getElementById('menuItemAction').value = 'add_menu_item';
                document.getElementById('menuItemId').value = '';
            }
            new bootstrap.Modal(document.getElementById('menuItemModal')).show();
        }
        </script>

        <!-- 8. FOOTER SETTINGS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'footer' ? '' : 'd-none'; ?>" id="panel-footer" data-tab-name="footer">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-layout-sidebar-reverse"></i> Footer Copy, Columns & Copyright</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_footer">
                        <input type="hidden" name="tab" value="footer">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Footer Tagline (English)</label>
                                <textarea name="footer_tagline" class="form-control" rows="2"><?php echo e(getSetting('footer_tagline')); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Footer Tagline (French)</label>
                                <textarea name="footer_tagline_fr" class="form-control" rows="2"><?php echo e(getSetting('footer_tagline_fr')); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Serving Since Text (English)</label>
                                <input type="text" name="footer_since_text" class="form-control" value="<?php echo attr(getSetting('footer_since_text', 'Serving Rwandan youth since 2002')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Serving Since Text (French)</label>
                                <input type="text" name="footer_since_text_fr" class="form-control" value="<?php echo attr(getSetting('footer_since_text_fr', 'Au service de la jeunesse depuis 2002')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Copyright Template (English)</label>
                                <input type="text" name="footer_copyright_template" class="form-control" value="<?php echo attr(getSetting('footer_copyright_template', '© {year} Vision Jeunesse Nouvelle. All rights reserved.')); ?>">
                                <div class="form-text small"><code>{year}</code> is automatically replaced by current year (<?php echo date('Y'); ?>).</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Copyright Template (French)</label>
                                <input type="text" name="footer_copyright_template_fr" class="form-control" value="<?php echo attr(getSetting('footer_copyright_template_fr', '© {year} Vision Jeunesse Nouvelle. Tous droits réservés.')); ?>">
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-top pt-4 mb-3">Footer Section Visibility</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="footer_show_programs" id="sw_ft_prog" value="1" <?php echo getSetting('footer_show_programs', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_ft_prog">Show Dynamic Programs Column</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="footer_show_quick_links" id="sw_ft_links" value="1" <?php echo getSetting('footer_show_quick_links', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_ft_links">Show Explore Quick Links</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="footer_show_back_to_top" id="sw_ft_top" value="1" <?php echo getSetting('footer_show_back_to_top', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_ft_top">Show "Back to Top" Button</label>
                                </div>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Footer Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 9. EMAIL & SMTP TAB -->
        <div class="settings-panel <?php echo $activeTab === 'email' ? '' : 'd-none'; ?>" id="panel-email" data-tab-name="email">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-envelope-at-fill"></i> Email Server & Outgoing SMTP Configuration</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_email">
                        <input type="hidden" name="tab" value="email">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Default Sender Name (From Name)</label>
                                <input type="text" name="mail_from_name" class="form-control" value="<?php echo attr(getSetting('mail_from_name', 'Vision Jeunesse Nouvelle')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Default Sender Email (From Email)</label>
                                <input type="email" name="mail_from_email" class="form-control" value="<?php echo attr(getSetting('mail_from_email', 'noreply@visionjeunessenouvelle.org.rw')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Reply-To Email Address</label>
                                <?php $replyToSetting = (string)getSetting('mail_reply_to', ''); ?>
                                <input type="email" name="mail_reply_to" class="form-control" value="<?php echo attr(isPlaceholderEmail($replyToSetting) ? '' : $replyToSetting); ?>" placeholder="<?php echo attr(orgEmail()); ?>">
                                <div class="form-text">Where donors and visitors' replies go. Leave empty to use the contact email (<?php echo e(orgEmail()); ?>).</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Team Notification Email(s)</label>
                                <?php $recipientSetting = (string)getSetting('contact_form_recipient', ''); ?>
                                <input type="text" name="contact_form_recipient" class="form-control" value="<?php echo attr(isPlaceholderEmail($recipientSetting) ? '' : $recipientSetting); ?>" placeholder="<?php echo attr(implode(', ', adminNotificationEmails())); ?>">
                                <div class="form-text">Who is alerted about new contact messages, volunteer applications and donation pledges. Separate several addresses with commas. Currently sending to: <?php echo e(implode(', ', adminNotificationEmails())); ?></div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-hdd-network me-2 text-primary"></i>SMTP Server Connection</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">SMTP Hostname</label>
                                <input type="text" name="smtp_host" class="form-control font-monospace" value="<?php echo attr(getSetting('smtp_host', 'localhost')); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">SMTP Port</label>
                                <input type="number" name="smtp_port" class="form-control font-monospace" value="<?php echo (int)getSetting('smtp_port', 587); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Encryption Protocol</label>
                                <select name="smtp_encryption" class="form-select">
                                    <option value="tls" <?php echo getSetting('smtp_encryption', 'tls') === 'tls' ? 'selected' : ''; ?>>TLS / STARTTLS (Port 587)</option>
                                    <option value="ssl" <?php echo getSetting('smtp_encryption') === 'ssl' ? 'selected' : ''; ?>>SSL / SMTPS (Port 465)</option>
                                    <option value="none" <?php echo getSetting('smtp_encryption') === 'none' ? 'selected' : ''; ?>>None (Plain Localhost)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">SMTP Username</label>
                                <input type="text" name="smtp_username" class="form-control font-monospace" value="<?php echo attr(getSetting('smtp_username')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">SMTP Password</label>
                                <input type="password" name="smtp_password" class="form-control font-monospace" value="<?php echo !empty(getSetting('smtp_password')) ? '••••••••' : ''; ?>" placeholder="Leave blank to keep existing password" autocomplete="new-password">
                                <div class="form-text small">Passwords are never shown in plaintext after saving.</div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-reply-all me-2 text-primary"></i>Public Contact Form Auto-Reply</h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="contact_form_auto_reply" id="sw_autoreply" value="1" <?php echo getSetting('contact_form_auto_reply', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_autoreply">Send instant automatic confirmation email to visitors who submit the contact form</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Auto-Reply Email Subject</label>
                                <input type="text" name="contact_form_auto_reply_subject" class="form-control" value="<?php echo attr(getSetting('contact_form_auto_reply_subject', 'Thank you for contacting Vision Jeunesse Nouvelle')); ?>">
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Email Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Send Test Email Diagnostic Card -->
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-send-check text-success"></i> Live SMTP Mailer Diagnostics</span>
                </div>
                <div class="p-4">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="test_smtp_email">
                        <input type="hidden" name="tab" value="email">

                        <p class="text-muted small mb-3">Send a real test email through the configured SMTP pipeline to verify deliverability and credentials.</p>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="test_recipient_email" class="form-control" value="<?php echo attr($currentUser['email'] ?? 'admin@vjn.org'); ?>" required placeholder="Enter recipient email address">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-outline-success w-100 rounded-pill fw-semibold">
                                    <i class="bi bi-send me-1"></i> Send Test Email
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 10. CONTENT & MODULES TAB -->
        <div class="settings-panel <?php echo $activeTab === 'content' ? '' : 'd-none'; ?>" id="panel-content" data-tab-name="content">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-collection-fill"></i> Content Modules (News, Publications, Programs, Staff, Donations)</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_content">
                        <input type="hidden" name="tab" value="content">

                        <!-- News & Blog Module -->
                        <h6 class="fw-bold text-dark mb-3"><i class="bi bi-newspaper me-2 text-primary"></i>News & Articles Configuration</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Articles Per Page</label>
                                <input type="number" name="news_per_page" class="form-control" value="<?php echo (int)getSetting('news_per_page', 9); ?>" min="1" max="30">
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="news_show_author" id="sw_n_auth" value="1" <?php echo getSetting('news_show_author', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_n_auth">Show Author Name</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="news_show_reading_time" id="sw_n_rt" value="1" <?php echo getSetting('news_show_reading_time', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_n_rt">Show Reading Time</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="news_show_related" id="sw_n_rel" value="1" <?php echo getSetting('news_show_related', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_n_rel">Show Related Articles</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="news_show_social_share" id="sw_n_share" value="1" <?php echo getSetting('news_show_social_share', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_n_share">Show Social Share Buttons</label>
                                </div>
                            </div>
                        </div>

                        <!-- Publications Module -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-file-pdf me-2 text-danger"></i>Publications & Document Library</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Publications Per Page</label>
                                <input type="number" name="publications_per_page" class="form-control" value="<?php echo (int)getSetting('publications_per_page', 12); ?>" min="1" max="48">
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="publications_show_downloads" id="sw_pub_dl" value="1" <?php echo getSetting('publications_show_downloads', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_pub_dl">Show Download Count</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="publications_show_type_filter" id="sw_pub_tf" value="1" <?php echo getSetting('publications_show_type_filter', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_pub_tf">Show Document Type Filter</label>
                                </div>
                            </div>
                        </div>

                        <!-- Programs Module -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-layers me-2 text-primary"></i>Strategic Programs Presentation</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="programs_show_brochure_cta" id="sw_pr_br" value="1" <?php echo getSetting('programs_show_brochure_cta', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_pr_br">Show "Download Brochure PDF" CTA on Program Cards</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                    <input class="form-check-input ms-0 me-3" type="checkbox" name="programs_show_areas" id="sw_pr_ar" value="1" <?php echo getSetting('programs_show_areas', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_pr_ar">Display Key Axes of Intervention Pills</label>
                                </div>
                            </div>
                        </div>

                        <!-- Staff Module -->
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-person-badge me-2 text-primary"></i>Staff & Leadership Directory</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Staff Directory Per Page</label>
                                <input type="number" name="staff_per_page" class="form-control" value="<?php echo (int)getSetting('staff_per_page', 12); ?>" min="1" max="36">
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="staff_show_departments" id="sw_st_dep" value="1" <?php echo getSetting('staff_show_departments', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_st_dep">Show Department Filter</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="staff_show_leadership" id="sw_st_lead" value="1" <?php echo getSetting('staff_show_leadership', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_st_lead">Highlight Leadership First</label>
                                </div>
                            </div>
                        </div>

                        <!-- Donation Gateways -->
                        <?php $donationChannelsForm = donationChannels(); ?>
                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-heart-fill me-2 text-danger"></i>Donations & Payment Channels</h6>
                        <p class="small text-muted mb-3">Only channels filled in here appear on the public Donate page. Leave a field empty to hide that channel.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">MTN MoMo Pay Merchant Code</label>
                                <input type="text" name="donations_momo_code" class="form-control" inputmode="numeric" placeholder="e.g. 7620" value="<?php echo attr($donationChannelsForm['mtn_momo']['code'] ?? ''); ?>">
                                <div class="form-text">Digits only. Donors pay by dialling *182*8*1*CODE*AMOUNT#. RWF only.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Airtel Money Merchant Code / Number</label>
                                <input type="text" name="donations_airtel_code" class="form-control" placeholder="Leave empty to hide Airtel Money" value="<?php echo attr($donationChannelsForm['airtel_money']['code'] ?? ''); ?>">
                                <div class="form-text">A merchant code or number, or a full USSD string starting with *. RWF only.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">PayPal Account Email</label>
                                <input type="email" name="donations_paypal_email" class="form-control" placeholder="Leave empty to hide PayPal" value="<?php echo attr($donationChannelsForm['paypal']['email'] ?? ''); ?>">
                                <div class="form-text">The PayPal account that receives gifts.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Bank Account Details</label>
                                <textarea name="donations_bank_details" class="form-control" rows="4" placeholder="Leave empty to hide bank transfer"><?php echo e($donationChannelsForm['bank_transfer']['details'] ?? ''); ?></textarea>
                                <div class="form-text">One detail per line: bank name, account name, account number, SWIFT code.</div>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Content Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 11. MEDIA & UPLOAD LIMITS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'media' ? '' : 'd-none'; ?>" id="panel-media" data-tab-name="media">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-images"></i> Media Upload Constraints & Compression</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_media">
                        <input type="hidden" name="tab" value="media">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Max Image Upload Size (Megabytes)</label>
                                <div class="input-group">
                                    <input type="number" name="media_max_image_size_mb" class="form-control" value="<?php echo (int)getSetting('media_max_image_size_mb', 5); ?>" min="1" max="50">
                                    <span class="input-group-text">MB</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Max Document Upload Size (Megabytes)</label>
                                <div class="input-group">
                                    <input type="number" name="media_max_document_size_mb" class="form-control" value="<?php echo (int)getSetting('media_max_document_size_mb', 20); ?>" min="1" max="100">
                                    <span class="input-group-text">MB</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Allowed Image Extensions</label>
                                <input type="text" name="media_allowed_image_types" class="form-control font-monospace" value="<?php echo attr(getSetting('media_allowed_image_types', 'jpg,jpeg,png,webp,gif')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Allowed Document Extensions</label>
                                <input type="text" name="media_allowed_doc_types" class="form-control font-monospace" value="<?php echo attr(getSetting('media_allowed_doc_types', 'pdf,doc,docx,xls,xlsx')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">JPEG Compression Quality (%)</label>
                                <input type="number" name="media_image_quality" class="form-control" value="<?php echo (int)getSetting('media_image_quality', 85); ?>" min="50" max="100">
                                <div class="form-text small">85% offers ideal quality-to-filesize balance</div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="media_generate_webp" id="sw_webp" value="1" <?php echo getSetting('media_generate_webp', 1) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="sw_webp">Auto-generate WebP Variants where supported</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info py-2 small mb-0 rounded-3">
                                    <i class="bi bi-shield-lock-fill me-1"></i> Executable file extensions (.php, .exe, .sh, .cgi, .phar) are strictly disallowed and rejected by the core upload validator.
                                </div>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Media Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 12. SECURITY POLICIES TAB -->
        <div class="settings-panel <?php echo $activeTab === 'security' ? '' : 'd-none'; ?>" id="panel-security" data-tab-name="security">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-shield-check"></i> Security & Authentication Policies</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_security">
                        <input type="hidden" name="tab" value="security">

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Admin Session Inactivity Timeout (Minutes)</label>
                                <input type="number" name="session_lifetime_minutes" class="form-control" value="<?php echo (int)getSetting('session_lifetime_minutes', 120); ?>" min="15" max="1440">
                                <div class="form-text small">Default: 120 minutes (2 hours)</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Minimum Password Length</label>
                                <input type="number" name="password_min_length" class="form-control" value="<?php echo (int)getSetting('password_min_length', 8); ?>" min="6" max="32">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Max Failed Login Attempts Before Lockout</label>
                                <input type="number" name="login_max_attempts" class="form-control" value="<?php echo (int)getSetting('login_max_attempts', 5); ?>" min="3" max="10">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Lockout Duration (Minutes)</label>
                                <input type="number" name="login_lockout_minutes" class="form-control" value="<?php echo (int)getSetting('login_lockout_minutes', 15); ?>" min="5" max="60">
                            </div>
                        </div>

                        <h6 class="fw-bold text-dark border-top pt-4 mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Active Security Status</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                                    <span class="small fw-semibold">CSRF Protection</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Active</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                                    <span class="small fw-semibold">Password Hashing</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Bcrypt / Argon2</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                                    <span class="small fw-semibold">Audit Activity Trail</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Enabled</span>
                                </div>
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                                    <i class="bi bi-save me-1"></i> Save Security Policies
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 13. SYSTEM DIAGNOSTICS TAB -->
        <div class="settings-panel <?php echo $activeTab === 'system' ? '' : 'd-none'; ?>" id="panel-system" data-tab-name="system">
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-cpu-fill text-primary"></i> Server Health & Environment Diagnostics</span>
                </div>
                <div class="p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">PHP Version</small>
                                <span class="fw-bold text-dark fs-5"><?php echo e($diagnostics['php_version']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">MySQL / Database Engine</small>
                                <span class="fw-bold text-dark fs-5"><?php echo e($diagnostics['mysql_version']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">Web Server</small>
                                <span class="fw-bold text-dark fs-6 text-truncate d-block"><?php echo e($diagnostics['server_software']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">Upload Max Filesize</small>
                                <span class="fw-bold text-dark"><?php echo e($diagnostics['upload_max_filesize']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">Post Max Size</small>
                                <span class="fw-bold text-dark"><?php echo e($diagnostics['post_max_size']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">Memory Limit</small>
                                <span class="fw-bold text-dark"><?php echo e($diagnostics['memory_limit']); ?></span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <small class="text-muted d-block">Max Execution Time</small>
                                <span class="fw-bold text-dark"><?php echo e($diagnostics['max_execution_time']); ?></span>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark border-top pt-4 mb-3">PHP Extensions & Writable Storage</h6>
                    <div class="row g-2">
                        <?php foreach ($diagnostics['extensions'] as $ext => $loaded): ?>
                        <div class="col-md-3 col-6">
                            <div class="d-flex align-items-center justify-content-between p-2 px-3 border rounded bg-white small">
                                <span class="font-monospace"><?php echo $ext; ?></span>
                                <?php if ($loaded): ?>
                                    <span class="badge bg-success"><i class="bi bi-check"></i></span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><i class="bi bi-x"></i></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php foreach ($diagnostics['storage_writable'] as $dir => $writable): ?>
                        <div class="col-md-4 col-12 mt-2">
                            <div class="d-flex align-items-center justify-content-between p-2 px-3 border rounded bg-white small">
                                <span class="fw-semibold">Storage: <?php echo $dir; ?></span>
                                <?php if ($writable): ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Writable</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">Not Writable</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- 14. MAINTENANCE MODE & BACKUPS & DANGER ZONE TAB -->
        <div class="settings-panel <?php echo $activeTab === 'maintenance' ? '' : 'd-none'; ?>" id="panel-maintenance" data-tab-name="maintenance">
            
            <!-- Maintenance Mode Card -->
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-tools text-warning"></i> Website Maintenance Mode</span>
                </div>
                <div class="p-4">
                    <form method="POST" class="settings-form">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="save_maintenance">
                        <input type="hidden" name="tab" value="maintenance">

                        <div class="p-3 bg-light rounded-3 border mb-4">
                            <div class="form-check form-switch d-flex align-items-center gap-3">
                                <input class="form-check-input fs-4 ms-0" type="checkbox" name="maintenance_mode" id="sw_maint_toggle" value="1" <?php echo getSetting('maintenance_mode') ? 'checked' : ''; ?>>
                                <div>
                                    <label class="form-check-label fw-bold text-dark fs-6" for="sw_maint_toggle">Enable Website Maintenance Mode</label>
                                    <div class="text-muted small">When enabled, public visitors see an official HTTP 503 maintenance page. Logged-in administrators can still access the site and admin panel.</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Maintenance Headline (English)</label>
                                <input type="text" name="maintenance_title" class="form-control" value="<?php echo attr(getSetting('maintenance_title', 'Website Under Maintenance')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Maintenance Headline (French)</label>
                                <input type="text" name="maintenance_title_fr" class="form-control" value="<?php echo attr(getSetting('maintenance_title_fr', 'Site Web en Maintenance')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Public Notice Description (English)</label>
                                <textarea name="maintenance_message" class="form-control" rows="3"><?php echo e(getSetting('maintenance_message')); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Public Notice Description (French)</label>
                                <textarea name="maintenance_message_fr" class="form-control" rows="3"><?php echo e(getSetting('maintenance_message_fr')); ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Estimated Return Date/Time (Optional)</label>
                                <input type="text" name="maintenance_estimated_return" class="form-control" value="<?php echo attr(getSetting('maintenance_estimated_return')); ?>" placeholder="e.g., Today at 18:00 CAT">
                            </div>
                            <div class="col-12 pt-3 border-top text-end">
                                <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm">
                                    <i class="bi bi-save me-1"></i> Save Maintenance Mode Settings
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Database Backups Card -->
            <div class="dash-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title"><i class="bi bi-database-down text-primary"></i> Database Backup Archive</span>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                        <input type="hidden" name="action" value="create_backup">
                        <input type="hidden" name="tab" value="maintenance">
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 shadow-sm" style="background: var(--accent); border-color: var(--accent);">
                            <i class="bi bi-plus-circle me-1"></i> Generate New Backup (.sql)
                        </button>
                    </form>
                </div>
                <div class="p-4">
                    <?php if (!empty($backups)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Backup Filename</th>
                                    <th>Filesize</th>
                                    <th>Created At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $b): ?>
                                <tr>
                                    <td>
                                        <i class="bi bi-filetype-sql text-primary me-2 fs-5"></i>
                                        <span class="fw-semibold font-monospace small"><?php echo e($b['filename']); ?></span>
                                    </td>
                                    <td><span class="badge bg-light text-dark border"><?php echo e($b['formatted_size']); ?></span></td>
                                    <td><span class="text-muted small"><?php echo e($b['created_at']); ?></span></td>
                                    <td class="text-end">
                                        <a href="?download_backup=<?php echo urlencode($b['filename']); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Permanently delete backup <?php echo attr($b['filename']); ?>?');">
                                            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                            <input type="hidden" name="action" value="delete_backup">
                                            <input type="hidden" name="backup_filename" value="<?php echo attr($b['filename']); ?>">
                                            <input type="hidden" name="tab" value="maintenance">
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Delete Backup">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-database display-6 d-block mb-2 text-secondary"></i>
                        No database backups generated yet. Click "Generate New Backup" to create one.
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="dash-card danger-zone-card mb-4 shadow-sm">
                <div class="dash-card-header">
                    <span class="dash-card-title text-danger"><i class="bi bi-exclamation-octagon-fill text-danger"></i> DANGER ZONE</span>
                    <span class="badge bg-danger text-white">Caution</span>
                </div>
                <div class="p-4">
                    <p class="small text-danger mb-4">Destructive actions require explicit administrator authorization and cannot be undone.</p>
                    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between">
                        <div>
                            <div class="fw-bold text-dark small">Reset Settings Group to Defaults</div>
                            <div class="text-muted small">Restore factory default values for a specific configuration group.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <form method="POST" class="d-flex gap-2" onsubmit="return confirm('Are you sure you want to reset this section to defaults? Any custom configuration in this group will be overwritten.');">
                                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                                <input type="hidden" name="action" value="reset_section">
                                <input type="hidden" name="tab" value="maintenance">
                                <select name="reset_group" class="form-select form-select-sm" required>
                                    <option value="">Choose section...</option>
                                    <option value="general">General Settings</option>
                                    <option value="branding">Branding & Colors</option>
                                    <option value="contact">Contact Information</option>
                                    <option value="seo">SEO & Analytics</option>
                                    <option value="homepage">Homepage Behavior</option>
                                    <option value="footer">Footer Settings</option>
                                    <option value="content">Content Modules</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Reset</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
// Tab Switching Controller with URL hash persistence
function switchTab(tabName, el) {
    document.querySelectorAll('.settings-panel').forEach(p => p.classList.add('d-none'));
    const targetPanel = document.getElementById('panel-' + tabName);
    if (targetPanel) {
        targetPanel.classList.remove('d-none');
    }

    document.querySelectorAll('.settings-nav-item').forEach(item => item.classList.remove('active'));
    if (el) {
        el.classList.add('active');
    }

    // Update URL hash without page reload
    window.location.hash = tabName;
}

// Restore tab from URL hash on load
window.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash.replace('#', '');
    if (hash) {
        const navItem = document.querySelector(`.settings-nav-item[onclick*="'${hash}'"]`);
        if (navItem) {
            switchTab(hash, navItem);
        }
    }
});

// Live SEO SERP Snippet Preview
function updateSerpPreview() {
    const titleInput = document.getElementById('seo_title_input');
    const descInput = document.getElementById('seo_desc_input');
    const previewTitle = document.getElementById('serp_preview_title');
    const previewDesc = document.getElementById('serp_preview_desc');

    if (titleInput && previewTitle) {
        previewTitle.innerText = titleInput.value.trim() || 'Vision Jeunesse Nouvelle | Empowering Youth in Rwanda';
    }
    if (descInput && previewDesc) {
        previewDesc.innerText = descInput.value.trim() || 'Empowering young Rwandans through sports, vocational training, arts & culture, peace building, and health initiatives.';
    }
}

// Live Color Palette Preview
function updateColorPreview() {
    const primary = document.getElementById('input_primary')?.value || '#0d47a1';
    const secondary = document.getElementById('input_secondary')?.value || '#00695c';
    const accent = document.getElementById('input_accent')?.value || '#f59e0b';
    const heading = document.getElementById('input_heading')?.value || '#0f172a';
    const text = document.getElementById('input_text')?.value || '#1e293b';

    const bPrimary = document.getElementById('previewBadgePrimary');
    const bSecondary = document.getElementById('previewBadgeSecondary');
    const bAccent = document.getElementById('previewBadgeAccent');
    const tHeading = document.getElementById('previewTextHeading');
    const tBody = document.getElementById('previewTextBody');

    if (bPrimary) bPrimary.style.background = primary;
    if (bSecondary) bSecondary.style.background = secondary;
    if (bAccent) bAccent.style.background = accent;
    if (tHeading) tHeading.style.color = heading;
    if (tBody) tBody.style.color = text;
}

// Client-side Settings Live Filter
const searchInput = document.getElementById('settingsSearchInput');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        filterSettings(this.value.toLowerCase().trim());
    });
}

function filterSettings(query) {
    if (!query) {
        document.querySelectorAll('.settings-form .row > div').forEach(el => el.style.display = '');
        return;
    }

    // Unhide all panels temporarily to search across tabs
    document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('d-none'));

    document.querySelectorAll('.settings-form .row > div').forEach(el => {
        const text = el.innerText.toLowerCase();
        el.style.display = text.includes(query) ? '' : 'none';
    });
}

// Unsaved changes detection
let isFormDirty = false;
document.querySelectorAll('.settings-form input, .settings-form textarea, .settings-form select').forEach(input => {
    input.addEventListener('change', () => isFormDirty = true);
});

document.querySelectorAll('.settings-form').forEach(form => {
    form.addEventListener('submit', () => isFormDirty = false);
});

window.addEventListener('beforeunload', (e) => {
    if (isFormDirty) {
        e.preventDefault();
        e.returnValue = 'Changes you made may not be saved.';
    }
});
</script>

<?php require_once INCLUDES_DIR . '/admin_footer.php'; ?>
