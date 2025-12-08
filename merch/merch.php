<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../Register dan login/login.php");
    exit;
}

require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchandise - Dua Serupa</title>
    <link rel="stylesheet" href="merch.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="cart-handler.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Additional Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% center; }
            100% { background-position: 200% center; }
        }
        
        .product-box {
            animation: float 6s ease-in-out infinite;
            animation-delay: calc(var(--i) * 0.2s);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- @TODO: replace SET_YOUR_CLIENT_KEY_HERE with your client key -->
  <script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="Mid-client-9QEfDoFSX4JVFFO5"></script>
</head>
<body>
    <!-- Navbar -->
  <header>
    <nav class="navbar">
      <div class="logo">
        <img src="../kumpulan foto dan icon/logo ds.png" alt="Dua Serupa Logo" class="logo-img">
      </div>
      <ul class="nav-links">
        <li><a href="../beranda/beranda.php">HOME</a></li>
        <li><a href="../member/member.php">MEMBER</a></li>
        <li><a href="../history/history.php">HISTORY</a></li>
        <li><a href="../music/music.php">MUSIC</a></li>
        <li><a href="../agenda/agenda.php">AGENDA</a></li>
        <li><a href="../gallery/gallery.php">GALLERY</a></li>
        <li><a href="../merch/merch.php">MERCH</a></li>
        <li><a href="../booking/booking.php" class="active">BOOKING</a></li>
      </ul>
    </nav>
  </header>
    </header>

    <!-- Merch Hero Section -->
    <section class="merch-hero">
        <div class="merch-hero-content">
            <h1>OFFICIAL MERCHANDISE</h1>
            <p>Koleksi merchandise eksklusif Dua Serupa dengan desain premium dan kualitas terbaik. Setiap pembelian mendukung karya dan kreativitas kami.</p>
            <div class="merch-tag">
                <i class="fas fa-truck"></i>
                <span>Pengiriman Cepat & Aman</span>
            </div>
        </div>
    </section>

    <!-- Merch Products Grid -->
    <section class="merch-container">
        <div class="merch-grid" id="productsGrid">
            <!-- Products will be loaded here by JavaScript -->
            <div style="text-align: center; padding: 60px; grid-column: 1/-1;">
                <div style="border: 4px solid #333; border-top: 4px solid #c96; border-radius: 50%; width: 60px; height: 60px; animation: spin 1s linear infinite; margin: 0 auto 20px;"></div>
                <p style="color: #ff9966;">Memuat merchandise...</p>
            </div>
        </div>
    </section>

    <!-- Product Detail Modal -->
    <div class="product-modal" id="productModal">
        <div class="modal-box">
            <button class="modal-close" onclick="closeProductModal()">
                <i class="fas fa-times"></i>
            </button>
            <div class="modal-content">
                <div class="modal-image">
                    <img id="modalProductImage" src="" alt="Product Image">
                </div>
                <div class="modal-details">
                    <span class="modal-category" id="modalCategory"></span>
                    <h2 class="modal-title" id="modalProductName"></h2>
                    
                    <div class="modal-price" id="modalPrice"></div>
                    
                    <p class="modal-description" id="modalDescription"></p>
                    
                    <!-- Size Options -->
                    <div class="size-section" id="sizeOptionsSection" style="display: none;">
                        <h4><i class="fas fa-ruler"></i> PILIH UKURAN</h4>
                        <div class="size-grid" id="sizeOptions">
                            <!-- Size options will be loaded here -->
                        </div>
                    </div>
                    
                    <!-- Quantity Selector -->
                    <div class="quantity-selector">
                        <button class="qty-btn" onclick="changeQuantity(-1)">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" id="quantity" class="qty-input" value="1" min="1" max="10" onchange="updateTotal()">
                        <button class="qty-btn" onclick="changeQuantity(1)">
                            <i class="fas fa-plus"></i>
                        </button>
                        <span style="color: #aaa; margin-left: 15px;">
                            Stok: <span id="stockAvailable" style="color: #4CAF50; font-weight: bold;">0</span>
                        </span>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Harga Satuan:</span>
                            <span id="unitPrice">Rp 0</span>
                        </div>
                        <div class="summary-row">
                            <span>Jumlah:</span>
                            <span id="qtyDisplay">1 item</span>
                        </div>
                        <div class="summary-total">
                            <span>TOTAL:</span>
                            <span class="total-amount" id="totalPrice">Rp 0</span>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    // Di dalam modal actions, ganti dengan:
                    <div class="modal-actions">
                        <button class="btn-back" onclick="closeProductModal()">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                        <button class="btn-whatsapp" onclick="addToCart()">
                            <i class="fas fa-shopping-cart"></i> TAMBAH KE KERANJANG
                        </button>
                        <button class="btn-whatsapp" onclick="buyNow()" style="flex: 1;">
                            <i class="fas fa-credit-card"></i> BELI SEKARANG
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-left">
                <img src="../kumpulan foto dan icon/logo ds.png" alt="Logo" class="logo" />
                <p>Musik bukan sekadar nada, tapi bahasa jiwa yang sejati adanya.</p>
                <hr />
                <small>Jl. Garuda No.171A Manukan Condongcatur Depok Sleman Yogyakarta 55283 Indonesia</small>
            </div>

            <div class="footer-center">
                <h4>Follow us</h4>
                <div class="social-icons">
                    <img src="../kumpulan foto dan icon/tiktok.png" alt="TikTok" />
                    <img src="../kumpulan foto dan icon/instagram.png" alt="Instagram" />
                    <img src="../kumpulan foto dan icon/youtube.png" alt="YouTube" />
                </div>
                <h4>Call us</h4>
                <p>081227207982</p>
            </div>

            <div class="footer-right">
                <h4>Tentang kami</h4>
                <ul>
                    <li><a href="../history/history.php">History</a></li>
                    <li><a href="../member/member.php">Member</a></li>
                    <li><a href="../music/music.php">Music</a></li>
                </ul>
            </div>

            <div class="footer-right">
                <h4>Fitur</h4>
                <ul>
                    <li><a href="../member/member.php">Member</a></li>
                    <li><a href="../history/history.php">History</a></li>
                    <li><a href="../agenda/agenda.php">Agenda</a></li>
                    <li><a href="../gallery/gallery.php">Gallery</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2025 Semua Hak Dilindungi</p>
        </div>
    </footer>

    <script>
        // Global variables
        let products = []; // Will be loaded from database via API
        let currentProduct = null;
        let selectedSize = null;
        let selectedQuantity = 1;
        let selectedSizeStock = 0;

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            loadProductsFromDatabase();
        });

        // Load products from database via API
        async function loadProductsFromDatabase() {
            try {
                const response = await fetch('api_merch.php?action=list');
                
                if (!response.ok) {
                    throw new Error('Gagal mengambil data dari server');
                }
                
                const data = await response.json();
                products = data;
                
                console.log('Products loaded:', products.length);
                
                renderProducts();
                
                // Add staggered animation to product boxes
                setTimeout(() => {
                    const boxes = document.querySelectorAll('.product-box');
                    boxes.forEach((box, index) => {
                        box.style.setProperty('--i', index);
                        box.style.animationDelay = `${index * 0.1}s`;
                    });
                }, 100);
                
            } catch (error) {
                console.error('Error loading products:', error);
                const grid = document.getElementById('productsGrid');
                grid.innerHTML = `
                    <div style="text-align: center; padding: 80px; grid-column: 1/-1;">
                        <div style="font-size: 4em; margin-bottom: 20px; color: #dc3545;">⚠️</div>
                        <h3 style="color: #ff9966; margin-bottom: 15px;">Gagal Memuat Produk</h3>
                        <p style="color: #aaa; margin-bottom: 20px;">${error.message}</p>
                        <button class="buy-btn" onclick="loadProductsFromDatabase()" style="max-width: 200px; margin: 0 auto;">
                            <i class="fas fa-sync-alt"></i> COBA LAGI
                        </button>
                    </div>
                `;
            }
        }

        // Render products in grid
        function renderProducts() {
            const grid = document.getElementById('productsGrid');
            
            if (!products || products.length === 0) {
                grid.innerHTML = `
                    <div style="text-align: center; padding: 80px; grid-column: 1/-1;">
                        <div style="font-size: 4em; margin-bottom: 20px; color: #c96;">🛍️</div>
                        <h3 style="color: #ff9966; margin-bottom: 15px;">Belum Ada Merchandise</h3>
                        <p style="color: #aaa;">Merchandise sedang dalam persiapan. Stay tuned!</p>
                    </div>
                `;
                return;
            }
            
            grid.innerHTML = '';
            
            products.forEach((product, index) => {
                const box = document.createElement('div');
                box.className = 'product-box';
                box.style.cssText = `--i: ${index}; animation-delay: ${index * 0.1}s;`;
                box.onclick = () => openProductModal(product.id);
                
                // Calculate total stock
                let totalStock = 0;
                if (product.sizes && product.sizes.length > 0) {
                    totalStock = product.sizes.reduce((sum, size) => sum + parseInt(size.stock || 0), 0);
                } else {
                    totalStock = parseInt(product.stock || 0);
                }
                
                // Determine stock status
                let stockClass = 'stock-in';
                let stockText = 'Stok Tersedia';
                let isAvailable = totalStock > 0;
                
                if (totalStock === 0) {
                    stockClass = 'stock-out';
                    stockText = 'Stok Habis';
                } else if (totalStock < 5) {
                    stockClass = 'stock-low';
                    stockText = `Stok Terbatas (${totalStock})`;
                }
                
                // Get category class and name
                const categoryClass = `category-${product.category}`;
                const categoryNames = {
                    'kaos': 'Kaos',
                    'gantungan_kunci': 'Gantungan',
                    'cd': 'CD/Album',
                    'sticker': 'Sticker',
                    'tote': 'Tote Bag',
                    'topi': 'Topi',
                    'tas': 'Tas',
                    'poster': 'Poster',
                    'hoodie': 'Hoodie',
                    'lainnya': 'Lainnya'
                };
                
                box.innerHTML = `
                    <div class="product-img-container">
                        <img src="${product.image || 'https://via.placeholder.com/400x400/333/FFF?text=No+Image'}" 
                             alt="${product.name}" 
                             class="product-img"
                             onerror="this.src='https://via.placeholder.com/400x400/333/FFF?text=Error'">
                        <div class="category-badge ${categoryClass}">
                            ${categoryNames[product.category] || product.category}
                        </div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-desc">${product.description || 'Produk merchandise berkualitas dari Dua Serupa'}</p>
                        <div class="price-stock-section">
                            <div class="product-price">
                                Rp ${parseInt(product.price).toLocaleString('id-ID')}
                            </div>
                            <div class="stock-indicator ${stockClass}">
                                <i class="fas fa-${isAvailable ? 'check' : 'times'}-circle"></i>
                                ${stockText}
                            </div>
                        </div>
                        <button class="buy-btn" ${!isAvailable ? 'disabled' : ''}>
                            <i class="fas fa-shopping-cart"></i>
                            ${isAvailable ? 'BELI SEKARANG' : 'STOK HABIS'}
                        </button>
                    </div>
                `;
                
                grid.appendChild(box);
            });
        }

        // Tambahkan setelah fungsi addToCart() di merch.php
