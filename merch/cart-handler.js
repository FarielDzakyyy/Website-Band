// ==================== SHOPPING CART CLASS ====================
class ShoppingCart {
    constructor() {
        console.log('ShoppingCart constructor called');
        this.items = this.loadCart();
        console.log('Loaded items:', this.items);
        this.updateCartUI();
    }

    loadCart() {
        try {
            const saved = localStorage.getItem('duaserupa_cart');
            console.log('Loading cart from localStorage:', saved);
            return saved ? JSON.parse(saved) : [];
        } catch (error) {
            console.error('Error loading cart:', error);
            return [];
        }
    }

    saveCart() {
        try {
            localStorage.setItem('duaserupa_cart', JSON.stringify(this.items));
            console.log('Cart saved:', this.items);
            this.updateCartUI();
        } catch (error) {
            console.error('Error saving cart:', error);
        }
    }

    addItem(product, size = null, quantity = 1) {
        console.log('========== ADD ITEM ==========');
        console.log('Product:', product);
        console.log('Size:', size);
        console.log('Quantity:', quantity);
        console.log('Current items before add:', this.items);

        const existingIndex = this.items.findIndex(item => 
            item.id === product.id && item.size === size
        );

        if (existingIndex > -1) {
            console.log('Updating existing item at index:', existingIndex);
            this.items[existingIndex].quantity += quantity;
        } else {
            console.log('Adding new item');
            this.items.push({
                id: product.id,
                name: product.name,
                price: product.price,
                image: product.image,
                category: product.category,
                size: size,
                quantity: quantity,
                stock: product.stock || 0
            });
        }

        console.log('Items after add:', this.items);
        this.saveCart();
        
        // Show notification
        if (window.Swal) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Produk ditambahkan ke keranjang',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            alert('Produk ditambahkan ke keranjang!');
        }
    }

    removeItem(index) {
        console.log('Removing item at index:', index);
        if (index >= 0 && index < this.items.length) {
            this.items.splice(index, 1);
            this.saveCart();
            return true;
        }
        return false;
    }

    updateQuantity(index, change) {
        if (index < 0 || index >= this.items.length) {
            console.error('Invalid index:', index);
            return;
        }
        
        const newQuantity = this.items[index].quantity + change;
        
        if (newQuantity <= 0) {
            this.removeItem(index);
        } else {
            // Check stock limit
            if (this.items[index].stock && newQuantity > this.items[index].stock) {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Stok Tidak Cukup',
                        text: `Stok tersedia hanya ${this.items[index].stock} item`,
                        timer: 2000
                    });
                }
                return;
            }
            this.items[index].quantity = newQuantity;
            this.saveCart();
        }
    }

    clearCart() {
        console.log('Clearing cart');
        this.items = [];
        this.saveCart();
    }

    getTotal() {
        const total = this.items.reduce((sum, item) => {
            return sum + (parseFloat(item.price) * parseInt(item.quantity));
        }, 0);
        console.log('Calculated total:', total);
        return total;
    }

    getCount() {
        const count = this.items.reduce((sum, item) => sum + parseInt(item.quantity), 0);
        console.log('Cart count:', count);
        return count;
    }

    updateCartUI() {
        console.log('========== UPDATE CART UI ==========');
        
        // Update floating badge
        const badge = document.getElementById('floatingCartBadge');
        const count = this.getCount();
        
        console.log('Badge element:', badge);
        console.log('Cart count:', count);
        
        if (badge) {
            badge.textContent = count;
            badge.style.display = count > 0 ? 'flex' : 'none';
            console.log('Badge updated to:', count);
        }
        
        // Update cart panel if open
        this.updateCartPanel();
    }

    updateCartPanel() {
        console.log('Updating cart panel...');
        const container = document.getElementById('cartItemsPanel');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const totalElement = document.getElementById('cartTotalAmount');
        
        if (!container) {
            console.log('Cart panel container not found');
            return;
        }
        
        console.log('Cart items for panel:', this.items);
        
        if (this.items.length === 0) {
            container.innerHTML = `
                <div class="cart-empty">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Keranjang Kosong</h3>
                    <p>Belum ada produk di keranjang</p>
                </div>
            `;
            if (checkoutBtn) checkoutBtn.disabled = true;
            if (totalElement) totalElement.textContent = 'Rp 0';
            return;
        }
        
        let html = '';
        this.items.forEach((item, index) => {
            const subtotal = parseFloat(item.price) * parseInt(item.quantity);
            html += `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}" class="cart-item-image" 
                         onerror="this.src='https://via.placeholder.com/80'">
                    <div class="cart-item-details">
                        <div class="cart-item-name">${item.name}</div>
                        ${item.size ? `<div style="color: #aaa; font-size: 0.85em;">Ukuran: ${item.size}</div>` : ''}
                        <div class="cart-item-price">
                            Rp ${parseInt(item.price).toLocaleString('id-ID')}
                        </div>
                        <div class="cart-item-qty">
                            <button class="qty-btn-mini" onclick="cart.updateQuantity(${index}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button class="qty-btn-mini" onclick="cart.updateQuantity(${index}, 1)">+</button>
                        </div>
                    </div>
                    <button class="cart-item-remove" onclick="cart.removeItem(${index})">×</button>
                </div>
            `;
        });
        
        container.innerHTML = html;
        
        if (totalElement) {
            totalElement.textContent = `Rp ${this.getTotal().toLocaleString('id-ID')}`;
        }
        if (checkoutBtn) {
            checkoutBtn.disabled = false;
        }
        
        console.log('Cart panel updated');
    }
}

// ==================== GLOBAL VARIABLES & FUNCTIONS ====================
console.log('Initializing cart system...');
let cart;

