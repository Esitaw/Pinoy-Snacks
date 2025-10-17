<?php
header('Content-Type: application/json; charset=utf-8');

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    echo json_encode(['success' => false, 'error' => 'Invalid JSON input']);
    exit;
}

$required = ['snack', 'price', 'cash', 'quantity'];
foreach ($required as $r) {
    if (!isset($data[$r]) || $data[$r] === '') {
        echo json_encode(['success' => false, 'error' => "Field '$r' is required"]);
        exit;
    }
}

$snack = trim($data['snack']);
$price = floatval($data['price']);
$cash = floatval($data['cash']);
$quantity = intval($data['quantity']);

if ($price <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid price or quantity']);
    exit;
}
if ($cash < 0) {
    echo json_encode(['success' => false, 'error' => 'Cash cannot be negative']);
    exit;
}

$total = $price * $quantity;

if ($cash < $total) {
    echo json_encode(['success' => false, 'error' => 'Insufficient cash provided', 'total' => $total]);
    exit;
}

$change = round($cash - $total, 2);

echo json_encode([
    'success' => true,
    'snack' => $snack,
    'quantity' => $quantity,
    'total' => $total,
    'cash' => $cash,
    'change' => $change
]);
?>