function buyNow() {
    if (!currentProduct) return;
    
    // Validasi ukuran
    if (currentProduct.sizes && currentProduct.sizes.length > 0 && !selectedSize) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Ukuran',
            text: 'Silakan pilih ukuran produk terlebih dahulu',
            confirmButtonColor: '#c96'
        });
        return;
    }
    
    // Clear cart terlebih dahulu (untuk beli langsung)
    cart.clearCart();
    
    // Tambahkan produk ke cart
    cart.addItem({
        id: currentProduct.id,
        name: currentProduct.name,
        price: currentProduct.price,
        image: currentProduct.image,
        category: currentProduct.category,
        stock: selectedSizeStock || currentProduct.stock
    }, selectedSize, selectedQuantity);
    
    // Tutup modal produk
    closeProductModal();
    
    // Buka modal checkout langsung
    setTimeout(() => {
        openCheckoutModal();
    }, 300);
}

        // Open product modal
        function openProductModal(productId) {
            currentProduct = products.find(p => p.id === productId);
            if (!currentProduct) return;
            
            // Reset selections
            selectedSize = null;
            selectedQuantity = 1;
            selectedSizeStock = 0;
            
            // Update modal content
            document.getElementById('modalProductImage').src = currentProduct.image || 'https://via.placeholder.com/400x400/333/FFF?text=No+Image';
            document.getElementById('modalProductName').textContent = currentProduct.name;
            document.getElementById('modalDescription').textContent = currentProduct.description || 'Produk merchandise berkualitas dari Dua Serupa';
            document.getElementById('modalPrice').textContent = `Rp ${parseInt(currentProduct.price).toLocaleString('id-ID')}`;
            document.getElementById('unitPrice').textContent = `Rp ${parseInt(currentProduct.price).toLocaleString('id-ID')}`;
            
            // Set category with color
            const categoryNames = {
                'kaos': 'Kaos',
                'gantungan_kunci': 'Gantungan Kunci',
                'cd': 'CD/Album',
                'sticker': 'Sticker Pack',
                'tote': 'Tote Bag',
                'topi': 'Topi',
                'tas': 'Tas',
                'poster': 'Poster',
                'hoodie': 'Hoodie',
                'lainnya': 'Lainnya'
            };
            
            const categoryElement = document.getElementById('modalCategory');
            categoryElement.textContent = categoryNames[currentProduct.category] || currentProduct.category;
            categoryElement.className = 'modal-category';
            categoryElement.classList.add(`category-${currentProduct.category}`);
            
            // Handle size options
            const sizeSection = document.getElementById('sizeOptionsSection');
            const sizeOptionsDiv = document.getElementById('sizeOptions');
            
            if (currentProduct.sizes && currentProduct.sizes.length > 0) {
                sizeSection.style.display = 'block';
                sizeOptionsDiv.innerHTML = '';
                
                currentProduct.sizes.forEach(size => {
                    const isAvailable = parseInt(size.stock) > 0;
                    const sizeOption = document.createElement('div');
                    sizeOption.className = `size-option ${!isAvailable ? 'disabled' : ''}`;
                    sizeOption.innerHTML = `
                        <div>${size.size}</div>
                        <small style="font-size: 11px; color: ${isAvailable ? '#aaa' : '#ff3333'}">
                            ${isAvailable ? `Stok: ${size.stock}` : 'Habis'}
                        </small>
                    `;
                    
                    if (isAvailable) {
                        sizeOption.onclick = () => selectSize(size.size, parseInt(size.stock));
                    }
                    
                    sizeOptionsDiv.appendChild(sizeOption);
                });
                
                // Auto select first available size
                const firstAvailable = currentProduct.sizes.find(s => parseInt(s.stock) > 0);
                if (firstAvailable) {
                    selectSize(firstAvailable.size, parseInt(firstAvailable.stock));
                } else {
                    document.getElementById('stockAvailable').textContent = '0';
                    document.getElementById('stockAvailable').style.color = '#ff3333';
                }
            } else {
                sizeSection.style.display = 'none';
                selectedSizeStock = parseInt(currentProduct.stock || 0);
                document.getElementById('stockAvailable').textContent = selectedSizeStock;
                document.getElementById('stockAvailable').style.color = selectedSizeStock > 0 ? '#4CAF50' : '#ff3333';
                
                // Update quantity max
                document.getElementById('quantity').max = Math.min(10, selectedSizeStock);
            }
            
            // Update total price
            updateTotal();
            
            // Show modal
            const modal = document.getElementById('productModal');
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
            
            // Reset animation
            const modalBox = modal.querySelector('.modal-box');
            modalBox.style.animation = 'none';
            setTimeout(() => {
                modalBox.style.animation = 'slideUp 0.4s ease-out';
            }, 10);
        }

        // Close product modal
        function closeProductModal() {
            const modal = document.getElementById('productModal');
            modal.style.opacity = '0';
            modal.style.transition = 'opacity 0.3s ease';
            
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
                modal.style.opacity = '1';
            }, 300);
        }

        // Select size
        function selectSize(size, stock) {
            selectedSize = size;
            selectedSizeStock = stock;
            
            // Update UI
            document.querySelectorAll('.size-option').forEach(option => {
                option.classList.remove('selected');
            });
            event.currentTarget.classList.add('selected');
            
            // Update stock display
            const stockElement = document.getElementById('stockAvailable');
            stockElement.textContent = stock;
            stockElement.style.color = stock > 0 ? '#4CAF50' : '#ff3333';
            
            // Update quantity max
            const quantityInput = document.getElementById('quantity');
            quantityInput.max = Math.min(10, stock);
            
            if (selectedQuantity > stock) {
                selectedQuantity = stock;
                quantityInput.value = stock;
                updateTotal();
            }
        }

        // Change quantity
        function changeQuantity(amount) {
            const quantityInput = document.getElementById('quantity');
            let newQuantity = parseInt(quantityInput.value) + amount;
            
            // Determine max quantity
            let maxStock = 10;
            if (currentProduct.sizes && selectedSize) {
                maxStock = Math.min(10, selectedSizeStock);
            } else if (currentProduct) {
                maxStock = Math.min(10, parseInt(currentProduct.stock || 0));
            }
            
            if (newQuantity < 1) newQuantity = 1;
            if (newQuantity > maxStock) newQuantity = maxStock;
            
            quantityInput.value = newQuantity;
            selectedQuantity = newQuantity;
            updateTotal();
        }

        // Update total price
        function updateTotal() {
            if (!currentProduct) return;
            
            const quantityInput = document.getElementById('quantity');
            selectedQuantity = parseInt(quantityInput.value) || 1;
            
            const total = parseInt(currentProduct.price) * selectedQuantity;
            
            document.getElementById('qtyDisplay').textContent = `${selectedQuantity} item`;
            document.getElementById('totalPrice').textContent = `Rp ${total.toLocaleString('id-ID')}`;
        }


        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeProductModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeProductModal();
            }
        });

        // ========== TAMBAHKAN DI SINI ==========
