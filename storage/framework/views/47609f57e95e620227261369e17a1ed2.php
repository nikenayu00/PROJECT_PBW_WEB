

<?php $__env->startSection('title', 'Ubah Password'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Ubah Password</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                            <li class="breadcrumb-item">Profil</li>
                            <li class="breadcrumb-item active">Ubah Password</li>
                        </ol>
                    </nav>
                </div>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Change Password Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-key me-2"></i>Form Ubah Password</h5>
                </div>
                <div class="card-body">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h4 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>Gagal mengubah password!</h4>
                        <ul class="mb-0">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-times-circle me-2"></i><?php echo e(session('error')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <form action="<?php echo e(route('admin.profile.password')); ?>" method="POST" id="changePasswordForm">
                        <?php echo csrf_field(); ?>
                        
                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label fw-bold">Password Saat Ini <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button class="btn btn-password-toggle" type="button" onclick="togglePassword('current_password')" title="Tampilkan/Sembunyikan password">
                                    <i class="fas fa-eye-slash" id="current_password_icon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Masukkan password Anda saat ini untuk verifikasi</small>
                        </div>

                        <hr class="my-4">

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="new_password" class="form-label fw-bold">Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                <button class="btn btn-password-toggle" type="button" onclick="togglePassword('new_password')" title="Tampilkan/Sembunyikan password">
                                    <i class="fas fa-eye-slash" id="new_password_icon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimal 8 karakter dengan kombinasi huruf, angka, dan simbol</small>
                            
                            <!-- Password Strength Indicator -->
                            <div class="mt-2">
                                <div class="progress" style="height: 5px;">
                                    <div class="progress-bar" id="passwordStrength" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small id="strengthText" class="text-muted"></small>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label for="new_password_confirmation" class="form-label fw-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                                <button class="btn btn-password-toggle" type="button" onclick="togglePassword('new_password_confirmation')" title="Tampilkan/Sembunyikan password">
                                    <i class="fas fa-eye-slash" id="new_password_confirmation_icon"></i>
                                </button>
                            </div>
                            <small id="matchText" class="text-muted">Masukkan ulang password baru Anda</small>
                        </div>

                        <!-- Password Requirements -->
                        <div class="alert alert-info">
                            <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i>Persyaratan Password:</h6>
                            <ul class="mb-0 small">
                                <li id="req_length" class="text-muted">Minimal 8 karakter</li>
                                <li id="req_uppercase" class="text-muted">Mengandung huruf besar (A-Z)</li>
                                <li id="req_lowercase" class="text-muted">Mengandung huruf kecil (a-z)</li>
                                <li id="req_number" class="text-muted">Mengandung angka (0-9)</li>
                                <li id="req_special" class="text-muted">Mengandung simbol (!@#$%^&*)</li>
                            </ul>
                        </div>

                        <hr class="my-4">

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-secondary btn-lg" style="padding: 12px 24px; font-weight: 600;">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success btn-lg" id="submitBtn" disabled style="padding: 12px 28px; font-weight: 600; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;">
                                <i class="fas fa-check me-2"></i>Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Security Tips -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Tips Keamanan Password</h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Gunakan Password Unik:</strong>
                            <p class="small text-muted mb-0">Jangan gunakan password yang sama dengan akun lain</p>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Kombinasi Karakter:</strong>
                            <p class="small text-muted mb-0">Campurkan huruf, angka, dan simbol</p>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Ganti Berkala:</strong>
                            <p class="small text-muted mb-0">Update password setiap 3-6 bulan</p>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Jangan Dibagikan:</strong>
                            <p class="small text-muted mb-0">Jaga kerahasiaan password Anda</p>
                        </li>
                        <li>
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>Hindari Info Pribadi:</strong>
                            <p class="small text-muted mb-0">Jangan gunakan tanggal lahir atau nama</p>
                        </li>
                    </ul>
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
    
    #submitBtn {
        transition: all 0.3s ease;
    }
    
    #submitBtn:not(:disabled):hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    #submitBtn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    #submitBtn:enabled {
        cursor: pointer;
    }
    
    .btn-outline-secondary {
        transition: all 0.3s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
        background-color: #f3f4f6;
    }
    
    /* Password Toggle Button Styling */
    .btn-password-toggle {
        border: 2px solid #cbd5e1;
        background-color: #f1f5f9;
        color: #667eea;
        font-size: 1.2rem;
        padding: 0.5rem 0.8rem;
        transition: all 0.25s ease;
        cursor: pointer;
        border-radius: 0 4px 4px 0;
        position: relative;
        overflow: hidden;
        min-width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .btn-password-toggle i {
        transition: all 0.25s ease;
        display: inline-block;
        width: auto;
    }
    
    .btn-password-toggle::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(102, 126, 234, 0.1);
        transform: translate(-50%, -50%);
        transition: width 0.5s ease, height 0.5s ease;
        z-index: 1;
    }
    
    .btn-password-toggle:hover {
        background-color: #e0f2fe;
        border-color: #667eea;
        color: #0284c7;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.25);
        transform: translateY(-2px);
    }
    
    .btn-password-toggle:hover::before {
        width: 200%;
        height: 200%;
    }
    
    .btn-password-toggle:active {
        transform: translateY(0);
        box-shadow: inset 0 2px 4px rgba(102, 126, 234, 0.15);
    }