// Initialize cart when DOM is ready
function initializeCart() {
    try {
        cart = new ShoppingCart();
        console.log('Cart initialized successfully:', cart);
        
        // Attach event listeners
        attachEventListeners();
        
        return cart;
    } catch (error) {
        console.error('Failed to initialize cart:', error);
        return null;
    }
}

// Toggle cart panel
function toggleCartPanel() {
    console.log('Toggle cart panel called');
    const panel = document.getElementById('cartPanel');
    
    if (!panel) {
        console.error('Cart panel not found!');
        return;
    }
    
    panel.classList.toggle('open');
    console.log('Panel open status:', panel.classList.contains('open'));
    
    if (panel.classList.contains('open') && cart) {
        cart.updateCartPanel();
    }
}

// Open checkout modal
function openCheckoutModal() {
    console.log('Opening checkout modal');
    
    if (!cart || cart.items.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang Kosong',
            text: 'Tambahkan produk terlebih dahulu'
        });
        return;
    }
    
    const total = cart.getTotal();
    const subtotalEl = document.getElementById('checkoutSubtotal');
    const totalEl = document.getElementById('checkoutTotal');
    
    if (subtotalEl) subtotalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    if (totalEl) totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
    
    // Set customer data from session if available
    try {
        const customerName = document.getElementById('customerName');
        const customerEmail = document.getElementById('customerEmail');
        const customerPhone = document.getElementById('customerPhone');
        
        if (customerName && !customerName.value) {
            // Try to get from PHP session variables if embedded in page
            if (typeof window.userName !== 'undefined') {
                customerName.value = window.userName;
            }
        }
    } catch (e) {
        console.log('Error setting customer data:', e);
    }
    
    const checkoutModal = document.getElementById('checkoutModal');
    if (checkoutModal) {
        checkoutModal.style.display = 'block';
    }
    
    // Close cart panel if open
    const cartPanel = document.getElementById('cartPanel');
    if (cartPanel && cartPanel.classList.contains('open')) {
        cartPanel.classList.remove('open');
    }
}

// Close checkout modal
function closeCheckoutModal() {
    const checkoutModal = document.getElementById('checkoutModal');
    if (checkoutModal) {
        checkoutModal.style.display = 'none';
    }
}

// Process checkout and payment
function attachEventListeners() {
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            console.log('========== CHECKOUT FORM SUBMITTED ==========');

            if (!cart || cart.items.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Keranjang Kosong',
                    text: 'Tambahkan produk terlebih dahulu'
                });
                return;
            }

            const name = document.getElementById('customerName')?.value?.trim() || '';
            const email = document.getElementById('customerEmail')?.value?.trim() || '';
            const phone = document.getElementById('customerPhone')?.value?.trim() || '';
            const address = document.getElementById('customerAddress')?.value?.trim() || '';
            const notes = document.getElementById('orderNotes')?.value?.trim() || '';

            console.log('Customer data:', { name, email, phone, address, notes });
            console.log('Cart items:', cart.items);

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
                const orderData = {
                    items: cart.items,
                    customer: {
                        name: name,
                        email: email,
                        phone: phone,
                        address: address
                    },
                    notes: notes,
                    total: cart.getTotal()
                };

                console.log('Sending to server:', orderData);

                const response = await fetch('process_payment.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(orderData)
                });

                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Server response:', result);

                if (result.success && result.snap_token) {
                    // Close checkout modal
                    closeCheckoutModal();
                    
                    console.log('Opening Midtrans Snap with token:', result.snap_token);
                    
                    // Check if snap is available
                    if (typeof snap === 'undefined') {
                        throw new Error('Midtrans Snap.js not loaded. Please reload the page.');
                    }
                    
                    // Open Midtrans Snap
                    snap.pay(result.snap_token, {
                        onSuccess: function(result) {
                            console.log('Payment success:', result);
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
                            console.log('Payment pending:', result);
                            Swal.fire({
                                icon: 'info',
                                title: 'Pembayaran Pending',
                                text: 'Silakan selesaikan pembayaran Anda',
                                confirmButtonColor: '#d6792f'
                            });
                        },
                        onError: function(result) {
                            console.log('Payment error:', result);
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran Gagal',
                                text: 'Terjadi kesalahan saat memproses pembayaran',
                                confirmButtonColor: '#d6792f'
                            });
                        },
                        onClose: function() {
                            console.log('Payment popup closed');
                            Swal.fire({
                                icon: 'info',
                                title: 'Pembayaran Dibatalkan',
                                text: 'Anda menutup halaman pembayaran',
                                confirmButtonColor: '#d6792f'
                            });
                        }
                    });
                } else {
                    console.error('Server error:', result);
                    throw new Error(result.message || 'Gagal memproses pembayaran. Server tidak mengembalikan token.');
                }
            } catch (error) {
                console.error('Payment error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message || 'Terjadi kesalahan saat memproses pembayaran',
                    confirmButtonColor: '#d6792f'
                });
            }
        });
    } else {
        console.warn('Checkout form not found');
    }
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded');
    
    // Initialize cart
    cart = initializeCart();
    
    // Make cart globally available
    window.cart = cart;
    
    // Add close modal handlers
    const closeButtons = document.querySelectorAll('.modal-close, .cart-close, .close');
    closeButtons.forEach(button => {
        button.addEventListener('click', function() {
            const modal = this.closest('.modal, .cart-panel');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('open');
            }
        });
    });
    
    // Close modals when clicking outside
    window.addEventListener('click', function(event) {
        const productModal = document.getElementById('productModal');
        const checkoutModal = document.getElementById('checkoutModal');
        
        if (productModal && event.target === productModal) {
            productModal.style.display = 'none';
        }
        if (checkoutModal && event.target === checkoutModal) {
            checkoutModal.style.display = 'none';
        }
    });
});

console.log('Cart handler loaded successfully');