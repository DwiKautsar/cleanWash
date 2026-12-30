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

                <div class="demo-login-box">
                    <p class="demo-login-title">Akses Cepat Demo (1 Klik)</p>
                    <div class="demo-login-grid">
                        <form method="POST" action="{{ route('demo.login', 'user') }}">
                            @csrf
                            <button type="submit" class="demo-login-btn user">User</button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'mitra') }}">
                            @csrf
                            <button type="submit" class="demo-login-btn mitra">Mitra</button>
                        </form>
                        <form method="POST" action="{{ route('demo.login', 'admin') }}">
                            @csrf
                            <button type="submit" class="demo-login-btn admin">Admin</button>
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