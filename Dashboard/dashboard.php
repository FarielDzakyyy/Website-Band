<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../Register dan login/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dua Serupa Admin Dashboard</title>
  <link rel="stylesheet" href="dashboard.css" />
</head>
<body>

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">
      <img src="../kumpulan foto dan icon/logo ds.png" alt="Dua Serupa" />
      <h2>Dua Serupa</h2>
      <small>Admin Panel</small>
    </div>

    <ul class="menu">
      <li class="active" id="dashboard"><span>📊</span> Dashboard</li>
      <li id="beranda"><span>🏠</span> Beranda</li>
      <li id="member"><span>🎤</span> Member</li>
      <li id="history"><span>📜</span> History</li>
      <li id="music"><span>🎶</span> Music</li>
      <li id="agenda"><span>🗓️</span> Agenda</li>
      <li id="gallery"><span>🖼️</span> Gallery</li>
      <li id="merch"><span>🛍️</span> Merch</li>
      <li id="news"><span>📰</span> News Update</li>
    </ul>

    <button class="logout">Logout</button>
  </aside>

  <!-- Main Content -->
  <main class="main" id="main-content">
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
  </main>

  <script>
// ------------------------------
// DASHBOARD ADMIN SCRIPT (FINAL TERINTEGRASI + HISTORY)
// ------------------------------

const main = document.getElementById("main-content");
const menuItems = document.querySelectorAll(".menu li");