// Setelah fungsi updateTotal(), tambahkan:

// Fungsi untuk menambah ke keranjang
function addToCart() {
    console.log('========== ADD TO CART CALLED ==========');
    console.log('currentProduct:', currentProduct);
    console.log('selectedSize:', selectedSize);
    console.log('selectedQuantity:', selectedQuantity);
    
    if (!currentProduct) {
        console.error('ERROR: No product selected');
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Tidak ada produk yang dipilih'
        });
        return;
    }
    
    // Validasi untuk kaos yang butuh ukuran
    if (currentProduct.sizes && currentProduct.sizes.length > 0 && !selectedSize) {
        Swal.fire({
            icon: 'warning',
            title: 'Pilih Ukuran',
            text: 'Silakan pilih ukuran produk terlebih dahulu',
            confirmButtonColor: '#c96'
        });
        return;
    }
    
    // Panggil fungsi addItem dari cart
    cart.addItem({
        id: currentProduct.id,
        name: currentProduct.name,
        price: currentProduct.price,
        image: currentProduct.image,
        category: currentProduct.category,
        stock: selectedSizeStock || currentProduct.stock || 0
    }, selectedSize, selectedQuantity);
    
    // Tutup modal produk
    closeProductModal();
}

// Fungsi untuk Buy Now (langsung checkout)
function buyNow() {
    console.log('========== BUY NOW CALLED ==========');
    
    // Panggil addToCart dulu
    addToCart();
    
    // Tunggu sebentar lalu buka checkout
    setTimeout(() => {
        openCheckoutModal();
    }, 500);
}

