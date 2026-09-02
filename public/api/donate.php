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

$validMethods = ['mtn_momo', 'airtel_money', 'paypal', 'bank_transfer'];
if (!in_array($paymentMethod, $validMethods)) {
    $paymentMethod = 'paypal';
}

// Validate Rwandan mobile phone for mobile money
if (in_array($paymentMethod, ['mtn_momo', 'airtel_money'])) {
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

    // Build specific payment instructions
    $instructions = [];
    $merchantNumber = '+250 784 847 218';
    $merchantName = 'Vision Jeunesse Nouvelle';

    switch ($paymentMethod) {
        case 'mtn_momo':
            $formattedAmount = number_format($amount);
            $instructions = [
                'type' => 'momo',
                'title' => 'MTN Mobile Money Instructions',
                'ussd_code' => "*182*8*1*0784847218*{$formattedAmount}#",
                'merchant_number' => $merchantNumber,
                'merchant_name' => $merchantName,
                'reference' => $transactionId,
                'steps' => [
                    "Dial *182*8*1*0784847218*{$formattedAmount}# on your MTN phone (or dial *182# and select MoMoPay).",
                    "Confirm recipient name: {$merchantName}.",
                    "Enter your MTN MoMo PIN to authorize the payment of {$formattedAmount} {$currency}.",
                    "Save the MTN confirmation SMS containing your reference number."
                ]
            ];
            break;

        case 'airtel_money':
            $formattedAmount = number_format($amount);
            $instructions = [
                'type' => 'airtel',
                'title' => 'Airtel Money Instructions',
                'ussd_code' => "*500#",
                'merchant_number' => $merchantNumber,
                'merchant_name' => $merchantName,
                'reference' => $transactionId,
                'steps' => [
                    "Dial *500# on your Airtel phone.",
                    "Select Pay Bill / Send Money.",
                    "Enter Merchant Number {$merchantNumber} ({$merchantName}).",
                    "Enter Amount: {$formattedAmount} {$currency} and Reference: {$transactionId}.",
                    "Enter your PIN to complete the transaction."
                ]
            ];
            break;

        case 'paypal':
            $instructions = [
                'type' => 'paypal',
                'title' => 'PayPal Checkout',
                'paypal_account' => 'donate@visionjeunessenouvelle.org.rw',
                'reference' => $transactionId,
                'steps' => [
                    "Your pledge reference {$transactionId} has been registered.",
                    "Proceed to complete payment securely via PayPal gateway or direct donation link."
                ]
            ];
            break;

        case 'bank_transfer':
            $instructions = [
                'type' => 'bank',
                'title' => 'Bank Wire Transfer Information',
                'bank_name' => 'Bank of Kigali (BK)',
                'account_name' => 'Vision Jeunesse Nouvelle',
                'account_number' => '0070-1234567-89',
                'swift_code' => 'BOKABE24',
                'currency' => $currency,
                'reference' => $transactionId,
                'steps' => [
                    "Initiate a wire transfer from your bank to Bank of Kigali.",
                    "Account Name: Vision Jeunesse Nouvelle | Account No: 0070-1234567-89.",
                    "SWIFT Code: BOKABE24.",
                    "Crucial: Please include '{$transactionId}' in the transfer narration/reference field."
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