// Ganti konten sesuai menu
menuItems.forEach(item => {
  item.addEventListener("click", () => {
    menuItems.forEach(i => i.classList.remove("active"));
    item.classList.add("active");

    switch (item.id) {

      // === DASHBOARD ===
      case "dashboard":
        const membersCount = (JSON.parse(localStorage.getItem("members")) || []).length;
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
            <div class="card"><h3>Member Aktif</h3><p class="value">${membersCount}</p></div>
            <div class="card"><h3>Merch Terjual</h3><p class="value">157</p></div>
          </section>
        `;
        break;

      // === BERANDA ===
case "beranda":
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Beranda</h1></header>
    <section class="content-section">
      <div class="card" style="
        background:#1e1e1e;
        border-radius:14px;
        padding:28px;
        box-shadow:0 0 10px rgba(0,0,0,0.4);
        color:#fff;
        max-width:900px;
        margin:auto;
        text-align:left;
      ">

        <!-- Header -->
        <div style="
          border-bottom:1px solid #333;
          padding-bottom:16px;
          margin-bottom:24px;
          text-align:left;
        ">
          <h2 style="font-size:1.5rem;color:#fff;font-weight:600;margin-bottom:6px;">🏠 Manajemen Beranda</h2>
          <p style="color:#aaa;font-size:14px;margin:0;">Atur semua konten halaman beranda website band kamu.</p>
        </div>

        <!-- Tabs Navigation -->
        <div style="display:flex;gap:10px;margin-bottom:25px;flex-wrap:wrap;">
          <button class="tab-button active" data-tab="hero">Hero Section</button>
          <button class="tab-button" data-tab="gallery">Gallery</button>
          <button class="tab-button" data-tab="history">History</button>
          <button class="tab-button" data-tab="news">News Update</button>
          <button class="tab-button" data-tab="merch">Merchandise</button>
        </div>

        <form id="berandaForm">
          <!-- Hero Section Tab -->
          <div class="tab-content active" id="hero-tab">
            <h3 style="color:#d6792f;margin-bottom:15px;">🎯 Hero Section</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📝 Judul Hero</label>
                <input type="text" id="judulHero" placeholder="Masukkan judul utama"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">💬 Deskripsi Hero</label>
                <textarea rows="3" id="deskripsiHero" placeholder="Masukkan teks deskripsi..."
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;resize:vertical;"></textarea>
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🔘 Teks Tombol</label>
                <input type="text" id="ctaText" placeholder="Misal: AGENDA EVENT"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🔗 Link Tombol</label>
                <input type="text" id="ctaLink" placeholder="../agenda/agenda.php"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🖼️ Gambar Background Hero</label>
                <input type="file" id="heroImage" accept="image/*"
                  style="display:block;margin-top:10px;color:#ccc;background:#2b2b2b;padding:8px;border-radius:6px;">
              </div>
              <div id="heroPreviewContainer" style="display:none;text-align:center;margin-top:10px;">
                <img id="previewHero" style="width:300px;border-radius:12px;border:2px solid #333;object-fit:cover;">
                <br>
                <button type="button" id="deleteHeroImage" style="
                  background:#dc3545;color:white;border:none;padding:8px 14px;border-radius:8px;cursor:pointer;font-weight:600;margin-top:10px;">🗑️ Hapus Foto</button>
              </div>
            </div>
          </div>

          <!-- Gallery Tab -->
          <div class="tab-content" id="gallery-tab">
            <h3 style="color:#d6792f;margin-bottom:15px;">🖼️ Gallery Section</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📝 Judul Gallery</label>
                <input type="text" id="galleryTitle" placeholder="GALLERY"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🖼️ Upload Gambar Gallery (Max 3)</label>
                <input type="file" id="galleryImages" accept="image/*" multiple
                  style="display:block;margin-top:10px;color:#ccc;background:#2b2b2b;padding:8px;border-radius:6px;">
                <small style="color:#aaa;">Pilih maksimal 3 gambar</small>
              </div>
              <div id="galleryPreviewContainer" style="margin-top:15px;">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;" id="galleryImagesGrid"></div>
                <p id="noGalleryMessage" style="color:#aaa;text-align:center;padding:20px;">
                  Belum ada gambar gallery. Upload gambar atau akan menggunakan gambar default.
                </p>
              </div>
            </div>
          </div>

          <!-- History, News, Merch tabs (tetap sama) -->
          <div class="tab-content" id="history-tab">
            <h3 style="color:#d6792f;margin-bottom:15px;">📜 History Section</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📝 Judul History</label>
                <input type="text" id="historyTitle" placeholder="HISTORY"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📖 Konten History</label>
                <textarea rows="6" id="historyContent" placeholder="Masukkan teks history band..."
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;resize:vertical;"></textarea>
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🔗 Link Selengkapnya</label>
                <input type="text" id="historyLink" placeholder="../history/history.php"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
            </div>
          </div>

          <div class="tab-content" id="news-tab">
            <h3 style="color:#d6792f;margin-bottom:15px;">📰 News Update Section</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📝 Judul Section</label>
                <input type="text" id="newsTitle" placeholder="NEWS UPDATE"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📰 Berita Utama</label>
                <input type="text" id="mainNewsTitle" placeholder="Judul berita utama"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🖼️ Gambar Berita Utama</label>
                <input type="file" id="mainNewsImage" accept="image/*"
                  style="display:block;margin-top:10px;color:#ccc;background:#2b2b2b;padding:8px;border-radius:6px;">
              </div>
              <div id="newsPreviewContainer" style="display:none;text-align:center;margin-top:10px;">
                <img id="previewNews" style="width:200px;border-radius:8px;border:2px solid #333;object-fit:cover;">
              </div>
            </div>
          </div>

          <div class="tab-content" id="merch-tab">
            <h3 style="color:#d6792f;margin-bottom:15px;">🛍️ Merchandise Section</h3>
            <div style="display:flex;flex-direction:column;gap:18px;">
              <div>
                <label style="color:#ffb36b;font-weight:bold;">📝 Judul Merchandise</label>
                <input type="text" id="merchTitle" placeholder="Official Merch"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">💬 Deskripsi 1</label>
                <input type="text" id="merchDesc1" placeholder="Official Merchandise Dua Serupa..."
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">💬 Deskripsi 2</label>
                <input type="text" id="merchDesc2" placeholder="Jaminan 100% Original..."
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">💬 Deskripsi 3</label>
                <input type="text" id="merchDesc3" placeholder="- Dua Serupa"
                  style="width:100%;padding:10px;background:#2b2b2b;border:1px solid #444;border-radius:8px;color:#fff;margin-top:6px;">
              </div>
              <div>
                <label style="color:#ffb36b;font-weight:bold;">🖼️ Logo/Gambar Merch</label>
                <input type="file" id="merchImage" accept="image/*"
                  style="display:block;margin-top:10px;color:#ccc;background:#2b2b2b;padding:8px;border-radius:6px;">
              </div>
              <div id="merchPreviewContainer" style="display:none;text-align:center;margin-top:10px;">
                <img id="previewMerch" style="width:150px;border-radius:8px;border:2px solid #333;object-fit:cover;">
              </div>
            </div>
          </div>

          <div style="text-align:right;margin-top:25px;border-top:1px solid #333;padding-top:20px;">
            <button type="submit" style="background:#d6792f;color:white;border:none;padding:12px 25px;border-radius:8px;cursor:pointer;font-weight:600;font-size:16px;">
              💾 Simpan Semua Perubahan
            </button>
          </div>
        </form>
      </div>
    </section>
  `;

  let berandaData = {};
  let currentGalleryImages = [];

  // Load data dari database
  async function loadBerandaData() {
    try {
      const response = await fetch('../beranda/get_beranda.php');
      const data = await response.json();
      berandaData = data;
      populateForm();
    } catch (error) {
      console.error('Error loading beranda data:', error);
      berandaData = {};
    }
  }

  function populateForm() {
    // Hero Section
    if (berandaData.hero) {
      document.getElementById('judulHero').value = berandaData.hero.title || '';
      document.getElementById('deskripsiHero').value = berandaData.hero.content || '';
      document.getElementById('ctaText').value = berandaData.hero.button_text || '';
      document.getElementById('ctaLink').value = berandaData.hero.button_link || '';
      if (berandaData.hero.image) {
        document.getElementById('previewHero').src = berandaData.hero.image;
        document.getElementById('heroPreviewContainer').style.display = 'block';
      }
    }

    // Gallery Section
    if (berandaData.gallery) {
      document.getElementById('galleryTitle').value = berandaData.gallery.title || '';
      // Load gallery images
      if (berandaData.gallery.gallery_images && berandaData.gallery.gallery_images !== '[]') {
        try {
          currentGalleryImages = JSON.parse(berandaData.gallery.gallery_images);
        } catch (e) {
          currentGalleryImages = [];
        }
      } else {
        currentGalleryImages = [];
      }
      renderGalleryPreview();
    }

    // History, News, Merch sections...
    if (berandaData.history) {
      document.getElementById('historyTitle').value = berandaData.history.title || '';
      document.getElementById('historyContent').value = berandaData.history.content || '';
      document.getElementById('historyLink').value = berandaData.history.button_link || '';
    }
    if (berandaData.news) {
      document.getElementById('newsTitle').value = berandaData.news.title || '';
      document.getElementById('mainNewsTitle').value = berandaData.news.content || '';
      if (berandaData.news.image) {
        document.getElementById('previewNews').src = berandaData.news.image;
        document.getElementById('newsPreviewContainer').style.display = 'block';
      }
    }
    if (berandaData.merch) {
      document.getElementById('merchTitle').value = berandaData.merch.title || '';
      const descLines = berandaData.merch.content ? berandaData.merch.content.split('\n') : ['', '', ''];
      document.getElementById('merchDesc1').value = descLines[0] || '';
      document.getElementById('merchDesc2').value = descLines[1] || '';
      document.getElementById('merchDesc3').value = descLines[2] || '';
      if (berandaData.merch.image) {
        document.getElementById('previewMerch').src = berandaData.merch.image;
        document.getElementById('merchPreviewContainer').style.display = 'block';
      }
    }
  }

  function renderGalleryPreview() {
    const galleryGrid = document.getElementById('galleryImagesGrid');
    const noGalleryMessage = document.getElementById('noGalleryMessage');
    
    galleryGrid.innerHTML = '';

    if (currentGalleryImages.length === 0) {
      galleryGrid.style.display = 'none';
      noGalleryMessage.style.display = 'block';
      return;
    }

    galleryGrid.style.display = 'grid';
    noGalleryMessage.style.display = 'none';

    currentGalleryImages.forEach((image, index) => {
      galleryGrid.innerHTML += `
        <div style="position:relative;">
          <img src="${image}" alt="Gallery ${index + 1}" style="width:100%;height:120px;object-fit:cover;border-radius:8px;border:2px solid #444;">
          <button type="button" class="delete-gallery-image" data-index="${index}" style="position:absolute;top:5px;right:5px;background:#dc3545;color:white;border:none;border-radius:50%;width:25px;height:25px;cursor:pointer;font-size:12px;display:flex;align-items:center;justify-content:center;">×</button>
        </div>
      `;
    });

    document.querySelectorAll('.delete-gallery-image').forEach(btn => {
      btn.addEventListener('click', (e) => {
        const index = parseInt(e.target.dataset.index);
        if (confirm('Hapus gambar ini dari gallery?')) {
          currentGalleryImages.splice(index, 1);
          renderGalleryPreview();
        }
      });
    });
  }

  // Tab functionality
  document.querySelectorAll('.tab-button').forEach(button => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.tab-button').forEach(btn => btn.classList.remove('active'));
      document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
      button.classList.add('active');
      document.getElementById(button.dataset.tab + '-tab').classList.add('active');
    });
  });

  // Image upload handlers
  document.getElementById('galleryImages').addEventListener('change', function(e) {
    const files = e.target.files;
    if (files.length > 3) {
      alert('Maksimal 3 gambar!');
      e.target.value = '';
      return;
    }

    let loadedCount = 0;
    const totalFiles = Math.min(files.length, 3 - currentGalleryImages.length);
    
    if (totalFiles === 0) {
      alert('Sudah mencapai batas maksimal 3 gambar!');
      e.target.value = '';
      return;
    }

    for (let i = 0; i < files.length; i++) {
      if (currentGalleryImages.length >= 3) break;

      const file = files[i];
      if (file.size > 2 * 1024 * 1024) {
        alert(`File "${file.name}" terlalu besar. Maksimal 2MB.`);
        continue;
      }

      if (!file.type.startsWith('image/')) {
        alert(`File "${file.name}" bukan gambar.`);
        continue;
      }

      const reader = new FileReader();
      reader.onload = (event) => {
        currentGalleryImages.push(event.target.result);
        loadedCount++;
        if (loadedCount === totalFiles) {
          renderGalleryPreview();
          alert(`Berhasil menambahkan ${loadedCount} gambar!`);
        }
      };
      reader.readAsDataURL(file);
    }
    e.target.value = '';
  });

  document.getElementById('heroImage').addEventListener('change', handleImageUpload('hero'));
  document.getElementById('mainNewsImage').addEventListener('change', handleImageUpload('news'));
  document.getElementById('merchImage').addEventListener('change', handleImageUpload('merch'));

  function handleImageUpload(type) {
    return function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = () => {
          if (type === 'hero') {
            document.getElementById('previewHero').src = reader.result;
            document.getElementById('heroPreviewContainer').style.display = 'block';
          } else if (type === 'news') {
            document.getElementById('previewNews').src = reader.result;
            document.getElementById('newsPreviewContainer').style.display = 'block';
          } else if (type === 'merch') {
            document.getElementById('previewMerch').src = reader.result;
            document.getElementById('merchPreviewContainer').style.display = 'block';
          }
        };
        reader.readAsDataURL(file);
      }
    };
  }

  // Form submission
  document.getElementById('berandaForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
      hero: {
        title: document.getElementById('judulHero').value,
        content: document.getElementById('deskripsiHero').value,
        button_text: document.getElementById('ctaText').value,
        button_link: document.getElementById('ctaLink').value,
        image: document.getElementById('previewHero').src || ''
      },
      gallery: {
        title: document.getElementById('galleryTitle').value,
        content: '',
        image: '',
        button_text: '',
        button_link: '',
        gallery_images: JSON.stringify(currentGalleryImages)
      },
      history: {
        title: document.getElementById('historyTitle').value,
        content: document.getElementById('historyContent').value,
        button_text: 'Baca Selengkapnya >',
        button_link: document.getElementById('historyLink').value,
        image: ''
      },
      news: {
        title: document.getElementById('newsTitle').value,
        content: document.getElementById('mainNewsTitle').value,
        button_text: '',
        button_link: '',
        image: document.getElementById('previewNews').src || ''
      },
      merch: {
        title: document.getElementById('merchTitle').value,
        content: [
          document.getElementById('merchDesc1').value,
          document.getElementById('merchDesc2').value,
          document.getElementById('merchDesc3').value
        ].filter(Boolean).join('\n'),
        button_text: '',
        button_link: '',
        image: document.getElementById('previewMerch').src || ''
      }
    };

    try {
      const response = await fetch('../beranda/upload_beranda.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(formData)
      });
      
      const result = await response.json();
      if (result.success) {
        alert('✅ Data berhasil disimpan!');
        loadBerandaData();
      } else {
        alert('❌ Error: ' + result.message);
      }
    } catch (error) {
      alert('❌ Error: ' + error.message);
    }
  });

  // Load data
  loadBerandaData();

  // Add CSS
  const style = document.createElement('style');
  style.textContent = `
    .tab-button { background: #2b2b2b; color: #ccc; border: 1px solid #444; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
    .tab-button:hover { background: #333; }
    .tab-button.active { background: #d6792f; color: white; border-color: #d6792f; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }
  `;
  document.head.appendChild(style);
  break;

    // === MEMBER ===