// Fungsi untuk test manual
window.testAddToCart = function() {
    console.log('========== MANUAL TEST ==========');
    
    // Buat produk dummy untuk testing
    const testProduct = {
        id: 999,
        name: 'PRODUK TEST',
        price: 50000,
        image: 'https://via.placeholder.com/150',
        category: 'test',
        stock: 10
    };
    
    cart.addItem(testProduct, null, 1);
    
    Swal.fire({
        icon: 'success',
        title: 'Test Berhasil',
        text: 'Produk test ditambahkan ke keranjang',
        timer: 2000
    });
};
    </script>
    <!-- TAMBAHKAN SEBELUM CLOSING </body> di merch.php -->

<!-- Floating Cart Button -->
<div class="floating-cart">
    <button class="cart-button" onclick="toggleCartPanel()">
        <i class="fas fa-shopping-cart"></i>
        <span class="cart-badge" id="floatingCartBadge">0</span>
    </button>
</div>

<!-- Cart Panel -->
<div class="cart-panel" id="cartPanel">
    <div class="cart-header">
        <h3><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h3>
        <button class="cart-close" onclick="toggleCartPanel()">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <div class="cart-items" id="cartItemsPanel">
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <h3>Keranjang Kosong</h3>
            <p>Belum ada produk di keranjang</p>
        </div>
    </div>
    
    <div class="cart-footer">
        <div class="cart-total">
            <span>TOTAL:</span>
            <span class="cart-total-amount" id="cartTotalAmount">Rp 0</span>
        </div>
        <button class="cart-checkout-btn" id="checkoutBtn" onclick="openCheckoutModal()" disabled>
            <i class="fas fa-credit-card"></i>
            CHECKOUT SEKARANG
        </button>
    </div>
