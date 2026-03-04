<?php
/**
 * paypal-ipn.php - PayPal Instant Payment Notification (IPN) Handler
 * Verifies PayPal payments and updates order status in database
 * This ensures orders are only marked as "paid" after PayPal confirms payment
 */

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// Include database connection
require_once 'db.php';

// PayPal Configuration (must match paypal-payment.php)
$paypalBusinessEmail = getenv('PAYPAL_BUSINESS_EMAIL');
$paypalTestMode = false;

// Determine PayPal IPN URL
if ($paypalTestMode) {
    $paypalIpnUrl = "https://ipnpb.sandbox.paypal.com/cgi-bin/webscr";
} else {
    $paypalIpnUrl = "https://ipnpb.paypal.com/cgi-bin/webscr";
}

// Read POST data from PayPal
$rawPostData = file_get_contents('php://input');
$rawPostArray = explode('&', $rawPostData);

$myPost = [];
foreach ($rawPostArray as $keyval) {
    $keyval = explode('=', $keyval);
    if (count($keyval) == 2) {
        $myPost[$keyval[0]] = urldecode($keyval[1]);
    }
}

// Build verification request
$req = 'cmd=_notify-validate';
foreach ($myPost as $key => $value) {
    $req .= "&$key=" . urlencode($value);
}

// Verify with PayPal using cURL
$ch = curl_init($paypalIpnUrl);
curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: Close']);

$res = curl_exec($ch);

// Check for cURL errors
if ($res === false) {
    $curlError = curl_error($ch);
    $logFile = __DIR__ . '/private/ipn.log';
    file_put_contents($logFile, "[" . date('Y-m-d H:i:s') . "] CURL ERROR: $curlError\n", FILE_APPEND | LOCK_EX);
}
curl_close($ch);

// Log IPN received for debugging
$logFile = __DIR__ . '/private/ipn.log';
$logEntry = sprintf(
    "[%s] IPN Received - txn_id: %s, payment_status: %s, amount: %s %s\n",
    date('Y-m-d H:i:s'),
    $myPost['txn_id'] ?? 'unknown',
    $myPost['payment_status'] ?? 'unknown',
    $myPost['mc_gross'] ?? 'unknown',
    $myPost['mc_currency'] ?? 'unknown'
);
file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);

// Verify response
if (strcmp($res, "VERIFIED") == 0) {
    // Check payment status
    if (($myPost['payment_status'] ?? '') === 'Completed') {
        // Validate transaction type - only accept web_accept for Buy Now purchases
        if (($myPost['txn_type'] ?? '') !== 'web_accept') {
            $logEntry = sprintf(
                "[%s] INVALID TXN_TYPE - Expected: web_accept, Got: %s\n",
                date('Y-m-d H:i:s'),
                $myPost['txn_type'] ?? 'none'
            );
            file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
            exit;
        }
        
        // Get order ID from custom field (format: orderId|email)
        $customField = $myPost['custom'] ?? '';
        $customParts = explode('|', $customField);
        $orderId = preg_replace('/[^A-Za-z0-9\-_]/', '', $customParts[0] ?? '');
        
        // Verify transaction ID
        $txnId = $myPost['txn_id'] ?? '';
        
        // Verify business email
        if ($myPost['business'] === $paypalBusinessEmail || $myPost['receiver_email'] === $paypalBusinessEmail) {
            // Verify currency
            if ($myPost['mc_currency'] === 'USD') {
                // Get order from database
                $order = getOrderById($orderId);
                
                if ($order) {
                    // Check if order is already marked as completed
                    if ($order['status'] === 'completed') {
                        $logEntry = sprintf(
                            "[%s] ALREADY COMPLETED - Order: %s\n",
                            date('Y-m-d H:i:s'),
                            $orderId
                        );
                        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
                        exit;
                    }
                    
                    // Verify amount matches (prevent manipulation)
                    $expectedAmount = number_format($order['total'], 2, '.', '');
                    $paidAmount = $myPost['mc_gross'];
                    
                    if (bccomp($expectedAmount, $paidAmount, 2) === 0) {
                        // Update order status to completed in database
                        updateOrderStatus($orderId, 'completed');
                        
                        // Log successful payment
                        $logEntry = sprintf(
                            "[%s] Payment VERIFIED - Order: %s - Amount: $%s - Txn: %s\n",
                            date('Y-m-d H:i:s'),
                            $orderId,
                            $paidAmount,
                            $myPost['txn_id'] ?? 'unknown'
                        );
                        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
                    } else {
                        // Amount mismatch - possible fraud
                        $logEntry = sprintf(
                            "[%s] AMOUNT MISMATCH - Order: %s - Expected: $%s Paid: $%s\n",
                            date('Y-m-d H:i:s'),
                            $orderId,
                            $expectedAmount,
                            $paidAmount
                        );
                        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
                    }
                } else {
                    // Order not found in database
                    $logEntry = sprintf(
                        "[%s] ORDER NOT FOUND - Order ID: %s\n",
                        date('Y-m-d H:i:s'),
                        $orderId
                    );
                    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
                }
            } else {
                // Invalid currency
                $logEntry = sprintf(
                    "[%s] INVALID CURRENCY - Order: %s - Currency: %s\n",
                    date('Y-m-d H:i:s'),
                    $orderId,
                    $myPost['mc_currency'] ?? 'unknown'
                );
                file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
            }
        } else {
            // Wrong business email
            $logEntry = sprintf(
                "[%s] WRONG BUSINESS EMAIL - Expected: %s, Received: %s\n",
                date('Y-m-d H:i:s'),
                $paypalBusinessEmail,
                $myPost['business'] ?? $myPost['receiver_email'] ?? 'unknown'
            );
            file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
        }
    } else {
        // Payment not completed (pending, failed, etc.)
        $logEntry = sprintf(
            "[%s] PAYMENT NOT COMPLETED - Status: %s\n",
            date('Y-m-d H:i:s'),
            $myPost['payment_status'] ?? 'unknown'
        );
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
} else if (strcmp($res, "INVALID") == 0) {
    // PayPal says this is invalid
    $logEntry = sprintf(
        "[%s] IPN INVALID - Data: %s\n",
        date('Y-m-d H:i:s'),
        json_encode($myPost)
    );
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

// Respond to PayPal with 200 OK
http_response_code(200);
exit;
