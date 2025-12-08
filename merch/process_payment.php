<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['items']) || !isset($input['customer'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid input data'
    ]);
    exit;
}

$items = $input['items'];
$customer = $input['customer'];
$notes = $input['notes'] ?? '';
$total = floatval($input['total']);

if (empty($items)) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong']);
    exit;
}

// Validate customer data
$customer_name = $conn->real_escape_string($customer['name']);
$customer_email = $conn->real_escape_string($customer['email']);
$customer_phone = $conn->real_escape_string($customer['phone']);
$customer_address = $conn->real_escape_string($customer['address']);

if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($customer_address)) {
    echo json_encode(['success' => false, 'message' => 'Data customer tidak lengkap']);
    exit;
}

// Generate unique order ID
$order_id = 'DS-' . date('YmdHis') . '-' . rand(1000, 9999);

// SIMPAN ORDER KE DATABASE TERLEBIH DAHULU
try {
    // Create orders table if not exists
    $conn->query("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(100) UNIQUE NOT NULL,
        customer_name VARCHAR(255) NOT NULL,
        customer_email VARCHAR(255) NOT NULL,
        customer_phone VARCHAR(50) NOT NULL,
        customer_address TEXT NOT NULL,
        total_amount DECIMAL(10,2) NOT NULL,
        payment_status VARCHAR(50) DEFAULT 'pending',
        notes TEXT,
        snap_token VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_order_id (order_id),
        INDEX idx_payment_status (payment_status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Create order_items table if not exists
    $conn->query("CREATE TABLE IF NOT EXISTS order_items (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(100) NOT NULL,
        product_id INT NOT NULL,
        product_name VARCHAR(255) NOT NULL,
        size VARCHAR(10),
        price DECIMAL(10,2) NOT NULL,
        quantity INT NOT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_order_id (order_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Insert order
    $stmt = $conn->prepare("INSERT INTO orders (order_id, customer_name, customer_email, customer_phone, customer_address, total_amount, notes, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssssds", $order_id, $customer_name, $customer_email, $customer_phone, $customer_address, $total, $notes);
    
    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan order: " . $stmt->error);
    }
    $stmt->close();

    // Insert order items
    $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, size, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($items as $item) {
        $product_id = (int)$item['id'];
        $product_name = $item['name'];
        $size = $item['size'] ?? null;
        $price = (float)$item['price'];
        $quantity = (int)$item['quantity'];
        $subtotal = $price * $quantity;
        
        $stmt_items->bind_param("sissdid", $order_id, $product_id, $product_name, $size, $price, $quantity, $subtotal);
        $stmt_items->execute();
    }
    $stmt_items->close();

} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan order: ' . $e->getMessage()]);
    exit;
}

// Prepare Midtrans items
$midtrans_items = [];
foreach ($items as $item) {
    $item_name = $item['name'];
    if (isset($item['size']) && !empty($item['size'])) {
        $item_name .= " (Size: {$item['size']})";
    }
    
    $midtrans_items[] = [
        'id' => $item['id'],
        'price' => (int)$item['price'],
        'quantity' => (int)$item['quantity'],
        'name' => $item_name
    ];
}

// Prepare Midtrans Snap request
$params = [
    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => (int)$total,
    ],
    'customer_details' => [
        'first_name' => $customer_name,
        'email' => $customer_email,
        'phone' => $customer_phone,
        'shipping_address' => [
            'first_name' => $customer_name,
            'phone' => $customer_phone,
            'address' => $customer_address,
        ]
    ],
    'item_details' => $midtrans_items,
    'callbacks' => [
        'finish' => BASE_URL . '/merch/payment_success.php?order_id=' . $order_id
    ]
];

// Call Midtrans Snap API
$ch = curl_init();
$url = MIDTRANS_IS_PRODUCTION 
    ? 'https://app.midtrans.com/snap/v1/transactions' 
    : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'Authorization: Basic ' . base64_encode(MIDTRANS_SERVER_KEY . ':')
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

if ($http_code !== 201) {
    // Rollback - delete order if Midtrans fails
    $conn->query("DELETE FROM order_items WHERE order_id = '$order_id'");
    $conn->query("DELETE FROM orders WHERE order_id = '$order_id'");
    
    echo json_encode([
        'success' => false, 
        'message' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.'
    ]);
    exit;
}

$midtrans_response = json_decode($response, true);

if (!isset($midtrans_response['token'])) {
    echo json_encode([
        'success' => false, 
        'message' => 'Token pembayaran tidak diterima'
    ]);
    exit;
}

$snap_token = $midtrans_response['token'];

// Update snap_token di database
$conn->query("UPDATE orders SET snap_token = '$snap_token' WHERE order_id = '$order_id'");

echo json_encode([
    'success' => true,
    'snap_token' => $snap_token,
    'order_id' => $order_id
]);
?>