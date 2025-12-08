console.log("Dashboard script loaded!");

const main = document.getElementById("main-content");
const menuItems = document.querySelectorAll(".menu li");

// Event listener untuk logout
document.querySelector(".logout").addEventListener("click", () => {
  if (confirm("Yakin ingin logout dari admin panel?")) {
    window.location.href = "../Register dan login/login.php";
  }
});
// Event listener untuk setiap menu
menuItems.forEach(item => {
  item.addEventListener("click", function() {
    console.log("Menu clicked:", this.dataset.page);
    
    // Remove active class dari semua menu
    menuItems.forEach(i => i.classList.remove("active"));
    
    // Add active class ke menu yang diklik
    this.classList.add("active");

    // Load konten sesuai menu
    const page = this.dataset.page;
    loadPage(page);
  });
});

// Fungsi untuk load halaman
function loadPage(page) {
  console.log("Loading page:", page);
  
  switch(page) {
    case "dashboard":
      loadDashboard();
      break;
    case "beranda":
      loadBeranda();
      break;
    case "member":
      loadMember();
      break;
    case "history":
      loadHistory();
      break;
    case "agenda":
      loadAgenda();
      break;
    case "gallery":
      loadGallery();
      break;
    case "merch":
      loadMerch();
      break;
    default:
      main.innerHTML = `<div style="padding:40px;text-align:center;color:#999;">
        <h2>Halaman "${page}" sedang dalam pengembangan</h2>
        <p>Fitur ini akan segera tersedia.</p>
      </div>`;
  }
}

// Fungsi load dashboard
function loadDashboard() {
  main.innerHTML = `
    <header class="topbar">
      <h1>Dashboard Admin</h1>
      <div class="admin-info">
        <p>👤 Admin: <strong>Dua Serupa Team</strong></p>
      </div>
    </header>
    <section class="cards">
      <div class="card"><h3>Total Booking</h3><p class="value">42</p></div>
      <div class="card"><h3>Total Event</h3><p class="value">12</p></div>
      <div class="card"><h3>Member Aktif</h3><p class="value">3</p></div>
      <div class="card"><h3>Merch Terjual</h3><p class="value">157</p></div>
    </section>
  `;
}

// Fungsi load beranda
function loadBeranda() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Beranda</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>📝 Manajemen Beranda</h2>
        <p>Halaman untuk mengelola konten beranda website.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

// Fungsi load member
function loadMember() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Member Band</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>👥 Manajemen Member</h2>
        <p>Halaman untuk mengelola anggota band.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

// Fungsi load history
function loadHistory() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola History Band</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>📖 Manajemen History</h2>
        <p>Halaman untuk mengelola sejarah band.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

// Fungsi load agenda
function loadAgenda() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Agenda Event</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>📅 Manajemen Agenda</h2>
        <p>Halaman untuk mengelola jadwal event.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

// Fungsi load gallery
function loadGallery() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Gallery</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>🖼️ Manajemen Gallery</h2>
        <p>Halaman untuk mengelola foto-foto gallery.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

