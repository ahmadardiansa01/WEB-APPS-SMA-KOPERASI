<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Koperasi SMAN 18 Surabaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .bg-sekolah {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset("images/sekolah.jpg") }}');
            background-size: cover;
            background-position: center;
            z-index: 0;
            animation: zoomBg 20s ease-in-out infinite alternate;
        }

        @keyframes zoomBg {
            from { transform: scale(1); }
            to   { transform: scale(1.06); }
        }

        .bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(10, 25, 50, 0.45) 0%,
                rgba(15, 50, 90, 0.35) 50%,
                rgba(10, 25, 50, 0.50) 100%
            );
            z-index: 1;
        }

        .info-sekolah {
            position: absolute;
            bottom: 28px;
            left: 36px;
            z-index: 10;
            color: rgba(255,255,255,0.7);
            animation: fadeInUp 1s ease 0.5s both;
        }
        .info-sekolah h6 { color: white; font-size: 15px; font-weight: 700; margin-bottom: 2px; }
        .info-sekolah p  { font-size: 12px; margin: 0; }

        .badge-sistem {
            position: absolute;
            top: 24px;
            right: 24px;
            z-index: 10;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            font-size: 11px;
            padding: 6px 14px;
            border-radius: 20px;
            backdrop-filter: blur(6px);
            animation: fadeInDown 0.8s ease both;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 16px;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }

        .login-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a9e 100%);
            color: white;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }

        .logo-wrap {
            width: 90px;
            height: 90px;
            background: white;
            border: 3px solid rgba(255,255,255,0.4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            padding: 6px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: pulseLogo 3s ease-in-out infinite;
        }

        @keyframes pulseLogo {
            0%, 100% { box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
            50%       { box-shadow: 0 4px 30px rgba(255,255,255,0.25); }
        }

        .logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .login-header h5    { font-size: 18px; font-weight: 700; margin-bottom: 2px; }
        .login-header small { font-size: 12px; opacity: 0.75; }
        .divider { width: 40px; height: 2px; background: rgba(255,255,255,0.3); margin: 10px auto 0; border-radius: 2px; }

        .login-body { background: white; padding: 1.8rem 2rem; }
        .form-label { font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }

        .input-group-text {
            background: #f8fafc;
            border-right: none;
            color: #9ca3af;
            transition: color 0.2s;
        }

        .form-control {
            border-left: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #2d5a9e;
            box-shadow: 0 0 0 3px rgba(45,90,158,0.12);
        }

        .input-group:focus-within .input-group-text {
            border-color: #2d5a9e;
            color: #2d5a9e;
        }

        .btn-login {
            background: linear-gradient(135deg, #1e3a5f, #2d5a9e);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30,58,95,0.4);
            color: white;
        }

        .btn-login:active { transform: translateY(0); }

        .btn-login .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple {
            to { transform: scale(4); opacity: 0; }
        }

        .btn-login .spinner-border {
            width: 18px;
            height: 18px;
            border-width: 2px;
        }

        .login-footer {
            background: #f8fafc;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            padding: 10px;
            border-top: 1px solid #f0f0f0;
        }

        .alert-modern {
            border-radius: 10px;
            border: none;
            padding: 10px 14px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: slideInAlert 0.4s ease both;
        }

        @keyframes slideInAlert {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .alert-modern.alert-danger  { background: #fcebeb; color: #a32d2d; }

        .shake { animation: shake 0.5s ease; }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%       { transform: translateX(-8px); }
            40%       { transform: translateX(8px); }
            60%       { transform: translateX(-5px); }
            80%       { transform: translateX(5px); }
        }

        /* ══════════════════════════════════════
           POPUP LOGIN BERHASIL
        ══════════════════════════════════════ */
        .success-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.55);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .success-overlay.show {
            display: flex;
            animation: fadeOverlay 0.3s ease both;
        }

        @keyframes fadeOverlay {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        .success-popup {
            background: white;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            text-align: center;
            width: 100%;
            max-width: 380px;
            margin: 16px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            animation: popupIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes popupIn {
            from { opacity: 0; transform: scale(0.7); }
            to   { opacity: 1; transform: scale(1); }
        }

        /* Lingkaran centang animasi */
        .check-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            position: relative;
            animation: drawCircle 0.6s ease 0.2s both;
        }

        @keyframes drawCircle {
            from { border-color: transparent; transform: scale(0.5); }
            to   { border-color: #4caf50; transform: scale(1); }
        }

        .check-circle i {
            font-size: 42px;
            color: #4caf50;
            animation: checkPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) 0.5s both;
        }

        @keyframes checkPop {
            from { opacity: 0; transform: scale(0); }
            to   { opacity: 1; transform: scale(1); }
        }

        /* Ripple ring di belakang lingkaran */
        .check-circle::before,
        .check-circle::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            border: 2px solid #4caf50;
            opacity: 0;
            animation: ringPulse 1.5s ease 0.8s infinite;
        }

        .check-circle::before {
            width: 110px;
            height: 110px;
            animation-delay: 0.8s;
        }

        .check-circle::after {
            width: 130px;
            height: 130px;
            animation-delay: 1.1s;
        }

        @keyframes ringPulse {
            0%   { transform: scale(0.8); opacity: 0.6; }
            100% { transform: scale(1.2); opacity: 0; }
        }

        .success-popup h4 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
            animation: fadeInUp 0.4s ease 0.6s both;
        }

        .success-popup p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.4s ease 0.7s both;
        }

        /* Progress bar redirect */
        .redirect-progress {
            width: 100%;
            height: 4px;
            background: #f0f0f0;
            border-radius: 4px;
            overflow: hidden;
            animation: fadeInUp 0.4s ease 0.8s both;
        }

        .redirect-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #4caf50, #2d9e5f);
            border-radius: 4px;
            width: 100%;
            animation: progressShrink 2s linear 0.9s both;
        }

        @keyframes progressShrink {
            from { width: 100%; }
            to   { width: 0%; }
        }

        .redirect-text {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 8px;
            animation: fadeInUp 0.4s ease 0.8s both;
        }
    </style>