</div>

<!-- Checkout Modal -->
<div class="checkout-modal" id="checkoutModal">
    <div class="checkout-content">
        <div class="checkout-header">
            <h2><i class="fas fa-credit-card"></i> Checkout</h2>
            <p style="color: #aaa;">Lengkapi data pengiriman Anda</p>
        </div>

        <form id="checkoutForm">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap *</label>
                <input type="text" id="customerName" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" id="customerEmail" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> No. WhatsApp *</label>
                <input type="tel" id="customerPhone" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>" required placeholder="08123456789">
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap *</label>
                <textarea id="customerAddress" rows="4" required placeholder="Jl. Contoh No. 123, Kota, Provinsi, Kode Pos"></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                <textarea id="orderNotes" rows="3" placeholder="Contoh: Kirim sore hari, warna merah, dll"></textarea>
            </div>

            <div class="checkout-summary">
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span id="checkoutSubtotal">Rp 0</span>
                </div>
                <div class="summary-item">
                    <span>Ongkos Kirim:</span>
                    <span style="color: #2ecc71;">GRATIS</span>
                </div>
                <div class="summary-total">
                    <span>TOTAL:</span>
                    <span id="checkoutTotal">Rp 0</span>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="button" class="btn-cancel" onclick="closeCheckoutModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-pay">
                    <i class="fas fa-credit-card"></i> BAYAR SEKARANG
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Checkout Modal -->
<div class="checkout-modal" id="checkoutModal">
    <div class="checkout-content">
        <div class="checkout-header">
            <h2><i class="fas fa-credit-card"></i> Checkout</h2>
            <p style="color: #aaa;">Lengkapi data pengiriman Anda</p>
        </div>

        <form id="checkoutForm">
            <div class="form-group">
                <label><i class="fas fa-user"></i> Nama Lengkap *</label>
                <input type="text" id="customerName" value="<?php echo htmlspecialchars($_SESSION['username'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" id="customerEmail" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-phone"></i> No. WhatsApp *</label>
                <input type="tel" id="customerPhone" value="<?php echo htmlspecialchars($_SESSION['phone'] ?? ''); ?>" required placeholder="08123456789">
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-marker-alt"></i> Alamat Lengkap *</label>
                <textarea id="customerAddress" rows="4" required placeholder="Jl. Contoh No. 123, Kota, Provinsi, Kode Pos"></textarea>
            </div>

            <div class="form-group">
                <label><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                <textarea id="orderNotes" rows="3" placeholder="Contoh: Kirim sore hari, warna merah, dll"></textarea>
            </div>

            <div class="checkout-summary">
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span id="checkoutSubtotal">Rp 0</span>
                </div>
                <div class="summary-item">
                    <span>Ongkos Kirim:</span>
                    <span style="color: #2ecc71;">GRATIS</span>
                </div>
                <div class="summary-total">
                    <span>TOTAL:</span>
                    <span id="checkoutTotal">Rp 0</span>
                </div>
            </div>

            <div class="checkout-actions">
                <button type="button" class="btn-cancel" onclick="closeCheckoutModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="submit" class="btn-pay">
                    <i class="fas fa-credit-card"></i> BAYAR SEKARANG
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Floating Cart Styles */
.floating-cart {
    position: fixed;
    right: 30px;
    bottom: 30px;
    z-index: 9999;
}

