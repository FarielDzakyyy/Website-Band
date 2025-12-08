<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../Register dan login/login.php");
    exit;
}

require_once 'config.php';

$user_name = $_SESSION['username'] ?? 'Guest';
$user_email = $_SESSION['email'] ?? '';
$user_phone = $_SESSION['phone'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Dua Serupa</title>
    <link rel="stylesheet" href="merch.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="cart.js"></script>

    <!-- Midtrans Snap.js -->
    <script type="text/javascript"
        src="https://app.<?php echo MIDTRANS_IS_PRODUCTION ? '' : 'sandbox.'; ?>midtrans.com/snap/snap.js"
        data-client-key="<?php echo MIDTRANS_CLIENT_KEY; ?>">
    </script>

    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .checkout-section {
            background: rgba(20, 20, 20, 0.9);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #333;
        }

        .section-title {
            color: #d6792f;
            font-size: 1.5em;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #d6792f;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            background: rgba(0, 0, 0, 0.3);
            border: 2px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 15px;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #d6792f;
        }

        .order-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            background: rgba(30, 30, 30, 0.5);
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .order-item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            object-fit: cover;
        }

        .order-item-details {
            flex: 1;
        }

        .order-item-name {
            color: #fff;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .order-item-price {
            color: #d6792f;
            font-size: 0.9em;
        }

        .order-summary {
            background: rgba(214, 121, 47, 0.1);
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #d6792f;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            color: #ccc;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 2px solid #d6792f;
            margin-top: 15px;
            font-size: 1.3em;
            font-weight: bold;
            color: #fff;
        }

        .pay-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
        }

        .pay-btn:hover {
            background: linear-gradient(135deg, #ff9966 0%, #ffcc99 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(214, 121, 47, 0.4);
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="checkout-container">

        <!-- Billing Information -->
        <div class="checkout-section">
            <h2 class="section-title">
                <i class="fas fa-user-circle"></i> Informasi Pembeli
            </h2>

            <form id="checkoutForm">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap *</label>
                    <input type="text" id="customerName" value="<?php echo htmlspecialchars($user_name); ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email *</label>
                    <input type="email" id="customerEmail" value="<?php echo htmlspecialchars($user_email); ?>" required>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No. WhatsApp *</label>
                    <input type="tel" id="customerPhone" value="<?php echo htmlspecialchars($user_phone); ?>" required placeholder="08123456789">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap *</label>
                    <textarea id="customerAddress" rows="4" required placeholder="Jl. Contoh No. 123, Kota, Provinsi, Kode Pos"></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                    <textarea id="orderNotes" rows="3" placeholder="Contoh: Kirim sore hari, warna merah, dll"></textarea>
                </div>
            </form>
        </div>

        <!-- Order Summary -->
        <div class="checkout-section">
            <h2 class="section-title">
                <i class="fas fa-receipt"></i> Ringkasan Pesanan
            </h2>

            <div id="orderItems">
                <!-- Items will be loaded here -->
            </div>

            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotalAmount">Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Admin:</span>
                    <span>Rp 0</span>
                </div>
                <div class="summary-row">
                    <span>Ongkos Kirim:</span>
                    <span style="color: #2ecc71;">GRATIS</span>
                </div>
                <div class="summary-total">
                    <span>TOTAL PEMBAYARAN:</span>
                    <span style="color: #ff9966;" id="totalAmount">Rp 0</span>
                </div>
            </div>

            <button class="pay-btn" onclick="processPayment()">
                <i class="fas fa-credit-card"></i> BAYAR SEKARANG
            </button>

            <a href="cart.php" style="display: block; text-align: center; margin-top: 15px; color: #aaa; text-decoration: none;">
                <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
            </a>
        </div>

    </div>

<script>
    // Render order items
    function renderOrderItems() {
        if (cart.items.length === 0) {
            window.location.href = 'cart.php';
            return;
        }

        const container = document.getElementById('orderItems');
        let html = '';

        cart.items.forEach(item => {
            const subtotal = parseFloat(item.price) * parseInt(item.quantity);
            html += `
                <div class="order-item">
                    <img src="${item.image}" alt="${item.name}" class="order-item-image" onerror="this.src='https://via.placeholder.com/80'">
                    <div class="order-item-details">
                        <div class="order-item-name">${item.name}</div>
                        ${item.size ? `<div style="color: #aaa; font-size: 0.85em;">Ukuran: ${item.size}</div>` : ''}
                        <div class="order-item-price">
                            ${item.quantity}x Rp ${parseInt(item.price).toLocaleString('id-ID')} = 
                            <strong>Rp ${subtotal.toLocaleString('id-ID')}</strong>
                        </div>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;

        // Update totals
        const total = cart.getTotal();
        document.getElementById('subtotalAmount').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        document.getElementById('totalAmount').textContent = `Rp ${total.toLocaleString('id-ID')}`;
    }

    // Process payment
    async function processPayment() {
        // Validate form
        const name = document.getElementById('customerName').value.trim();
        const email = document.getElementById('customerEmail').value.trim();
        const phone = document.getElementById('customerPhone').value.trim();
        const address = document.getElementById('customerAddress').value.trim();

        if (!name || !email || !phone || !address) {
            Swal.fire({
                icon: 'warning',
                title: 'Data Tidak Lengkap',
                text: 'Mohon lengkapi semua data pembeli',
                confirmButtonColor: '#d6792f'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Memproses Pembayaran...',
            html: 'Mohon tunggu sebentar',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        try {
            // Prepare order data
            const orderData = {
                items: cart.items,
                customer: {
                    name: name,
                    email: email,
                    phone: phone,
                    address: address
                },
                notes: document.getElementById('orderNotes').value.trim(),
                total: cart.getTotal()
            };

            // Send to server
            const response = await fetch('process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(orderData)
            });

            const result = await response.json();

            if (result.success) {
                // Open Midtrans Snap
                snap.pay(result.snap_token, {
                    onSuccess: function(result) {
                        cart.clearCart();
                        Swal.fire({
                            icon: 'success',
                            title: 'Pembayaran Berhasil!',
                            text: 'Terima kasih atas pembelian Anda',
                            confirmButtonColor: '#d6792f'
                        }).then(() => {
                            window.location.href = 'payment_success.php?order_id=' + result.order_id;
                        });
                    },
                    onPending: function(result) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Pembayaran Pending',
                            text: 'Silakan selesaikan pembayaran Anda',
                            confirmButtonColor: '#d6792f'
                        });
                    },
                    onError: function(result) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Pembayaran Gagal',
                            text: 'Terjadi kesalahan saat memproses pembayaran',
                            confirmButtonColor: '#d6792f'
                        });
                    },
                    onClose: function() {
                        console.log('Payment popup closed');
                    }
                });
            } else {
                throw new Error(result.message || 'Gagal memproses pembayaran');
            }
        } catch (error) {
            console.error('Payment error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: error.message,
                confirmButtonColor: '#d6792f'
            });
        }
    }

    // Initial render
    renderOrderItems();
</script>
</body>
</html>
