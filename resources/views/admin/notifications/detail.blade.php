@extends('layouts.admin')

@section('title', 'Detail Notifikasi')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Detail Notifikasi</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.notifications.index') }}">Notifikasi</a></li>
                            <li class="breadcrumb-item active">{{ ucfirst($type) }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.notifications.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Notification Detail Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-{{ $type == 'barang' ? 'primary' : ($type == 'stock' ? 'warning' : ($type == 'security' ? 'danger' : 'info')) }} text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            @if($type == 'barang')
                                <i class="fas fa-box me-2"></i>Notifikasi Barang
                            @elseif($type == 'stock')
                                <i class="fas fa-warehouse me-2"></i>Notifikasi Stok
                            @elseif($type == 'security')
                                <i class="fas fa-shield-alt me-2"></i>Notifikasi Keamanan
                            @else
                                <i class="fas fa-bell me-2"></i>Notifikasi
                            @endif
                        </h5>
                        <span class="badge bg-light text-dark">Belum Dibaca</span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Notification Info -->
                    <div class="notification-header mb-4">
                        <h4 class="mb-3">
                            @if($type == 'barang')
                                Barang Baru Ditambahkan ke Inventaris
                            @elseif($type == 'stock')
                                Peringatan: Stok Barang Menipis
                            @elseif($type == 'security')
                                Login dari Perangkat Baru Terdeteksi
                            @else
                                Detail Notifikasi
                            @endif
                        </h4>
                        <div class="d-flex align-items-center text-muted mb-3">
                            <i class="fas fa-clock me-2"></i>
                            <span>{{ now()->format('d F Y, H:i') }} WIB</span>
                            <span class="mx-3">•</span>
                            <i class="fas fa-user me-2"></i>
                            <span>Admin System</span>
                        </div>
                    </div>

                    <hr>

                    <!-- Notification Content -->
                    <div class="notification-content">
                        @if($type == 'barang')
                            <p class="lead mb-4">Barang baru telah berhasil ditambahkan ke sistem inventaris.</p>
                            
                            <h6 class="fw-bold mb-3">Detail Barang:</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="200" class="text-muted">Nama Barang:</td>
                                        <td><strong>Laptop Dell XPS 15</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kode Barang:</td>
                                        <td><strong>BRG-2024-001</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kategori:</td>
                                        <td><span class="badge bg-primary">Elektronik</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi:</td>
                                        <td><span class="badge bg-success">Ruang IT</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Jumlah:</td>
                                        <td><strong>5 Unit</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kondisi:</td>
                                        <td><span class="badge bg-success">Baik</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Ditambahkan oleh:</td>
                                        <td><strong>Admin Utama</strong></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="alert alert-info mt-4">
                                <i class="fas fa-info-circle me-2"></i>
                                Barang ini telah masuk ke dalam database inventaris dan siap digunakan.
                            </div>

                        @elseif($type == 'stock')
                            <p class="lead mb-4">Stok barang telah mencapai batas minimum yang ditentukan.</p>
                            
                            <div class="alert alert-warning mb-4">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Peringatan:</strong> Segera lakukan pemesanan untuk menghindari kehabisan stok.
                            </div>

                            <h6 class="fw-bold mb-3">Detail Stok:</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="200" class="text-muted">Nama Barang:</td>
                                        <td><strong>Kertas A4 80gsm</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Kode Barang:</td>
                                        <td><strong>BRG-2024-015</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Stok Tersisa:</td>
                                        <td><strong class="text-danger">8 Rim</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Batas Minimum:</td>
                                        <td><strong>10 Rim</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi:</td>
                                        <td><span class="badge bg-info">Gudang Utama</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Pemakaian Rata-rata:</td>
                                        <td><strong>3 Rim/Minggu</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Estimasi Habis:</td>
                                        <td><strong class="text-danger">2-3 Minggu</strong></td>
                                    </tr>
                                </table>
                            </div>

                        @elseif($type == 'security')
                            <p class="lead mb-4">Terdeteksi aktivitas login dari perangkat yang belum pernah terdaftar.</p>
                            
                            <div class="alert alert-danger mb-4">
                                <i class="fas fa-shield-alt me-2"></i>
                                <strong>Penting:</strong> Jika ini bukan Anda, segera ubah password dan hubungi administrator.
                            </div>

                            <h6 class="fw-bold mb-3">Detail Login:</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="200" class="text-muted">Waktu Login:</td>
                                        <td><strong>{{ now()->format('d F Y, H:i') }} WIB</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">IP Address:</td>
                                        <td><strong>192.168.1.105</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Perangkat:</td>
                                        <td><strong>Windows 11 PC</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Browser:</td>
                                        <td><strong>Google Chrome 120.0</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Lokasi:</td>
                                        <td><strong>Jakarta, Indonesia</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Status:</td>
                                        <td><span class="badge bg-success">Login Berhasil</span></td>
                                    </tr>
                                </table>
                            </div>

                            <div class="mt-4">
                                <button class="btn btn-danger me-2">
                                    <i class="fas fa-ban me-2"></i>Blokir Perangkat Ini
                                </button>
                                <button class="btn btn-warning text-white me-2">
                                    <i class="fas fa-key me-2"></i>Ubah Password
                                </button>
                                <button class="btn btn-success">
                                    <i class="fas fa-check me-2"></i>Ini Saya
                                </button>
                            </div>

                        @else
                            <p>Ini adalah detail notifikasi untuk tipe: <strong>{{ $type }}</strong></p>
                        @endif
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-outline-secondary" onclick="deleteNotification()">
                            <i class="fas fa-trash me-2"></i>Hapus Notifikasi
                        </button>
                        <button class="btn btn-primary" onclick="markAsRead()">
                            <i class="fas fa-check me-2"></i>Tandai Sudah Dibaca
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Related Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Terkait</h6>
                </div>
                <div class="list-group list-group-flush">
                    @if($type == 'barang')
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-eye text-primary me-2"></i>Lihat Detail Barang
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-edit text-info me-2"></i>Edit Barang
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-list text-success me-2"></i>Lihat Semua Barang
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                    @elseif($type == 'stock')
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-cart text-warning me-2"></i>Buat Permintaan Pembelian
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-line text-info me-2"></i>Lihat Riwayat Stok
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action">
                            <i class="fas fa-cog text-secondary me-2"></i>Atur Batas Minimum
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                    @elseif($type == 'security')
                        <a href="{{ route('admin.settings.security') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-shield-alt text-danger me-2"></i>Pengaturan Keamanan
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="{{ route('admin.profile.change-password') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-key text-warning me-2"></i>Ubah Password
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                        <a href="{{ route('admin.activity.index') }}" class="list-group-item list-group-item-action">
                            <i class="fas fa-history text-info me-2"></i>Riwayat Aktivitas
                            <i class="fas fa-chevron-right float-end"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Similar Notifications -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-list me-2"></i>Notifikasi Serupa</h6>
                </div>
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <small class="text-muted">5 menit yang lalu</small>
                        <p class="mb-0 small">Notifikasi terkait lainnya...</p>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <small class="text-muted">1 jam yang lalu</small>
                        <p class="mb-0 small">Notifikasi terkait lainnya...</p>
                    </a>
                    <a href="{{ route('admin.notifications.index') }}" class="list-group-item list-group-item-action text-center text-primary">
                        <strong>Lihat Semua Notifikasi</strong>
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
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.5rem;
    }
