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

    // Build payment instructions from the configured channel details.
    $instructions = [];
    $merchantName = 'Vision Jeunesse Nouvelle';
    $channel = $channels[$paymentMethod];

    switch ($paymentMethod) {
        case 'mtn_momo':
            // MoMo Pay USSD takes a whole-number amount: no thousands separators.
            $momoAmount = max(1, (int)round($amount));
            $momoAmountLabel = number_format($momoAmount) . ' RWF';
            $ussd = "*182*8*1*{$channel['code']}*{$momoAmount}#";
            $instructions = [
                'type' => 'momo',
                'title' => 'MTN Mobile Money Instructions',
                'ussd_code' => $ussd,
                'merchant_code' => $channel['code'],
                'merchant_name' => $merchantName,
                'reference' => $transactionId,
                'steps' => [
                    "Dial {$ussd} on your MTN phone (or dial *182# and choose MoMoPay, then enter code {$channel['code']}).",
                    "Check that the recipient name shown is {$merchantName}.",
                    "Enter your MTN MoMo PIN to authorize the payment of {$momoAmountLabel}.",
                    "Keep the MTN confirmation SMS as your proof of payment, and quote {$transactionId} if you contact us."
                ]
            ];
            break;

        case 'airtel_money':
            $momoAmount = max(1, (int)round($amount));
            $momoAmountLabel = number_format($momoAmount) . ' RWF';
            $airtelCode = $channel['code'];
            if ($airtelCode[0] === '*') {
                // A ready-made USSD string was configured.
                $instructions = [
                    'type' => 'airtel',
                    'title' => 'Airtel Money Instructions',
                    'ussd_code' => $airtelCode,
                    'merchant_name' => $merchantName,
                    'reference' => $transactionId,
                    'steps' => [
                        "Dial {$airtelCode} on your Airtel phone.",
                        "Check that the recipient name shown is {$merchantName}.",
                        "Enter {$momoAmountLabel} and your PIN to complete the payment.",
                        "Keep the Airtel confirmation SMS as your proof of payment, and quote {$transactionId} if you contact us."
                    ]
                ];
            } else {
                $instructions = [
                    'type' => 'airtel',
                    'title' => 'Airtel Money Instructions',
                    'merchant_code' => $airtelCode,
                    'merchant_name' => $merchantName,
                    'reference' => $transactionId,
                    'steps' => [
                        "Dial *500# on your Airtel phone and choose the payment / merchant option.",
                        "Enter the merchant code or number {$airtelCode} ({$merchantName}).",
                        "Enter {$momoAmountLabel} and your PIN to complete the payment.",
                        "Keep the Airtel confirmation SMS as your proof of payment, and quote {$transactionId} if you contact us."
                    ]
                ];
            }
            break;

        case 'paypal':
            $paypalAmount = number_format($amount, 2) . ' ' . $currency;
            $instructions = [
                'type' => 'paypal',
                'title' => 'PayPal Instructions',
                'paypal_account' => $channel['email'],
                'reference' => $transactionId,
                'steps' => [
                    "Log in to PayPal and choose Send.",
                    "Send {$paypalAmount} to {$channel['email']}.",
                    "Add '{$transactionId}' in the note so we can match your gift."
                ]
            ];
            break;

        case 'bank_transfer':
            $instructions = [
                'type' => 'bank',
                'title' => 'Bank Transfer Information',
                'details' => $channel['details'],
                'currency' => $currency,
                'reference' => $transactionId,
                'steps' => [
                    "Make a transfer in {$currency} to the account above.",
                    "Crucial: please put '{$transactionId}' in the transfer narration / reference field.",
                    "Email your transfer slip to us if you would like a receipt."
                ]
            ];
            break;
    }

    echo json_encode([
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

} catch (Exception $e) {
    error_log('Donation API error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while recording your donation. Please try again.'
    ]);
}
