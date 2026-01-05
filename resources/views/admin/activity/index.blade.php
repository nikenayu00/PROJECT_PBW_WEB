@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Log Aktivitas</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Aktivitas</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <button class="btn btn-danger me-2" onclick="clearOldLogs()">
                        <i class="fas fa-trash me-2"></i>Hapus Log Lama
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <!-- Filter Card -->
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Aktivitas</h6>
                </div>
                <div class="card-body">
                    <!-- Date Range -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Periode</label>
                        <select class="form-select form-select-sm" onchange="filterByDate(this.value)">
                            <option value="today">Hari Ini</option>
                            <option value="week" selected>Minggu Ini</option>
                            <option value="month">Bulan Ini</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>

                    <!-- Activity Type -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Tipe Aktivitas</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="filter_login" checked onchange="filterActivities()">
                            <label class="form-check-label small" for="filter_login">
                                <i class="fas fa-sign-in-alt text-success me-1"></i> Login
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="filter_logout" checked onchange="filterActivities()">
                            <label class="form-check-label small" for="filter_logout">
                                <i class="fas fa-sign-out-alt text-warning me-1"></i> Logout
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="filter_create" checked onchange="filterActivities()">
                            <label class="form-check-label small" for="filter_create">
                                <i class="fas fa-plus text-primary me-1"></i> Tambah Data
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="filter_update" checked onchange="filterActivities()">
                            <label class="form-check-label small" for="filter_update">
                                <i class="fas fa-edit text-info me-1"></i> Update Data
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="filter_delete" checked onchange="filterActivities()">
                            <label class="form-check-label small" for="filter_delete">
                                <i class="fas fa-trash text-danger me-1"></i> Hapus Data
                            </label>
                        </div>
                    </div>

                    <!-- Module Filter -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Module</label>
                        <select class="form-select form-select-sm" onchange="filterByModule(this.value)">
                            <option value="all" selected>Semua Module</option>
                            <option value="barang">Barang</option>
                            <option value="kategori">Kategori</option>
                            <option value="lokasi">Lokasi</option>
                            <option value="admin">Admin</option>
                            <option value="settings">Settings</option>
                        </select>
                    </div>

                    <button class="btn btn-primary btn-sm w-100" onclick="applyFilters()">
                        <i class="fas fa-search me-2"></i>Terapkan Filter
                    </button>
                    <button class="btn btn-outline-secondary btn-sm w-100 mt-2" onclick="resetFilters()">
                        <i class="fas fa-undo me-2"></i>Reset
                    </button>
                </div>
            </div>

            <!-- Stats Card -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Hari Ini</small>
                        <h5 class="mb-0 text-primary">24 aktivitas</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Minggu Ini</small>
                        <h5 class="mb-0 text-success">156 aktivitas</h5>
                    </div>
                    <div>
                        <small class="text-muted">Bulan Ini</small>
                        <h5 class="mb-0 text-info">1,245 aktivitas</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <!-- Activity Timeline -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Aktivitas</h5>
                        <button class="btn btn-sm btn-light" onclick="exportLogs()">
                            <i class="fas fa-download me-2"></i>Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Timeline -->
                    <div class="activity-timeline">
                        <!-- Today -->
                        <div class="timeline-date mb-4">
                            <h6 class="text-muted"><i class="fas fa-calendar me-2"></i>Hari Ini - {{ now()->format('d F Y') }}</h6>
                        </div>

                        <div class="timeline-item" data-type="login" data-module="admin">
                            <div class="timeline-marker bg-success">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Login Berhasil</h6>
                                                <p class="text-muted mb-2 small">Anda berhasil login ke sistem</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">{{ now()->format('H:i') }} WIB</span>
                                                    <i class="fas fa-laptop me-1"></i>
                                                    <span class="me-3">Windows PC</span>
                                                    <i class="fas fa-map-marker-alt me-1"></i>
                                                    <span>192.168.1.100</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-success">Login</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item" data-type="create" data-module="barang">
                            <div class="timeline-marker bg-primary">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Menambah Barang Baru</h6>
                                                <p class="text-muted mb-2 small">Laptop Dell XPS 15 ditambahkan ke inventaris</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">10:30 WIB</span>
                                                    <i class="fas fa-box me-1"></i>
                                                    <span>Module: Barang</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-primary">Create</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item" data-type="update" data-module="barang">
                            <div class="timeline-marker bg-info">
                                <i class="fas fa-edit"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Update Data Barang</h6>
                                                <p class="text-muted mb-2 small">Mouse Wireless Logitech - Stok diperbarui dari 15 menjadi 20 unit</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">09:15 WIB</span>
                                                    <i class="fas fa-box me-1"></i>
                                                    <span>Module: Barang</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-info">Update</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Yesterday -->
                        <div class="timeline-date mb-4 mt-4">
                            <h6 class="text-muted"><i class="fas fa-calendar me-2"></i>Kemarin - {{ now()->subDay()->format('d F Y') }}</h6>
                        </div>

                        <div class="timeline-item" data-type="delete" data-module="barang">
                            <div class="timeline-marker bg-danger">
                                <i class="fas fa-trash"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Menghapus Barang</h6>
                                                <p class="text-muted mb-2 small">Keyboard Rusak (BRG-2023-045) dihapus dari sistem</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">16:45 WIB</span>
                                                    <i class="fas fa-box me-1"></i>
                                                    <span>Module: Barang</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-danger">Delete</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item" data-type="create" data-module="kategori">
                            <div class="timeline-marker bg-primary">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Menambah Kategori Baru</h6>
                                                <p class="text-muted mb-2 small">Kategori "Peralatan Medis" berhasil ditambahkan</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">14:20 WIB</span>
                                                    <i class="fas fa-tags me-1"></i>
                                                    <span>Module: Kategori</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-primary">Create</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="timeline-item" data-type="logout" data-module="admin">
                            <div class="timeline-marker bg-warning">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                            <div class="timeline-content">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1">Logout</h6>
                                                <p class="text-muted mb-2 small">Anda keluar dari sistem</p>
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <span class="me-3">18:00 WIB</span>
                                                    <i class="fas fa-laptop me-1"></i>
                                                    <span>Windows PC</span>
                                                </div>
                                            </div>
                                            <span class="badge bg-warning text-dark">Logout</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <nav aria-label="Activity pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">4</a></li>
                            <li class="page-item"><a class="page-link" href="#">5</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                            </li>
                        </ul>
                    </nav>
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
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .activity-timeline {
        position: relative;
        padding-left: 50px;
    }
    
    .activity-timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -38px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }
    
    .timeline-content {
        padding-left: 15px;
    }
    
    .timeline-content .card {
        transition: all 0.3s ease;
    }
    
    .timeline-content .card:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
    }
    
    .timeline-date {
        padding-left: 15px;
    }
    
    .sticky-top {
        position: sticky;
    }
</style>

<script>
function filterActivities() {
    console.log('Filtering activities...');
    // Implementation for filtering
}

function filterByDate(period) {
    console.log('Filter by date:', period);
    // Implementation
}

function filterByModule(module) {
    console.log('Filter by module:', module);
    // Implementation
}

function applyFilters() {
    showToast({ title: 'Filter', message: 'Filter diterapkan.', type: 'info' });
    // Implementation
}

function resetFilters() {
    // Reset all checkboxes
    document.querySelectorAll('.form-check-input').forEach(cb => cb.checked = true);
    document.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
    showToast({ title: 'Filter', message: 'Filter direset.', type: 'info' });
}

function clearOldLogs() {
    if (confirm('Hapus log aktivitas yang lebih dari 30 hari? Tindakan ini tidak dapat dibatalkan.')) {
        showToast({ title: 'Log Aktivitas', message: 'Log lama dihapus.', type: 'warning' });
    }
}

function exportLogs() {
    showToast({ title: 'Log Aktivitas', message: 'Mengekspor log aktivitas ke Excel...', type: 'info' });
    // Implementation for export
}
</script>
@endsection
