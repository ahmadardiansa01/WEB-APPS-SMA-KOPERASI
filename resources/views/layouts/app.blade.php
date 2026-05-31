<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi SMAN 18 Surabaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #1e3a5f; }
        .sidebar .nav-link { color: #ffffff; border-radius: 6px; margin: 2px 8px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #2d5a9e; color: #fff; }
        .sidebar-brand { color: #fff; font-weight: 700; font-size: 1rem; padding: 1.2rem 1rem; border-bottom: 1px solid #2d5a9e; }
        .sidebar-section { color: #5b8ab5; font-size: 0.7rem; text-transform: uppercase; padding: 0.8rem 1rem 0.2rem; letter-spacing: 1px; }
        .card { border-radius: 10px; }
        .table th { font-size: 0.82rem; text-transform: uppercase; color: #6c757d; }

        /* Toast */
        .toast-container { position: fixed; top: 20px; right: 20px; z-index: 9999; }
        .toast-custom { min-width: 300px; border-radius: 12px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.15); overflow: hidden; }
        .toast-custom .toast-header { border-bottom: none; padding: 10px 14px 6px; }
        .toast-custom .toast-body   { padding: 6px 14px 12px; font-size: 14px; }
        .toast-success .toast-header { background: #e1f5ee; color: #0f6e56; }
        .toast-success .toast-body   { background: #f0faf6; color: #1a5c47; }
        .toast-error .toast-header   { background: #fcebeb; color: #a32d2d; }
        .toast-error .toast-body     { background: #fef5f5; color: #7a2020; }
        .toast-warning .toast-header { background: #faeeda; color: #854f0b; }
        .toast-warning .toast-body   { background: #fef8ee; color: #6b3e08; }
        .toast-progress { height: 3px; border-radius: 0; transition: width 3s linear; }
        .toast-success .toast-progress { background: #1D9E75; }
        .toast-error   .toast-progress { background: #E24B4A; }
        .toast-warning .toast-progress { background: #EF9F27; }

        /* Modal Logout */
        .modal-logout .modal-content {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .logout-icon-wrap {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #faeeda, #fddcaa);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.2rem;
            animation: popIn 0.4s cubic-bezier(0.34,1.56,0.64,1) both;
        }
        @keyframes popIn {
            from { transform: scale(0.5); opacity: 0; }
            to   { transform: scale(1);   opacity: 1; }
        }
        .modal.fade .modal-dialog {
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1), opacity 0.2s ease;
            transform: scale(0.85);
        }
        .modal.show .modal-dialog { transform: scale(1); }

        /* Tombol sidebar bawah */
        .btn-sidebar-bottom {
            width: 100%;
            border-radius: 8px;
            font-size: 13px;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
            font-weight: 500;
            border: none;
        }
        .btn-sidebar-profile {
            background: #2d5a9e;
            color: #ffffff;
            margin-bottom: 8px;
        }
        .btn-sidebar-profile:hover,
        .btn-sidebar-profile.active-profile {
            background: #3a6fc0;
            color: #ffffff;
        }
        .btn-sidebar-logout {
            background: #dc3545;
            color: #ffffff;
        }
        .btn-sidebar-logout:hover {
            background: #bb2d3b;
            color: #ffffff;
        }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- ══════════════ SIDEBAR ══════════════ -->
    <div class="sidebar d-flex flex-column" style="width:220px;min-width:220px;">
        <div class="sidebar-brand">
            <i class="bi bi-shop me-2"></i>Koperasi Sekolah
        </div>

        <div class="sidebar-section">Menu Utama</div>
        <nav class="nav flex-column pb-3">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>

            <div class="sidebar-section">Produk</div>
            <a href="{{ route('categories.index') }}"
               class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags me-2"></i>Kategori
            </a>
            <a href="{{ route('products.index') }}"
               class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam me-2"></i>Data Produk
            </a>

            <div class="sidebar-section">Transaksi</div>
            <a href="{{ route('transactions.create') }}"
               class="nav-link {{ request()->routeIs('transactions.create') ? 'active' : '' }}">
                <i class="bi bi-cart-plus me-2"></i>Transaksi Baru
            </a>
            <a href="{{ route('transactions.index') }}"
               class="nav-link {{ request()->routeIs('transactions.index') ? 'active' : '' }}">
                <i class="bi bi-receipt me-2"></i>Riwayat
            </a>

            <div class="sidebar-section">Laporan</div>
            <a href="{{ route('reports.index') }}"
               class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line me-2"></i>Laporan Laba
            </a>
        </nav>

        <!-- ── User Info & Tombol Bawah ── -->
        <div class="mt-auto p-3 border-top" style="border-color:#2d5a9e !important;">

            {{-- Info User --}}
            <div class="d-flex align-items-center gap-2 mb-3">
                <div style="width:36px;height:36px;background:rgba(255,255,255,0.15);
                            border-radius:50%;display:flex;align-items:center;
                            justify-content:center;font-size:16px;color:white;flex-shrink:0;">
                    <i class="bi bi-person"></i>
                </div>
                <div style="overflow:hidden;">
                    <div style="color:white;font-size:13px;font-weight:600;
                                line-height:1.2;white-space:nowrap;overflow:hidden;
                                text-overflow:ellipsis;">
                        {{ Auth::user()->name }}
                    </div>
                    <div style="color:#5b8ab5;font-size:11px;">
                        {{ ucfirst(Auth::user()->role) }}
                    </div>
                </div>
            </div>

            {{-- Tombol Ubah Password — Biru Solid --}}
            <a href="{{ route('profile') }}"
               class="btn-sidebar-bottom btn-sidebar-profile
                      {{ request()->routeIs('profile') ? 'active-profile' : '' }}">
                <i class="bi bi-person-gear"></i>
                <span>Ubah Password</span>
            </a>

            {{-- Tombol Logout — Merah Solid --}}
            <button type="button"
                    onclick="konfirmasiLogout()"
                    class="btn-sidebar-bottom btn-sidebar-logout">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>

            {{-- Form logout hidden --}}
            <form action="{{ route('logout') }}" method="POST" id="logoutForm">
                @csrf
            </form>
        </div>
    </div>

    <!-- ══════════════ MAIN CONTENT ══════════════ -->
    <div class="flex-grow-1">
        <nav class="navbar navbar-light bg-white border-bottom px-4" style="height:56px;">
            <span class="navbar-brand mb-0 h6 text-muted">
                <i class="bi bi-building me-1"></i>SMA Negeri 18 Surabaya
            </span>
        </nav>
        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<!-- ══════════════ MODAL KONFIRMASI LOGOUT ══════════════ -->
<div class="modal fade modal-logout" id="modalLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:380px;">
        <div class="modal-content">
            <div class="modal-body text-center p-4">

                <div class="logout-icon-wrap">
                    <i class="bi bi-box-arrow-left fs-2 text-warning"></i>
                </div>

                <h5 class="fw-bold mb-1">Keluar dari Sistem?</h5>
                <p class="text-muted small mb-4">
                    Kamu akan keluar dari akun
                    <strong>{{ Auth::user()->name }}</strong>.<br>
                    Pastikan semua data sudah tersimpan.
                </p>

                <div class="d-flex gap-2">
                    <button type="button"
                            class="btn btn-outline-secondary w-50 rounded-3 fw-semibold"
                            data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Batal
                    </button>
                    <button type="button"
                            class="btn btn-danger w-50 rounded-3 fw-semibold"
                            id="btnLogoutConfirm"
                            onclick="prosesLogout()">
                        <span class="btn-text">
                            <i class="bi bi-box-arrow-left me-1"></i>Ya, Logout
                        </span>
                        <span class="btn-loading d-none">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Keluar...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ══════════════ TOAST NOTIFICATION ══════════════ -->
<div class="toast-container">

    @if(session('success'))
    <div class="toast toast-custom toast-success show" role="alert" id="toastSuccess">
        <div class="toast-header">
            <i class="bi bi-check-circle-fill me-2"></i>
            <strong class="me-auto">Berhasil</strong>
            <button type="button" class="btn-close btn-close-sm"
                    onclick="closeToast('toastSuccess')"></button>
        </div>
        <div class="toast-body">{{ session('success') }}</div>
        <div class="toast-progress" id="progressSuccess" style="width:100%"></div>
    </div>
    @endif

    @if(session('error'))
    <div class="toast toast-custom toast-error show" role="alert" id="toastError">
        <div class="toast-header">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <strong class="me-auto">Gagal</strong>
            <button type="button" class="btn-close btn-close-sm"
                    onclick="closeToast('toastError')"></button>
        </div>
        <div class="toast-body">{{ session('error') }}</div>
        <div class="toast-progress" id="progressError" style="width:100%"></div>
    </div>
    @endif

    @if(session('warning'))
    <div class="toast toast-custom toast-warning show" role="alert" id="toastWarning">
        <div class="toast-header">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong class="me-auto">Perhatian</strong>
            <button type="button" class="btn-close btn-close-sm"
                    onclick="closeToast('toastWarning')"></button>
        </div>
        <div class="toast-body">{{ session('warning') }}</div>
        <div class="toast-progress" id="progressWarning" style="width:100%"></div>
    </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>

    // ── Modal Logout ───────────────────────────────────────────
    function konfirmasiLogout() {
        const modal = new bootstrap.Modal(document.getElementById('modalLogout'));
        modal.show();
    }

    function prosesLogout() {
        const btn     = document.getElementById('btnLogoutConfirm');
        const text    = btn.querySelector('.btn-text');
        const loading = btn.querySelector('.btn-loading');
        text.classList.add('d-none');
        loading.classList.remove('d-none');
        btn.disabled = true;
        setTimeout(() => {
            document.getElementById('logoutForm').submit();
        }, 600);
    }

    // ── Toast ──────────────────────────────────────────────────
    function startToast(toastId, progressId) {
        const toast    = document.getElementById(toastId);
        const progress = document.getElementById(progressId);
        if (!toast) return;
        setTimeout(() => { if (progress) progress.style.width = '0%'; }, 100);
        setTimeout(() => { closeToast(toastId); }, 3200);
    }

    function closeToast(toastId) {
        const toast = document.getElementById(toastId);
        if (toast) {
            toast.style.opacity    = '0';
            toast.style.transition = 'opacity 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }
    }

    @if(session('success'))  startToast('toastSuccess',  'progressSuccess');  @endif
    @if(session('error'))    startToast('toastError',    'progressError');    @endif
    @if(session('warning'))  startToast('toastWarning',  'progressWarning');  @endif

</script>
@stack('scripts')
</body>
</html>