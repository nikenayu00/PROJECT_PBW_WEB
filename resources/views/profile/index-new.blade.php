@extends('layouts.admin')

@section('content')
<style>
    .profile-wrapper {
        padding: 20px 0;
    }
    
    .profile-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
        border-radius: 20px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        border-left: 6px solid #667eea;
    }
    
    .profile-header h3 {
        font-size: 2.2rem;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    
    .profile-header p {
        font-size: 1rem;
        color: #718096;
        margin: 0;
    }
    
    .profile-card {
        position: sticky;
        top: 120px;
        height: fit-content;
    }
    
    .form-card {
        margin-bottom: 2rem;
    }
    
    .form-card:last-child {
        margin-bottom: 0;
    }
    
    .card {
        border: none !important;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%) !important;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(87, 123, 184, 0.12) !important;
    }
    
    .card-header {
        border: none !important;
        border-radius: 18px 18px 0 0 !important;
        padding: 1.75rem !important;
    }
    
    .card-body {
        padding: 2rem !important;
    }
    
    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
    }
    
    .form-control, textarea.form-control {
        border: 2px solid #e0e7ff !important;
        border-radius: 12px;
        padding: 0.75rem 1rem !important;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        height: 45px;
    }
    
    textarea.form-control {
        height: auto !important;
        resize: vertical;
    }
    
    .form-control:focus {
        border-color: #667eea !important;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1) !important;
    }
    
    .btn-primary-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-primary-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-danger-gradient {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-danger-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245, 87, 108, 0.4);
        color: white;
    }
    
    .avatar-section {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .avatar-wrapper {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 2.5rem;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.4);
        position: relative;
        overflow: hidden;
        margin: 0 auto 1rem;
    }
    
    .avatar-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-edit-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: 4px solid white;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }
    
    .avatar-edit-btn:hover {
        transform: scale(1.1);
    }
    
    .info-section {
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    .info-item {
        margin-bottom: 1rem;
    }
    
    .info-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #a0aec0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.4rem;
    }
    
    .info-value {
        font-weight: 600;
        color: #2d3748;
        word-break: break-word;
    }
    
    .badge-role {
        display: inline-block;
        padding: 0.6rem 1.2rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        margin: 1rem 0;
    }
    
    @media (max-width: 991.98px) {
        .profile-card {
            position: relative;
            top: auto;
        }
        
        .profile-header {
            padding: 1.5rem;
        }
        
        .profile-header h3 {
            font-size: 1.75rem;
        }
    }
    
    @media (max-width: 767.98px) {
        .profile-header h3 {
            font-size: 1.5rem;
        }
        
        .card-body {
            padding: 1.5rem !important;
        }
    }
</style>

