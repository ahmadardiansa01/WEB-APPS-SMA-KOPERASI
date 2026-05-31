@extends('layouts.app')

@section('content')
<h5 class="fw-bold mb-4">Profil Saya</h5>

<div class="row g-4">

    {{-- ══ Kartu Info Profil ══ --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div style="width:90px;height:90px;
                            background:linear-gradient(135deg,#1e3a5f,#2d5a9e);
                            border-radius:50%;display:flex;align-items:center;
                            justify-content:center;margin:0 auto 1.2rem;
                            box-shadow:0 4px 16px rgba(30,58,95,0.3);">
                    <i class="bi bi-person-fill text-white" style="font-size:40px;"></i>
                </div>

                <h5 class="fw-bold mb-1">{{ Auth::user()->name }}</h5>
                <div class="text-muted small mb-2">{{ Auth::user()->username }}</div>
                <span class="badge mb-3"
                      style="background:#e6f1fb;color:#1e3a5f;font-size:12px;
                             padding:5px 14px;border-radius:20px;">
                    {{ ucfirst(Auth::user()->role) }}
                </span>

                <hr>

                <div class="text-start">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:36px;height:36px;background:#e6f1fb;
                                    border-radius:8px;display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;">
                            <i class="bi bi-person text-primary"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;" class="text-muted">Nama Lengkap</div>
                            <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:36px;height:36px;background:#e1f5ee;
                                    border-radius:8px;display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;">
                            <i class="bi bi-at" style="color:#0f6e56;font-size:18px;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;" class="text-muted">Username</div>
                            <div class="fw-semibold small">{{ Auth::user()->username }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:36px;height:36px;background:#faeeda;
                                    border-radius:8px;display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;">
                            <i class="bi bi-shield-check text-warning"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;" class="text-muted">Role</div>
                            <div class="fw-semibold small">{{ ucfirst(Auth::user()->role) }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:36px;height:36px;background:#f0e6fb;
                                    border-radius:8px;display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;">
                            <i class="bi bi-calendar" style="color:#7F77DD;"></i>
                        </div>
                        <div>
                            <div style="font-size:11px;" class="text-muted">Bergabung</div>
                            <div class="fw-semibold small">
                                {{ Auth::user()->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">

        {{-- ══ Form Ubah Nama & Username ══ --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3 px-4">
                <div class="fw-semibold">
                    <i class="bi bi-person-gear me-1 text-primary"></i>Ubah Nama & Username
                </div>
                <div class="text-muted small">Perbarui identitas akun kamu</div>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input
                                type="text"
                                name="name"
                                class="form-control border-start-0
                                       @error('name') is-invalid @enderror"
                                value="{{ old('name', Auth::user()->name) }}"
                                placeholder="Masukkan nama lengkap"
                            >
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Username --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-at text-muted"></i>
                            </span>
                            <input
                                type="text"
                                name="username"
                                class="form-control border-start-0
                                       @error('username') is-invalid @enderror"
                                value="{{ old('username', Auth::user()->username) }}"
                                placeholder="Masukkan username baru"
                            >
                        </div>
                        @error('username')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                        <div class="text-muted small mt-1">
                            <i class="bi bi-info-circle me-1"></i>
                            Username digunakan untuk login ke sistem
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold px-4">
                        <i class="bi bi-check-circle me-1"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>

        {{-- ══ Form Ubah Password ══ --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 pt-3 px-4">
                <div class="fw-semibold">
                    <i class="bi bi-lock me-1 text-warning"></i>Ubah Password
                </div>
                <div class="text-muted small">Pastikan password baru minimal 6 karakter</div>
            </div>
            <div class="card-body px-4 pb-4">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf

                    {{-- Password Lama --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Lama</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input
                                type="password"
                                name="current_password"
                                id="currentPassword"
                                class="form-control border-start-0 border-end-0
                                       @error('current_password') is-invalid @enderror"
                                placeholder="Masukkan password lama"
                            >
                            <button type="button"
                                    class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePass('currentPassword','eyeCurrent')"
                                    tabindex="-1">
                                <i class="bi bi-eye" id="eyeCurrent"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-key text-muted"></i>
                            </span>
                            <input
                                type="password"
                                name="new_password"
                                id="newPassword"
                                class="form-control border-start-0 border-end-0
                                       @error('new_password') is-invalid @enderror"
                                placeholder="Masukkan password baru"
                                oninput="checkStrength(this.value)"
                            >
                            <button type="button"
                                    class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePass('newPassword','eyeNew')"
                                    tabindex="-1">
                                <i class="bi bi-eye" id="eyeNew"></i>
                            </button>
                        </div>

                        {{-- Indikator kekuatan password --}}
                        <div class="mt-2">
                            <div class="d-flex gap-1 mb-1">
                                <div class="flex-grow-1 rounded" id="bar1"
                                     style="height:4px;background:#e0e0e0;transition:background 0.3s;"></div>
                                <div class="flex-grow-1 rounded" id="bar2"
                                     style="height:4px;background:#e0e0e0;transition:background 0.3s;"></div>
                                <div class="flex-grow-1 rounded" id="bar3"
                                     style="height:4px;background:#e0e0e0;transition:background 0.3s;"></div>
                                <div class="flex-grow-1 rounded" id="bar4"
                                     style="height:4px;background:#e0e0e0;transition:background 0.3s;"></div>
                            </div>
                            <div style="font-size:11px;" id="strengthText" class="text-muted"></div>
                        </div>

                        @error('new_password')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-key-fill text-muted"></i>
                            </span>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                id="confirmPassword"
                                class="form-control border-start-0 border-end-0"
                                placeholder="Ulangi password baru"
                                oninput="checkMatch()"
                            >
                            <button type="button"
                                    class="btn btn-outline-secondary border-start-0"
                                    onclick="togglePass('confirmPassword','eyeConfirm')"
                                    tabindex="-1">
                                <i class="bi bi-eye" id="eyeConfirm"></i>
                            </button>
                        </div>
                        <div style="font-size:11px;" id="matchText" class="mt-1"></div>
                        @error('new_password_confirmation')
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-shield-lock me-1"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>

        {{-- Tips Keamanan --}}
        <div class="card border-0 shadow-sm"
             style="background:linear-gradient(135deg,#1e3a5f,#2d5a9e);color:white;">
            <div class="card-body p-3">
                <div class="fw-semibold small mb-2">
                    <i class="bi bi-shield-check me-1"></i>Tips Keamanan
                </div>
                <div style="font-size:12px;opacity:0.85;line-height:1.8;">
                    ✅ Gunakan minimal 8 karakter<br>
                    ✅ Kombinasi huruf besar, kecil, dan angka<br>
                    ✅ Tambahkan karakter spesial (!@#$%)<br>
                    ❌ Jangan gunakan tanggal lahir atau nama
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        input.type     = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    }

    function checkStrength(val) {
        let score = 0;
        if (val.length >= 6)                         score++;
        if (val.length >= 10)                        score++;
        if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val))               score++;

        const config = [
            { color: '#e0e0e0', label: '' },
            { color: '#E24B4A', label: '🔴 Lemah' },
            { color: '#EF9F27', label: '🟡 Cukup' },
            { color: '#378ADD', label: '🔵 Kuat' },
            { color: '#1D9E75', label: '🟢 Sangat Kuat' },
        ];

        ['bar1','bar2','bar3','bar4'].forEach((id, i) => {
            document.getElementById(id).style.background =
                i < score ? config[score].color : '#e0e0e0';
        });

        document.getElementById('strengthText').textContent =
            val.length > 0 ? config[score].label : '';
    }

    function checkMatch() {
        const newPass  = document.getElementById('newPassword').value;
        const confPass = document.getElementById('confirmPassword').value;
        const text     = document.getElementById('matchText');

        if (confPass.length === 0) { text.textContent = ''; return; }

        text.innerHTML = newPass === confPass
            ? '<span class="text-success"><i class="bi bi-check-circle me-1"></i>Password cocok</span>'
            : '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>Password tidak cocok</span>';
    }
</script>
@endpush