<?php
// ── save_order.php — Save Cart Orders to Database ────────────
session_start();

// Only logged-in users can place orders
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

// Get JSON body from fetch() call
$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data || !isset($data['cart']) || !is_array($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid cart data']);
    exit();
}

$cart = $data['cart'];

if (count($cart) === 0) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit();
}

// Prepare insert statement
$stmt = $conn->prepare(
    'INSERT INTO orders (product_name, price, qty, total, status) VALUES (?, ?, ?, ?, ?)'
);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'DB prepare error: ' . $conn->error]);
    exit();
}

$inserted = 0;
$errors   = [];

foreach ($cart as $item) {
    $name   = isset($item['name'])     ? trim($item['name'])        : '';
    $price  = isset($item['price'])    ? floatval($item['price'])   : 0;
    $qty    = isset($item['qty'])      ? intval($item['qty'])        : 1;
    $total  = isset($item['subtotal']) ? floatval($item['subtotal']): $price * $qty;
    $status = 'pending';

    if ($name === '') { $errors[] = 'Skipped item with empty name'; continue; }

    $stmt->bind_param('sddds', $name, $price, $qty, $total, $status);

    if ($stmt->execute()) {
        $inserted++;
    } else {
        $errors[] = 'Failed to save: ' . $name;
    }
}

$stmt->close();
$conn->close();

echo json_encode([
    'success'  => $inserted > 0,
    'inserted' => $inserted,
    'errors'   => $errors,
    'message'  => $inserted > 0
        ? "✅ {$inserted} order(s) saved successfully!"
        : '❌ No orders were saved.'
]);
?>