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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Booking - Dua Serupa</title>
  <link rel="stylesheet" href="booking.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

  <!-- Booking Section -->
  <section class="booking-section">
    <div class="booking-container">
      <div style="text-align:center; margin-bottom:30px;">
        <h1 style="color:#c96; font-size:2.5em; margin-bottom:10px;">Booking Dua Serupa</h1>
        <p style="color:#ccc; font-size:1.1em; line-height:1.6;">
          Isi data diri Anda, kemudian Anda akan diarahkan ke WhatsApp<br>
          untuk detail booking lebih lanjut dengan tim kami.
        </p>
      </div>

      <form class="booking-form" id="bookingForm">
        <div class="form-group">
          <label for="name">
            <span style="color:#c96;">👤</span> Nama Lengkap <span style="color:red;">*</span>
          </label>
          <input type="text" id="name" name="name" placeholder="Masukkan nama lengkap Anda" required>
        </div>

        <div class="form-group">
          <label for="phone">
            <span style="color:#c96;">📱</span> Nomor WhatsApp <span style="color:red;">*</span>
          </label>
          <input type="tel" id="phone" name="phone" placeholder="08123456789" required pattern="[0-9]{10,13}">
          <small style="color:#999; display:block; margin-top:5px;">
            Format: 08xxxxxxxxxx (10-13 digit)
          </small>
        </div>

        <div class="form-group">
          <label for="email">
            <span style="color:#c96;">📧</span> Email <span style="color:red;">*</span>
          </label>
          <input type="email" id="email" name="email" placeholder="email@contoh.com" required>
        </div>

        <div style="background:#2a2a2a; border:1px solid #555; padding:20px; border-radius:10px; margin:25px 0;">
          <h3 style="color:#ffb36b; margin-bottom:15px; font-size:1.1em;">
            💡 Informasi Detail Booking
          </h3>
          <ul style="color:#ccc; line-height:2; padding-left:20px;">
            <li>Jenis acara &amp; tanggal</li>
            <li>Lokasi acara</li>
            <li>Durasi penampilan</li>
            <li>Budget &amp; paket yang tersedia</li>
            <li>Request lagu khusus</li>
          </ul>
          <p style="color:#999; margin-top:15px; font-size:0.95em; font-style:italic;">
            ↑ Akan dikoordinasikan langsung via WhatsApp dengan tim kami
          </p>
        </div>

        <button type="submit" class="btn-submit" style="font-size:18px; padding:15px;">
          <span>💬 Hubungi via WhatsApp</span>
        </button>

        <p style="text-align:center; margin-top:20px; color:#aaa; font-size:14px;">
          ✅ Fast Response
        </p>
      </form>
    </div>
  </section>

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
    document.getElementById('bookingForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Get form values
      const name = document.getElementById('name').value.trim();
      const phone = document.getElementById('phone').value.trim();
      const email = document.getElementById('email').value.trim();
      
      // Validate required fields
      if (!name || !phone || !email) {
        Swal.fire({
          icon: 'error',
          title: 'Data Tidak Lengkap',
          text: 'Harap isi semua field yang tersedia',
          confirmButtonColor: '#c96'
        });
        return;
      }
      
      // Validate email format
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        Swal.fire({
          icon: 'error',
          title: 'Email Tidak Valid',
          text: 'Harap masukkan alamat email yang valid',
          confirmButtonColor: '#c96'
        });
        return;
      }
      
      // Validate phone format
      const phoneRegex = /^[0-9]{10,13}$/;
      if (!phoneRegex.test(phone)) {
        Swal.fire({
          icon: 'error',
          title: 'Nomor WhatsApp Tidak Valid',
          text: 'Harap masukkan nomor WhatsApp yang valid (10-13 digit)',
          confirmButtonColor: '#c96'
        });
        return;
      }
      
      // Build simple WhatsApp message
      let waMessage = 'Halo Admin Dua Serupa! 👋\n\n';
      waMessage += 'Saya ingin melakukan booking band untuk acara saya.\n\n';
      waMessage += '*DATA SAYA:*\n';
      waMessage += '━━━━━━━━━━━━━━━━\n';
      waMessage += '👤 Nama: ' + name + '\n';
      waMessage += '📱 No. WA: ' + phone + '\n';
      waMessage += '📧 Email: ' + email + '\n\n';
      waMessage += 'Mohon informasi lebih lanjut mengenai:\n';
      waMessage += '• Ketersediaan jadwal\n';
      waMessage += '• Paket & harga booking\n';
      waMessage += '• Detail lainnya\n\n';
      waMessage += 'Terima kasih! 🎵';
      
      // Show confirmation dialog
      Swal.fire({
        title: 'Lanjut ke WhatsApp?',
        html: 
          '<div style="text-align:left; padding:15px;">' +
            '<p style="margin-bottom:15px;">Data Anda akan dikirim ke WhatsApp:</p>' +
            '<div style="background:#f5f5f5; padding:15px; border-radius:8px; border-left:4px solid #c96;">' +
              '<p style="margin:5px 0; color:#333;"><strong>👤 Nama:</strong> ' + name + '</p>' +
              '<p style="margin:5px 0; color:#333;"><strong>📱 No. WA:</strong> ' + phone + '</p>' +
              '<p style="margin:5px 0; color:#333;"><strong>📧 Email:</strong> ' + email + '</p>' +
            '</div>' +
            '<p style="margin-top:15px; color:#666; font-size:14px;">' +
              '💬 <em>Tim kami akan merespons dalam 1x24 jam</em>' +
            '</p>' +
          '</div>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#25D366',
        cancelButtonColor: '#dc3545',
        confirmButtonText: '✅ Ya, Lanjutkan',
        cancelButtonText: '❌ Batal',
        reverseButtons: true,
        width: '500px'
      }).then((result) => {
        if (result.isConfirmed) {
          // Show loading
          Swal.fire({
            title: 'Menghubungkan...',
            html: 'Membuka WhatsApp...',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
          
          // Encode message for URL
          const encodedMessage = encodeURIComponent(waMessage);
          
          // WhatsApp number (format internasional)
          const waNumber = '6281227207982';
          
          // Build WhatsApp URL
          const waUrl = 'https://wa.me/' + waNumber + '?text=' + encodedMessage;
          
          // Redirect after short delay
          setTimeout(() => {
            window.open(waUrl, '_blank');
            
            // Show success message
            Swal.fire({
              icon: 'success',
              title: 'Berhasil!',
              html: 
                '<div style="text-align:center; padding:15px;">' +
                  '<p style="margin-bottom:15px; color:#333;">WhatsApp sedang dibuka...</p>' +
                  '<p style="color:#666; font-size:14px; margin-bottom:20px;">' +
                    'Jika tidak terbuka otomatis, klik tombol di bawah:' +
                  '</p>' +
                  '<a href="' + waUrl + '" target="_blank" ' +
                     'style="display:inline-block; padding:12px 30px; background:#25D366; color:white; ' +
                            'text-decoration:none; border-radius:8px; font-weight:600; transition:0.3s;" ' +
                     'onmouseover="this.style.background=\'#20BA5A\'" ' +
                     'onmouseout="this.style.background=\'#25D366\'">' +
                    '📱 Buka WhatsApp' +
                  '</a>' +
                  '<p style="margin-top:20px; color:#999; font-size:13px;">' +
                    '💡 Tip: Simpan nomor kami (081227207982) untuk komunikasi lebih mudah' +
                  '</p>' +
                '</div>',
              confirmButtonColor: '#c96',
              confirmButtonText: 'Tutup',
              width: '500px'
            }).then(() => {
              // Reset form after closing
              document.getElementById('bookingForm').reset();
            });
          }, 1000);
        }
      });
    });
  </script>
</body>
</html>