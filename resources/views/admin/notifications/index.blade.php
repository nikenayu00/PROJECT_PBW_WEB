@extends('layouts.admin')

@section('title', 'Semua Notifikasi')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">Semua Notifikasi</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 bg-transparent p-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Notifikasi</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <button class="btn btn-success me-2" onclick="markAllAsRead()">
                        <i class="fas fa-check-double me-2"></i>Tandai Semua Dibaca
                    </button>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-9">
            <!-- Filter Tabs -->
            <ul class="nav nav-tabs mb-4" id="notificationTabs">
                <li class="nav-item">
                    <a class="nav-link active" data-filter="all" href="#" onclick="filterNotifications('all')">
                        <i class="fas fa-list me-2"></i>Semua <span class="badge bg-primary ms-2">24</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="barang" href="#" onclick="filterNotifications('barang')">
                        <i class="fas fa-box me-2"></i>Barang <span class="badge bg-info ms-2">8</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="stock" href="#" onclick="filterNotifications('stock')">
                        <i class="fas fa-warehouse me-2"></i>Stok <span class="badge bg-warning ms-2">5</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="security" href="#" onclick="filterNotifications('security')">
                        <i class="fas fa-shield-alt me-2"></i>Keamanan <span class="badge bg-danger ms-2">3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-filter="system" href="#" onclick="filterNotifications('system')">
                        <i class="fas fa-cog me-2"></i>Sistem <span class="badge bg-secondary ms-2">8</span>
                    </a>
                </li>
            </ul>

            <!-- Notifications List -->
            <div class="notifications-container">
                <!-- Barang Notifications -->
                <div class="notification-card mb-3 unread" data-type="barang">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="notification-icon bg-primary">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Barang Baru Ditambahkan</h6>
                                            <p class="text-muted mb-2">Laptop Dell XPS 15 telah ditambahkan ke inventaris</p>
                                            <small class="text-muted"><i class="fas fa-clock me-1"></i>5 menit yang lalu</small>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="markAsRead(this)"><i class="fas fa-check me-2"></i>Tandai Dibaca</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="deleteNotification(this)"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-card mb-3" data-type="stock">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="notification-icon bg-warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Stok Menipis</h6>
                                            <p class="text-muted mb-2">Kertas A4 tersisa 8 rim. Segera lakukan pembelian.</p>
                                            <small class="text-muted"><i class="fas fa-clock me-1"></i>1 jam yang lalu</small>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="markAsRead(this)"><i class="fas fa-check me-2"></i>Tandai Dibaca</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="deleteNotification(this)"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-card mb-3 unread" data-type="security">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="notification-icon bg-danger">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Login dari Perangkat Baru</h6>
                                            <p class="text-muted mb-2">Terdeteksi login dari perangkat baru (Windows, Chrome) dengan IP 192.168.1.105</p>
                                            <small class="text-muted"><i class="fas fa-clock me-1"></i>2 jam yang lalu</small>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="markAsRead(this)"><i class="fas fa-check me-2"></i>Tandai Dibaca</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="deleteNotification(this)"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-card mb-3" data-type="barang">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="notification-icon bg-info">
                                    <i class="fas fa-edit"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Barang Diupdate</h6>
                                            <p class="text-muted mb-2">Informasi Mouse Wireless Logitech telah diperbarui</p>
                                            <small class="text-muted"><i class="fas fa-clock me-1"></i>3 jam yang lalu</small>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="markAsRead(this)"><i class="fas fa-check me-2"></i>Tandai Dibaca</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="deleteNotification(this)"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="notification-card mb-3" data-type="system">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="notification-icon bg-secondary">
                                    <i class="fas fa-cog"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">Update Sistem</h6>
                                            <p class="text-muted mb-2">Sistem telah diupdate ke versi 2.1.0 dengan beberapa perbaikan dan fitur baru</p>
                                            <small class="text-muted"><i class="fas fa-clock me-1"></i>Kemarin</small>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="#" onclick="markAsRead(this)"><i class="fas fa-check me-2"></i>Tandai Dibaca</a></li>
                                                <li><a class="dropdown-item" href="#" onclick="deleteNotification(this)"><i class="fas fa-trash me-2"></i>Hapus</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <nav aria-label="Pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-3">
            <!-- Quick Stats -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Belum Dibaca</span>
                            <strong class="text-danger">12</strong>
                        </div>
                    </div>
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Hari Ini</span>
                            <strong class="text-primary">8</strong>
                        </div>
                    </div>
                    <div class="stat-item mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Minggu Ini</span>
                            <strong class="text-success">45</strong>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="d-flex justify-content-between">
                            <span>Total</span>
                            <strong class="text-info">156</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-link me-2"></i>Menu</h6>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('admin.settings.notifications') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog me-2"></i>Pengaturan Notifikasi
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">
                        <i class="fas fa-home me-2"></i>Dashboard
                        <i class="fas fa-chevron-right float-end"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .notification-card.unread .card {
        border-left: 4px solid #667eea;
        background-color: #f8f9ff;
    }
    
    .notification-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        flex-shrink: 0;
    }
    
    .card {
        border: none;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
    }
    
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 3px solid transparent;
    }
    
    .nav-tabs .nav-link.active {
        color: #667eea;
        border-bottom: 3px solid #667eea;
        background: transparent;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
        padding-left: 1.5rem;
    }
</style>

<script>
function filterNotifications(type) {
    const tabs = document.querySelectorAll('.nav-link');
    const cards = document.querySelectorAll('.notification-card');
    
    // Update active tab
    tabs.forEach(tab => {
        if (tab.getAttribute('data-filter') === type) {
            tab.classList.add('active');
        } else {
            tab.classList.remove('active');
        }
    });
    
    // Filter cards
    cards.forEach(card => {
        if (type === 'all' || card.getAttribute('data-type') === type) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

function getUnreadCount() {
    return document.querySelectorAll('.notification-card.unread').length;
}

function syncBadgeFromUnread(options = { animate: true }) {
    const nextCount = getUnreadCount();
    if (window.notificationUI) {
        notificationUI.setCount(nextCount, options);
        if (nextCount === 0) {
            notificationUI.markAllDropdownAsRead();
        }
    } else {
        const badge = document.getElementById('notificationBadge');
        if (!badge) return;
        badge.textContent = nextCount;
        badge.style.display = nextCount > 0 ? 'flex' : 'none';
    }
}

function markAsRead(element) {
    const card = element.closest('.notification-card');
    const wasUnread = card.classList.contains('unread');
    card.classList.remove('unread');
    if (wasUnread) {
        syncBadgeFromUnread();
    }
    showToast({ title: 'Notifikasi', message: 'Notifikasi ditandai sebagai sudah dibaca.', type: 'success' });
}

function markAllAsRead() {
    const unreadCards = document.querySelectorAll('.notification-card.unread');
    unreadCards.forEach(card => {
        card.classList.remove('unread');
    });
    syncBadgeFromUnread();
    showToast({ title: 'Notifikasi', message: 'Semua notifikasi ditandai dibaca.', type: 'success' });
}

function deleteNotification(element) {
    if (confirm('Hapus notifikasi ini?')) {
        const card = element.closest('.notification-card');
        card.style.display = 'none';
        showToast({ title: 'Notifikasi', message: 'Notifikasi dihapus.', type: 'warning' });
    }
}

// Prevent default link behavior for filter
document.addEventListener('DOMContentLoaded', function() {
    syncBadgeFromUnread({ animate: false });

    const filterLinks = document.querySelectorAll('.nav-link[data-filter]');
    filterLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
        });
    });
});
</script>
@endsection