case "member":
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Member Band</h1></header>
    <section class="content-section">
      <div class="card" style="
        background:#1e1e1e;border-radius:14px;padding:28px;
        box-shadow:0 0 10px rgba(0,0,0,0.4);color:#fff;
        max-width:900px;margin:auto;text-align:left;">
        <div style="border-bottom:1px solid #333;padding-bottom:16px;margin-bottom:24px;">
          <h2 style="font-size:1.5rem;color:#fff;font-weight:600;">👥 Manajemen Member Band</h2>
          <p style="color:#aaa;font-size:14px;">Tambah, ubah, dan keluali anggota band kamu di sini.</p>
        </div>
        <button id="addMemberBtn" style="
          background:#d6792f;color:white;border:none;padding:10px 18px;
          border-radius:8px;cursor:pointer;font-weight:600;margin-bottom:20px;">
          ➕ Tambah Member
        </button>
        <ul id="memberList" style="list-style:none;padding:0;display:flex;flex-direction:column;gap:18px;"></ul>
        <div style="text-align:right;margin-top:25px;">
          <button id="saveMemberBtn" style="
            background:#d6792f;color:white;border:none;padding:10px 20px;
            border-radius:8px;cursor:pointer;font-weight:600;">💾 Simpan ke Database</button>
        </div>
      </div>
    </section>

    <!-- Modal editor foto -->
    <div id="photoEditor" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
      background:rgba(0,0,0,0.9);align-items:center;justify-content:center;z-index:999;">
      <div style="background:#222;padding:20px;border-radius:12px;max-width:90%;text-align:center;">
        <canvas id="editorCanvas" width="300" height="300" 
          style="background:#111;border:1px solid #555;cursor:grab;border-radius:8px;"></canvas>
        <div style="margin-top:10px;display:flex;justify-content:center;gap:10px;">
          <button id="rotateLeft" style="padding:8px 14px;">↩️ Putar Kiri</button>
          <button id="rotateRight" style="padding:8px 14px;">↪️ Putar Kanan</button>
          <button id="zoomIn" style="padding:8px 14px;">🔍+</button>
          <button id="zoomOut" style="padding:8px 14px;">🔍−</button>
        </div>
        <div style="margin-top:14px;">
          <button id="saveEdit" style="background:#d6792f;color:white;padding:8px 16px;border:none;border-radius:8px;">✅ Simpan</button>
          <button id="cancelEdit" style="background:#555;color:white;padding:8px 16px;border:none;border-radius:8px;">❌ Batal</button>
        </div>
      </div>
    </div>
  `;

  let members = [];
  const list = document.getElementById("memberList");
  const photoEditor = document.getElementById("photoEditor");
  const canvas = document.getElementById("editorCanvas");
  const ctx = canvas.getContext("2d");

  let img, scale = 1, rotation = 0, offsetX = 0, offsetY = 0;
  let isDragging = false, startX, startY, editingIndex = null;

  // Load members dari database
  async function loadMembers() {
    try {
      const response = await fetch('../member/get_members.php');
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      const data = await response.json();
      
      if (data.error) {
        throw new Error(data.error);
      }
      
      members = data;
      renderMembers();
    } catch (error) {
      console.error('Error loading members:', error);
      alert('Error loading members: ' + error.message);
      members = [];
      renderMembers();
    }
  }

  // Render daftar member
  function renderMembers() {
    list.innerHTML = "";
    if (members.length === 0) {
      list.innerHTML = `<p style="color:#ccc;text-align:center;">Belum ada member ditambahkan.</p>`;
      return;
    }

    members.forEach((m, i) => {
      const li = document.createElement("li");
      li.style = `
        background:#2b2b2b;border:1px solid #444;border-radius:10px;padding:18px;
        display:flex;flex-wrap:wrap;align-items:center;gap:14px;justify-content:space-between;
        box-shadow:0 0 6px rgba(0,0,0,0.3);`;

      li.innerHTML = `
        <div style="flex:1;min-width:200px;display:flex;flex-direction:column;gap:10px;">
          <div>
            <label style="color:#d6792f;font-weight:bold;">👤 Nama:</label><br>
            <input type="text" class="name" data-index="${i}" value="${m.name || ''}"
              placeholder="Nama member"
              style="width:100%;padding:8px;background:#1e1e1e;border:1px solid #555;border-radius:6px;color:#fff;">
          </div>
          <div>
            <label style="color:#d6792f;font-weight:bold;">🎸 Posisi:</label><br>
            <input type="text" class="role" data-index="${i}" value="${m.role || ''}"
              placeholder="Posisi di band"
              style="width:100%;padding:8px;background:#1e1e1e;border:1px solid #555;border-radius:6px;color:#fff;">
          </div>
        </div>

        <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
          <div style="text-align:center;">
            <label style="color:#d6792f;font-weight:bold;">📸 Foto:</label><br>
            <input type="file" class="photo" data-index="${i}" accept="image/*" style="margin-top:6px;">
          </div>
          <img src="${m.photo || '../kumpulan foto dan icon/default.jpg'}"
               alt="Preview" style="width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid #555;">
          <div style="display:flex;gap:6px;">
            <button class="editPhoto" data-index="${i}" style="background:#3a8fd9;color:white;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;">✏️ Edit</button>
            <button class="deleteMember" data-index="${i}" style="background:#dc3545;color:white;border:none;padding:6px 10px;border-radius:6px;cursor:pointer;">🗑️ Hapus</button>
          </div>
        </div>
        <input type="hidden" class="member-id" value="${m.id || ''}">
      `;
      list.appendChild(li);
    });

    // Tombol hapus
    document.querySelectorAll(".deleteMember").forEach(btn => {
      btn.onclick = async e => {
        const idx = parseInt(e.target.dataset.index);
        const memberId = members[idx].id;
        
        if (confirm("Yakin hapus member ini?")) {
          try {
            const response = await fetch('../member/delete_member.php', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
              },
              body: JSON.stringify({ id: memberId })
            });
            
            const result = await response.json();
            if (result.success) {
              members.splice(idx, 1);
              renderMembers();
              alert('Member berhasil dihapus!');
            } else {
              alert('Error menghapus member: ' + result.message);
            }
          } catch (error) {
            alert('Error menghapus member: ' + error.message);
          }
        }
      };
    });

    // Tombol edit foto
    document.querySelectorAll(".editPhoto").forEach(btn => {
      btn.onclick = e => {
        const idx = parseInt(e.target.dataset.index);
        if (!members[idx].photo || members[idx].photo === '') {
          alert("Belum ada foto untuk diedit!");
          return;
        }
        openEditor(members[idx].photo, idx);
      };
    });

    // Upload foto baru
    document.querySelectorAll(".photo").forEach(input => {
      input.onchange = e => {
        const idx = parseInt(e.target.dataset.index);
        const file = e.target.files[0];
        if (!file) return;
        
        // Validasi file
        if (!file.type.startsWith('image/')) {
          alert('Harap pilih file gambar!');
          return;
        }
        
        const reader = new FileReader();
        reader.onload = () => openEditor(reader.result, idx);
        reader.onerror = () => alert('Error membaca file!');
        reader.readAsDataURL(file);
      };
    });
  }

  // === Editor Foto Manual ===
  function openEditor(src, index) {
    editingIndex = index;
    img = new Image();
    img.src = src;
    scale = 1; rotation = 0; offsetX = 0; offsetY = 0;
    img.onload = () => {
      drawImage();
      photoEditor.style.display = "flex";
    };
    img.onerror = () => {
      alert('Error memuat gambar!');
    };
  }

  function drawImage() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.save();
    ctx.translate(canvas.width / 2 + offsetX, canvas.height / 2 + offsetY);
    ctx.rotate(rotation * Math.PI / 180);
    ctx.scale(scale, scale);
    ctx.drawImage(img, -img.width / 2, -img.height / 2);
    ctx.restore();
  }

  // Geser manual
  canvas.onmousedown = e => {
    isDragging = true;
    startX = e.offsetX - offsetX;
    startY = e.offsetY - offsetY;
  };
  canvas.onmouseup = () => isDragging = false;
  canvas.onmousemove = e => {
    if (isDragging) {
      offsetX = e.offsetX - startX;
      offsetY = e.offsetY - startY;
      drawImage();
    }
  };

  document.getElementById("rotateLeft").onclick = () => { rotation -= 15; drawImage(); };
  document.getElementById("rotateRight").onclick = () => { rotation += 15; drawImage(); };
  document.getElementById("zoomIn").onclick = () => { scale += 0.1; drawImage(); };
  document.getElementById("zoomOut").onclick = () => { if (scale > 0.2) scale -= 0.1; drawImage(); };

  document.getElementById("cancelEdit").onclick = () => photoEditor.style.display = "none";

  document.getElementById("saveEdit").onclick = () => {
    const finalImg = canvas.toDataURL("image/jpeg", 0.8); // Kompresi 80%
    members[editingIndex].photo = finalImg;
    photoEditor.style.display = "none";
    renderMembers();
  };

  document.getElementById("addMemberBtn").onclick = () => {
    members.push({ name: "", role: "", photo: "" });
    renderMembers();
  };

  document.getElementById("saveMemberBtn").onclick = async () => {
    const names = document.querySelectorAll(".name");
    const roles = document.querySelectorAll(".role");
    
    // Validasi data
    let isValid = true;
    const updatedMembers = Array.from(names).map((nameInput, i) => {
      const name = nameInput.value.trim();
      const role = roles[i].value.trim();
      
      if (!name || !role) {
        isValid = false;
      }
      
      return {
        id: members[i]?.id || null,
        name: name,
        role: role,
        photo: members[i].photo || ""
      };
    });

    if (!isValid) {
      alert('Harap isi semua field nama dan posisi!');
      return;
    }

    members = updatedMembers;

    try {
      const response = await fetch('../member/save_members.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ members: members })
      });
      
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      
      const result = await response.json();
      if (result.success) {
        alert("✅ Data Member berhasil disimpan ke database!");
        loadMembers(); // Reload data dari database
      } else {
        throw new Error(result.message || 'Unknown error');
      }
    } catch (error) {
      console.error('Save error:', error);
      alert('Error menyimpan data ke database: ' + error.message);
    }
  };

  loadMembers();
  break;  

    // === HISTORY ===
case "history":
main.innerHTML = `
  <header class="topbar"><h1>Kelola History Band</h1></header>
  <section class="content-section">
    <div class="card" style="
      background:#1e1e1e;
      border-radius:14px;
      padding:28px;
      box-shadow:0 0 10px rgba(0,0,0,0.4);
      color:#fff;
      max-width:800px;
      margin:auto;
      text-align:left;
    ">

      <!-- Header -->
      <div style="
        border-bottom:1px solid #333;
        padding-bottom:16px;
        margin-bottom:24px;
        text-align:left;
      ">
        <h2 style="font-size:1.5rem;color:#fff;font-weight:600;margin-bottom:6px;text-align:left;">
          📖 Manajemen History Band
        </h2>
        <p style="color:#aaa;font-size:14px;margin:0;text-align:left;">
          Atur gambar utama dan isi sejarah band kamu di sini.
        </p>
      </div>

      <!-- Upload Gambar -->
      <div style="margin-bottom:20px;text-align:left;">
        <label style="color:#d6792f;font-weight:bold;">📸 Gambar Utama:</label><br>
        <input type="file" id="historyImage" accept="image/*" 
          style="margin-top:8px;background:#2b2b2b;border:1px solid #444;color:#ccc;padding:8px;border-radius:6px;width:100%;">
        
        <div id="previewContainer" style="display:none;margin-top:15px;">
          <img id="historyPreview" style="width:250px;border-radius:12px;border:1px solid #444;object-fit:cover;display:block;margin-bottom:10px;">
          <button type="button" id="deleteHistoryImage" style="
            background:#dc3545;
            color:white;
            border:none;
            padding:6px 12px;
            border-radius:6px;
            cursor:pointer;
          ">🗑️ Hapus Gambar</button>
        </div>
      </div>

      <!-- Kalimat Pembuka -->
      <div style="margin-bottom:20px;text-align:left;">
        <label style="color:#d6792f;font-weight:bold;">📝 Kalimat Pembuka:</label><br>
        <input type="text" id="historyIntro" placeholder="Kalimat pembuka sejarah..." 
          style="width:100%;margin-top:6px;padding:10px;background:#2b2b2b;border:1px solid #444;color:#fff;border-radius:6px;">
      </div>

      <!-- Isi Sejarah -->
      <div style="margin-bottom:20px;text-align:left;">
        <label style="color:#d6792f;font-weight:bold;">📜 Isi Sejarah:</label><br>
        <textarea id="historyContent" rows="8" placeholder="Tulis sejarah band di sini..." 
          style="width:100%;margin-top:6px;padding:10px;background:#2b2b2b;border:1px solid #444;color:#fff;border-radius:6px;resize:vertical;"></textarea>
      </div>

      <!-- Tombol Aksi -->
      <div style="text-align:right; display: flex; justify-content: space-between; align-items: center;">
        <button type="button" id="deleteAllHistoryBtn" style="
          background:#dc3545;
          color:white;
          border:none;
          padding:10px 20px;
          border-radius:8px;
          cursor:pointer;
          font-weight:600;
          transition:0.3s;
        " onmouseover="this.style.background='#e74c3c';"
          onmouseout="this.style.background='#dc3545';">
          🗑️ Hapus Semua Data
        </button>
        
        <button type="button" id="saveHistoryBtn" style="
          background:#d6792f;
          color:white;
          border:none;
          padding:10px 20px;
          border-radius:8px;
          cursor:pointer;
          font-weight:600;
          transition:0.3s;
        " onmouseover="this.style.background='#e88b42';"
          onmouseout="this.style.background='#d6792f';">
          💾 Simpan History
        </button>
      </div>

      <!-- Status Message -->
      <div id="historyStatus" style="margin-top:15px;"></div>
    </div>
  </section>