</style>

<script>
function decrementNotificationBadge(step = 1) {
    if (window.notificationUI) {
        notificationUI.decrement(step);
        if ((notificationUI.readCount?.() ?? 0) <= 0) {
            notificationUI.markAllDropdownAsRead();
        }
        return;
    }

    const badge = document.getElementById('notificationBadge');
    if (!badge) return;
    const current = parseInt(badge.textContent, 10);
    if (!Number.isFinite(current) || current <= 0) return;
    const next = Math.max(0, current - step);
    badge.textContent = next;
    if (next <= 0) {
        badge.style.display = 'none';
    }
}

function markAsRead() {
    showToast({ title: 'Notifikasi', message: 'Notifikasi ditandai sebagai sudah dibaca.', type: 'success' });
    decrementNotificationBadge();
    window.location.href = '{{ route("admin.notifications.index") }}';
}

function deleteNotification() {
    if (confirm('Hapus notifikasi ini?')) {
        showToast({ title: 'Notifikasi', message: 'Notifikasi dihapus.', type: 'warning' });
        decrementNotificationBadge();
        window.location.href = '{{ route("admin.notifications.index") }}';
    }
}

// Kurangi badge sekali saat halaman dibuka dari klik notifikasi
document.addEventListener('DOMContentLoaded', decrementNotificationBadge);
</script>
@endsection