.cart-button {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 5px 20px rgba(214, 121, 47, 0.4);
    transition: all 0.3s ease;
    border: none;
    color: white;
    font-size: 24px;
}

.cart-button:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(214, 121, 47, 0.6);
}

.cart-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #dc3545;
    color: white;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    border: 2px solid #0a0a0a;
}

.cart-panel {
    position: fixed;
    right: -400px;
    top: 0;
    width: 400px;
    height: 100vh;
    background: rgba(20, 20, 20, 0.98);
    backdrop-filter: blur(10px);
    box-shadow: -5px 0 30px rgba(0, 0, 0, 0.5);
    transition: right 0.3s ease;
    z-index: 10000;
    display: flex;
    flex-direction: column;
    border-left: 2px solid #d6792f;
}

.cart-panel.open {
    right: 0;
}

.cart-header {
    padding: 25px;
    background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.cart-header h3 {
    color: white;
    margin: 0;
    font-size: 1.3em;
}

.cart-close {
    background: transparent;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.cart-close:hover {
    transform: rotate(90deg);
}

.cart-items {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}

.cart-item {
    display: flex;
    gap: 15px;
    padding: 15px;
    background: rgba(30, 30, 30, 0.5);
    border-radius: 10px;
    margin-bottom: 15px;
    position: relative;
}

.cart-item-image {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    object-fit: cover;
}

.cart-item-details {
    flex: 1;
}

.cart-item-name {
    color: #fff;
    font-weight: 600;
    margin-bottom: 5px;
}

.cart-item-price {
    color: #d6792f;
    font-size: 0.9em;
    margin-bottom: 10px;
}

.cart-item-qty {
    display: flex;
    align-items: center;
    gap: 10px;
}

.qty-btn-mini {
    width: 25px;
    height: 25px;
    border-radius: 50%;
    background: rgba(214, 121, 47, 0.2);
    border: 1px solid #d6792f;
    color: #d6792f;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
}

.qty-btn-mini:hover {
    background: #d6792f;
    color: white;
}

.cart-item-remove {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(220, 53, 69, 0.2);
    border: 1px solid #dc3545;
    color: #dc3545;
    width: 25px;
    height: 25px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 12px;
}

.cart-item-remove:hover {
    background: #dc3545;
    color: white;
}

.cart-empty {
    text-align: center;
    padding: 60px 20px;
    color: #aaa;
}

.cart-empty i {
    font-size: 4em;
    margin-bottom: 15px;
    opacity: 0.5;
}

.cart-footer {
    padding: 20px;
    background: rgba(0, 0, 0, 0.5);
    border-top: 1px solid #333;
}

.cart-total {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    font-size: 1.2em;
    font-weight: bold;
    color: #fff;
}

.cart-total-amount {
    color: #ff9966;
}

.cart-checkout-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.cart-checkout-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(214, 121, 47, 0.4);
}

.cart-checkout-btn:disabled {
    background: #444;
    color: #888;
    cursor: not-allowed;
}

/* Checkout Modal */
.checkout-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 10001;
    overflow-y: auto;
}

