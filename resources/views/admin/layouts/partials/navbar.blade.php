<!-- ====== HEADER ====== -->
<header class="header">
    <button class="header-menu-btn">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
    <div class="header-title-block">
      <h2>Dashboard</h2>
      <p>Selamat datang kembali, Admin! Berikut ringkasan performa platform Anda.</p>
    </div>
    <div class="header-spacer"></div>

    <div class="admin-role-switcher" id="adminRoleSwitcher">
      <button type="button" class="admin-role-trigger" id="adminRoleTrigger" aria-expanded="false" aria-haspopup="true">
        <span>Ganti Role</span>
        <span aria-hidden="true">▾</span>
      </button>
      <div class="admin-role-menu" id="adminRoleMenu" role="menu">
        <a href="{{ route('home') }}" class="admin-role-item" role="menuitem">Beranda Publik</a>
        <form action="{{ route('demo.login', 'user') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-role-item user" role="menuitem">Pelanggan / User</button>
        </form>
        <form action="{{ route('demo.login', 'mitra') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-role-item mitra" role="menuitem">Mitra Laundry</button>
        </form>
      </div>
    </div>

    <!-- User -->
    <div class="header-user">
      <div class="header-avatar">
        <svg viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
          <rect width="36" height="36" fill="#4B5563"/>
          <circle cx="18" cy="14" r="7" fill="#9CA3AF"/>
          <path d="M4 34c0-7.732 6.268-14 14-14s14 6.268 14 14" fill="#6B7280"/>
        </svg>
      </div>
      <div class="header-user-info">
        <div class="user-name">Super Admin</div>
        <div class="user-role">Administrator</div>
      </div>
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
      </svg>
    </div>
</header>

<script>
  (function () {
    const switcher = document.getElementById('adminRoleSwitcher');
    const trigger = document.getElementById('adminRoleTrigger');
    const menu = document.getElementById('adminRoleMenu');
    if (!switcher || !trigger || !menu) return;
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = menu.classList.toggle('open');
      trigger.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', (e) => {
      if (!switcher.contains(e.target)) {
        menu.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && menu.classList.contains('open')) {
        menu.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
      }
    });
  })();
</script>
