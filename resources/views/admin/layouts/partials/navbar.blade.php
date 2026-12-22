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

    <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-right:10px;">
      <a href="{{ route('home') }}" style="padding:6px 10px;border:1px solid #cbd5e1;border-radius:8px;background:#f8fafc;color:#334155;font-size:12px;font-weight:600;text-decoration:none;white-space:nowrap;">Beranda</a>
      <form action="{{ route('demo.login', 'user') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" style="padding:6px 10px;border:1px solid #bfdbfe;border-radius:8px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap;">Demo User</button>
      </form>
      <form action="{{ route('demo.login', 'mitra') }}" method="POST" style="margin:0;">
        @csrf
        <button type="submit" style="padding:6px 10px;border:1px solid #a7f3d0;border-radius:8px;background:#ecfdf5;color:#047857;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap;">Demo Mitra</button>
      </form>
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
