@extends('layouts.admin')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #577BB8 0%, #6687C4 15%, #7B90CB 30%, #92A0D6 45%, #A0B0DB 60%, #B8C1E4 75%, #C4CEE7 85%, #E8ECF3 95%, #FFFFFF 100%) !important;
        background-attachment: fixed;
    }

    .content-section {
        padding: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 2.5rem;
        font-weight: 800;
        color: #2d3748;
        margin-bottom: 5px;
        letter-spacing: -0.5px;
    }

    .page-header p {
        font-size: 1rem;
        color: #718096;
        margin: 0;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 35px;
        align-items: start;
    }

    .profile-sidebar {
        position: sticky;
        top: 100px;
    }

    .profile-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .profile-card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100px;
        position: relative;
    }

    .profile-card-avatar {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 3rem;
        box-shadow: 0 10px 35px rgba(102, 126, 234, 0.3);
        position: absolute;
        left: 50%;
        top: 30px;
        transform: translateX(-50%);
        overflow: hidden;
        border: 5px solid white;
    }

    .profile-card-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-edit-overlay {
        position: absolute;
        bottom: -5px;
        right: -5px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        border: 4px solid white;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .avatar-edit-overlay:hover {
        transform: scale(1.15);
    }

    .profile-card-content {
        padding: 90px 30px 30px;
        text-align: center;
    }

    .profile-name {
        font-size: 1.6rem;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 5px;
    }

    .profile-email {
        font-size: 0.95rem;
        color: #718096;
        margin-bottom: 20px;
    }

    .profile-role {
        display: inline-block;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 30px;
    }

    .profile-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 25px 0;
    }

    .profile-info {
        text-align: left;
    }

    .info-item {
        margin-bottom: 20px;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #a0aec0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .info-value {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a202c;
        word-break: break-word;
    }

    .forms-column {
        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 30px;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .form-card:hover {
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.12);
    }

    .form-card-header {
        padding: 20px 30px;
        border-radius: 20px 20px 0 0;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .form-card-header.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .form-card-header.danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .form-card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        font-weight: 800;
        color: #1a202c;
        margin-bottom: 10px;
        font-size: 1.05rem;
    }

    .form-label .required {
        color: #e53e3e;
        margin-left: 3px;
    }

    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 500;
        font-family: inherit;
        transition: all 0.3s ease;
        background: white;
        color: #2d3748;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .form-input::placeholder {
        color: #cbd5e0;
    }

    textarea.form-input {
        resize: vertical;
        min-height: 120px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
    }

    .form-row.full {
        grid-template-columns: 1fr;
    }

    .password-group {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 40px;
        background: none;
        border: none;
        color: #718096;
        cursor: pointer;
        font-size: 1.1rem;
        transition: color 0.3s ease;
    }

    .password-toggle:hover {
        color: #667eea;
    }

    .form-input.with-toggle {
        padding-right: 45px;
    }

    .error-message {
        color: #e53e3e;
        font-size: 0.85rem;
        margin-top: 6px;
        display: block;
    }

    .strength-meter {
        margin-top: 15px;
        padding: 15px;
        background: #f7fafc;
        border-radius: 10px;
        border-left: 4px solid #667eea;
    }

    .strength-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .strength-bar {
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 10px;
    }

    .strength-bar-fill {
        height: 100%;
        width: 0%;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .strength-requirements {
        font-size: 0.85rem;
        color: #718096;
    }

    .strength-requirements ul {
        margin: 8px 0 0 0;
        padding-left: 20px;
    }

    .strength-requirements li {
        margin-bottom: 4px;
    }

    .form-button {
        padding: 12px 32px;
        font-size: 1rem;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .form-button.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .form-button.primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
    }

    .form-button.danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .form-button.danger:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(245, 87, 108, 0.3);
    }

    .form-button.secondary {
        background: #e2e8f0;
        color: #2d3748;
    }

    .form-button.secondary:hover {
        background: #cbd5e0;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
        border-left: 5px solid;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .alert-success {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
        border-color: #10b981;
        color: #065f46;
    }

    .alert-danger {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(239, 68, 68, 0.05));
        border-color: #ef4444;
        color: #7f1d1d;
    }

    .alert-close {
        background: none;
        border: none;
        color: inherit;
        cursor: pointer;
        font-size: 1.2rem;
        opacity: 0.7;
        transition: opacity 0.3s ease;
    }

    .alert-close:hover {
        opacity: 1;
    }

    .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 25px 30px;
        border-radius: 20px 20px 0 0;
    }

    .modal-header .modal-title {
        font-weight: 700;
        font-size: 1.1rem;
    }

    .modal-body {
        padding: 30px;
    }

    .modal-footer {
        padding: 20px 30px;
        border-top: 1px solid #e2e8f0;
        gap: 10px;
    }

    @media (max-width: 1024px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            position: relative;
            top: auto;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .forms-column {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .content-section {
            padding: 20px;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .profile-card-content {
            padding: 80px 20px 20px;
        }

        .form-card-body {
            padding: 20px;
        }

        .profile-layout {
            gap: 20px;
        }

        .forms-column {
            gap: 20px;
        }
    }
</style>

<div class="content-section">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Manajemen Profil</h1>
        <p>Kelola informasi pribadi dan keamanan akun Anda</p>
    </div>

    <!-- Alerts -->
    @if(session('success'))
    <div class="alert alert-success">
        <div>
            <strong><i class="fas fa-check-circle me-2"></i>Berhasil!</strong>
            {{ session('success') }}
        </div>
        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">×</button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <div>
            <strong><i class="fas fa-exclamation-circle me-2"></i>Terjadi Kesalahan!</strong>
            <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="alert-close" data-bs-dismiss="alert" aria-label="Close">×</button>
    </div>
    @endif

    <!-- Main Layout -->
    <div class="profile-layout">
        <!-- Profile Sidebar -->
        <div class="profile-sidebar">
            <div class="profile-card">
                <div class="profile-card-header"></div>
                <div class="profile-card-content">
                    <div class="profile-card-avatar">
                        @if($admin->avatar)
                            <img src="{{ asset('storage/avatars/' . $admin->avatar) }}" alt="Avatar">
                        @else
                            {{ strtoupper(substr($admin->name, 0, 2)) }}
                        @endif
                        <button type="button" class="avatar-edit-overlay" data-bs-toggle="modal" data-bs-target="#avatarModal">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>

                    <div class="profile-name">{{ $admin->name }}</div>
                    <div class="profile-email">{{ $admin->email }}</div>
                    <div class="profile-role">
                        <i class="fas fa-user-tie me-1"></i>{{ ucfirst($admin->role ?? 'User') }}
                    </div>

                    <div class="profile-divider"></div>

                    <div class="profile-info">
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $admin->email }}</div>
                        </div>
                        @if($admin->phone)
                        <div class="info-item">
                            <div class="info-label">Nomor Telepon</div>
                            <div class="info-value">{{ $admin->phone }}</div>
                        </div>
                        @endif
                        @if($admin->address)
                        <div class="info-item">
                            <div class="info-label">Alamat</div>
                            <div class="info-value">{{ $admin->address }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Forms Column -->
        <div class="forms-column">
            <!-- Update Profile Form -->
            <div class="form-card">
                <div class="form-card-header primary">
                    <i class="fas fa-user-edit me-2"></i>Update Profil
                </div>
                <div class="form-card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Nama Lengkap
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-input @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name', $admin->name) }}"
                                    placeholder="Masukkan nama lengkap Anda"
                                    required
                                >
                                @error('name')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">
                                    Email
                                    <span class="required">*</span>
                                </label>
                                <input 
                                    type="email" 
                                    class="form-input @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email', $admin->email) }}"
                                    placeholder="Masukkan email Anda"
                                    required
                                >
                                @error('email')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row full">
                            <div class="form-group">
                                <label class="form-label">Nomor Telepon</label>
                                <input 
                                    type="text" 
                                    class="form-input @error('phone') is-invalid @enderror" 
                                    id="phone" 
                                    name="phone" 
                                    value="{{ old('phone', $admin->phone) }}"
                                    placeholder="+62 812 3456 7890"
                                >
                                @error('phone')
                                    <span class="error-message">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea 
                                class="form-input @error('address') is-invalid @enderror" 
                                id="address" 
                                name="address" 
                                placeholder="Masukkan alamat lengkap Anda">{{ old('address', $admin->address) }}</textarea>
                            @error('address')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="form-button primary">
                            <i class="fas fa-save"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password Form -->
            <div class="form-card">
                <div class="form-card-header danger">
                    <i class="fas fa-lock me-2"></i>Ubah Password
                </div>
                <div class="form-card-body">
                    <form action="{{ route('admin.profile.password') }}" method="POST" id="passwordForm">
                        @csrf

                        <div class="form-group password-group">
                            <label class="form-label">
                                Password Saat Ini
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="password" 
                                class="form-input with-toggle @error('current_password') is-invalid @enderror" 
                                id="current_password" 
                                name="current_password" 
                                placeholder="Masukkan password saat ini"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('current_password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                            @error('current_password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group password-group">
                            <label class="form-label">
                                Password Baru
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="password" 
                                class="form-input with-toggle @error('new_password') is-invalid @enderror" 
                                id="new_password" 
                                name="new_password" 
                                placeholder="Masukkan password baru"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('new_password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                            @error('new_password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror

                            <!-- Password Strength Meter -->
                            <div class="strength-meter">
                                <div class="strength-label">
                                    <span>Kekuatan Password:</span>
                                    <span id="strengthLabel" style="font-weight: 600; font-size: 0.9rem;">-</span>
                                </div>
                                <div class="strength-bar">
                                    <div id="strengthBar" class="strength-bar-fill"></div>
                                </div>
                                <div class="strength-requirements">
                                    <strong style="display: block; margin-bottom: 6px;">Password harus memiliki:</strong>
                                    <ul>
                                        <li>✓ Minimal 8 karakter</li>
                                        <li>✓ Kombinasi huruf besar dan kecil</li>
                                        <li>✓ Minimal 1 angka</li>
                                        <li>✓ Minimal 1 karakter khusus (!@#$%^&*)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="form-group password-group">
                            <label class="form-label">
                                Konfirmasi Password
                                <span class="required">*</span>
                            </label>
                            <input 
                                type="password" 
                                class="form-input with-toggle" 
                                id="new_password_confirmation" 
                                name="new_password_confirmation" 
                                placeholder="Konfirmasi password baru"
                                required
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('new_password_confirmation', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>

                        <button type="submit" class="form-button danger">
                            <i class="fas fa-key"></i>Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Avatar Modal -->
<div class="modal fade" id="avatarModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-camera me-2"></i>Ganti Foto Profil
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                @csrf
                <div class="modal-body">
                    <div id="avatarPreviewContainer" style="text-align: center; margin-bottom: 20px; display: none;">
                        <img id="avatarPreview" src="" alt="Preview" style="max-width: 100%; max-height: 300px; border-radius: 15px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pilih Foto Profil</label>
                        <input 
                            type="file" 
                            class="form-input" 
                            id="avatar" 
                            name="avatar" 
                            accept="image/jpeg,image/png,image/jpg"
                            required
                        >
                        <small style="color: #718096; display: block; margin-top: 8px;">
                            <i class="fas fa-info-circle me-1"></i>Format: JPG, JPEG, PNG | Ukuran maksimal: 2MB
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="form-button secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="form-button primary">
                        <i class="fas fa-upload"></i>Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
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

function checkPasswordStrength(password) {
    let strength = 0;
    const strengthBar = document.getElementById('strengthBar');
    const strengthLabel = document.getElementById('strengthLabel');

    if (password.length >= 8) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[!@#$%^&*]/.test(password)) strength++;

    const states = [
        { width: '0%', color: '#cbd5e0', label: '-' },
        { width: '25%', color: '#f56565', label: 'Lemah' },
        { width: '50%', color: '#ed8936', label: 'Sedang' },
        { width: '75%', color: '#ecc94b', label: 'Kuat' },
        { width: '100%', color: '#48bb78', label: 'Sangat Kuat' }
    ];

    const state = states[strength];
    strengthBar.style.width = state.width;
    strengthBar.style.backgroundColor = state.color;
    strengthLabel.textContent = state.label;
    strengthLabel.style.color = state.color;
}

function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
            document.getElementById('avatarPreviewContainer').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Event Listeners
document.getElementById('password')?.addEventListener('input', function() {
    checkPasswordStrength(this.value);
});

document.getElementById('avatar')?.addEventListener('change', function() {
    previewAvatar(this);
});

document.getElementById('profileForm')?.addEventListener('submit', function(e) {
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();

    if (!name || !email) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Nama dan Email harus diisi.', type: 'warning' });
    }
});

document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
    const currentPassword = document.getElementById('current_password').value;
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;

    if (!currentPassword || !password || !confirmation) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Semua field password harus diisi.', type: 'warning' });
        return;
    }

    if (password !== confirmation) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password dan konfirmasi password tidak cocok.', type: 'warning' });
        return;
    }

    if (password.length < 8) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password minimal 8 karakter.', type: 'warning' });
        return;
    }

    if (!/[a-z]/.test(password) || !/[A-Z]/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki kombinasi huruf besar dan kecil.', type: 'warning' });
        return;
    }

    if (!/\d/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki minimal 1 angka.', type: 'warning' });
        return;
    }

    if (!/[!@#$%^&*]/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki minimal 1 karakter khusus (!@#$%^&*).', type: 'warning' });
        return;
    }
});
</script>
@endsection