`;

// Tunggu sebentar agar DOM benar-benar ter-render
setTimeout(() => {
  initializeHistorySection();
}, 100);

function initializeHistorySection() {
  console.log("Initializing History Section...");
  
  const historyImage = document.getElementById("historyImage");
  const previewH = document.getElementById("historyPreview");
  const previewContainerH = document.getElementById("previewContainer");
  const deleteBtnH = document.getElementById("deleteHistoryImage");
  const introInput = document.getElementById("historyIntro");
  const contentInput = document.getElementById("historyContent");
  const saveBtn = document.getElementById("saveHistoryBtn");
  const deleteAllBtn = document.getElementById("deleteAllHistoryBtn");
  const statusDiv = document.getElementById("historyStatus");

  // Load data dari database saat dashboard dibuka
  loadHistoryData();

  // Upload dan preview gambar
  if (historyImage) {
    historyImage.addEventListener("change", e => {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = () => {
          previewH.src = reader.result;
          previewContainerH.style.display = "block";
        };
        reader.readAsDataURL(file);
      }
    });
  }

  // Hapus gambar preview
  if (deleteBtnH) {
    deleteBtnH.addEventListener("click", () => {
      if (confirm("Hapus gambar history ini?")) {
        previewH.src = "";
        previewContainerH.style.display = "none";
        historyImage.value = "";
        alert("🗑️ Gambar berhasil dihapus dari preview!");
      }
    });
  }

  // Simpan data ke database
  if (saveBtn) {
    console.log("Save button found, adding event listener...");
    saveBtn.addEventListener("click", saveHistoryData);
  } else {
    console.error("Save button not found!");
  }

  // Hapus semua data history
  if (deleteAllBtn) {
    deleteAllBtn.addEventListener("click", deleteAllHistory);
  }

  async function saveHistoryData() {
    console.log("Save button clicked!");
    
    const saveBtn = document.getElementById("saveHistoryBtn");
    const originalText = saveBtn.innerHTML;
    
    try {
      saveBtn.innerHTML = "⏳ Menyimpan...";
      saveBtn.disabled = true;

      // Alert konfirmasi sebelum menyimpan
      const userConfirmation = confirm("Apakah Anda yakin ingin menyimpan data history?");
      if (!userConfirmation) {
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
        alert("❌ Penyimpanan dibatalkan!");
        return;
      }

      const formData = new FormData();
      formData.append('intro', introInput.value);
      formData.append('content', contentInput.value);
      
      // Jika ada file gambar yang dipilih
      if (historyImage.files[0]) {
        formData.append('image', historyImage.files[0]);
      } else if (previewH.src && previewH.src !== "" && !previewH.src.includes('data:,')) {
        // Jika menggunakan gambar yang sudah ada (base64)
        formData.append('image_base64', previewH.src);
      }

      console.log("Sending data to server...");
      
      // URL mengarah ke folder history
      const response = await fetch('../history/upload_history.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();
      console.log("Server response:", result);

      if (result.success) {
        showStatus('✅ Data History berhasil disimpan!', 'success');
        // Alert sukses
        alert("🎉 Data History berhasil disimpan!\n\n📖 Lihat hasilnya di halaman History website Anda.");
        // Refresh data
        loadHistoryData();
      } else {
        showStatus('❌ Gagal menyimpan: ' + result.message, 'error');
        // Alert error
        alert("❌ Gagal menyimpan data history:\n" + result.message);
      }
    } catch (error) {
      console.error("Error saving history:", error);
      showStatus('❌ Error: ' + error.message, 'error');
      // Alert error network
      alert("❌ Terjadi kesalahan jaringan:\n" + error.message);
    } finally {
      saveBtn.innerHTML = originalText;
      saveBtn.disabled = false;
    }
  }

  async function deleteAllHistory() {
    if (!confirm("⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus SEMUA data history?\n\nTindakan ini tidak dapat dibatalkan dan semua data akan hilang permanen!")) {
      alert("✅ Penghapusan dibatalkan.");
      return;
    }

    // Konfirmasi kedua untuk keamanan
    const secondConfirmation = confirm("🚨 KONFIRMASI AKHIR!\n\nAnda akan menghapus SEMUA data history band.\n\nTekan OK untuk melanjutkan atau Cancel untuk membatalkan.");
    if (!secondConfirmation) {
      alert("✅ Penghapusan dibatalkan.");
      return;
    }

    try {
      const response = await fetch('../history/delete_history.php', {
        method: 'POST'
      });

      const result = await response.json();

      if (result.success) {
        showStatus('✅ Semua data history berhasil dihapus!', 'success');
        // Alert sukses hapus
        alert("✅ Semua data history berhasil dihapus permanen!");
        // Reset form
        introInput.value = '';
        contentInput.value = '';
        previewH.src = '';
        previewContainerH.style.display = 'none';
        historyImage.value = '';
      } else {
        showStatus('❌ Gagal menghapus: ' + result.message, 'error');
        // Alert error hapus
        alert("❌ Gagal menghapus data history:\n" + result.message);
      }
    } catch (error) {
      showStatus('❌ Error: ' + error.message, 'error');
      // Alert error network hapus
      alert("❌ Terjadi kesalahan jaringan saat menghapus:\n" + error.message);
    }
  }

  // Fungsi untuk load data dari database
  async function loadHistoryData() {
    try {
      console.log("Loading history data...");
      // URL mengarah ke folder history
      const response = await fetch('../history/get_history.php');
      const data = await response.json();
      console.log("Loaded data:", data);

      if (data.success && data.data) {
        const history = data.data;
        
        // Set nilai input
        introInput.value = history.intro || '';
        contentInput.value = history.content || '';
        
        // Set gambar jika ada
        if (history.image && history.image !== '') {
          previewH.src = history.image;
          previewContainerH.style.display = "block";
        } else {
          previewContainerH.style.display = "none";
        }
        
        // Alert jika data berhasil dimuat
        if (history.intro || history.content) {
          console.log("Data history berhasil dimuat dari database");
        }
      }
    } catch (error) {
      console.error('Error loading history data:', error);
      showStatus('❌ Error loading data: ' + error.message, 'error');
    }
  }

  // Fungsi untuk menampilkan status
  function showStatus(message, type) {
    if (statusDiv) {
      statusDiv.innerHTML = `
        <div style="
          padding: 10px;
          border-radius: 6px;
          background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
          color: ${type === 'success' ? '#155724' : '#721c24'};
          border: 1px solid ${type === 'success' ? '#c3e6cb' : '#f5c6cb'};
        ">
          ${message}
        </div>
      `;
      
      setTimeout(() => {
        statusDiv.innerHTML = '';
      }, 5000);
    }
  }
}
break;

  // === AGENDA ===
case "agenda":
main.innerHTML = `
  <header class="topbar"><h1>Kelola Agenda Event</h1></header>
  <section class="content-section">
    <div class="card" style="
      background:#1e1e1e;
      border-radius:14px;
      padding:24px;
      box-shadow:0 0 10px rgba(0,0,0,0.4);
    ">
      
      <!-- Header Agenda -->
      <div style="
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        flex-wrap:wrap;
        gap:16px;
        margin-bottom:25px;
        border-bottom:1px solid #333;
        padding-bottom:15px;
      ">
        <div style="flex:1;min-width:260px;text-align:left;">
          <h2 style="
            color:#fff;
            font-size:1.4rem;
            font-weight:600;
            margin:0 0 6px 0;
          ">
            📅 Manajemen Agenda Event
          </h2>
          <p style="
            color:#aaa;
            font-size:14px;
            margin:0;
          ">
            Tambah, ubah, dan kelola jadwal acara band kamu di sini.
          </p>
        </div>
        <div style="flex-shrink:0;">
          <button type="button" id="addAgendaBtn" style="
            background:#d6792f;
            color:white;
            border:none;
            padding:10px 18px;
            border-radius:8px;
            cursor:pointer;
            font-weight:600;
            transition:0.3s;
          " onmouseover="this.style.background='#e88b42';"
            onmouseout="this.style.background='#d6792f';">
            ➕ Tambah Agenda
          </button>
        </div>
      </div>

      <!-- Daftar Agenda -->
      <div id="agendaList" style="margin-top:20px;display:flex;flex-direction:column;gap:20px;"></div>

      <!-- Status Message -->
      <div id="agendaStatus" style="margin-top:15px;"></div>
    </div>
  </section>
