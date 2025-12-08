<?php
// Frontend-only fanbase page
// This page will read profile data from localStorage via JS
// If no fanbase data in localStorage, it either redirects to beranda or shows a message
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dua Serupa - Fanbase</title>
    <link rel="stylesheet" href="fanbase.css">
    <!-- No external font, keep site default as Agenda uses default Arial -->
</head>
<body>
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
                <li><a href="../fanbase/fanbase.php" class="active">FANBASE</a></li>
                <li><a href="../merch/merch.php">MERCH</a></li>
                <li><a href="../Booking/booking.php">BOOKING</a></li>
            </ul>
            <div id="nav-login-wrap"></div>
        </nav>
    </header>

    <!-- Agenda-like Header -->
    <section class="agenda-header">
        <h1> FANBASE <span></span></h1>
    </section>
    <main class="fanbase-card" id="fanbaseCard">
        <div class="fanbase-outer">
            <div class="fanbase-avatar">
                <img src="../kumpulan foto dan icon/logo ds.png" alt="Avatar" id="fb-avatar">
            </div>
            <div class="fanbase-info">
                <h2 id="fb-username">GUEST</h2>
                <p id="fb-email">Belum login</p>
                <div class="fanbase-actions">
                    <a href="../Register dan login/login.php" class="btn" id="fb-login-btn">Login</a>
                    <button id="fb-edit-btn" class="btn" style="display:none;">Edit Profil</button>
                    <button id="fb-save-btn" class="btn" style="display:none;">Simpan</button>
                    <button id="fb-cancel-btn" class="btn" style="display:none;">Batal</button>
                    <button id="fb-logout-btn" class="btn-logout" style="display:none;">Logout</button>
                </div>
                <div id="fb-profile-details" class="profile-details" style="display:none;">
                    <div class="profile-row"><span class="label">Username</span><span class="value" id="fb-username-val">-</span></div>
                    <div class="profile-row"><span class="label">Nama</span><span class="value" id="fb-fullname-val">-</span><input id="fb-fullname-input" class="value-input" type="text" style="display:none;" /></div>
                    <div class="profile-row"><span class="label">Jenis Kelamin</span><span class="value" id="fb-gender-val">-</span><select id="fb-gender-input" class="value-input" style="display:none;"><option value="">Pilih</option><option value="Laki-laki">Laki-laki</option><option value="Perempuan">Perempuan</option></select></div>
                    <div class="profile-row"><span class="label">Asal Kota</span><span class="value" id="fb-city-val">-</span><input id="fb-city-input" class="value-input" type="text" style="display:none;" /></div>
                    <div class="profile-row"><span class="label">Email</span><span class="value" id="fb-email-val">-</span><input id="fb-email-input" class="value-input" type="email" style="display:none;" /></div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-container">
            <!-- Kiri -->
            <div class="footer-left">
                <img src="../kumpulan foto dan icon/logo ds.png" alt="Logo" class="logo" />
                <p>Musik bukan sekadar nada,tapi bahasa jiwa yang sejati adanya.</p>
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

    <script src="fanbase.js"></script>
</body>
</html>
