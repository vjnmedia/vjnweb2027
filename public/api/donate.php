<?php
/**
 * Donation Processing API Endpoint
 * Handles asynchronous donation creation, validation, and payment instructions
 */

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(dirname(__DIR__)));
    require_once APP_ROOT . '/config/config.php';
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

// Read input (support both form POST and JSON body)
$rawInput = file_get_contents('php://input');
$jsonData = json_decode($rawInput, true);
$data = is_array($jsonData) ? $jsonData : $_POST;

// Extract & sanitize parameters
$donorName = trim($data['donor_name'] ?? '');
$donorEmail = trim($data['donor_email'] ?? '');
$donorPhone = trim($data['donor_phone'] ?? '');
$amount = (float)($data['amount'] ?? 0);
$currency = strtoupper(trim($data['currency'] ?? 'USD'));
$donationType = trim($data['type'] ?? $data['donation_type'] ?? 'one_time');
$designation = trim($data['designation'] ?? $data['program_designation'] ?? 'general');
$paymentMethod = trim($data['payment_method'] ?? 'paypal');
$message = trim($data['message'] ?? '');

// Validation
$errors = [];

if (empty($donorName) || strlen($donorName) < 2) {
    $errors[] = 'Please provide your full name.';
}

if (empty($donorEmail) || !filter_var($donorEmail, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid email address.';
}

if ($amount <= 0) {
    $errors[] = 'Please enter a valid donation amount.';
}

if (!in_array($currency, ['USD', 'RWF', 'EUR'])) {
    $currency = 'USD';
}

if (!in_array($donationType, ['one_time', 'monthly', 'annual'])) {
    $donationType = 'one_time';
}

// Only offer channels that are configured in Admin → Settings (see
// donationChannels()); never fall back to a method we cannot receive money on.
$channels = donationChannels();
if (empty($channels)) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'error' => 'Online donations are temporarily unavailable. Please contact us to give another way.'
    ]);
    exit;
}

if (!isset($channels[$paymentMethod])) {
    $errors[] = 'That payment method is not available right now. Please choose another one.';
}

$isMobileMoney = in_array($paymentMethod, ['mtn_momo', 'airtel_money'], true);

if ($isMobileMoney) {
    // Mobile Money wallets only move Rwandan francs; a USD/EUR figure dialled
    // into USSD would be taken as RWF.
    if ($currency !== 'RWF') {
        $errors[] = 'Mobile Money donations are paid in Rwandan francs (RWF). Please switch the currency to RWF.';
    }

    $cleanPhone = preg_replace('/[^0-9]/', '', $donorPhone);
    if (empty($cleanPhone) || strlen($cleanPhone) < 9) {
        $errors[] = 'Please provide a valid phone number for Mobile Money payment.';
    }
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => implode(' ', $errors),
        'errors' => $errors
    ]);
    exit;
}

// Generate unique transaction reference
$prefixMap = [
    'mtn_momo' => 'MOMO',
    'airtel_money' => 'AIRTEL',
    'paypal' => 'PAYPAL',
    'bank_transfer' => 'BANK'
];
$prefix = $prefixMap[$paymentMethod] ?? 'DON';
$randomSuffix = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
$transactionId = sprintf('VJN-%s-%s-%s', date('Ymd'), $prefix, $randomSuffix);

// Prepare donation data
$donationRecord = [
    'donor_name' => $donorName,
    'donor_email' => $donorEmail,
    'donor_phone' => $donorPhone,
    'amount' => $amount,
    'currency' => $currency,
    'type' => $donationType,
    'designation' => $designation,
    'payment_method' => $paymentMethod,
    'status' => 'pending',
    'transaction_id' => $transactionId,
    'message' => $message,
    'created_at' => date('Y-m-d H:i:s')
];

try {
    $donationId = DonationRepository::create($donationRecord);

    // Payment instructions from the configured channel details, in the
    // visitor's language (shown in the confirmation pop-up and emailed).
    $channel = $channels[$paymentMethod];
    $instructions = donationPaymentInstructions($paymentMethod, $channel, $amount, $currency, $transactionId, emailLang());

    $payload = json_encode([
        'success' => true,
        'message' => 'Thank you! Your donation request has been recorded.',
        'donation_id' => $donationId,
        'transaction_id' => $transactionId,
        'amount' => $amount,
        'currency' => $currency,
        'payment_method' => $paymentMethod,
        'donor_name' => $donorName,
        'donor_email' => $donorEmail,
        'donation_type' => $donationType,
        'designation' => $designation,
        'instructions' => $instructions,
        'created_at' => date('M d, Y H:i')
    ]);

    // Answer the donor first; the emails below are sent afterwards so nobody
    // waits on the mail server.
    if (!headers_sent()) {
        header('Content-Length: ' . strlen($payload));
        header('Connection: close');
    }
    echo $payload;
    finishResponse();

    $emailLang = emailLang();
    $donationRecord['id'] = $donationId;
    try {
        sendDonationPledgeEmail(
            $donationRecord,
            donationPaymentInstructions($paymentMethod, $channel, $amount, $currency, $transactionId, $emailLang),
            $emailLang
        );
    } catch (Throwable $e) {
        error_log('Donation pledge email failed: ' . $e->getMessage());
    }
    try {
        sendDonationAdminAlert($donationRecord);
    } catch (Throwable $e) {
        error_log('Donation admin alert failed: ' . $e->getMessage());
    }

} catch (Exception $e) {
    error_log('Donation API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while recording your donation. Please try again.'
    ]);
}
