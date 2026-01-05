@extends('layouts.admin')

@section('title', 'Pengaturan Keamanan')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Pengaturan Keamanan</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Keamanan</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Password Settings Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Pengaturan Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Current Password -->
                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-bold">Password Saat Ini</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- New Password -->
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-bold">Password Baru</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 8 karakter, kombinasi huruf dan angka</small>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label fw-bold">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Tips Keamanan:</strong> Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol untuk password yang lebih kuat.
                        </div>

                        <hr class="my-4">

                        <!-- Save Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Session Management Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-user-clock me-2"></i>Manajemen Sesi</h5>
                </div>
                <div class="card-body">
                    <!-- Session Timeout -->
                    <div class="mb-3">
                        <label for="session_timeout" class="form-label fw-bold">Waktu Timeout Sesi</label>
                        <select class="form-select" id="session_timeout" name="session_timeout">
                            <option value="15">15 menit</option>
                            <option value="30" selected>30 menit</option>
                            <option value="60">1 jam</option>
                            <option value="120">2 jam</option>
                            <option value="0">Tidak ada timeout</option>
                        </select>
                        <small class="text-muted">Waktu inaktif sebelum sistem otomatis logout</small>
                    </div>

                    <!-- Active Sessions -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Sesi Aktif</label>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Perangkat</th>
                                        <th>IP Address</th>
                                        <th>Login Terakhir</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-desktop text-primary me-2"></i>Windows PC</td>
                                        <td>192.168.1.100</td>
                                        <td>Sekarang (Sesi ini)</td>
                                        <td><span class="badge bg-success">Aktif</span></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-mobile-alt text-info me-2"></i>Mobile Browser</td>
                                        <td>192.168.1.105</td>
                                        <td>2 jam yang lalu</td>
                                        <td><button class="btn btn-sm btn-danger">Putuskan</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Logout All Devices -->
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">Logout dari Semua Perangkat</h6>
                            <small class="text-muted">Akan logout dari semua perangkat kecuali perangkat ini</small>
                        </div>
                        <button class="btn btn-outline-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout Semua
                        </button>
                    </div>
                </div>
            </div>

            <!-- Two-Factor Authentication Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Autentikasi Dua Faktor</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1">Status 2FA</h6>
                            <small class="text-muted">Tambahan keamanan untuk akun Anda</small>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="enable_2fa" style="width: 50px; height: 25px;">
                            <label class="form-check-label ms-2" for="enable_2fa"></label>
                        </div>
                    </div>

                    <div class="alert alert-warning" id="2fa_disabled" style="display: block;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Peringatan:</strong> Autentikasi dua faktor belum diaktifkan. Aktifkan untuk keamanan ekstra.
                    </div>

                    <div id="2fa_setup" style="display: none;">
                        <p>Scan QR code berikut dengan aplikasi authenticator (Google Authenticator, Authy, dll):</p>
                        <div class="text-center mb-3">
                            <img src="https://via.placeholder.com/200x200?text=QR+Code" alt="QR Code" class="img-fluid" style="max-width: 200px;">
                        </div>
                        <div class="mb-3">
                            <label for="2fa_code" class="form-label">Kode Verifikasi</label>
                            <input type="text" class="form-control" id="2fa_code" placeholder="Masukkan 6 digit kode">
                        </div>
                        <button class="btn btn-primary">Verifikasi & Aktifkan</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Tips Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips Keamanan</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Password Kuat:</strong> Gunakan minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Ganti Berkala:</strong> Update password setiap 3 bulan.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Jangan Berbagi:</strong> Jangan pernah membagikan password kepada siapapun.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Aktifkan 2FA:</strong> Tambahan lapisan keamanan untuk akun Anda.
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Logout Saat Selesai:</strong> Selalu logout saat selesai menggunakan aplikasi.
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-link me-2"></i>Pengaturan Lainnya</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.settings.general') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog text-primary me-2"></i>Umum
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.settings.notifications') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell text-warning me-2"></i>Notifikasi
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.activity.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-history text-info me-2"></i>Log Aktivitas
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border: none;
        border-radius: 10px;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.5rem;
    }
    
    .form-check-input:checked {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #20c997 0%, #28a745 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
</style>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

document.getElementById('enable_2fa').addEventListener('change', function() {
    const setup = document.getElementById('2fa_setup');
    const disabled = document.getElementById('2fa_disabled');
    
    if (this.checked) {
        setup.style.display = 'block';
        disabled.style.display = 'none';
    } else {
        setup.style.display = 'none';
        disabled.style.display = 'block';
    }
});
</script>
@endsection