.checkout-content {
    max-width: 600px;
    margin: 40px auto;
    background: rgba(26, 26, 26, 0.98);
    border-radius: 20px;
    padding: 40px;
    border: 2px solid #d6792f;
}

.checkout-header {
    text-align: center;
    margin-bottom: 30px;
}

.checkout-header h2 {
    color: #d6792f;
    font-size: 2em;
    margin-bottom: 10px;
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

.checkout-summary {
    background: rgba(214, 121, 47, 0.1);
    padding: 20px;
    border-radius: 10px;
    border: 2px solid #d6792f;
    margin: 20px 0;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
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

.checkout-actions {
    display: flex;
    gap: 15px;
    margin-top: 25px;
}

.btn-cancel {
    flex: 1;
    padding: 15px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    color: white;
    cursor: pointer;
    font-weight: 600;
}

.btn-pay {
    flex: 2;
    padding: 15px;
    background: linear-gradient(135deg, #d6792f 0%, #ff9966 100%);
    border: none;
    border-radius: 10px;
    color: white;
    cursor: pointer;
    font-weight: bold;
}

@media (max-width: 768px) {
    .cart-panel {
        width: 100%;
        right: -100%;
    }
    
    .checkout-content {
        margin: 20px;
        padding: 25px;
    }
    
    .checkout-actions {
        flex-direction: column;
    }
}
</style>

</body>
</html>