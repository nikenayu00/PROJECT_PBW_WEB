@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Manajemen Profil</h1>
            <p class="text-muted">Kelola informasi profil dan keamanan akun Anda</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Profile Picture Card -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($admin->NAMA_ADMIN ?? 'Admin') }}&background=6366f1&color=fff&size=128" 
                             alt="Avatar" class="rounded-circle" style="width: 120px; height: 120px;">
                    </div>
                    <h5 class="card-title">{{ $admin->NAMA_ADMIN ?? 'User' }}</h5>
                    <p class="text-muted mb-0">{{ $admin->JABATAN ?? 'Staff' }}</p>
                    <small class="text-secondary d-block mt-2">{{ $admin->EMAIL ?? 'tidak ada email' }}</small>
                </div>
            </div>
        </div>

        <!-- Update Profile Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Update Profil</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.updateProfile') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label"><strong>Nama Lengkap</strong> <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_admin') is-invalid @enderror" 
                                   name="nama_admin" value="{{ $admin->NAMA_ADMIN ?? '' }}" required>
                            @error('nama_admin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Email</strong></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   name="email" value="{{ $admin->EMAIL ?? '' }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Nomor Telepon</strong></label>
                            <input type="tel" class="form-control @error('no_telepon') is-invalid @enderror" 
                                   name="no_telepon" placeholder="+62 812 3456 7890" value="{{ $admin->NO_TELEPON ?? '' }}">
                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Alamat</strong></label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      name="alamat" rows="3">{{ $admin->ALAMAT ?? '' }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Change Password Form -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.profile.updatePassword') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label"><strong>Password Saat Ini</strong> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password_current') is-invalid @enderror" 
                                   name="password_current" required>
                            @error('password_current')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label"><strong>Password Baru</strong> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password_new') is-invalid @enderror" 
                                   name="password_new" required>
                            @error('password_new')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="d-block mt-2 text-muted">
                                <strong>Persyaratan Password:</strong><br>
                                ✓ Minimal 8 karakter<br>
                                ✓ Kombinasi huruf besar dan kecil<br>
                                ✓ Minimal 1 angka<br>
                                ✓ Minimal 1 karakter khusus (@$!%*?&)
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label"><strong>Konfirmasi Password</strong> <span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('password_new_confirmation') is-invalid @enderror" 
                                   name="password_new_confirmation" required>
                            @error('password_new_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-danger w-100">Ubah Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    .btn-danger {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        font-weight: 600;
    }

    .btn-danger:hover {
        background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
    }
</style>
@endsection