// Fungsi load merch
function loadMerch() {
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Merchandise</h1></header>
    <section class="content-section">
      <div class="card" style="background:#fff;padding:20px;border-radius:12px;">
        <h2>🛍️ Manajemen Merchandise</h2>
        <p>Halaman untuk mengelola produk merchandise.</p>
        <p style="color:#999;margin-top:20px;">Fitur sedang dalam pengembangan...</p>
      </div>
    </section>
  `;
}

console.log("All functions loaded successfully!");
// ========== MERCH DASHBOARD FUNCTIONS ==========
let merchProducts = [];
let currentMerchCategory = 'all';

async function loadMerchDashboardContent() {
  try {
    const container = document.getElementById('merchDashboardContainer');
    container.innerHTML = `
      <div class="loading">
        <div class="loading-spinner"></div>
        <p>Memuat merchandise...</p>
      </div>
    `;
    
    const response = await fetch('../merch/api_merch.php?action=list');
    merchProducts = await response.json();
    
    renderMerchDashboard();
  } catch (error) {
    console.error('Error loading merch:', error);
    document.getElementById('merchDashboardContainer').innerHTML = `
      <div class="empty-state">
        <div class="empty-icon">❌</div>
        <h3>Gagal Memuat Merchandise</h3>
        <p>${error.message}</p>
        <button onclick="loadMerchDashboardContent()" class="btn btn-primary">🔄 Coba Lagi</button>
      </div>
    `;
  }
}

function renderMerchDashboard() {
  const container = document.getElementById('merchDashboardContainer');
  
  let filteredProducts = merchProducts;
  if (currentMerchCategory === 'kaos') {
    filteredProducts = merchProducts.filter(p => p.category === 'kaos');
  } else if (currentMerchCategory === 'other') {
    filteredProducts = merchProducts.filter(p => p.category !== 'kaos');
  }
  
  const categoryLabels = {
    'kaos': '👕 Kaos',
    'gantungan_kunci': '🔑 Gantungan Kunci',
    'cd': '💿 CD',
    'topi': '🧢 Topi',
    'tas': '👜 Tas',
    'sticker': '🎨 Sticker',
    'poster': '🖼️ Poster',
    'lainnya': '🎁 Lainnya'
  };
  
  if (!filteredProducts.length) {
    container.innerHTML = `
      <div class="header">
        <h1>🛍️ Admin Merchandise</h1>
        <div class="btn-group">
          <button class="btn btn-primary" onclick="openMerchModal()">➕ Tambah Produk</button>
          <button class="btn btn-secondary" onclick="refreshMerchDashboard()">🔄 Refresh</button>
        </div>
      </div>
      <div class="filter-tabs">
        <button class="tab-btn ${currentMerchCategory === 'all' ? 'active' : ''}" onclick="filterMerchCategory('all')">Semua</button>
        <button class="tab-btn ${currentMerchCategory === 'kaos' ? 'active' : ''}" onclick="filterMerchCategory('kaos')">👕 Kaos</button>
        <button class="tab-btn ${currentMerchCategory === 'other' ? 'active' : ''}" onclick="filterMerchCategory('other')">🎁 Lainnya</button>
      </div>
      <div class="empty-state">
        <div class="empty-icon">🛍️</div>
        <h3>Belum Ada Produk</h3>
        <p>Klik "Tambah Produk" untuk menambahkan merchandise pertama</p>
        <button onclick="openMerchModal()" class="btn btn-primary">➕ Tambah Produk</button>
      </div>
    `;
    return;
  }
  
  let productsHTML = '';
  filteredProducts.forEach(product => {
    const isKaos = product.category === 'kaos';
    let stockInfo = '';
    let totalStock = 0;
    
    if (isKaos && product.sizes) {
      totalStock = product.sizes.reduce((sum, s) => sum + s.stock, 0);
      const sizeDetails = product.sizes.map(s => `${s.size}:${s.stock}`).join(', ');
      stockInfo = `
        <div class="stock-info ${totalStock > 10 ? 'stock-available' : totalStock > 0 ? 'stock-low' : 'stock-out'}">
          Total: ${totalStock} item
        </div>
        <div class="size-stock">${sizeDetails}</div>
      `;
    } else {
      totalStock = product.stock || 0;
      const stockClass = totalStock > 10 ? 'stock-available' : totalStock > 0 ? 'stock-low' : 'stock-out';
      stockInfo = `
        <div class="stock-info ${stockClass}">
          Stok: ${totalStock} item
        </div>
      `;
    }
    
    productsHTML += `
      <div class="product-card">
        <div class="category-badge">${categoryLabels[product.category] || product.category}</div>
        <img src="${product.image || 'https://via.placeholder.com/400x400/333/FFF?text=No+Image'}" 
             alt="${product.name}" 
             class="product-image"
             onerror="this.src='https://via.placeholder.com/400x400/333/FFF?text=Error'">
        <div class="product-info">
          <div class="product-name">${product.name}</div>
          ${product.description ? `<p style="color:#aaa;font-size:12px;margin-bottom:10px;">${product.description.substring(0, 50)}${product.description.length > 50 ? '...' : ''}</p>` : ''}
          <div class="product-price">Rp ${parseInt(product.price || 0).toLocaleString('id-ID')}</div>
          ${stockInfo}
          <div class="product-actions">
            <button class="btn-edit" onclick='editMerchProduct(${JSON.stringify(product)})'>✏️ Edit</button>
            <button class="btn-danger" onclick="deleteMerchProduct(${product.id})">🗑️ Hapus</button>
          </div>
        </div>
      </div>
    `;
  });
  
  container.innerHTML = `
    <div class="header">
      <h1>🛍️ Admin Merchandise</h1>
      <div class="btn-group">
        <button class="btn btn-primary" onclick="openMerchModal()">➕ Tambah Produk</button>
        <button class="btn btn-secondary" onclick="refreshMerchDashboard()">🔄 Refresh</button>
      </div>
    </div>
    <div class="filter-tabs">
      <button class="tab-btn ${currentMerchCategory === 'all' ? 'active' : ''}" onclick="filterMerchCategory('all')">Semua</button>
      <button class="tab-btn ${currentMerchCategory === 'kaos' ? 'active' : ''}" onclick="filterMerchCategory('kaos')">👕 Kaos</button>
      <button class="tab-btn ${currentMerchCategory === 'other' ? 'active' : ''}" onclick="filterMerchCategory('other')">🎁 Lainnya</button>
    </div>
    <div class="products-grid">
      ${productsHTML}
    </div>
  `;
}

function filterMerchCategory(category) {
  currentMerchCategory = category;
  renderMerchDashboard();
}

function refreshMerchDashboard() {
  loadMerchDashboardContent();
}

// Anda juga perlu menambahkan fungsi untuk modal dan CRUD operations