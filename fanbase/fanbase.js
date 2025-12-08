// Fanbase page front-end logic
document.addEventListener('DOMContentLoaded', function(){
    const isLoggedIn = localStorage.getItem('isFanLoggedIn') === 'true';
    const username = localStorage.getItem('fanbaseUsername') || localStorage.getItem('lastLoginUsername') || 'Fanbase';
    const fullname = localStorage.getItem('fanbaseFullName') || '';
    const gender = localStorage.getItem('fanbaseGender') || '';
    const city = localStorage.getItem('fanbaseCity') || '';
    const email = localStorage.getItem('fanbaseEmail') || '';
    const avatar = localStorage.getItem('fanbaseAvatar') || '../kumpulan foto dan icon/logo ds.png';

    const card = document.getElementById('fanbaseCard');
    const btnLogin = document.getElementById('fb-login-btn');
    const btnLogout = document.getElementById('fb-logout-btn');

    const fbUsernameEl = document.getElementById('fb-username');
    const fbAvatarEl = document.getElementById('fb-avatar');
    const fbProfileDetails = document.getElementById('fb-profile-details');
    const fbUsernameVal = document.getElementById('fb-username-val');
    const fbFullnameVal = document.getElementById('fb-fullname-val');
    const fbGenderVal = document.getElementById('fb-gender-val');
    const fbCityVal = document.getElementById('fb-city-val');
    const fbEmailVal = document.getElementById('fb-email-val');

    // If DOM nodes are missing, abort gracefully
    if (!fbUsernameEl || !fbAvatarEl || !fbProfileDetails) return;

    // If not logged in, redirect away (frontend-only)
    if (!isLoggedIn) {
        window.location.href = '../beranda/beranda.php';
        return;
    }

    // User is logged in: populate values from localStorage
    fbUsernameEl.textContent = username;
    fbUsernameVal.textContent = username;
    fbFullnameVal.textContent = fullname || '-';
    fbGenderVal.textContent = gender || '-';
    fbCityVal.textContent = city || '-';
    fbEmailVal.textContent = email || '-';
    fbAvatarEl.src = avatar;

    if (btnLogin) btnLogin.style.display = 'none';
    if (btnLogout) btnLogout.style.display = 'inline-block';
    const fbEditBtn = document.getElementById('fb-edit-btn');
    if (fbEditBtn) fbEditBtn.style.display = 'inline-block';
    fbProfileDetails.style.display = 'block';

    // nav placeholder: show profile indicator or login
    let navWrap = document.getElementById('nav-login-wrap') || document.getElementById('nav-login') || document.getElementById('nav-login-placeholder');
    if (navWrap) {
        const usernameShort = (username && username.length > 16) ? username.slice(0, 15) + '…' : username;
        navWrap.innerHTML = `<a href="../fanbase/fanbase.php" class="profile-indicator"><img src="${avatar}" class="profile-avatar-nav" alt="avatar"><span class="profile-name">${usernameShort}</span></a>`;
    }

    // Logout behavior
    if (btnLogout) btnLogout.addEventListener('click', () => {
        localStorage.removeItem('isFanLoggedIn');
        localStorage.removeItem('fanbaseUsername');
        localStorage.removeItem('fanbaseEmail');
        localStorage.removeItem('fanbaseAvatar');
        localStorage.removeItem('fanbaseFavorite');
        localStorage.removeItem('fanbaseSince');
        localStorage.removeItem('fanbaseFullName');
        localStorage.removeItem('fanbaseGender');
        localStorage.removeItem('fanbaseCity');

        try{
            fetch('../Register dan login/logout.php', { method: 'GET', credentials: 'same-origin' });
        } catch(e){}

        window.location.href = '../beranda/beranda.php';
    });

    // Edit profile capabilities (frontend-only)
    const fbSaveBtn = document.getElementById('fb-save-btn');
    const fbCancelBtn = document.getElementById('fb-cancel-btn');
    const fullnameInput = document.getElementById('fb-fullname-input');
    const genderInput = document.getElementById('fb-gender-input');
    const cityInput = document.getElementById('fb-city-input');
    const emailInput = document.getElementById('fb-email-input');

    function enterEditMode(){
        // fill inputs with current values
        fullnameInput.value = localStorage.getItem('fanbaseFullName') || '';
        genderInput.value = localStorage.getItem('fanbaseGender') || '';
        cityInput.value = localStorage.getItem('fanbaseCity') || '';
        emailInput.value = localStorage.getItem('fanbaseEmail') || '';
        // hide text, show inputs
        document.getElementById('fb-fullname-val').style.display='none';
        document.getElementById('fb-gender-val').style.display='none';
        document.getElementById('fb-city-val').style.display='none';
        document.getElementById('fb-email-val').style.display='none';
        fullnameInput.style.display = 'block';
        genderInput.style.display = 'block';
        cityInput.style.display = 'block';
        emailInput.style.display = 'block';
        if (fbEditBtn) fbEditBtn.style.display = 'none';
        if (fbSaveBtn) fbSaveBtn.style.display = 'inline-block';
        if (fbCancelBtn) fbCancelBtn.style.display = 'inline-block';
    }

    function exitEditMode(saved){
        const full = saved ? (fullnameInput.value || '') : (localStorage.getItem('fanbaseFullName') || '');
        const gend = saved ? (genderInput.value || '') : (localStorage.getItem('fanbaseGender') || '');
        const cit = saved ? (cityInput.value || '') : (localStorage.getItem('fanbaseCity') || '');
        const em = saved ? (emailInput.value || '') : (localStorage.getItem('fanbaseEmail') || '');

        document.getElementById('fb-fullname-val').textContent = full || '-';
        document.getElementById('fb-gender-val').textContent = gend || '-';
        document.getElementById('fb-city-val').textContent = cit || '-';
        document.getElementById('fb-email-val').textContent = em || '-';

        fullnameInput.style.display = 'none';
        genderInput.style.display = 'none';
        cityInput.style.display = 'none';
        emailInput.style.display = 'none';
        document.getElementById('fb-fullname-val').style.display='block';
        document.getElementById('fb-gender-val').style.display='block';
        document.getElementById('fb-city-val').style.display='block';
        document.getElementById('fb-email-val').style.display='block';
        if (fbEditBtn) fbEditBtn.style.display = 'inline-block';
        if (fbSaveBtn) fbSaveBtn.style.display = 'none';
        if (fbCancelBtn) fbCancelBtn.style.display = 'none';
    }

    const fbEditBtnEl = document.getElementById('fb-edit-btn');
    if (fbEditBtnEl){
        fbEditBtnEl.addEventListener('click', (e)=>{ e.preventDefault(); enterEditMode(); });
    }
    if (fbCancelBtn){
        fbCancelBtn.addEventListener('click', (e)=>{ e.preventDefault(); exitEditMode(false); });
    }
    if (fbSaveBtn){
        fbSaveBtn.addEventListener('click', (e)=>{
            e.preventDefault();
            localStorage.setItem('fanbaseFullName', fullnameInput.value || '');
            localStorage.setItem('fanbaseGender', genderInput.value || '');
            localStorage.setItem('fanbaseCity', cityInput.value || '');
            localStorage.setItem('fanbaseEmail', emailInput.value || '');
            exitEditMode(true);
        });
    }

});

// Also update on storage changes so nav/values refresh
window.addEventListener('storage', function(e){
    if (e.key && e.key.indexOf('fanbase') !== -1) {
        // reload current page to refresh values (simpler for now)
        window.location.reload();
    }
});
