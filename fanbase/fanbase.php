<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dua Serupa - Fanbase</title>
    <link rel="stylesheet" href="fanbase.css">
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
                <!-- Local per-page login/profile for Fanbase only -->
                <li id="nav-login-fan" class="nav-item"><a href="../Register dan login/login.php">LOGIN</a></li>
                <li id="nav-profile-item" class="nav-item nav-profile">
                  <button id="nav-profile-btn" class="profile-btn">
                    <img src="../kumpulan foto dan icon/logo ds.png" alt="avatar" class="profile-avatar-nav"> <span id="nav-profile-name">Nama</span>
                  </button>
                  <ul class="profile-menu" id="nav-profile-menu" aria-hidden="true">
                    <li><a href="#" id="profile-account">Akun Saya</a></li>
                    <li><a href="#" id="profile-logout">Log Out</a></li>
                  </ul>
                </li>
            </ul>
                <!-- Per-page profile/login only — no global injection placeholder -->

        </nav>
    </header>

    <section class="agenda-header">
        <h1> FANBASE <span></span></h1>
    </section>
    <section class="agenda-list">
    <main class="fanbase-card" id="fanbaseCard">
        <div class="fanbase-outer agenda-card">
        <div class="profile-grid">
          <div class="photo-card">
            <h3>Foto Profil</h3>
            <div class="photo-preview">
              <img src="../kumpulan foto dan icon/logo ds.png" alt="Avatar" id="fb-avatar-preview">
            </div>
            <div class="file-input-row">
              <input type="file" id="fb-avatar-input" accept="image/*" style="display:none;" aria-hidden="true">
              <label for="fb-avatar-input" id="fb-avatar-choose" class="file-choose-btn" title="Pilih foto profil" tabindex="0">
                <!-- inline SVG camera icon -->
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h3l2-3h6l2 3h3a2 2 0 0 1 2 2z"></path>
                  <circle cx="12" cy="13" r="4"></circle>
                </svg>
                <span class="btn-text">Pilih Foto</span>
              </label>
              <span id="fb-avatar-filename" class="file-chosen-name"></span>
              <button type="button" id="fb-avatar-remove" class="file-remove-btn" style="display:none;">Hapus</button>
            </div>
          </div>
          <div class="info-card">
            <h3>Informasi Akun</h3>
            <form id="fb-profile-form">
              <div class="form-row"><label for="fb-username-input">Username</label><input id="fb-username-input" type="text" disabled></div>
              <div class="form-row"><label for="fb-fullname-input">Nama *</label><input id="fb-fullname-input" class="value-input" type="text" required></div>
              <div class="form-row"><label for="fb-email-input">Email *</label><input id="fb-email-input" class="value-input" type="email" required></div>
              <div class="form-row"><label for="fb-phone-input">Nomor Telepon</label><input id="fb-phone-input" class="value-input" type="text"></div>
              <div class="form-row"><label for="fb-address-input">Alamat (opsional)</label><textarea id="fb-address-input" class="value-input" rows="4"></textarea></div>
              <div class="form-actions">
                <button type="submit" class="save-btn" id="fb-save-btn">Simpan</button>
              </div>
            </form>
          </div>
        </div>
        </div>
    </main>
    </section>

  <!-- Footer -->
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