<div class="profile-wrapper">
    <div class="profile-header">
        <h3>Manajemen Profil</h3>
        <p>Kelola informasi pribadi dan keamanan akun Anda</p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 15px; border-left: 5px solid #20c997; background: linear-gradient(135deg, rgba(32, 201, 151, 0.1) 0%, rgba(32, 201, 151, 0.05) 100%); margin-bottom: 2rem;">
        <strong><i class="fas fa-check-circle me-2"></i>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 15px; border-left: 5px solid #dc3545; background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(220, 53, 69, 0.05) 100%); margin-bottom: 2rem;">
        <strong><i class="fas fa-exclamation-circle me-2"></i>Terjadi Kesalahan!</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">
        <!-- Sidebar Profile Card -->
        <div class="col-lg-3">
            <div class="card profile-card">
                <div class="card-body">
                    <div class="avatar-section">
                        <div class="avatar-wrapper">
                            @if($admin->avatar)
                                <img src="{{ asset('storage/avatars/' . $admin->avatar) }}" alt="Avatar">
                            @else
                                {{ strtoupper(substr($admin->name, 0, 2)) }}
                            @endif
                        </div>
                        <button type="button" class="avatar-edit-btn" data-bs-toggle="modal" data-bs-target="#avatarModal" title="Ganti Foto Profil">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>

                    <h5 style="font-size: 1.25rem; font-weight: 700; color: #2d3748; margin-bottom: 0.5rem;">{{ $admin->name }}</h5>
                    <p style="font-size: 0.9rem; color: #718096; margin-bottom: 1.5rem;">{{ $admin->email }}</p>

                    <div class="badge-role">
                        <i class="fas fa-user-tie me-2"></i>{{ ucfirst($admin->role ?? 'User') }}
                    </div>

                    <div class="info-section">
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
        <div class="col-lg-9">
            <!-- Update Profile Form -->
            <div class="card form-card">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0" style="color: white; font-weight: 700;">
                        <i class="fas fa-user-edit me-2"></i>Update Profil
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $admin->name) }}" placeholder="Masukkan nama lengkap">
                                    @error('name')
                                        <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $admin->email) }}" placeholder="Masukkan email">
                                    @error('email')
                                        <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $admin->phone) }}" placeholder="+62 ...">
                                    @error('phone')
                                        <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="4" placeholder="Masukkan alamat lengkap ...">{{ old('address', $admin->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-gradient">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Change Password Form -->
            <div class="card form-card">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5 class="mb-0" style="color: white; font-weight: 700;">
                        <i class="fas fa-lock me-2"></i>Ubah Password
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.password') }}" method="POST" id="passwordForm">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                            <div class="input-group" style="height: 45px;">
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" placeholder="Masukkan password saat ini" style="border-radius: 12px 0 0 12px; border: 2px solid #e0e7ff;">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('current_password', this)" style="border-radius: 0 12px 12px 0; border: 2px solid #e0e7ff; margin-left: -2px; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group" style="height: 45px;">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password baru" style="border-radius: 12px 0 0 12px; border: 2px solid #e0e7ff;">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password', this)" style="border-radius: 0 12px 12px 0; border: 2px solid #e0e7ff; margin-left: -2px; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback" style="display: block; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror

                            <!-- Password Strength Meter -->
                            <div class="mt-3">
                                <div class="d-flex align-items-center mb-2">
                                    <small style="font-weight: 600; color: #2d3748; font-size: 0.9rem;">Kekuatan Password:</small>
                                    <span id="strengthLabel" class="ms-2" style="font-weight: 600; font-size: 0.85rem; color: #a0aec0;">-</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 10px; background: #e0e7ff; margin-bottom: 1rem;">
                                    <div id="strengthBar" class="progress-bar" style="width: 0%; border-radius: 10px; transition: all 0.3s ease;"></div>
                                </div>
                                <div style="background: #f7fafc; padding: 1rem; border-radius: 10px; border-left: 4px solid #667eea;">
                                    <small style="color: #2d3748; font-weight: 600; display: block; margin-bottom: 0.5rem;">Password harus memiliki:</small>
                                    <ul style="margin: 0; padding-left: 1.25rem; color: #718096; font-size: 0.9rem;">
                                        <li>Minimal 8 karakter</li>
                                        <li>Kombinasi huruf besar dan kecil</li>
                                        <li>Minimal 1 angka</li>
                                        <li>Minimal 1 karakter khusus (!@#$%^&*)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group" style="height: 45px;">
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password baru" style="border-radius: 12px 0 0 12px; border: 2px solid #e0e7ff;">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirmation', this)" style="border-radius: 0 12px 12px 0; border: 2px solid #e0e7ff; margin-left: -2px; background: white;">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger-gradient">
                            <i class="fas fa-key me-2"></i>Ubah Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Avatar Modal -->
    <div class="modal fade" id="avatarModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 12px 48px rgba(87, 123, 184, 0.2);">
                <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 20px 20px 0 0; border: none; padding: 1.75rem;">
                    <h5 class="modal-title" style="color: white; font-weight: 700; font-size: 1.1rem;">
                        <i class="fas fa-camera me-2"></i>Ganti Foto Profil
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.profile.avatar') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                    @csrf
                    <div class="modal-body" style="padding: 2rem;">
                        <div id="avatarPreviewContainer" style="text-align: center; margin-bottom: 1.5rem; display: none;">
                            <img id="avatarPreview" src="" alt="Preview" style="max-width: 100%; max-height: 350px; border-radius: 15px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);">
                        </div>

                        <div class="mb-0">
                            <label for="avatar" class="form-label">Pilih Foto Profil</label>
                            <input type="file" class="form-control" id="avatar" name="avatar" accept="image/jpeg,image/png,image/jpg" style="border-radius: 12px; padding: 0.75rem 1rem; border: 2px solid #e0e7ff; height: auto; min-height: 45px;">
                            <small class="text-muted d-block mt-2" style="font-size: 0.85rem;">
                                <i class="fas fa-info-circle me-1"></i>Format: JPG, JPEG, PNG | Ukuran maksimal: 2MB
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #e0e7ff; padding: 1.5rem;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 12px; padding: 0.65rem 1.8rem; background-color: #e0e7ff; border: none; color: #2d3748; font-weight: 600; cursor: pointer;">Batal</button>
                        <button type="submit" class="btn btn-primary-gradient" style="padding: 0.65rem 1.8rem;">
                            <i class="fas fa-upload me-2"></i>Upload
                        </button>
                    </div>
                </form>
            </div>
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

    const percentages = [0, 25, 50, 75, 100];
    const labels = ['-', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
    const colors = ['#e0e7ff', '#dc3545', '#ffc107', '#20c997', '#28a745'];

    strengthBar.style.width = percentages[strength] + '%';
    strengthBar.style.backgroundColor = colors[strength];
    strengthLabel.textContent = labels[strength];
    strengthLabel.style.color = colors[strength];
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
        return false;
    }
});

document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
    const currentPassword = document.getElementById('current_password').value;
    const password = document.getElementById('password').value;
    const confirmation = document.getElementById('password_confirmation').value;

    if (!currentPassword) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password saat ini harus diisi.', type: 'warning' });
        return false;
    }

    if (password !== confirmation) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password dan konfirmasi password tidak cocok.', type: 'warning' });
        return false;
    }

    if (password.length < 8) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password minimal 8 karakter.', type: 'warning' });
        return false;
    }

    if (!/[a-z]/.test(password) || !/[A-Z]/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki kombinasi huruf besar dan kecil.', type: 'warning' });
        return false;
    }

    if (!/\d/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki minimal 1 angka.', type: 'warning' });
        return false;
    }

    if (!/[!@#$%^&*]/.test(password)) {
        e.preventDefault();
        showToast({ title: 'Validasi', message: 'Password harus memiliki minimal 1 karakter khusus (!@#$%^&*).', type: 'warning' });
        return false;
    }
});
</script>
@endsection
