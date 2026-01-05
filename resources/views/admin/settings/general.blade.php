@extends('layouts.admin')

@section('title', 'Pengaturan Umum')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Pengaturan Umum</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Umum</li>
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
            <!-- Application Settings Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Pengaturan Aplikasi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        
                        <!-- App Name -->
                        <div class="mb-3">
                            <label for="app_name" class="form-label fw-bold">Nama Aplikasi</label>
                            <input type="text" class="form-control" id="app_name" name="app_name" value="Sistem Inventaris Barang Kantor">
                            <small class="text-muted">Nama aplikasi yang ditampilkan di halaman utama</small>
                        </div>

                        <!-- App Description -->
                        <div class="mb-3">
                            <label for="app_description" class="form-label fw-bold">Deskripsi</label>
                            <textarea class="form-control" id="app_description" name="app_description" rows="3">Sistem manajemen inventaris barang kantor yang modern dan efisien</textarea>
                            <small class="text-muted">Deskripsi singkat tentang aplikasi</small>
                        </div>

                        <!-- Timezone -->
                        <div class="mb-3">
                            <label for="timezone" class="form-label fw-bold">Zona Waktu</label>
                            <select class="form-select" id="timezone" name="timezone">
                                <option value="Asia/Jakarta" selected>WIB (Asia/Jakarta)</option>
                                <option value="Asia/Makassar">WITA (Asia/Makassar)</option>
                                <option value="Asia/Jayapura">WIT (Asia/Jayapura)</option>
                            </select>
                            <small class="text-muted">Zona waktu yang digunakan untuk pencatatan</small>
                        </div>

                        <!-- Language -->
                        <div class="mb-3">
                            <label for="language" class="form-label fw-bold">Bahasa</label>
                            <select class="form-select" id="language" name="language">
                                <option value="id" selected>Bahasa Indonesia</option>
                                <option value="en">English</option>
                            </select>
                            <small class="text-muted">Bahasa yang digunakan di aplikasi</small>
                        </div>

                        <!-- Date Format -->
                        <div class="mb-3">
                            <label for="date_format" class="form-label fw-bold">Format Tanggal</label>
                            <select class="form-select" id="date_format" name="date_format">
                                <option value="d/m/Y" selected>DD/MM/YYYY</option>
                                <option value="m/d/Y">MM/DD/YYYY</option>
                                <option value="Y-m-d">YYYY-MM-DD</option>
                            </select>
                            <small class="text-muted">Format tanggal yang ditampilkan</small>
                        </div>

                        <hr class="my-4">

                        <!-- Save Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Display Settings Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-desktop me-2"></i>Pengaturan Tampilan</h5>
                </div>
                <div class="card-body">
                    <form>
                        <!-- Items Per Page -->
                        <div class="mb-3">
                            <label for="items_per_page" class="form-label fw-bold">Item Per Halaman</label>
                            <select class="form-select" id="items_per_page" name="items_per_page">
                                <option value="10" selected>10 items</option>
                                <option value="25">25 items</option>
                                <option value="50">50 items</option>
                                <option value="100">100 items</option>
                            </select>
                            <small class="text-muted">Jumlah item yang ditampilkan per halaman di tabel</small>
                        </div>

                        <!-- Theme -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tema</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="theme" id="theme_light" value="light" checked>
                                <label class="form-check-label" for="theme_light">
                                    <i class="fas fa-sun text-warning me-2"></i>Terang
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="theme" id="theme_dark" value="dark">
                                <label class="form-check-label" for="theme_dark">
                                    <i class="fas fa-moon text-primary me-2"></i>Gelap
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="theme" id="theme_auto" value="auto">
                                <label class="form-check-label" for="theme_auto">
                                    <i class="fas fa-adjust text-secondary me-2"></i>Otomatis (Sesuai sistem)
                                </label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Save Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-info text-white">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Quick Links Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-link me-2"></i>Pengaturan Lainnya</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.settings.security') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shield-alt text-success me-2"></i>Keamanan
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.settings.notifications') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-bell text-warning me-2"></i>Notifikasi
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user text-primary me-2"></i>Profil
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.activity.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-history text-info me-2"></i>Aktivitas
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i>Bantuan</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Pengaturan umum memungkinkan Anda menyesuaikan aplikasi sesuai kebutuhan.</p>
                    <ul class="text-muted small">
                        <li>Ubah nama dan deskripsi aplikasi</li>
                        <li>Atur zona waktu dan bahasa</li>
                        <li>Sesuaikan format tanggal</li>
                        <li>Pilih tema tampilan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
    }
    
    .card {
        border: none;
        border-radius: 10px;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    
    .list-group-item {
        transition: all 0.3s ease;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.5rem;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }
</style>
@endsection