</head>
<body>

    <div class="bg-sekolah"></div>
    <div class="bg-overlay"></div>

    <div class="badge-sistem">
        <i class="bi bi-shield-check me-1"></i>Sistem Koperasi
    </div>

    <div class="info-sekolah">
        <h6><i class="bi bi-geo-alt-fill me-1"></i>SMA Negeri 18 Surabaya</h6>
        <p>Jl. Bibis Karah Sawah 1 No.9, Karah, Kec. Jambangan, Surabaya, Jawa Timur 60232</p>
    </div>

    {{-- Form Login --}}
    <div class="login-wrapper">
        <div class="login-card card" id="loginCard">

            <div class="login-header">
                <div class="logo-wrap">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo SMAN 18 Surabaya">
                </div>
                <h5>Koperasi Sekolah</h5>
                <small>SMA Negeri 18 Surabaya</small>
                <div class="divider"></div>
            </div>

            <div class="login-body">

                @if($errors->any())
                <div class="alert-modern alert-danger mb-3" id="alertError">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <div>
                        <div class="fw-semibold">Login Gagal!</div>
                        <div>{{ $errors->first() }}</div>
                    </div>
                    <button type="button" class="btn-close btn-close-sm ms-auto"
                            onclick="this.parentElement.remove()"></button>
                </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input
                                type="text"
                                name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="Masukkan username"
                                value="{{ old('username') }}"
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="passwordInput"
                                class="form-control border-end-0"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                            >
                            <button type="button"
                                    class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePassword()"
                                    tabindex="-1">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                   name="remember" id="remember">
                            <label class="form-check-label small" for="remember">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login w-100" id="btnLogin">
                        <span class="btn-content">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                        </span>
                        <span class="btn-loading d-none">
                            <span class="spinner-border spinner-border-sm me-2"></span>
                            Memproses...
                        </span>
                    </button>
                </form>
            </div>

            <div class="login-footer">
                &copy; {{ date('Y') }} Koperasi SMAN 18 Surabaya — SMANDALLAS
            </div>
        </div>
    </div>

    {{-- Popup Login Berhasil --}}
    <div class="success-overlay" id="successOverlay">
        <div class="success-popup">
            <div class="check-circle">
                <i class="bi bi-check-lg"></i>
            </div>
            <h4>Login Berhasil</h4>
            <p>Login berhasil! Mengarahkan ke dashboard...</p>
            <div class="redirect-progress">
                <div class="redirect-progress-bar" id="progressBar"></div>
            </div>
            <div class="redirect-text">Mengalihkan halaman...</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon  = document.getElementById('eyeIcon');
            input.type     = input.type === 'password' ? 'text' : 'password';
            icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
        }

        // Ripple effect
        document.getElementById('btnLogin').addEventListener('click', function (e) {
            const btn    = this;
            const circle = document.createElement('span');
            const d      = Math.max(btn.clientWidth, btn.clientHeight);
            const rect   = btn.getBoundingClientRect();
            circle.classList.add('ripple');
            circle.style.width  = circle.style.height = d + 'px';
            circle.style.left   = (e.clientX - rect.left - d / 2) + 'px';
            circle.style.top    = (e.clientY - rect.top  - d / 2) + 'px';
            btn.appendChild(circle);
            setTimeout(() => circle.remove(), 700);
        });

        // Submit form — tampilkan loading & popup berhasil
        document.getElementById('loginForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const btn         = document.getElementById('btnLogin');
            const btnContent  = btn.querySelector('.btn-content');
            const btnLoading  = btn.querySelector('.btn-loading');

            // Tampilkan loading di tombol
            btnContent.classList.add('d-none');
            btnLoading.classList.remove('d-none');
            btn.disabled = true;

            const form = this;
            const data = new FormData(form);

            fetch(form.action, {
                method     : 'POST',
                body       : data,
                headers    : { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
            .then(res => {
                if (res.redirected) {
                    // Login berhasil — tampilkan popup
                    showSuccessPopup(res.url);
                } else {
                    // Login gagal — submit normal agar error muncul
                    form.submit();
                }
            })
            .catch(() => {
                form.submit();
            });
        });

        function showSuccessPopup(redirectUrl) {
            const overlay = document.getElementById('successOverlay');
            overlay.classList.add('show');

            // Redirect detik (sesuai durasi progress bar)
            setTimeout(() => {
                window.location.href = redirectUrl;
            }, 500);
        }

        // Shake animasi jika ada error
        @if($errors->any())
            document.getElementById('loginCard').classList.add('shake');
            setTimeout(() => {
                document.getElementById('loginCard').classList.remove('shake');
            }, 500);
        @endif
    </script>
</body>
</html>