`;

// Tunggu sebentar agar DOM benar-benar ter-render
setTimeout(() => {
  initializeAgendaSection();
}, 100);

function initializeAgendaSection() {
  console.log("Initializing Agenda Section...");
  
  const agendaList = document.getElementById("agendaList");
  const addAgendaBtn = document.getElementById("addAgendaBtn");
  const statusDiv = document.getElementById("agendaStatus");

  let agendaData = [];

  // Load data dari database saat dashboard dibuka
  loadAgendaData();

  // Tambah agenda baru
  if (addAgendaBtn) {
    addAgendaBtn.addEventListener("click", () => {
      agendaData.push({ 
        id: null, 
        tanggal: "", 
        judul_acara: "", 
        lokasi: "", 
        gambar: "" 
      });
      renderAgenda();
    });
  }

  async function loadAgendaData() {
    try {
      console.log("Loading agenda data...");
      const response = await fetch('../agenda/get_agenda.php');
      const data = await response.json();
      console.log("Loaded agenda data:", data);

      if (data.success) {
        agendaData = data.data || [];
        renderAgenda();
      } else {
        showStatus('❌ Error loading agenda: ' + data.message, 'error');
      }
    } catch (error) {
      console.error('Error loading agenda data:', error);
      showStatus('❌ Error loading data: ' + error.message, 'error');
    }
  }

  function renderAgenda() {
    agendaList.innerHTML = "";

    if (agendaData.length === 0) {
      agendaList.innerHTML = `
        <p style="color:#ccc;text-align:center;padding:40px;">
          📝 Belum ada agenda ditambahkan. Klik "Tambah Agenda" untuk menambahkan event baru.
        </p>
      `;
      return;
    }

    agendaData.forEach((agenda, index) => {
      const item = document.createElement("div");
      item.className = "agenda-item";
      item.style = `
        background:#2b2b2b;
        border:1px solid #444;
        padding:18px;
        border-radius:10px;
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:14px;
        align-items:start;
        box-shadow:0 0 6px rgba(0,0,0,0.3);
      `;

      item.innerHTML = `
        <div style="display:flex;flex-direction:column;gap:10px;">
          <div>
            <label style="color:#d6792f;font-weight:bold;">📅 Tanggal:</label><br>
            <input type="date" class="agenda-date" data-index="${index}" value="${agenda.tanggal}" 
              style="background:#1e1e1e;color:white;border:1px solid #555;padding:6px 10px;border-radius:6px;width:100%;">
          </div>

          <div>
            <label style="color:#d6792f;font-weight:bold;">🎤 Judul Acara:</label><br>
            <input type="text" class="agenda-title" data-index="${index}" value="${agenda.judul_acara}" placeholder="Judul event" 
              style="background:#1e1e1e;color:white;border:1px solid #555;padding:6px 10px;border-radius:6px;width:100%;">
          </div>

          <div>
            <label style="color:#d6792f;font-weight:bold;">📍 Lokasi:</label><br>
            <input type="text" class="agenda-location" data-index="${index}" value="${agenda.lokasi}" placeholder="Lokasi acara" 
              style="background:#1e1e1e;color:white;border:1px solid #555;padding:6px 10px;border-radius:6px;width:100%;">
          </div>

          <div style="display:flex;gap:10px;">
            <button type="button" class="saveAgendaBtn" data-index="${index}" style="
              background:#28a745;
              color:white;
              border:none;
              padding:8px 16px;
              border-radius:6px;
              cursor:pointer;
              font-weight:500;
            ">
              💾 Simpan
            </button>
            
            <button type="button" class="deleteAgendaBtn" data-index="${index}" style="
              background:#dc3545;
              color:white;
              border:none;
              padding:8px 16px;
              border-radius:6px;
              cursor:pointer;
              font-weight:500;
            ">
              🗑️ Hapus
            </button>
          </div>
        </div>

        <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
          <div style="text-align:center;">
            <label style="color:#d6792f;font-weight:bold;">📸 Foto Agenda:</label><br>
            <input type="file" class="agenda-photo" data-index="${index}" accept="image/*" style="margin-top:6px;">
          </div>
          <img src="${agenda.gambar || '../kumpulan foto dan icon/default.jpg'}" 
               class="agenda-preview" data-index="${index}"
               style="width:120px;height:120px;object-fit:cover;border-radius:10px;border:1px solid #555;">
        </div>
      `;
      agendaList.appendChild(item);
    });

    // Event listeners untuk foto
    document.querySelectorAll(".agenda-photo").forEach(input => {
      input.addEventListener("change", e => {
        const idx = e.target.dataset.index;
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = () => {
            agendaData[idx].gambar = reader.result;
            // Update preview image
            const preview = document.querySelector(`.agenda-preview[data-index="${idx}"]`);
            if (preview) {
              preview.src = reader.result;
            }
          };
          reader.readAsDataURL(file);
        }
      });
    });

    // Event listeners untuk simpan
    document.querySelectorAll(".saveAgendaBtn").forEach(btn => {
      btn.addEventListener("click", async (e) => {
        const idx = e.target.dataset.index;
        await saveAgendaItem(idx);
      });
    });

    // Event listeners untuk hapus
    document.querySelectorAll(".deleteAgendaBtn").forEach(btn => {
      btn.addEventListener("click", async (e) => {
        const idx = e.target.dataset.index;
        await deleteAgendaItem(idx);
      });
    });
  }

  async function saveAgendaItem(index) {
    const dateInput = document.querySelector(`.agenda-date[data-index="${index}"]`);
    const titleInput = document.querySelector(`.agenda-title[data-index="${index}"]`);
    const locationInput = document.querySelector(`.agenda-location[data-index="${index}"]`);

    if (!dateInput.value || !titleInput.value || !locationInput.value) {
      alert("❌ Harap isi semua field (tanggal, judul acara, dan lokasi)!");
      return;
    }

    const agendaItem = {
      tanggal: dateInput.value,
      judul_acara: titleInput.value,
      lokasi: locationInput.value,
      gambar: agendaData[index].gambar || ''
    };

    try {
      const formData = new FormData();
      formData.append('tanggal', agendaItem.tanggal);
      formData.append('judul_acara', agendaItem.judul_acara);
      formData.append('lokasi', agendaItem.lokasi);
      
      if (agendaItem.gambar && agendaItem.gambar.startsWith('data:image')) {
        formData.append('gambar_base64', agendaItem.gambar);
      }

      const response = await fetch('../agenda/upload_agenda.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();

      if (result.success) {
        showStatus('✅ Agenda berhasil disimpan!', 'success');
        alert("🎉 Agenda berhasil disimpan!\n\n📅 Lihat hasilnya di halaman Agenda website Anda.");
        // Refresh data
        loadAgendaData();
      } else {
        showStatus('❌ Gagal menyimpan agenda: ' + result.message, 'error');
        alert("❌ Gagal menyimpan agenda:\n" + result.message);
      }
    } catch (error) {
      console.error("Error saving agenda:", error);
      showStatus('❌ Error: ' + error.message, 'error');
      alert("❌ Terjadi kesalahan jaringan:\n" + error.message);
    }
  }

  async function deleteAgendaItem(index) {
    const agendaItem = agendaData[index];
    
    if (!confirm(`⚠️ Hapus agenda "${agendaItem.judul_acara}"?\n\nTindakan ini tidak dapat dibatalkan!`)) {
      return;
    }

    // Jika agenda sudah ada di database (punya ID), hapus dari database
    if (agendaItem.id) {
      try {
        const formData = new FormData();
        formData.append('id', agendaItem.id);

        const response = await fetch('../agenda/delete_agenda.php', {
          method: 'POST',
          body: formData
        });

        const result = await response.json();

        if (result.success) {
          showStatus('✅ Agenda berhasil dihapus!', 'success');
          alert("✅ Agenda berhasil dihapus!");
          // Refresh data
          loadAgendaData();
        } else {
          showStatus('❌ Gagal menghapus agenda: ' + result.message, 'error');
          alert("❌ Gagal menghapus agenda:\n" + result.message);
        }
      } catch (error) {
        showStatus('❌ Error: ' + error.message, 'error');
        alert("❌ Terjadi kesalahan jaringan saat menghapus:\n" + error.message);
      }
    } else {
      // Jika agenda belum disimpan, hapus dari array lokal
      agendaData.splice(index, 1);
      renderAgenda();
      alert("✅ Agenda berhasil dihapus!");
    }
  }

  // Fungsi untuk menampilkan status
  function showStatus(message, type) {
    if (statusDiv) {
      statusDiv.innerHTML = `
        <div style="
          padding: 10px;
          border-radius: 6px;
          background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
          color: ${type === 'success' ? '#155724' : '#721c24'};
          border: 1px solid ${type === 'success' ? '#c3e6cb' : '#f5c6cb'};
        ">
          ${message}
        </div>
      `;
      
      setTimeout(() => {
        statusDiv.innerHTML = '';
      }, 5000);
    }
  }
}
break;
  // ========== MERCHANDISE FUNCTIONS ==========
let currentMerchCategory = 'all';
let allMerchProducts = [];

async function loadMerchProducts() {
  try {
    const response = await fetch('../merch/api_merch.php?action=list');
    const products = await response.json();
    allMerchProducts = products;
    renderMerchProducts(products);
  } catch (error) {
    console.error('Error loading products:', error);
    document.getElementById('merchProductGrid').innerHTML = 
      '<p style="color:#dc3545;text-align:center;grid-column:1/-1;">❌ Gagal memuat produk</p>';
  }
}

function renderMerchProducts(products) {
  const grid = document.getElementById('merchProductGrid');
  
  if (!products || products.length === 0) {
    grid.innerHTML = `
      <div style="grid-column:1/-1;text-align:center;padding:40px;background:#2b2b2b;border-radius:10px;border:2px dashed #444;">
        <div style="font-size:60px;margin-bottom:15px;">🛍️</div>
        <h3 style="color:#d6792f;margin-bottom:10px;">Belum Ada Produk</h3>
        <p style="color:#aaa;">Klik "Tambah Produk" untuk menambahkan merchandise pertama</p>
      </div>
    `;
    return;
  }

  grid.innerHTML = '';
  
  products.forEach(product => {
    const isKaos = product.category === 'kaos';
    let stockInfo = '';
    let totalStock = 0;
    
    if (isKaos && product.sizes) {
      totalStock = product.sizes.reduce((sum, s) => sum + s.stock, 0);
      const sizeDetails = product.sizes.map(s => `${s.size}:${s.stock}`).join(', ');
      stockInfo = `<div style="color:#aaa;font-size:12px;margin-top:5px;">${sizeDetails}</div>`;
    } else {
      totalStock = product.stock || 0;
    }

    const stockBadge = totalStock > 10 ? 
      `<span style="background:#28a745;color:white;padding:4px 10px;border-radius:15px;font-size:12px;">✓ Stok: ${totalStock}</span>` :
      totalStock > 0 ?
      `<span style="background:#ffc107;color:#000;padding:4px 10px;border-radius:15px;font-size:12px;">⚠ Stok: ${totalStock}</span>` :
      `<span style="background:#dc3545;color:white;padding:4px 10px;border-radius:15px;font-size:12px;">✗ Habis</span>`;

    const card = document.createElement('div');
    card.style = 'background:#2b2b2b;border-radius:12px;overflow:hidden;border:1px solid #444;transition:transform 0.3s;';
    card.onmouseenter = () => card.style.transform = 'translateY(-5px)';
    card.onmouseleave = () => card.style.transform = 'translateY(0)';
    
    card.innerHTML = `
      <div style="position:relative;">
        <img src="${product.image}" alt="${product.name}" 
          style="width:100%;height:200px;object-fit:cover;"
          onerror="this.src='https://via.placeholder.com/400x400/333/FFF?text=No+Image'">
        <div style="position:absolute;top:10px;right:10px;background:rgba(0,0,0,0.8);padding:6px 12px;border-radius:20px;font-size:11px;">
          ${isKaos ? '👕 Kaos' : '🎁 Merch'}
        </div>
      </div>
      <div style="padding:15px;">
        <h3 style="color:#fff;font-size:16px;margin-bottom:8px;">${product.name}</h3>
        <p style="color:#d6792f;font-size:20px;font-weight:bold;margin-bottom:10px;">
          Rp ${parseInt(product.price).toLocaleString('id-ID')}
        </p>
        ${stockBadge}
        ${stockInfo}
        <div style="display:flex;gap:8px;margin-top:15px;">
          <button onclick='editMerchProduct(${JSON.stringify(product)})' 
            style="flex:1;background:#ffc107;color:#000;border:none;padding:8px;border-radius:6px;cursor:pointer;font-weight:600;">
            ✏️ Edit
          </button>
          <button onclick="deleteMerchProduct(${product.id})" 
            style="flex:1;background:#dc3545;color:white;border:none;padding:8px;border-radius:6px;cursor:pointer;font-weight:600;">
            🗑️ Hapus
          </button>
        </div>
      </div>
    `;
    
    grid.appendChild(card);
  });
}

function filterMerchCategory(category) {
  currentMerchCategory = category;
  
  // Update active tab
  document.querySelectorAll('.merch-tab-btn').forEach(btn => {
    if (btn.dataset.category === category) {
      btn.style.background = '#d6792f';
    } else {
      btn.style.background = '#2b2b2b';
    }
  });

  // Filter products
  let filtered = allMerchProducts;
  if (category === 'kaos') {
    filtered = allMerchProducts.filter(p => p.category === 'kaos');
  } else if (category === 'other') {
    filtered = allMerchProducts.filter(p => p.category !== 'kaos');
  }
  
  renderMerchProducts(filtered);
}

function refreshMerchProducts() {
  loadMerchProducts();
  alert('✅ Data produk berhasil di-refresh!');
}

function openMerchModal() {
  document.getElementById('merchModalTitle').textContent = '➕ Tambah Produk Baru';
  document.getElementById('merchForm').reset();
  document.getElementById('merchId').value = '';
  document.getElementById('merchImagePreview').style.display = 'none';
  toggleSizeInputs();
  document.getElementById('merchModal').style.display = 'block';
}

function closeMerchModal() {
  document.getElementById('merchModal').style.display = 'none';
}

function toggleSizeInputs() {
  const category = document.getElementById('merchCategory').value;
  const regularStock = document.getElementById('regularStockGroup');
  const sizeStock = document.getElementById('sizeStockGroup');
  
  if (category === 'kaos') {
    regularStock.style.display = 'none';
    sizeStock.style.display = 'block';
    document.getElementById('merchStock').required = false;
  } else {
    regularStock.style.display = 'block';
    sizeStock.style.display = 'none';
    document.getElementById('merchStock').required = true;
  }
}

function previewMerchImage() {
  const url = document.getElementById('merchImage').value;
  if (url) {
    document.getElementById('merchPreviewImg').src = url;
    document.getElementById('merchImagePreview').style.display = 'block';
  } else {
    document.getElementById('merchImagePreview').style.display = 'none';
  }
}

function editMerchProduct(product) {
  document.getElementById('merchModalTitle').textContent = '✏️ Edit Produk';
  document.getElementById('merchId').value = product.id;
  document.getElementById('merchName').value = product.name;
  document.getElementById('merchCategory').value = product.category;
  document.getElementById('merchPrice').value = product.price;
  document.getElementById('merchDescription').value = product.description || '';
  document.getElementById('merchImage').value = product.image;
  
  previewMerchImage();
  toggleSizeInputs();

  if (product.category === 'kaos' && product.sizes) {
    product.sizes.forEach(size => {
      const input = document.getElementById(`stock${size.size}`);
      if (input) input.value = size.stock;
    });
  } else {
    document.getElementById('merchStock').value = product.stock || 0;
  }

  document.getElementById('merchModal').style.display = 'block';
}

async function saveMerchProduct(e) {
  e.preventDefault();
  
  const formData = {
    id: document.getElementById('merchId').value || null,
    name: document.getElementById('merchName').value,
    category: document.getElementById('merchCategory').value,
    price: parseFloat(document.getElementById('merchPrice').value),
    description: document.getElementById('merchDescription').value,
    image: document.getElementById('merchImage').value,
    stock: 0
  };

  if (formData.category === 'kaos') {
    formData.sizes = [
      { size: 'S', stock: parseInt(document.getElementById('stockS').value) || 0 },
      { size: 'M', stock: parseInt(document.getElementById('stockM').value) || 0 },
      { size: 'L', stock: parseInt(document.getElementById('stockL').value) || 0 },
      { size: 'XL', stock: parseInt(document.getElementById('stockXL').value) || 0 },
      { size: 'XXL', stock: parseInt(document.getElementById('stockXXL').value) || 0 }
    ];
    formData.stock = formData.sizes.reduce((sum, s) => sum + s.stock, 0);
  } else {
    formData.stock = parseInt(document.getElementById('merchStock').value) || 0;
  }

  try {
    const response = await fetch('../merch/api_merch.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(formData)
    });

    const result = await response.json();

    if (result.success) {
      alert('✅ ' + result.message);
      closeMerchModal();
      loadMerchProducts();
    } else {
      alert('❌ Gagal: ' + result.message);
    }
  } catch (error) {
    alert('❌ Error: ' + error.message);
  }
}

async function deleteMerchProduct(id) {
  if (!confirm('⚠️ Hapus produk ini?\n\nTindakan tidak dapat dibatalkan!')) return;

  try {
    const response = await fetch(`../merch/api_merch.php?action=delete&id=${id}`, {
      method: 'DELETE'
    });

    const result = await response.json();

    if (result.success) {
      alert('✅ Produk berhasil dihapus!');
      loadMerchProducts();
    } else {
      alert('❌ Gagal: ' + result.message);
    }
  } catch (error) {
    alert('❌ Error: ' + error.message);
  }
}
  // === Gallery === 
case "gallery":
  main.innerHTML = `
    <header class="topbar">
      <h1 style="font-size:1.8rem; color:#222;">Kelola Galeri</h1>
    </header>

    <section class="content-section">
      <div class="card" style="background:#111; padding:25px; border-radius:18px; box-shadow:0 4px 10px rgba(0,0,0,0.3);">
        
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; margin-bottom:20px;">
          <div>
            <h2 style="color:#fff; font-size:1.4rem; margin:0; display:flex; align-items:center; gap:8px;">
              <span>🖼️</span> <span>Manajemen Galeri</span>
            </h2>
            <p style="color:#aaa; font-size:0.9rem; margin-top:4px;">
              Unggah dan kelola foto-foto galeri band kamu di sini.
            </p>
          </div>

          <div style="display:flex; align-items:center; gap:10px; margin-top:10px;">
            <label for="uploadGallery" 
                   style="background:#222; color:#ddd; border:1px solid #333; padding:8px 12px; border-radius:8px; cursor:pointer;">
              📁 Pilih Gambar
            </label>
            <input type="file" id="uploadGallery" multiple accept="image/*" style="display:none;">
            <button id="uploadBtn"
                    style="background:#d6792f; color:white; border:none; padding:9px 18px; border-radius:8px; cursor:pointer; font-weight:600;">
              📤 Upload
            </button>
          </div>
        </div>

        <!-- Status Area -->
        <div id="uploadStatus"></div>

        <!-- Gallery Preview -->
        <div id="galleryPreview" style="display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:18px;">
          <p style="color:#777; text-align:center; grid-column:1/-1;">Memuat galeri...</p>
        </div>
      </div>
    </section>
  `;

  const galleryPreview = document.getElementById("galleryPreview");
  const uploadStatus = document.getElementById("uploadStatus");

  // Fungsi tampilkan status
  function showStatus(message, isSuccess = true) {
    uploadStatus.innerHTML = `
      <div style="padding:10px; margin:10px 0; border-radius:5px; background:${isSuccess ? '#d4edda' : '#f8d7da'}; color:${isSuccess ? '#155724' : '#721c24'};">
        ${message}
      </div>
    `;
    setTimeout(() => uploadStatus.innerHTML = '', 5000);
  }

  // Load gallery dari server
  async function loadGallery() {
    try {
      const response = await fetch('../gallery/get_gallery.php');
      
      // Cek jika response bukan JSON
      const text = await response.text();
      let data;
      
      try {
        data = JSON.parse(text);
      } catch (e) {
        console.error('Response bukan JSON:', text);
        galleryPreview.innerHTML = `<p style="color:red; text-align:center;">Error: Server mengembalikan respons tidak valid</p>`;
        return;
      }
      
      galleryPreview.innerHTML = '';

      if (!data || data.length === 0) {
        galleryPreview.innerHTML = `<p style="color:#777; text-align:center; grid-column:1/-1;">Belum ada gambar di galeri.</p>`;
        return;
      }

      data.forEach((item) => {
        const wrapper = document.createElement("div");
        wrapper.className = "gallery-item";
        wrapper.style.position = "relative";
        wrapper.style.borderRadius = "12px";
        wrapper.style.overflow = "hidden";
        wrapper.style.boxShadow = "0 4px 10px rgba(0,0,0,0.5)";

        const img = document.createElement("img");
        img.src = '../gallery/' + item.image_path; // Sesuaikan path
        img.alt = "Foto Galeri";
        img.style.width = "100%";
        img.style.height = "160px";
        img.style.objectFit = "cover";

        const delBtn = document.createElement("button");
        delBtn.innerHTML = "🗑️";
        delBtn.title = "Hapus gambar";
        delBtn.style.position = "absolute";
        delBtn.style.top = "8px";
        delBtn.style.right = "8px";
        delBtn.style.background = "rgba(0,0,0,0.7)";
        delBtn.style.color = "white";
        delBtn.style.border = "none";
        delBtn.style.borderRadius = "5px";
        delBtn.style.padding = "5px";
        delBtn.style.cursor = "pointer";

        delBtn.onclick = async (e) => {
          e.stopPropagation();
          if (confirm("Hapus gambar ini?")) {
            try {
              const deleteResponse = await fetch('../gallery/delete_gallery.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({id: item.id})
              });
              
              const result = await deleteResponse.json();
              if (result.success) {
                showStatus("✅ Gambar dihapus");
                loadGallery();
              } else {
                showStatus("❌ Gagal menghapus: " + result.message, false);
              }
            } catch (error) {
              showStatus("❌ Error: " + error.message, false);
            }
          }
        };

        wrapper.appendChild(img);
        wrapper.appendChild(delBtn);
        galleryPreview.appendChild(wrapper);
      });

    } catch (error) {
      console.error('Error:', error);
      galleryPreview.innerHTML = `<p style="color:red; text-align:center;">Gagal memuat galeri: ${error.message}</p>`;
    }
  }

  // Upload handler
  document.getElementById("uploadBtn").onclick = async () => {
    const files = document.getElementById("uploadGallery").files;
    if (files.length === 0) {
      showStatus("📁 Pilih gambar dulu!", false);
      return;
    }

    const formData = new FormData();
    for (let file of files) {
      formData.append('images[]', file);
    }

    try {
      showStatus("⏳ Mengupload...", true);
      
      const response = await fetch('../gallery/upload_gallery.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.json();
      
      if (result.success) {
        showStatus("✅ " + result.message);
        loadGallery();
      } else {
        showStatus("❌ " + result.message, false);
      }
    } catch (error) {
      showStatus("❌ Upload gagal: " + error.message, false);
    }

    document.getElementById("uploadGallery").value = "";
  };

  // Initial load
  loadGallery();
  break;

  case "merch":
  // Buka admin_merch.php di tab baru
  window.open('../merch/admin_merch.php', '_blank');
  
  // Tampilkan pesan di dashboard
  main.innerHTML = `
    <header class="topbar"><h1>Kelola Merchandise</h1></header>
    <section class="content-section">
      <div class="card" style="
        background:#1e1e1e;
        border-radius:14px;
        padding:40px;
        box-shadow:0 0 10px rgba(0,0,0,0.4);
        color:#fff;
        max-width:600px;
        margin:50px auto;
        text-align:center;
      ">
        <div style="font-size:4em;margin-bottom:20px;">🛍️</div>
        <h2 style="color:#d6792f;margin-bottom:15px;">Admin Merchandise</h2>
        <p style="color:#aaa;margin-bottom:25px;">
          Halaman admin merchandise telah dibuka di tab baru.
        </p>
        <button onclick="window.open('../merch/admin_merch.php', '_blank')" style="
          background:#d6792f;
          color:white;
          border:none;
          padding:12px 30px;
          border-radius:8px;
          cursor:pointer;
          font-weight:600;
          font-size:15px;
        ">
          🔄 Buka Lagi
        </button>
      </div>
    </section>
  `;
  break;
  case "news":
        main.innerHTML = `
          <header class="topbar"><h1>Kelola News Update</h1></header>
          <section class="content-section">
            <div class="card" style="background:#1e1e1e;border-radius:14px;padding:28px;color:#fff;">
              <h2 style="color:#d6792f;">📰 Manajemen News Update</h2>
              <p style="color:#aaa;">Fitur sedang dalam pengembangan...</p>
            </div>
          </section>
        `;
        break;

      default:
        main.innerHTML = `
          <div style="padding:40px;text-align:center;color:#999;">
            <h2>Menu "${menuId}" belum tersedia</h2>
            <p>Fitur ini sedang dalam pengembangan.</p>
          </div>
        `;
    }
  });
});
</script>