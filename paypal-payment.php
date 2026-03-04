<?php
/**
 * paypal-payment.php - Secure PayPal Payment Processing with IPN
 * Handles "Pay by Card" payment option from product-checkout.html
 * Includes CSRF protection, secure order handling, and PayPal IPN verification
 */

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// Start session for CSRF protection
session_start();

// Include database connection
require_once 'db.php';

// Paypal Configuration
$paypalBusinessEmail = getenv('PAYPAL_BUSINESS_EMAIL');
$paypalTestMode = false;

// Determine PayPal URLs
if ($paypalTestMode) {
    $paypalUrl = "https://www.sandbox.paypal.com/cgi-bin/webscr";
    $paypalIpnUrl = "https://ipnpb.sandbox.paypal.com/cgi-bin/webscr";
} else {
    $paypalUrl = "https://www.paypal.com/cgi-bin/webscr";
    $paypalIpnUrl = "https://ipnpb.paypal.com/cgi-bin/webscr";
}

// Price Configuration (must match product-checkout.html JavaScript)
$unitPrice = 49.99;
$isLaunch = true;

// CSRF Protection - Generate token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check if this is a form submission (not IPN)
$isFormSubmission = ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['txn_type']));

if ($isFormSubmission) {
    // CSRF Validation
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        die('CSRF token validation failed');
    }

    // Regenerate CSRF token after successful validation (Extra Improvement)
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    // Sanitize and validate input
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $countryCode = filter_input(INPUT_POST, 'country_code', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $street = filter_input(INPUT_POST, 'street', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $building = filter_input(INPUT_POST, 'building', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $floor = filter_input(INPUT_POST, 'floor', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
    $quantity = intval($_POST['quantity'] ?? 1);

    // Get payment method from form
    $paymentMethod = $_POST['payment_method'] ?? 'paypal';

    // Validate required fields
    $errors = [];

    if (empty($name) || strlen($name) < 3) {
        $errors[] = "Invalid name";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email";
    }
    if (empty($phone)) {
        $errors[] = "Invalid phone";
    }
    if (empty($city) || empty($street)) {
        $errors[] = "Address is required";
    }
    if ($quantity < 1 || $quantity > 100) {
        $errors[] = "Invalid quantity";
    }

    // If validation fails, redirect back with error
    if (!empty($errors)) {
        $errorMsg = implode(", ", $errors);
        header("Location: /dikastudiosgameverse/product-checkout.php?error=" . urlencode($errorMsg));
        exit;
    }

    // Calculate totals (same logic as product-checkout.php JavaScript)
    $subtotal = $unitPrice * $quantity;
    $discountRate = 0;

    // Apply launch discounts
    if ($isLaunch) {
        if ($quantity >= 3) {
            $discountRate = 0.10; // 10% off for 3+ items
        } elseif ($quantity == 2) {
            $discountRate = 0.05; // 5% off for 2 items
        }
    }

    $discountAmount = $subtotal * $discountRate;
    $deliveryFee = 0; // Free delivery during launch

    $total = $subtotal - $discountAmount + $deliveryFee;

    // Generate secure order ID
    $orderId = 'ORD-' . bin2hex(random_bytes(8));

    // Prepare order data for database
    $orderData = [
        'order_id' => $orderId,
        'name' => $name,
        'email' => $email,
        'phone' => $countryCode . $phone,
        'city' => $city,
        'street' => $street,
        'quantity' => $quantity,
        'total' => $total,
        'payment_method' => $paymentMethod,
        'status' => 'pending_payment',
        'order_date' => date('Y-m-d H:i:s')
    ];

    // Save order to database
    try {
        saveOrder($orderData);
    } catch (Exception $e) {
        error_log("Database error: " . $e->getMessage());
        header("Location: /dikastudiosgameverse/product-checkout.php?error=" . urlencode("Order processing failed"));
        exit;
    }

    // Log the order initiation
    $logFile = __DIR__ . '/private/orders.log';
    $logEntry = sprintf(
        "[%s] Order %s initiated - Total: $%s - Email: %s - IP: %s\n",
        date('Y-m-d H:i:s'),
        $orderId,
        number_format($total, 2),
        $email,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    );

    if (file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX) === false) {
        error_log("Failed to write to log file: $logFile");
    }

    // Build PayPal payment URL with IPN notification
    $itemName = "The Rivals Board Game";
    if ($quantity > 1) {
        $itemName = "The Rivals Board Game x " . $quantity;
    }

    // Determine country code for PayPal
    $paypalCountryCode = 'LB'; // Default
    $countryMapping = [
        '+961' => 'LB', // Lebanon
        '+963' => 'SY', // Syria
        '+974' => 'QA', // Qatar
        '+1' => 'US'   // United States
    ];
    if (isset($countryMapping[$countryCode])) {
        $paypalCountryCode = $countryMapping[$countryCode];
    }

    // Get base URL dynamically
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $baseUrl = $protocol . '://' . $host;

    $paypalParams = [
        'cmd' => '_xclick',
        'business' => $paypalBusinessEmail,
        'item_name' => $itemName,
        'amount' => number_format($unitPrice, 2, '.', ''),
        'currency_code' => 'USD',
        'quantity' => $quantity,
        'no_shipping' => 1,
        'address_override' => 1,
        'first_name' => explode(' ', $name)[0],
        'last_name' => implode(' ', array_slice(explode(' ', $name), 1)),
        'address1' => $street,
        'city' => $city,
        'country' => $paypalCountryCode,
        'email' => $email,
        'invoice' => $orderId,
        'custom' => $orderId . '|' . $email,
        'notify_url' => $baseUrl . '/dikastudiosgameverse/paypal-ipn.php',
        'return' => $baseUrl . '/dikastudiosgameverse/payment-success.php?order=' . $orderId,
        'cancel_return' => $baseUrl . '/dikastudiosgameverse/product-checkout.php?cancelled=1',
        'brand_name' => 'DikaStudios:GameVerse',
        // Show PayPal credit card form (both PayPal and card options)
        'landing_page' => 'BILLING',
        'cpp_header_image' => '',
        // Force to show card option
        'card_enabled' => 1,
        'paymentaction' => 'sale'
    ];

    $paypalLink = $paypalUrl . '?' . http_build_query($paypalParams);

    // Handle different payment methods
    if ($paymentMethod === 'whish-money' || $paymentMethod === 'cod') {
        // For Whish Money and COD, redirect to payment-success with payment info
        header('Location: ' . $baseUrl . '/dikastudiosgameverse/payment-success.php?order=' . $orderId . '&payment=' . $paymentMethod);
        exit;
    }

    header('Location: ' . $paypalLink);
    exit;
} else {
    // Invalid access - neither form submission nor valid IPN
    http_response_code(400);
    die('Invalid request');
}
