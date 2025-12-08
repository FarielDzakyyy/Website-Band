<?php
session_start();
require_once 'config.php';

$order_id = $_GET['order_id'] ?? $_POST['order_id'] ?? '';
$error_message = $_GET['message'] ?? 'Pembayaran gagal';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Gagal - Dua Serupa</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f5f5f5; }
        .error-box { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
        .error-icon { color: #f44336; font-size: 60px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="error-box">
        <div class="error-icon">✗</div>
        <h1>Pembayaran Gagal</h1>
        <p><?php echo htmlspecialchars($error_message); ?></p>
        <?php if($order_id): ?>
        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
        <?php endif; ?>
        <br>
        <a href="merch.php" style="background: #d6792f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">
            Kembali ke Merchandise
        </a>
        <a href="cart.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            Lihat Keranjang
        </a>
    </div>
</body>
</html>