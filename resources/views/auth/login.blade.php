<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clean Wash - Login</title>
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" />
    <link rel="stylesheet" href="{{ asset('assets/css/Login.css') }}" />
</head>
<body>
    <div class="card">
        <!-- Panel Kiri -->
        <div class="panel-left">
            <div class="logo">
                <img class="logo-icon" src="{{ asset('assets/images/logo.png') }}" alt="Clean Wash Logo" />
            </div>

        <div class="left-body">
                <h2 class="left-heading">Selamat Datang</h2>
                <p class="left-desc">Daftarkan diri anda untuk mulai menggunakan layanan laundry terpercaya kami.</p>
                <div class="illustration">
                    <img class="illus-img" src="{{ asset('assets/images/Vector.svg') }}" alt="Ilustrasi Laundry" />
                </div>
            </div>

            <p class="left-footer">© 2026 Clean Wash</p>
        </div>

        <!-- Panel Kanan -->
        <div class="panel-right">
            <div class="form-wrap">
                <h1 class="form-title">Masuk</h1>
                <p class="form-subtitle">Masuk ke akun CleanWash Anda</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="field">
                        <span class="field-icon">
                            <img src="{{ asset('assets/icons/User_fill.png') }}" alt="User Icon" />
                        </span>
                        <input 
                            type="email" 
                            name="email"
                            placeholder="Masukkan Email" 
                            autocomplete="username"
                            value="{{ old('email') }}"
                        />
                    </div>

                    <div class="field">
                        <span class="field-icon">
                            <img src="{{ asset('assets/icons/password-01.png') }}" alt="Password Icon" />
                        </span>
                        <input 
                            type="password" 
                            name="password"
                            placeholder="Masukkan Password" 
                            autocomplete="current-password" 
                        />
                    </div>

                    <div class="forgot-wrap">
                        <a href="#" class="forgot-link">Lupa Password?</a>
                    </div>

                    <button class="btn-login" type="submit">Login</button>

                    @if(session('error'))
                        <p style="color:red;">{{ session('error') }}</p>
                    @endif

                </form>

                <div style="margin-top:16px;padding:12px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc;">
                    <p style="margin:0 0 8px;font-size:12px;font-weight:600;color:#475569;text-align:center;">Akses Cepat Demo (1 Klik)</p>
                    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:6px;">
                        <form method="POST" action="{{ route('demo.login', 'user') }}" style="margin:0;">
                            @csrf
                            <button type="submit" style="width:100%;padding:8px 4px;border:1px solid #bfdbfe;border-radius:8px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:600;cursor:pointer;">User</button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'mitra') }}" style="margin:0;">
                            @csrf
                            <button type="submit" style="width:100%;padding:8px 4px;border:1px solid #a7f3d0;border-radius:8px;background:#ecfdf5;color:#047857;font-size:12px;font-weight:600;cursor:pointer;">Mitra</button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'admin') }}" style="margin:0;">
                            @csrf
                            <button type="submit" style="width:100%;padding:8px 4px;border:1px solid #fde68a;border-radius:8px;background:#fffbeb;color:#b45309;font-size:12px;font-weight:600;cursor:pointer;">Admin</button>
                        </form>
                    </div>
                </div>

                <p class="form-footer">
                    Belum memiliki akun?
                    <a href="{{ route('register') }}" class="link-register">Register</a>
                </p>
            </div>
        </div>

    </div>
</body>
</html>