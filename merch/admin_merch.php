<?php
require_once 'config.php';

// Tentukan apakah ini di-load dalam iframe
$is_iframe = isset($_GET['iframe']) && $_GET['iframe'] == 'true';
?>
<?php if (!$is_iframe): ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Merch - Dua Serupa</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<?php endif; ?>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
            color: #fff;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: rgba(30, 30, 46, 0.8);
            border-radius: 15px;
            border-left: 5px solid #d6792f;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .header h1 {
            color: #d6792f;
            font-size: 2.2em;
            background: linear-gradient(45deg, #d6792f, #ff9a3c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #d6792f 0%, #e88b42 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(214, 121, 47, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #b8651f 0%, #d6792f 100%);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(214, 121, 47, 0.4);
        }

        .btn-secondary {
            background: rgba(108, 117, 125, 0.9);
            color: white;
            border: 1px solid #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .filter-tabs {
            display: flex;
            gap: 12px;
            margin-bottom: 35px;
            padding: 0 10px;
        }

        .tab-btn {
            padding: 12px 25px;
            background: rgba(43, 43, 43, 0.8);
            border: 2px solid transparent;
            border-radius: 10px;
            color: #ccc;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-btn:hover {
            background: rgba(51, 51, 51, 0.9);
            transform: translateY(-2px);
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #d6792f 0%, #e88b42 100%);
            color: white;
            border-color: #d6792f;
            box-shadow: 0 4px 15px rgba(214, 121, 47, 0.3);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
            padding: 10px;
        }

        .product-card {
            background: linear-gradient(145deg, #1e1e2e 0%, #252540 100%);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #333;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: #d6792f;
            box-shadow: 0 15px 40px rgba(214, 121, 47, 0.25);
        }

        .product-image-container {
            height: 260px;
            overflow: hidden;
            position: relative;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #d6792f 0%, #e88b42 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: bold;
            z-index: 10;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
        }

        .product-info {
            padding: 25px;
        }

        .product-name {
            font-size: 1.4em;
            margin-bottom: 10px;
            color: #fff;
            font-weight: 600;
        }

        .product-price {
            font-size: 1.7em;
            color: #d6792f;
            font-weight: bold;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stock-info {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 15px;
            border: 2px solid;
        }

        .stock-available {
            background: rgba(40, 167, 69, 0.15);
            color: #2ecc71;
            border-color: #27ae60;
        }

        .stock-low {
            background: rgba(255, 193, 7, 0.15);
            color: #f1c40f;
            border-color: #f39c12;
        }

        .stock-out {
            background: rgba(220, 53, 69, 0.15);
            color: #e74c3c;
            border-color: #c0392b;
        }

        .size-stock {
            color: #aaa;
            font-size: 13px;
            margin-top: 8px;
            padding: 8px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 6px;
        }

        .product-actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-edit, .btn-danger {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
            border: 2px solid #ffc107;
        }

        .btn-edit:hover {
            background: #ffc107;
            color: #000;
        }

        .btn-danger {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
            border: 2px solid #dc3545;
        }

        .btn-danger:hover {
            background: #dc3545;
            color: white;
        }

        /* MODAL STYLES */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            overflow-y: auto;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: linear-gradient(145deg, #1e1e2e 0%, #252540 100%);
            max-width: 750px;
            margin: 40px auto;
            padding: 40px;
            border-radius: 20px;
            border: 2px solid #d6792f;
            position: relative;
            animation: slideUp 0.4s ease;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close {
            position: absolute;
            right: 25px;
            top: 25px;
            font-size: 32px;
            color: #aaa;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        .close:hover {
            color: #dc3545;
            background: rgba(220, 53, 69, 0.1);
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #d6792f;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px;
            background: rgba(0, 0, 0, 0.3);
            border: 2px solid #444;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #d6792f;
            box-shadow: 0 0 0 3px rgba(214, 121, 47, 0.2);
            background: rgba(0, 0, 0, 0.4);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .size-inputs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .size-input-group {
            background: rgba(0, 0, 0, 0.2);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid #444;
            transition: all 0.3s ease;
        }

        .size-input-group:hover {
            border-color: #d6792f;
            transform: translateY(-2px);
        }

        .size-input-group label {
            color: #aaa;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .size-input-group input {
            padding: 10px;
            font-size: 14px;
            text-align: center;
        }

        .image-upload-container {
            margin-top: 15px;
        }

        .file-input-wrapper {
            position: relative;
            margin-bottom: 15px;
        }

        .file-input-wrapper input[type="file"] {
            display: none;
        }

        .file-input-label {
            display: block;
            padding: 20px;
            background: rgba(214, 121, 47, 0.1);
            border: 2px dashed #d6792f;
            border-radius: 10px;
            text-align: center;
            color: #d6792f;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .file-input-label:hover {
            background: rgba(214, 121, 47, 0.2);
            transform: translateY(-2px);
        }

        .file-input-label i {
            font-size: 2em;
            display: block;
            margin-bottom: 10px;
        }

        .image-preview {
            margin-top: 20px;
            text-align: center;
        }

        .image-preview img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 10px;
            border: 2px solid #444;
            object-fit: contain;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #444;
        }

        .empty-state {
            text-align: center;
            padding: 100px 20px;
            color: #aaa;
            grid-column: 1 / -1;
        }

        .empty-icon {
            font-size: 6em;
            margin-bottom: 25px;
            opacity: 0.7;
        }

        .loading {
            text-align: center;
            padding: 80px 20px;
            color: #d6792f;
            grid-column: 1 / -1;
        }

        .loading-spinner {
            border: 4px solid #333;
            border-top: 4px solid #d6792f;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Fix SweetAlert z-index */
        .swal2-container {
            z-index: 99999 !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px;
            }
            
            .btn-group {
                justify-content: center;
            }
            
            .products-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .modal-content {
                margin: 20px;
                padding: 25px;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>

<?php if (!$is_iframe): ?>
</head>
<body>
<?php endif; ?>

    <div class="container">
        <div class="header">
            <h1><i class="fas fa-store"></i> Admin Merchandise</h1>
            <div class="btn-group">
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
                <button class="btn btn-secondary" onclick="refreshProducts()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <?php if (!$is_iframe): ?>
                <a href="../dashboard admin/dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="filter-tabs">
            <button class="tab-btn active" data-category="all" onclick="filterCategory('all')">
                <i class="fas fa-th"></i> Semua
            </button>
            <button class="tab-btn" data-category="kaos" onclick="filterCategory('kaos')">
                <i class="fas fa-tshirt"></i> Kaos
            </button>
            <button class="tab-btn" data-category="other" onclick="filterCategory('other')">
                <i class="fas fa-gift"></i> Lainnya
            </button>
        </div>

        <div class="products-grid" id="productsContainer">
            <div class="loading">
                <div class="loading-spinner"></div>
                <p>Memuat produk...</p>
            </div>
        </div>
    </div>

    <!-- Modal Add/Edit Product -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle" style="color:#d6792f;margin-bottom:25px;display:flex;align-items:center;gap:10px;">
                <i class="fas fa-plus"></i> <span>Tambah Produk Baru</span>
            </h2>
            
            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" id="productId">
                
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Nama Produk *</label>
                    <input type="text" id="productName" required placeholder="Contoh: Kaos Dua Serupa Exclusive Edition">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-filter"></i> Kategori *</label>
                    <select id="productCategory" required onchange="toggleSizeInputs()">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="kaos">Kaos Band</option>
                        <option value="gantungan_kunci">Gantungan Kunci</option>
                        <option value="cd">CD/Album</option>
                        <option value="topi">Topi</option>
                        <option value="tas">Tas/Totebag</option>
                        <option value="sticker">Sticker</option>
                        <option value="poster">Poster</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-money-bill-wave"></i> Harga (Rp) *</label>
                    <input type="number" id="productPrice" required min="0" step="1000" placeholder="150000">
                </div>

                <div class="form-group">
                    <label><i class="fas fa-file-alt"></i> Deskripsi</label>
                    <textarea id="productDescription" placeholder="Deskripsi produk (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Gambar Produk *</label>
                    
                    <div class="image-upload-container">
                        <div class="file-input-wrapper">
                            <input type="file" id="productImageFile" accept="image/*" onchange="previewImage(this)">
                            <label for="productImageFile" class="file-input-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <div>Klik untuk upload gambar</div>
                                <small style="color:#aaa;font-size:12px;margin-top:8px;display:block;">Format: JPG, PNG, GIF (Max: 5MB)</small>
                            </label>
                        </div>
                    </div>
                    
                    <div class="image-preview" id="imagePreview" style="display:none;">
                        <img id="previewImg" src="" alt="Preview">
                    </div>
                </div>

                <div class="form-group" id="regularStockGroup">
                    <label><i class="fas fa-boxes"></i> Stok *</label>
                    <input type="number" id="productStock" required min="0" value="0" placeholder="10">
                </div>

                <div class="form-group" id="sizeStockGroup" style="display:none;">
                    <label><i class="fas fa-ruler"></i> Stok per Ukuran *</label>
                    <div class="size-inputs">
                        <div class="size-input-group">
                            <label>S</label>
                            <input type="number" id="stockS" min="0" value="0">
                        </div>
                        <div class="size-input-group">
                            <label>M</label>
                            <input type="number" id="stockM" min="0" value="0">
                        </div>
                        <div class="size-input-group">
                            <label>L</label>
                            <input type="number" id="stockL" min="0" value="0">
                        </div>
                        <div class="size-input-group">
                            <label>XL</label>
                            <input type="number" id="stockXL" min="0" value="0">
                        </div>
                        <div class="size-input-group">
                            <label>XXL</label>
                            <input type="number" id="stockXXL" min="0" value="0">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let allProducts = [];
        let currentCategory = 'all';
        let currentImageFile = null;

        // Load products
        async function loadProducts() {
            try {
                const response = await fetch('api_merch.php?action=list');
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                const products = await response.json();
                allProducts = products;
                renderProducts(products);
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('productsContainer').innerHTML = `
                    <div class="empty-state">
                        <div class="empty-icon">❌</div>
                        <h3>Error Memuat Produk</h3>
                        <p>${error.message}</p>
                        <button class="btn btn-primary" onclick="loadProducts()">
                            <i class="fas fa-sync-alt"></i> Coba Lagi
                        </button>
                    </div>
                `;
            }
        }

        // Render products
        function renderProducts(products) {
            const container = document.getElementById('productsContainer');
            
            if (!products || products.length === 0) {
                container.innerHTML = `
                    <div class="empty-state" style="grid-column:1/-1;">
                        <div class="empty-icon">🛍️</div>
                        <h3>Belum Ada Produk</h3>
                        <p style="color:#aaa;margin:15px 0;">Database merchandise masih kosong.</p>
                        <p style="color:#d6792f;font-weight:600;margin-bottom:20px;">
                            Klik "Tambah Produk" untuk menambahkan merchandise pertama!
                        </p>
                        <button class="btn btn-primary" onclick="openAddModal()">
                            <i class="fas fa-plus"></i> Tambah Produk Pertama
                        </button>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = '';
            
            products.forEach(product => {
                const card = document.createElement('div');
                card.className = 'product-card';
                
                let stockInfo = '';
                let totalStock = 0;
                let stockClass = 'stock-out';
                
                if (product.category === 'kaos' && product.sizes) {
                    totalStock = product.sizes.reduce((sum, s) => sum + s.stock, 0);
                    const sizeDetails = product.sizes.map(s => `${s.size}:${s.stock}`).join(' • ');
                    stockInfo = `
                        <div class="stock-info ${totalStock > 10 ? 'stock-available' : totalStock > 0 ? 'stock-low' : 'stock-out'}">
                            <i class="fas fa-box"></i> Stok: ${totalStock} item
                        </div>
                        <div class="size-stock">${sizeDetails}</div>
                    `;
                } else {
                    totalStock = product.stock || 0;
                    stockClass = totalStock > 10 ? 'stock-available' : totalStock > 0 ? 'stock-low' : 'stock-out';
                    stockInfo = `
                        <div class="stock-info ${stockClass}">
                            <i class="fas fa-box"></i> Stok: ${totalStock} item
                        </div>
                    `;
                }

                const categoryLabels = {
                    'kaos': '<i class="fas fa-tshirt"></i> Kaos',
                    'gantungan_kunci': '<i class="fas fa-key"></i> Gantungan',
                    'cd': '<i class="fas fa-compact-disc"></i> CD',
                    'topi': '<i class="fas fa-hat-cowboy"></i> Topi',
                    'tas': '<i class="fas fa-shopping-bag"></i> Tas',
                    'sticker': '<i class="fas fa-sticky-note"></i> Sticker',
                    'poster': '<i class="fas fa-image"></i> Poster',
                    'lainnya': '<i class="fas fa-gift"></i> Lainnya'
                };

                card.innerHTML = `
                    <div class="category-badge">${categoryLabels[product.category] || product.category}</div>
                    <div class="product-image-container">
                        <img src="${product.image || 'https://via.placeholder.com/400x400/333/FFF?text=No+Image'}" 
                             alt="${product.name}" 
                             class="product-image"
                             onerror="this.src='https://via.placeholder.com/400x400/333/FFF?text=Error'">
                    </div>
                    <div class="product-info">
                        <div class="product-name">${product.name}</div>
                        ${product.description ? `<p style="color:#aaa;font-size:14px;margin-bottom:15px;line-height:1.5;">${product.description}</p>` : ''}
                        <div class="product-price">
                            <i class="fas fa-money-bill-wave"></i> 
                            Rp ${parseInt(product.price || 0).toLocaleString('id-ID')}
                        </div>
                        ${stockInfo}
                        <div class="product-actions">
                            <button class="btn-edit" onclick="editProduct(${JSON.stringify(product).replace(/"/g, '&quot;')})">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-danger" onclick="deleteProduct(${product.id})">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                `;
                
                container.appendChild(card);
            });
        }

        // Filter by category
        function filterCategory(category) {
            currentCategory = category;
            
            document.querySelectorAll('.tab-btn').forEach(btn => {
                if (btn.dataset.category === category) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            let filtered = allProducts;
            if (category === 'kaos') {
                filtered = allProducts.filter(p => p.category === 'kaos');
            } else if (category === 'other') {
                filtered = allProducts.filter(p => p.category !== 'kaos');
            }
            
            renderProducts(filtered);
        }

        // Open add modal
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-plus"></i> <span>Tambah Produk Baru</span>';
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('imagePreview').style.display = 'none';
            currentImageFile = null;
            toggleSizeInputs();
            document.getElementById('productModal').style.display = 'block';
        }

        // Edit product
        function editProduct(product) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> <span>Edit Produk</span>';
            document.getElementById('productId').value = product.id;
            document.getElementById('productName').value = product.name;
            document.getElementById('productCategory').value = product.category;
            document.getElementById('productPrice').value = product.price;
            document.getElementById('productDescription').value = product.description || '';
            
            // Show existing image
            if (product.image) {
                document.getElementById('previewImg').src = product.image;
                document.getElementById('imagePreview').style.display = 'block';
            }
            
            toggleSizeInputs();

            if (product.category === 'kaos' && product.sizes) {
                product.sizes.forEach(size => {
                    const input = document.getElementById(`stock${size.size}`);
                    if (input) input.value = size.stock;
                });
            } else {
                document.getElementById('productStock').value = product.stock || 0;
            }

            document.getElementById('productModal').style.display = 'block';
        }

        // Close modal
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        // Toggle size inputs
        function toggleSizeInputs() {
            const category = document.getElementById('productCategory').value;
            const regularStock = document.getElementById('regularStockGroup');
            const sizeStock = document.getElementById('sizeStockGroup');

            if (category === 'kaos') {
                regularStock.style.display = 'none';
                sizeStock.style.display = 'block';
                document.getElementById('productStock').required = false;
            } else {
                regularStock.style.display = 'block';
                sizeStock.style.display = 'none';
                document.getElementById('productStock').required = true;
            }
        }

        // Preview image from file upload
        function previewImage(input) {
            const file = input.files[0];
            if (file) {
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File terlalu besar',
                        text: 'Ukuran maksimal 5MB'
                    });
                    input.value = '';
                    return;
                }
                
                currentImageFile = file;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('imagePreview').style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        // Form submit
        document.getElementById('productForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const submitBtn = document.querySelector('#productForm button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData();
                formData.append('id', document.getElementById('productId').value || '');
                formData.append('name', document.getElementById('productName').value);
                formData.append('category', document.getElementById('productCategory').value);
                formData.append('price', document.getElementById('productPrice').value);
                formData.append('description', document.getElementById('productDescription').value);
                
                // Handle image upload
                if (currentImageFile) {
                    formData.append('image_file', currentImageFile);
                } else if (!document.getElementById('productId').value) {
                    throw new Error('Gambar produk diperlukan');
                }

                // Handle stock data
                if (document.getElementById('productCategory').value === 'kaos') {
                    const sizes = [
                        { size: 'S', stock: parseInt(document.getElementById('stockS').value) || 0 },
                        { size: 'M', stock: parseInt(document.getElementById('stockM').value) || 0 },
                        { size: 'L', stock: parseInt(document.getElementById('stockL').value) || 0 },
                        { size: 'XL', stock: parseInt(document.getElementById('stockXL').value) || 0 },
                        { size: 'XXL', stock: parseInt(document.getElementById('stockXXL').value) || 0 }
                    ];
                    formData.append('sizes', JSON.stringify(sizes));
                } else {
                    formData.append('stock', parseInt(document.getElementById('productStock').value) || 0);
                }

                const response = await fetch('api_merch.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: result.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    
                    closeModal();
                    loadProducts();
                } else {
                    throw new Error(result.message || 'Gagal menyimpan produk');
                }
            } catch (error) {
                console.error('Save error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message
                });
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });

        // Delete product
        async function deleteProduct(id) {
            const result = await Swal.fire({
                title: 'Hapus Produk?',
                html: '<div style="color:#e74c3c;font-size:3em;margin:15px 0;"><i class="fas fa-exclamation-triangle"></i></div><p style="font-size:16px;">Produk yang dihapus tidak dapat dikembalikan!</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times"></i> Batal'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch(`api_merch.php?action=delete&id=${id}`, {
                        method: 'DELETE'
                    });
                    const data = await response.json();
                    
                    if (data.success) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Produk berhasil dihapus',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        loadProducts();
                    } else {
                        throw new Error(data.message);
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: error.message
                    });
                }
            }
        }

        // Refresh products
        async function refreshProducts() {
            await loadProducts();
            Swal.fire({
                icon: 'success',
                title: 'Diperbarui!',
                text: 'Data produk telah diperbarui',
                timer: 1000,
                showConfirmButton: false
            });
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Initialize - Load products on page load
        window.addEventListener('DOMContentLoaded', function() {
            console.log('Admin Merch Page loaded, fetching products...');
            loadProducts();
        });
    </script>
<?php if (!$is_iframe): ?>
</body>
</html>
<?php endif; ?>