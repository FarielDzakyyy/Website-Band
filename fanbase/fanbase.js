// Fanbase page - front-end interactive behavior only
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  // Elements
  const fbUsernameInput = document.getElementById('fb-username-input');
  const fbAvatarPreview = document.getElementById('fb-avatar-preview');
  const fbAvatarInput = document.getElementById('fb-avatar-input');
  const fbAvatarFilename = document.getElementById('fb-avatar-filename');
  const fbAvatarChoose = document.getElementById('fb-avatar-choose');
  const fbAvatarRemove = document.getElementById('fb-avatar-remove');
  const fbProfileForm = document.getElementById('fb-profile-form');
  const fullnameInput = document.getElementById('fb-fullname-input');
  const emailInput = document.getElementById('fb-email-input');
  const phoneInput = document.getElementById('fb-phone-input');
  const addressInput = document.getElementById('fb-address-input');
  const fbSaveBtn = document.getElementById('fb-save-btn');

  const navProfileItem = document.getElementById('nav-profile-item');
  const navProfileBtn = document.getElementById('nav-profile-btn');
  const navProfileMenu = document.getElementById('nav-profile-menu');
  const navProfileName = document.getElementById('nav-profile-name');
  const navProfileAvatar = navProfileItem ? navProfileItem.querySelector('.profile-avatar-nav') : null;

  // Config
  const DEFAULT_AVATAR = '../kumpulan foto dan icon/logo ds.png';
  const MAX_FILE_SIZE = 4 * 1024 * 1024; // 4MB

  if (!fbAvatarPreview || !fbAvatarInput || !fbProfileForm) return; // essential nodes

  // Load data from localStorage if present
  const username = localStorage.getItem('fanbaseUsername') || localStorage.getItem('lastLoginUsername') || '';
  const fullname = localStorage.getItem('fanbaseFullName') || '';
  const email = localStorage.getItem('fanbaseEmail') || '';
  const phone = localStorage.getItem('fanbasePhone') || '';
  const address = localStorage.getItem('fanbaseAddress') || '';
  const avatar = localStorage.getItem('fanbaseAvatar') || DEFAULT_AVATAR;

  if (fbUsernameInput) fbUsernameInput.value = username;
  if (fullnameInput) fullnameInput.value = fullname;
  if (emailInput) emailInput.value = email;
  if (phoneInput) phoneInput.value = phone;
  if (addressInput) addressInput.value = address;
  fbAvatarPreview.src = avatar;
  if (fbAvatarFilename) fbAvatarFilename.textContent = (avatar && avatar !== DEFAULT_AVATAR) ? 'Uploaded' : '';
  if (fbAvatarRemove) fbAvatarRemove.style.display = (avatar && avatar !== DEFAULT_AVATAR) ? 'inline-block' : 'none';

  // Update nav profile (if present) — no conditions
  if (navProfileAvatar) navProfileAvatar.src = avatar;
  if (navProfileName) navProfileName.textContent = fullname || username || 'Nama Pengguna';

  // Helper: format file size
  function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }

  // Handle file selection and update preview + localStorage
  function handleFile(file) {
    if (!file) return;
    if (!file.type.startsWith('image/')) {
      alert('Silakan pilih file gambar (jpg/png).');
      return;
    }
    if (file.size > MAX_FILE_SIZE) {
      alert('Ukuran file terlalu besar. Maksimal: ' + formatSize(MAX_FILE_SIZE));
      return;
    }

    const reader = new FileReader();
    reader.onload = function (e) {
      fbAvatarPreview.src = e.target.result;
      localStorage.setItem('fanbaseAvatar', e.target.result);
      if (fbAvatarFilename) fbAvatarFilename.textContent = file.name + ' (' + formatSize(file.size) + ')';
      if (fbAvatarRemove) fbAvatarRemove.style.display = 'inline-block';
      if (navProfileAvatar) navProfileAvatar.src = e.target.result;
    };
    reader.readAsDataURL(file);
  }

  // Click preview to open chooser
  fbAvatarPreview.addEventListener('click', () => fbAvatarInput.click());
  // Label keyboard activation
  if (fbAvatarChoose) {
    fbAvatarChoose.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        fbAvatarInput.click();
      }
    });
  }

  // File input change
  fbAvatarInput.addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    handleFile(file);
    // give the chosen name a good UX: show filename or 'Uploaded'
    if (file && fbAvatarFilename) fbAvatarFilename.textContent = file.name + ' (' + formatSize(file.size) + ')';
  });

  // Drag & drop
  const previewContainer = fbAvatarPreview.parentElement;
  if (previewContainer) {
    previewContainer.addEventListener('dragover', (ev) => {
      ev.preventDefault();
      previewContainer.classList.add('drag-over');
    });
    previewContainer.addEventListener('dragleave', (ev) => {
      ev.preventDefault();
      previewContainer.classList.remove('drag-over');
    });
    previewContainer.addEventListener('drop', (ev) => {
      ev.preventDefault();
      previewContainer.classList.remove('drag-over');
      const file = ev.dataTransfer.files && ev.dataTransfer.files[0];
      handleFile(file);
    });
  }

  // Remove avatar -> reset to default
  if (fbAvatarRemove) {
    fbAvatarRemove.addEventListener('click', () => {
      fbAvatarPreview.src = DEFAULT_AVATAR;
      localStorage.removeItem('fanbaseAvatar');
      if (fbAvatarFilename) fbAvatarFilename.textContent = '';
      fbAvatarRemove.style.display = 'none';
      if (navProfileAvatar) navProfileAvatar.src = DEFAULT_AVATAR;
      // Move focus back to choose button for accessibility
      if (fbAvatarChoose) fbAvatarChoose.focus();
    });
  }

  // Save profile form — purely front-end
  fbProfileForm.addEventListener('submit', (e) => {
    e.preventDefault();
    if (fullnameInput) localStorage.setItem('fanbaseFullName', fullnameInput.value || '');
    if (emailInput) localStorage.setItem('fanbaseEmail', emailInput.value || '');
    if (phoneInput) localStorage.setItem('fanbasePhone', phoneInput.value || '');
    if (addressInput) localStorage.setItem('fanbaseAddress', addressInput.value || '');
    if (fbUsernameInput && fbUsernameInput.value) localStorage.setItem('fanbaseUsername', fbUsernameInput.value);
    // Update nav display
    if (navProfileName) navProfileName.textContent = fullnameInput.value || (fbUsernameInput && fbUsernameInput.value) || 'Nama Pengguna';
    const oldText = fbSaveBtn ? fbSaveBtn.textContent : null;
    if (fbSaveBtn) fbSaveBtn.textContent = 'Tersimpan ✓';
    setTimeout(() => { if (fbSaveBtn) fbSaveBtn.textContent = oldText || 'Simpan'; }, 1200);
  });

  // Logout behavior (frontend-only only) — remove stored keys
  const profileLogout = document.getElementById('profile-logout');
  if (profileLogout) profileLogout.addEventListener('click', (ev) => {
    ev.preventDefault();
    localStorage.removeItem('isFanLoggedIn');
    localStorage.removeItem('fanbaseUsername');
    localStorage.removeItem('fanbaseEmail');
    localStorage.removeItem('fanbaseAvatar');
    localStorage.removeItem('fanbaseFavorite');
    localStorage.removeItem('fanbaseSince');
    localStorage.removeItem('fanbaseFullName');
    localStorage.removeItem('fanbaseGender');
    localStorage.removeItem('fanbaseCity');
    window.location.href = '../beranda/beranda.php';
  });

  // Per-page nav profile toggle
  if (navProfileBtn && navProfileMenu && navProfileItem) {
    navProfileBtn.addEventListener('click', (ev) => {
      ev.stopPropagation();
      navProfileItem.classList.toggle('open');
      const isOpen = navProfileItem.classList.contains('open');
      navProfileMenu.setAttribute('aria-hidden', String(!isOpen));
    });
    document.addEventListener('click', (e) => {
      if (!navProfileItem.contains(e.target) && navProfileItem.classList.contains('open')) {
        navProfileItem.classList.remove('open');
        navProfileMenu.setAttribute('aria-hidden', 'true');
      }
    });
  }

  // Update values if storage changes (optional, keep UI updated across tabs)
  window.addEventListener('storage', function (e) {
    if (!e.key || e.key.indexOf('fanbase') !== 0) return;
    if (e.key === 'fanbaseAvatar') {
      fbAvatarPreview.src = localStorage.getItem('fanbaseAvatar') || DEFAULT_AVATAR;
      if (navProfileAvatar) navProfileAvatar.src = fbAvatarPreview.src;
    }
    if (e.key === 'fanbaseFullName' && navProfileName) navProfileName.textContent = localStorage.getItem('fanbaseFullName') || '';
  });
});
