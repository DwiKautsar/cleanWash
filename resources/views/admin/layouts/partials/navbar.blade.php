<!-- ====== HEADER ====== -->
<header class="header">
    <button class="header-menu-btn" aria-label="Buka menu sidebar">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
      </svg>
    </button>
    <div class="header-title-block">
      <h2>Dashboard</h2>
      <p>Selamat datang kembali, Admin! Berikut ringkasan performa platform Anda.</p>
    </div>
    <div class="header-spacer"></div>

    <!-- User Dropdown (Termasuk Ganti Role) -->
    <div class="admin-user-dropdown" id="adminUserDropdown">
      <button type="button" class="header-user" id="adminUserTrigger" aria-expanded="false" aria-haspopup="true">
        <div class="header-avatar">
          <svg viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%;">
            <rect width="36" height="36" fill="#4B5563"/>
            <circle cx="18" cy="14" r="7" fill="#9CA3AF"/>
            <path d="M4 34c0-7.732 6.268-14 14-14s14 6.268 14 14" fill="#6B7280"/>
          </svg>
        </div>
        <div class="header-user-info">
          <div class="user-name">{{ Auth::user()->name ?? 'Admin CleanWash' }}</div>
          <div class="user-role">Administrator</div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
      </button>

      <div class="admin-user-menu" id="adminUserMenu" role="menu">
        <a href="{{ route('home') }}" class="admin-menu-item" role="menuitem">Beranda Publik</a>
        <div class="admin-menu-divider"></div>
        <div class="admin-menu-label">Ganti Role</div>
        <form action="{{ route('demo.login', 'user') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-menu-item" role="menuitem">Pelanggan / User</button>
        </form>
        <form action="{{ route('demo.login', 'mitra') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-menu-item" role="menuitem">Mitra Laundry</button>
        </form>
        <form action="{{ route('demo.login', 'admin') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-menu-item is-active" role="menuitem">
            <span>Admin</span>
            <span class="admin-role-badge">Aktif</span>
          </button>
        </form>
        <div class="admin-menu-divider"></div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="admin-menu-item danger" role="menuitem">Keluar</button>
        </form>
      </div>
    </div>
</header>

<script>
  (function () {
    const wrapper = document.getElementById('adminUserDropdown');
    const trigger = document.getElementById('adminUserTrigger');
    const menu = document.getElementById('adminUserMenu');
    if (!wrapper || !trigger || !menu) return;
    trigger.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = menu.classList.toggle('open');
      trigger.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', (e) => {
      if (!wrapper.contains(e.target)) {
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
