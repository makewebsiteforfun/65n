<?php
// process-payment.php - Secure payment processing with email notification

// Configuration
$unitPrice = 49.99;
$paypalBusinessEmail = "dikastudios.gameverse@gmail.com";
$paypalTestMode = false;

$adminEmail = "Dikastadstudios@gmail.com";

if ($paypalTestMode) {
    $paypalUrl = "https://www.paypal.com/ncp/payment/Q3CJVC77J3Z3U";
} else {
    $paypalUrl = "https://www.paypal.com/cgi-bin/webscr";
}

$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$countryCode = filter_input(INPUT_POST, 'country_code', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$city = filter_input(INPUT_POST, 'city', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$street = filter_input(INPUT_POST, 'street', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$building = filter_input(INPUT_POST, 'building', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$floor = filter_input(INPUT_POST, 'floor', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$errors = [];

if (empty($name) || strlen($name) < 3) { $errors[] = "Invalid name"; }
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Invalid email"; }
if (empty($phone)) { $errors[] = "Invalid phone"; }
if (empty($city) || empty($street)) { $errors[] = "Address is required"; }
if ($quantity === false || $quantity < 1 || $quantity > 100) { $errors[] = "Invalid quantity"; }
if (empty($paymentMethod)) { $errors[] = "Payment method is required"; }

if (!empty($errors)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$isLaunch = true;
$subtotal = $unitPrice * $quantity;
$discountRate = 0;

if ($isLaunch) {
    if ($quantity >= 3) { $discountRate = 0.10; }
    elseif ($quantity == 2) { $discountRate = 0.05; }
}

$discountAmount = $subtotal * $discountRate;
$deliveryFee = 0;
$deliveryText = "Free Delivery";
if (!$isLaunch && $quantity < 2) {
    $deliveryFee = 4.00;
    $deliveryText = "$4.00";
}

$total = $subtotal - $discountAmount + $deliveryFee;

$orderData = [
    'name' => $name, 'email' => $email, 'phone' => $countryCode . $phone,
    'city' => $city, 'street' => $street, 'building' => $building, 'floor' => $floor,
    'quantity' => $quantity, 'unit_price' => $unitPrice, 'subtotal' => $subtotal,
    'discount_rate' => $discountRate, 'discount_amount' => $discountAmount,
    'delivery_fee' => $deliveryFee, 'total' => $total, 'payment_method' => $paymentMethod,
    'order_date' => date('Y-m-d H:i:s')
];

$orderId = uniqid('ORD-');
$orderFile = 'orders/' . $orderId . '.json';
if (!is_dir('orders')) { mkdir('orders', 0755, true); }
file_put_contents($orderFile, json_encode($orderData));

$logFile = fopen('orders.log', 'a');
fwrite($logFile, date('Y-m-d H:i:s') . " - Order $orderId: $paymentMethod - Total: $" . number_format($total, 2) . " - Email: $email\n");
fclose($logFile);

// Check if localhost - skip mail()
$isLocalhost = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1');

$adminEmailSent = false;
$customerEmailSent = false;

if (!$isLocalhost) {
    $adminSubject = "New Order Received - $orderId";
    $adminBody = "Order ID: $orderId\nName: $name\nEmail: $email\nPhone: $countryCode $phone\nCity: $city\nStreet: $street\nQuantity: $quantity\nTotal: $" . number_format($total, 2);
    
    $customerSubject = "Order Confirmation - The Rivals";
    $customerBody = "Dear $name,\nThank you for your order!\nOrder ID: $orderId\nTotal: $" . number_format($total, 2);
    
    $headers = "From: orders@therivals.com";
    
    $adminEmailSent = @mail($adminEmail, $adminSubject, $adminBody, $headers);
    $customerEmailSent = @mail($email, $customerSubject, $customerBody, $headers);
}

$emailLog = fopen('email.log', 'a');
fwrite($emailLog, date('Y-m-d H:i:s') . " | Order: $orderId | Localhost: " . ($isLocalhost ? "YES" : "NO") . "\n");
fclose($emailLog);

header('Content-Type: application/json');

if ($paymentMethod === 'paypal') {
    $paypalLink = $paypalUrl . "?cmd=_xclick&business=" . urlencode($paypalBusinessEmail) . "&item_name=" . urlencode("The Rivals Board Game x " . $quantity) . "&amount=" . number_format($total, 2, '.', '') . "&currency_code=USD&quantity=1";
    
    echo json_encode([
        'success' => true,
        'redirect' => $paypalLink,
        'order_id' => $orderId,
        'total' => number_format($total, 2),
        'email_sent' => $customerEmailSent
    ]);
} elseif ($paymentMethod === 'wish-money') {
    echo json_encode([
        'success' => true,
        'message' => 'Wish Money',
        'order_id' => $orderId,
        'total' => number_format($total, 2),
        'email_sent' => $customerEmailSent,
        'instructions' => 'Please visit any Wish Money store to pay $' . number_format($total, 2)
    ]);
} elseif ($paymentMethod === 'cod') {
    echo json_encode([
        'success' => true,
        'message' => 'Cash on Delivery',
        'order_id' => $orderId,
        'total' => number_format($total, 2),
        'email_sent' => $customerEmailSent,
        'instructions' => 'Payment will be collected upon delivery.'
    ]);
} else {
    echo json_encode(['success' => false, 'errors' => ['Invalid payment method']]);
}