</style>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.parentElement.querySelector('.btn-password-toggle');
    const icon = document.getElementById(inputId + '_icon');
    
    console.log('Toggling password for:', inputId);
    
    if (input.type === 'password') {
        // Show password
        input.type = 'text';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
        button.style.color = '#0284c7';
        button.style.backgroundColor = '#e0f2fe';
        
        console.log('Password now visible');
    } else {
        // Hide password
        input.type = 'password';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
        button.style.color = '#667eea';
        button.style.backgroundColor = '#f1f5f9';
        
        console.log('Password now hidden');
    }
}

function checkPasswordStrength() {
    const password = document.getElementById('new_password').value;
    const strengthBar = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('strengthText');
    
    let strength = 0;
    const requirements = {
        length: password.length >= 8,
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[!@#$%^&*(),.?":{}|<>]/.test(password)
    };
    
    // Update requirement indicators
    document.getElementById('req_length').className = requirements.length ? 'text-success' : 'text-muted';
    document.getElementById('req_lowercase').className = requirements.lowercase ? 'text-success' : 'text-muted';
    document.getElementById('req_uppercase').className = requirements.uppercase ? 'text-success' : 'text-muted';
    document.getElementById('req_number').className = requirements.number ? 'text-success' : 'text-muted';
    document.getElementById('req_special').className = requirements.special ? 'text-success' : 'text-muted';
    
    // Update requirement icons
    for (const req in requirements) {
        const elem = document.getElementById('req_' + req).querySelector('i');
        if (requirements[req]) {
            elem.classList.remove('fa-circle');
            elem.classList.add('fa-check-circle');
            strength++;
        } else {
            elem.classList.remove('fa-check-circle');
            elem.classList.add('fa-circle');
        }
    }
    
    // Calculate percentage
    const percentage = (strength / 5) * 100;
    strengthBar.style.width = percentage + '%';
    
    // Set color and text
    if (strength === 0) {
        strengthBar.className = 'progress-bar bg-secondary';
        strengthText.textContent = '';
    } else if (strength <= 2) {
        strengthBar.className = 'progress-bar bg-danger';
        strengthText.textContent = 'Lemah';
        strengthText.className = 'text-danger';
    } else if (strength === 3) {
        strengthBar.className = 'progress-bar bg-warning';
        strengthText.textContent = 'Sedang';
        strengthText.className = 'text-warning';
    } else if (strength === 4) {
        strengthBar.className = 'progress-bar bg-info';
        strengthText.textContent = 'Kuat';
        strengthText.className = 'text-info';
    } else {
        strengthBar.className = 'progress-bar bg-success';
        strengthText.textContent = 'Sangat Kuat';
        strengthText.className = 'text-success';
    }
    
    checkPasswordMatch();
    validateForm();
}

function checkPasswordMatch() {
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('new_password_confirmation').value;
    const matchText = document.getElementById('matchText');
    
    if (confirmPassword === '') {
        matchText.textContent = 'Masukkan ulang password baru Anda';
        matchText.className = 'text-muted';
    } else if (newPassword === confirmPassword) {
        matchText.textContent = 'Password cocok';
        matchText.className = 'text-success';
    } else {
        matchText.textContent = 'Password tidak cocok';
        matchText.className = 'text-danger';
    }
    
    validateForm();
}

function validateForm() {
    const currentPassword = document.getElementById('current_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('new_password_confirmation').value;
    const submitBtn = document.getElementById('submitBtn');
    
    // Check all requirements
    const allFilled = currentPassword !== '' && newPassword !== '' && confirmPassword !== '';
    const passwordsMatch = newPassword === confirmPassword;
    const passwordStrong = newPassword.length >= 8 && 
                          /[a-z]/.test(newPassword) && 
                          /[A-Z]/.test(newPassword) && 
                          /[0-9]/.test(newPassword);
    
    if (allFilled && passwordsMatch && passwordStrong) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
}

// Add event listeners
document.getElementById('current_password').addEventListener('input', validateForm);
document.getElementById('new_password').addEventListener('input', function() {
    checkPasswordStrength();
    validateForm();
});
document.getElementById('new_password_confirmation').addEventListener('input', function() {
    checkPasswordMatch();
    validateForm();
});

document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const currentPassword = document.getElementById('current_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('new_password_confirmation').value;
    
    if (!currentPassword || !newPassword || !confirmPassword) {
        alert('Mohon isi semua field yang diperlukan');
        return;
    }
    
    if (newPassword !== confirmPassword) {
        alert('Password baru tidak cocok dengan konfirmasi password');
        return;
    }
    
    if (confirm('Apakah Anda yakin ingin mengubah password?')) {
        this.submit();
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/admin/profile/change-password.blade.php ENDPATH**/ ?>