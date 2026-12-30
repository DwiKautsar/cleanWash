<!-- ===== NAVBAR ===== -->
<nav class="nav">
  <a href="{{ route('home') }}" class="nav-brand">
    <img class="nav-logo-icon" src="{{ asset('assets/images/CW.png') }}" alt="Clean Wash Logo" />
  </a>

  <!-- Menu Desktop -->
  @php
      $currentRole = Auth::user()?->role;
      $pesananLink = match ($currentRole) {
          'mitra' => route('mitra.pesanan'),
          'admin' => route('admin.dashboard'),
          default => route('user.pesanan'),
      };
      $pesananLabel = $currentRole === 'admin' ? 'Dashboard Admin' : 'Pesanan Saya';
      $roleLabel = match ($currentRole) {
          'admin' => 'Admin',
          'mitra' => 'Mitra Laundry',
          default => 'Pelanggan',
      };
  @endphp
  <ul class="nav-menu">
      <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') || request()->routeIs('user.home') ? 'active' : '' }}">Beranda</a></li>
      <li><a href="{{ route('cari-laundry') }}" class="{{ request()->routeIs('cari-laundry') || request()->routeIs('user.cari-laundry') ? 'active' : '' }}">Cari Laundry</a></li>
      <li><a href="{{ $pesananLink }}" class="{{ request()->routeIs('user.pesanan') || request()->routeIs('mitra.pesanan') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">{{ $pesananLabel }}</a></li>
  </ul>

  <div class="nav-right">
  @guest
  <!-- Aksi Navbar Desktop (Guest) -->
  <div class="nav-actions" id="navActionsDesktop">
    <a href="{{ route('register') }}" class="btn-ghost">Daftar</a>
    <a href="{{ route('login') }}" class="btn-primary">Masuk</a>
  </div>
  @endguest

  @auth
  @php
      $name    = Auth::user()->name;
      $words   = explode(' ', $name);
      $initial = count($words) >= 2
          ? strtoupper(substr($words[0],0,1) . substr($words[1],0,1))
          : strtoupper(substr($name,0,2));
  @endphp
  <!-- Aksi Navbar Desktop (Auth) -->
  <div class="nav-user" id="navUserDesktop">
      <button type="button" class="nav-user-trigger" id="desktopAvatar" aria-expanded="false" aria-haspopup="true">
          <span class="nav-user-avatar">{{ $initial }}</span>
          <span class="nav-user-info">
              <span class="nav-user-name">{{ Auth::user()->name }}</span>
              <span class="nav-user-role">{{ $roleLabel }}</span>
          </span>
          <span class="nav-user-chevron" aria-hidden="true">▾</span>
      </button>
      <div class="nav-user-dropdown" id="desktopDropdown" role="menu">
          @if($currentRole == 'user')
              <a href="{{ route('user.profile') }}" class="dropdown-item" role="menuitem">Profil Saya</a>
              <a href="{{ route('user.chat') }}" class="dropdown-item" role="menuitem">Obrolan</a>
              @if(!\App\Models\MitraLaundry::where('user_id', Auth::id())->exists())
                  <a href="{{ route('user.register.step1') }}" class="dropdown-item" role="menuitem">Registrasi Mitra</a>
              @endif
          @elseif($currentRole == 'mitra')
              <a href="{{ route('mitra.profile') }}" class="dropdown-item" role="menuitem">Profil Saya</a>
              <a href="{{ route('mitra.dashboard') }}" class="dropdown-item" role="menuitem">Dashboard Mitra</a>
          @elseif($currentRole == 'admin')
              <a href="{{ route('admin.dashboard') }}" class="dropdown-item" role="menuitem">Dashboard Admin</a>
          @endif

          <div class="dropdown-divider"></div>
          <div class="dropdown-section-label">Ganti Role</div>
          <form action="{{ route('demo.login', 'user') }}" method="POST" style="margin:0; width:100%;">
              @csrf
              <button type="submit" class="dropdown-item dropdown-role-item {{ $currentRole === 'user' ? 'is-active' : '' }}" role="menuitem">
                  <span>Pelanggan / User</span>
                  @if($currentRole === 'user')<span class="role-active-badge">Aktif</span>@endif
              </button>
          </form>
          <form action="{{ route('demo.login', 'mitra') }}" method="POST" style="margin:0; width:100%;">
              @csrf
              <button type="submit" class="dropdown-item dropdown-role-item {{ $currentRole === 'mitra' ? 'is-active' : '' }}" role="menuitem">
                  <span>Mitra Laundry</span>
                  @if($currentRole === 'mitra')<span class="role-active-badge">Aktif</span>@endif
              </button>
          </form>
          <form action="{{ route('demo.login', 'admin') }}" method="POST" style="margin:0; width:100%;">
              @csrf
              <button type="submit" class="dropdown-item dropdown-role-item {{ $currentRole === 'admin' ? 'is-active' : '' }}" role="menuitem">
                  <span>Admin</span>
                  @if($currentRole === 'admin')<span class="role-active-badge">Aktif</span>@endif
              </button>
          </form>

          <div class="dropdown-divider"></div>
          <form action="{{ route('logout') }}" method="POST" style="margin:0; width:100%;">
              @csrf
              <button type="submit" class="dropdown-item danger" role="menuitem">Keluar</button>
          </form>
      </div>
  </div>
  @endauth
  </div>

  <!-- Menu Hamburger -->
  <button type="button" class="hamburger" id="hamburger" aria-label="Menu" onclick="toggleMobileNav()">
    <span></span><span></span><span></span>
  </button>

  <!-- Navbar Mobile -->
  <div class="nav-mobile-menu" id="mobileNav">
      @auth
      <div class="nav-mobile-user">
          <div class="nav-mobile-avatar">{{ $initial ?? '?' }}</div>
          <div>
              <div class="nav-mobile-name">{{ Auth::user()->name }}</div>
              <div class="nav-mobile-role">{{ $roleLabel }}</div>
          </div>
      </div>
      @endauth

      <a href="{{ route('home') }}" class="nav-mobile-link {{ request()->routeIs('home') || request()->routeIs('user.home') ? 'active' : '' }}">Beranda</a>
      <a href="{{ route('cari-laundry') }}" class="nav-mobile-link {{ request()->routeIs('cari-laundry') || request()->routeIs('user.cari-laundry') ? 'active' : '' }}">Cari Laundry</a>
      <a href="{{ $pesananLink }}" class="nav-mobile-link {{ request()->routeIs('user.pesanan') || request()->routeIs('mitra.pesanan') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">{{ $pesananLabel }}</a>

      @auth
      <div class="nav-mobile-divider"></div>
      @if($currentRole == 'mitra')
      <a href="{{ route('mitra.profile') }}" class="nav-mobile-link">Profil Saya</a>
      <a href="{{ route('mitra.dashboard') }}" class="nav-mobile-link">Dashboard Mitra</a>
      @elseif($currentRole == 'admin')
      <a href="{{ route('admin.dashboard') }}" class="nav-mobile-link">Dashboard Admin</a>
      @else
      <a href="{{ route('user.profile') }}" class="nav-mobile-link">Profil Saya</a>
      <a href="{{ route('user.chat') }}" class="nav-mobile-link">Obrolan</a>
      @if(!\App\Models\MitraLaundry::where('user_id', Auth::id())->exists())
      <a href="{{ route('user.register.step1') }}" class="nav-mobile-link">Registrasi Mitra</a>
      @endif
      @endif

      <div class="demo-mobile-box">
          <div class="demo-mobile-label">Ganti Role</div>
          <div class="demo-mobile-grid">
              <form method="POST" action="{{ route('demo.login', 'user') }}" style="margin:0;">
                  @csrf
                  <button type="submit" class="demo-mobile-btn user {{ $currentRole === 'user' ? 'is-active' : '' }}">User</button>
              </form>
              <form method="POST" action="{{ route('demo.login', 'mitra') }}" style="margin:0;">
                  @csrf
                  <button type="submit" class="demo-mobile-btn mitra {{ $currentRole === 'mitra' ? 'is-active' : '' }}">Mitra</button>
              </form>
              <form method="POST" action="{{ route('demo.login', 'admin') }}" style="margin:0;">
                  @csrf
                  <button type="submit" class="demo-mobile-btn admin {{ $currentRole === 'admin' ? 'is-active' : '' }}">Admin</button>
              </form>
          </div>
      </div>

      <div class="nav-mobile-divider"></div>
      <form action="{{ route('logout') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="nav-mobile-logout">Keluar</button>
      </form>
      @endauth

      @guest
      <div class="nav-mobile-divider"></div>
      <a href="{{ route('register') }}" class="nav-mobile-link" style="text-align: center;">Daftar</a>
      <a href="{{ route('login') }}" class="nav-mobile-link" style="text-align: center; color: var(--blue-primary); font-weight: 600;">Masuk</a>
      @endguest
  </div>
</nav>

<script>
    function toggleMobileNav() {
        const hamburger = document.getElementById('hamburger');
        const mobileNav = document.getElementById('mobileNav');
        if (hamburger && mobileNav) {
            const isOpen = hamburger.classList.toggle('open');
            if (isOpen) {
                mobileNav.style.display = 'flex';
                void mobileNav.offsetWidth;
                mobileNav.classList.add('open');
            } else {
                mobileNav.classList.remove('open');
                setTimeout(() => { mobileNav.style.display = 'none'; }, 300);
            }
        }
    }

    document.addEventListener('click', (e) => {
        const mobileNav = document.getElementById('mobileNav');
        const hamburger = document.getElementById('hamburger');
        if (mobileNav && hamburger && !mobileNav.contains(e.target) && !hamburger.contains(e.target)) {
            if (mobileNav.classList.contains('open')) {
                toggleMobileNav();
            }
        }
    });
</script>
