@extends('layouts.admin')

@section('title', 'Pengaturan Notifikasi')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Pengaturan Notifikasi</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item">Settings</li>
                            <li class="breadcrumb-item active">Notifikasi</li>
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
            <!-- Email Notifications Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Notifikasi Email</h5>
                </div>
                <div class="card-body">
                    <!-- Barang Notifications -->
                    <div class="notification-item mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-1"><i class="fas fa-box text-primary me-2"></i>Notifikasi Barang</h6>
                                <small class="text-muted">Pemberitahuan terkait penambahan, perubahan, atau penghapusan barang</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_barang" checked style="width: 50px; height: 25px;">
                            </div>
                        </div>
                        <div class="ps-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_barang_new" checked>
                                <label class="form-check-label" for="email_barang_new">Barang baru ditambahkan</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_barang_update" checked>
                                <label class="form-check-label" for="email_barang_update">Barang diupdate</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_barang_delete">
                                <label class="form-check-label" for="email_barang_delete">Barang dihapus</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Stock Notifications -->
                    <div class="notification-item mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-1"><i class="fas fa-warehouse text-warning me-2"></i>Notifikasi Stok</h6>
                                <small class="text-muted">Pemberitahuan stok barang menipis atau habis</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_stock" checked style="width: 50px; height: 25px;">
                            </div>
                        </div>
                        <div class="ps-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_stock_low" checked>
                                <label class="form-check-label" for="email_stock_low">Stok menipis (< 10 unit)</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_stock_out" checked>
                                <label class="form-check-label" for="email_stock_out">Stok habis</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Security Notifications -->
                    <div class="notification-item mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-1"><i class="fas fa-shield-alt text-danger me-2"></i>Notifikasi Keamanan</h6>
                                <small class="text-muted">Pemberitahuan aktivitas keamanan akun</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_security" checked style="width: 50px; height: 25px;">
                            </div>
                        </div>
                        <div class="ps-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_security_login" checked>
                                <label class="form-check-label" for="email_security_login">Login dari perangkat baru</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_security_password" checked>
                                <label class="form-check-label" for="email_security_password">Perubahan password</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_security_failed" checked>
                                <label class="form-check-label" for="email_security_failed">Percobaan login gagal</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- System Notifications -->
                    <div class="notification-item mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h6 class="mb-1"><i class="fas fa-cog text-info me-2"></i>Notifikasi Sistem</h6>
                                <small class="text-muted">Pemberitahuan pemeliharaan dan update sistem</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="email_system" checked style="width: 50px; height: 25px;">
                            </div>
                        </div>
                        <div class="ps-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_system_maintenance">
                                <label class="form-check-label" for="email_system_maintenance">Jadwal maintenance</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="email_system_update">
                                <label class="form-check-label" for="email_system_update">Update sistem</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Save Button -->
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-primary" onclick="saveEmailSettings()">
                            <i class="fas fa-save me-2"></i>Simpan Pengaturan Email
                        </button>
                    </div>
                </div>
            </div>

            <!-- Push Notifications Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Notifikasi Push (Browser)</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle me-2"></i>
                        Notifikasi push akan muncul di browser Anda bahkan saat aplikasi tidak terbuka.
                    </div>

                    <!-- Enable Push Notifications -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h6 class="mb-1">Aktifkan Notifikasi Push</h6>
                            <small class="text-muted">Terima notifikasi real-time di browser</small>
                        </div>
                        <button class="btn btn-success" id="enablePushBtn" onclick="enablePushNotifications()">
                            <i class="fas fa-bell me-2"></i>Aktifkan
                        </button>
                    </div>

                    <!-- Push Categories -->
                    <div id="pushSettings" style="display: none;">
                        <h6 class="mb-3">Kategori Notifikasi Push:</h6>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="push_barang" checked>
                            <label class="form-check-label" for="push_barang">
                                <i class="fas fa-box text-primary me-2"></i>Notifikasi Barang
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="push_stock" checked>
                            <label class="form-check-label" for="push_stock">
                                <i class="fas fa-warehouse text-warning me-2"></i>Notifikasi Stok
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="push_security" checked>
                            <label class="form-check-label" for="push_security">
                                <i class="fas fa-shield-alt text-danger me-2"></i>Notifikasi Keamanan
                            </label>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Save Button -->
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-success" onclick="savePushSettings()">
                            <i class="fas fa-save me-2"></i>Simpan Pengaturan Push
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Notification Summary -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Ringkasan Notifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Notifikasi Hari Ini</span>
                            <strong class="text-primary">12</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-primary" style="width: 60%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Minggu Ini</span>
                            <strong class="text-success">45</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Bulan Ini</span>
                            <strong class="text-warning">156</strong>
                        </div>
                        <div class="progress" style="height: 5px;">
                            <div class="progress-bar bg-warning" style="width: 90%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.notifications.index') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-list text-primary me-2"></i>Lihat Semua Notifikasi
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="javascript:void(0)" onclick="markAllAsRead()" class="list-group-item list-group-item-action">
                        <i class="fas fa-check-double text-success me-2"></i>Tandai Semua Dibaca
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="javascript:void(0)" onclick="clearAllNotifications()" class="list-group-item list-group-item-action text-danger">
                        <i class="fas fa-trash text-danger me-2"></i>Hapus Semua Notifikasi
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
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
                    <a href="{{ route('admin.settings.security') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-shield-alt text-success me-2"></i>Keamanan
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-user text-info me-2"></i>Profil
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
    
    .notification-item {
        transition: all 0.3s ease;
    }
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.5rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }
    
    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
    }
</style>

<script>
function saveEmailSettings() {
    // Show success message
    showToast({ title: 'Notifikasi email', message: 'Pengaturan disimpan.', type: 'success' });
}

function savePushSettings() {
    showToast({ title: 'Notifikasi push', message: 'Pengaturan disimpan.', type: 'success' });
}

function enablePushNotifications() {
    if ('Notification' in window) {
        Notification.requestPermission().then(function(permission) {
            if (permission === 'granted') {
                document.getElementById('pushSettings').style.display = 'block';
                document.getElementById('enablePushBtn').innerHTML = '<i class="fas fa-check me-2"></i>Aktif';
                document.getElementById('enablePushBtn').classList.remove('btn-success');
                document.getElementById('enablePushBtn').classList.add('btn-secondary');
                document.getElementById('enablePushBtn').disabled = true;
                
                // Show test notification
                new Notification('Notifikasi Push Aktif!', {
                    body: 'Anda akan menerima notifikasi push dari Sistem Inventaris',
                    icon: '/path/to/icon.png'
                });
            } else {
                showToast({ title: 'Izin ditolak', message: 'Aktifkan izin notifikasi di browser.', type: 'warning' });
            }
        });
    } else {
        showToast({ title: 'Tidak didukung', message: 'Browser Anda tidak mendukung notifikasi push.', type: 'error' });
    }
}

function setBadgeZero() {
    const badge = document.getElementById('notificationBadge');
    if (!badge) return;
    badge.textContent = '0';
    badge.style.display = 'none';
}

function markAllAsRead() {
    if (confirm('Tandai semua notifikasi sebagai sudah dibaca?')) {
        setBadgeZero();
        showToast({ title: 'Notifikasi', message: 'Semua notifikasi ditandai dibaca.', type: 'success' });
    }
}

function clearAllNotifications() {
    if (confirm('Hapus semua notifikasi? Tindakan ini tidak dapat dibatalkan.')) {
        showToast({ title: 'Notifikasi', message: 'Semua notifikasi dihapus.', type: 'warning' });
    }
}
</script>
@endsection
