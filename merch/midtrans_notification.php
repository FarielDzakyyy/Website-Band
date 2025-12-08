<?php
/**
 * Midtrans Notification Handler
 * URL ini harus didaftarkan di Midtrans Dashboard > Settings > Configuration
 * Payment Notification URL: http://yourdomain.com/merch/midtrans_notification.php
 */

require_once 'config.php';

// Read notification from Midtrans
$json = file_get_contents('php://input');
$notification = json_decode($json);

// Log notification untuk debugging
error_log("Midtrans Notification: " . $json);

if (!$notification) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid notification']);
    exit;
}

// Extract data
$order_id = $notification->order_id ?? '';
$transaction_status = $notification->transaction_status ?? '';
$fraud_status = $notification->fraud_status ?? '';
$payment_type = $notification->payment_type ?? '';

if (empty($order_id)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Order ID not found']);
    exit;
}

// Verify signature key
$server_key = MIDTRANS_SERVER_KEY;
$hashed = hash('sha512', $order_id . $notification->status_code . $notification->gross_amount . $server_key);

if ($hashed !== $notification->signature_key) {
    http_response_code(403);
    error_log("Invalid signature for order: $order_id");
    exit;
}

// Determine payment status
$payment_status = 'pending';

if ($transaction_status == 'capture') {
    if ($fraud_status == 'accept') {
        $payment_status = 'success';
    }
} else if ($transaction_status == 'settlement') {
    $payment_status = 'success';
} else if ($transaction_status == 'pending') {
    $payment_status = 'pending';
} else if ($transaction_status == 'deny' || $transaction_status == 'expire' || $transaction_status == 'cancel') {
    $payment_status = 'failed';
}

// Update order status in database
try {
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, updated_at = NOW() WHERE order_id = ?");
    $stmt->bind_param("ss", $payment_status, $order_id);
    $stmt->execute();
    $stmt->close();
    
    error_log("Order $order_id updated to status: $payment_status");
    
    // If payment success, reduce stock
    if ($payment_status == 'success') {
        // Get order items
        $result = $conn->query("SELECT * FROM order_items WHERE order_id = '$order_id'");
        
        while ($item = $result->fetch_assoc()) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $size = $item['size'];
            
            if ($size) {
                // Update size stock for kaos
                $conn->query("UPDATE merchandise_sizes SET stock = stock - $quantity WHERE merch_id = $product_id AND size = '$size'");
            } else {
                // Update regular stock
                $conn->query("UPDATE merchandise SET stock = stock - $quantity WHERE id = $product_id");
            }
        }
        
        error_log("Stock updated for order: $order_id");
    }
    
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Notification processed']);
    
} catch (Exception $e) {
    error_log("Database error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
?>