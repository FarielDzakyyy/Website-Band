<?php
session_start();
require_once 'config.php';

$order_id = $_GET['order_id'] ?? '';

if (empty($order_id)) {
    header('Location: merch.php');
    exit;
}

// Get order details from database
$stmt = $conn->prepare("SELECT * FROM orders WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    header('Location: merch.php');
    exit;
}

// Get order items
$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("s", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil - Dua Serupa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Arial', sans-serif; 
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .success-container { 
            background: rgba(26, 26, 46, 0.9);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            max-width: 600px;
            width: 100%;
            text-align: center;
            border: 2px solid #d6792f;
        }
        
        .success-icon { 
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #4CAF50, #8BC34A);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: scaleIn 0.5s ease-out;
        }
        
        .success-icon i {
            font-size: 50px;
            color: white;
        }
        
        @keyframes scaleIn {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        h1 {
            color: #4CAF50;
            font-size: 2.5em;
            margin-bottom: 15px;
        }
        
        .order-info {
            background: rgba(0, 0, 0, 0.3);
            padding: 25px;
            border-radius: 15px;
            margin: 30px 0;
            text-align: left;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .info-label {
            color: #aaa;
            font-weight: 600;
        }
        
        .info-value {
            color: #fff;
            font-weight: bold;
        }
        
        .order-id {
            color: #d6792f;
            font-size: 1.2em;
        }
        
        .items-list {
            margin: 20px 0;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .item:last-child {
            border-bottom: none;
        }
        
        .total-row {
            font-size: 1.3em;
            color: #ff9966;
            font-weight: bold;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #d6792f;
        }
        
        .message {
            background: rgba(214, 121, 47, 0.1);
            border: 2px solid #d6792f;
            border-radius: 10px;
            padding: 20px;
            margin: 25px 0;
            color: #ff9966;
        }
        
        .message i {
            margin-right: 10px;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .btn {
            flex: 1;
            min-width: 150px;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(214, 121, 47, 0.4);
        }
        
        .btn-whatsapp {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            color: white;
        }
        
        .btn-whatsapp:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }
        
        @media (max-width: 768px) {
            .success-container {
                padding: 30px 20px;
            }
            
            h1 {
                font-size: 2em;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
    <script>
        // Clear cart after successful payment
        window.addEventListener('DOMContentLoaded', function() {
            localStorage.removeItem('duaserupa_cart');
            console.log('Cart cleared after successful payment');
        });
    </script>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1>Pembayaran Berhasil!</h1>
        <p style="color: #aaa; font-size: 1.1em; margin-bottom: 30px;">
            Terima kasih atas pembelian Anda
        </p>
        
        <div class="order-info">
            <div class="info-row">
                <span class="info-label">Order ID:</span>
                <span class="info-value order-id"><?php echo htmlspecialchars($order_id); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Nama:</span>
                <span class="info-value"><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?php echo htmlspecialchars($order['customer_email']); ?></span>
            </div>
            
            <div class="info-row">
                <span class="info-label">No. WhatsApp:</span>
                <span class="info-value"><?php echo htmlspecialchars($order['customer_phone']); ?></span>
            </div>
            
            <div class="items-list">
                <h3 style="color: #d6792f; margin-bottom: 15px;">
                    <i class="fas fa-shopping-bag"></i> Item yang Dibeli:
                </h3>
                <?php foreach ($items as $item): ?>
                <div class="item">
                    <div>
                        <?php echo htmlspecialchars($item['product_name']); ?>
                        <?php if ($item['size']): ?>
                            <small style="color: #aaa;"> (<?php echo htmlspecialchars($item['size']); ?>)</small>
                        <?php endif; ?>
                        <br>
                        <small style="color: #aaa;">
                            <?php echo $item['quantity']; ?>x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?>
                        </small>
                    </div>
                    <div style="font-weight: bold; color: #ff9966;">
                        Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <div class="total-row">
                    <div style="display: flex; justify-content: space-between;">
                        <span>TOTAL:</span>
                        <span>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="message">
            <i class="fas fa-info-circle"></i>
            <strong>Proses Selanjutnya:</strong><br>
            Kami akan menghubungi Anda via WhatsApp untuk konfirmasi pengiriman dalam 1x24 jam.
        </div>
        
        <div class="btn-group">
            <a href="merch.php" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i>
                Belanja Lagi
            </a>
            <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Halo,%20saya%20ingin%20konfirmasi%20pesanan%20<?php echo urlencode($order_id); ?>" 
               class="btn btn-whatsapp" target="_blank">
                <i class="fab fa-whatsapp"></i>
                Hubungi via WhatsApp
            </a>
        </div>
    </div>
</body>
</html>