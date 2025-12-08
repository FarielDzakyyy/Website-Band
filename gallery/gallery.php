<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../Register dan login/login.php");
    exit;
}

require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dua Serupa - Gallery</title>
    <link rel="stylesheet" href="gallery.css">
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
                <li><a href="../gallery/gallery.php" class="active">GALLERY</a></li>
                <li><a href="../merch/merch.php">MERCH</a></li>
                <li><a href="../Booking/booking.php">BOOKING</a></li>
            </ul>
        </nav>
    </header>

    <!-- Gallery Header -->
    <section class="gallery-header">
        <h1>GALLERY <span></span></h1>
    </section>

    <!-- Gallery Container -->
    <div class="gallery-wrapper">
        <div class="gallery-container" id="galleryContainer">
            <!-- Images will be loaded here via JavaScript -->
            <p style="text-align:center; color:#999; width:100%; padding:40px; font-size:1.2em; grid-column: 1 / -1;">
                <span id="loadingText">Memuat galeri...</span>
            </p>
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <button class="lightbox-nav lightbox-prev" onclick="changeLightboxImage(-1)">&#10094;</button>
        <div class="lightbox-content">
            <img id="lightboxImg" src="" alt="Lightbox Image">
        </div>
        <button class="lightbox-nav lightbox-next" onclick="changeLightboxImage(1)">&#10095;</button>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-container">
            <!-- Kiri -->
            <div class="footer-left">
                <img src="../kumpulan foto dan icon/logo ds.png" alt="Logo" class="logo" />
                <p>Musik bukan sekadar nada, tapi bahasa jiwa yang sejati adanya.</p>
                <hr />
                <small>Jl. Garuda No.171A Manukan Condongcatur Depok Sleman Yogyakarta 55283 Indonesia</small>
            </div>

            <!-- Tengah -->
            <div class="footer-center">
                <h4>Follow us</h4>
                <div class="social-icons">
                    <img src="../kumpulan foto dan icon/tiktok.png" alt="TikTok" />
                    <img src="../kumpulan foto dan icon/instagram.png" alt="Instagram" />
                    <img src="../kumpulan foto dan icon/youtube.png" alt="YouTube" />
                </div>
                <h4>Call us</h4>
                <p>085778409829</p>
            </div>

            <!-- Kanan -->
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
            <p>© 2025 Semua Hak Dilindungi</p>
        </div>
    </footer>

    <script>
        // Global variables
        let allImages = [];
        let currentImageIndex = 0;

        // Load gallery images
        async function loadGallery() {
            const container = document.getElementById('galleryContainer');
            const loadingText = document.getElementById('loadingText');
            
            try {
                console.log('Fetching gallery data...');
                console.log('API URL:', window.location.origin + window.location.pathname.replace('gallery.php', 'get_gallery.php'));
                
                const response = await fetch('get_gallery.php', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    },
                    cache: 'no-cache'
                });
                
                console.log('Response status:', response.status);
                console.log('Response OK:', response.ok);
                console.log('Response headers:', [...response.headers.entries()]);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const text = await response.text();
                console.log('Response length:', text.length);
                console.log('Response text (first 200 chars):', text.substring(0, 200));
                
                // Check if response is empty
                if (!text || text.trim() === '') {
                    console.warn('Empty response from API');
                    allImages = [];
                    container.innerHTML = `
                        <p style="text-align:center; color:#999; width:100%; padding:40px; font-size:1.2em; grid-column: 1 / -1;">
                            Belum ada foto di galeri.<br>
                            <small style="font-size:0.9em; color:#666;">Tambahkan foto melalui Dashboard Admin</small>
                        </p>
                    `;
                    return;
                }
                
                // Try to parse JSON
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response was:', text);
                    throw new Error('Invalid JSON response from server');
                }
                
                console.log('Parsed data:', data);
                console.log('Data type:', typeof data);
                console.log('Is array:', Array.isArray(data));
                
                // Ensure data is an array
                if (!Array.isArray(data)) {
                    console.error('Data is not an array:', data);
                    data = [];
                }
                
                allImages = data;
                
                // Clear loading message
                container.innerHTML = '';
                
                if (data.length === 0) {
                    container.innerHTML = `
                        <p style="text-align:center; color:#999; width:100%; padding:40px; font-size:1.2em; grid-column: 1 / -1;">
                            Belum ada foto di galeri.<br>
                            <small style="font-size:0.9em; color:#666;">Tambahkan foto melalui Dashboard Admin</small>
                        </p>
                    `;
                    return;
                }
                
                // Render gallery items
                data.forEach((item, index) => {
                    const div = document.createElement('div');
                    div.className = 'gallery-item';
                    div.onclick = () => openLightbox(index);
                    
                    const img = document.createElement('img');
                    img.src = item.image_path;
                    img.alt = item.image_name || 'Gallery Image';
                    img.loading = 'lazy';
                    img.onerror = function() {
                        console.error('Failed to load image:', item.image_path);
                        this.src = '../kumpulan foto dan icon/default.jpg';
                    };
                    
                    const shine = document.createElement('div');
                    shine.className = 'shine';
                    
                    div.appendChild(img);
                    div.appendChild(shine);
                    container.appendChild(div);
                });
                
                console.log('Gallery loaded successfully with', data.length, 'images');
                
            } catch (error) {
                console.error('Error loading gallery:', error);
                console.error('Error stack:', error.stack);
                
                container.innerHTML = `
                    <p style="text-align:center; color:#ff6666; width:100%; padding:40px; font-size:1.2em; grid-column: 1 / -1;">
                        Error memuat galeri: ${error.message}<br>
                        <small style="font-size:0.9em; color:#999;">
                            Silakan periksa console browser (F12) untuk detail error<br>
                            atau hubungi administrator
                        </small>
                        <br><br>
                        <button onclick="loadGallery()" style="background:#c96; color:#fff; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-size:1em;">
                            🔄 Coba Lagi
                        </button>
                    </p>
                `;
            }
        }

        function openLightbox(index) {
            if (!allImages || allImages.length === 0) {
                console.error('No images available');
                return;
            }
            
            currentImageIndex = index;
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            
            lightboxImg.src = allImages[index].image_path;
            lightbox.classList.add('active');
            
            // Prevent body scroll when lightbox is open
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            const lightbox = document.getElementById('lightbox');
            lightbox.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function changeLightboxImage(direction) {
            if (!allImages || allImages.length === 0) return;
            
            currentImageIndex += direction;
            
            // Loop around
            if (currentImageIndex < 0) {
                currentImageIndex = allImages.length - 1;
            } else if (currentImageIndex >= allImages.length) {
                currentImageIndex = 0;
            }
            
            const lightboxImg = document.getElementById('lightboxImg');
            lightboxImg.src = allImages[currentImageIndex].image_path;
        }

        // Close lightbox with ESC key
        document.addEventListener('keydown', (e) => {
            const lightbox = document.getElementById('lightbox');
            if (!lightbox.classList.contains('active')) return;
            
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                changeLightboxImage(-1);
            } else if (e.key === 'ArrowRight') {
                changeLightboxImage(1);
            }
        });

        // Close lightbox when clicking outside image
        document.getElementById('lightbox').addEventListener('click', (e) => {
            if (e.target.id === 'lightbox') {
                closeLightbox();
            }
        });

        // Load gallery on page load
        console.log('Page loaded, starting gallery load...');
        window.addEventListener('load', loadGallery);
    </script>
</body>
</html>