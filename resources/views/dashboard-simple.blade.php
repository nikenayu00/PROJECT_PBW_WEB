@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="padding: 0 30px; overflow: visible;">

<!-- Top Header with Profile -->
<div class="d-flex justify-content-end align-items-center mb-4" style="padding: 20px 0; position: relative; overflow: visible;">
    <!-- Profile Section -->
    <div class="profile-section d-flex align-items-center" style="cursor: pointer; padding: 8px 20px; background: rgba(255, 255, 255, 0.95); border-radius: 50px; box-shadow: 0 2px 10px rgba(87, 123, 184, 0.12); transition: all 0.3s; position: relative; z-index: 1000;" onmouseover="this.style.boxShadow='0 4px 20px rgba(87, 123, 184, 0.2)'; this.style.background='rgba(255, 255, 255, 1)';" onmouseout="this.style.boxShadow='0 2px 10px rgba(87, 123, 184, 0.12)'; this.style.background='rgba(255, 255, 255, 0.95)';" onclick="toggleProfile()">
        @php
            $admin = Auth::guard('admin')->user();
            $initials = $admin && isset($admin->nama_admin) ? strtoupper(substr($admin->nama_admin, 0, 2)) : 'AD';
            $adminName = $admin && isset($admin->nama_admin) ? $admin->nama_admin : 'Admin Admin';
            $adminRole = $admin && isset($admin->jabatan) ? $admin->jabatan : 'Administrator';
        @endphp
        <div class="avatar me-3" style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1rem; box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);">
            {{ $initials }}
        </div>
        <div class="profile-info me-3">
            <div class="profile-name" style="font-size: 0.95rem; font-weight: 600; color: #2d3748; line-height: 1.2;">
                {{ $adminName }}
            </div>
            <div class="profile-role" style="font-size: 0.8rem; color: #94a3b8;">{{ $adminRole }}</div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#94a3b8" viewBox="0 0 16 16" style="transition: transform 0.3s;" onmouseover="this.style.transform='rotate(180deg)';" onmouseout="this.style.transform='rotate(0deg)';">
            <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
        </svg>
        
        <!-- Profile Dropdown -->
        <div id="profileDropdown" class="dropdown-menu" style="display: none; position: absolute; top: 60px; right: 0; background: white; border-radius: 12px; box-shadow: 0 8px 32px rgba(87, 123, 184, 0.25), 0 0 0 1px rgba(0,0,0,0.05); min-width: 220px; z-index: 9999; overflow: hidden; animation: slideDown 0.3s ease;">
            <div style="padding: 12px 0;">
                <div style="padding: 12px 20px; border-bottom: 1px solid #e2e8f0;">
                    <div style="font-size: 0.9rem; font-weight: 600; color: #2d3748;">{{ $adminName }}</div>
                    <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">{{ $adminRole }}</div>
                </div>
                
                <a href="{{ route('admin.profile.edit') }}" style="display: block; padding: 10px 20px; color: #2d3748; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7f9fc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';">Profil
                    👤 Profil Saya
                </a>
                <a href="{{ route('admin.profile.change-password') }}" style="display: block; padding: 10px 20px; color: #2d3748; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7f9fc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';">
                    🔐 Ganti Password
                </a>
                <a href="{{ route('admin.activity.index') }}" style="display: block; padding: 10px 20px; color: #2d3748; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7f9fc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';">
                    📊 Aktivitas Saya
                </a>
                <hr style="margin: 8px 0; border: none; border-top: 1px solid #e2e8f0;">
                <a href="javascript:void(0)" onclick="logout()" style="display: block; padding: 10px 20px; color: #ef4444; text-decoration: none; font-size: 0.9rem; transition: all 0.2s; font-weight: 500;" onmouseover="this.style.backgroundColor='#fee2e2'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';">
                    🚪 Logout
                </a>
            </div>
        </div>
    </div>
</div>

<h3 class="mb-4" style="font-size: 1.85rem; font-weight: 700; color: #2d3748; letter-spacing: -0.5px;">Dashboard</h3>

<!-- Main Statistics Row -->
<div class="row g-4 mb-4">
    <!-- Total Barang Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #00b4d8 0%, #0096c7 100%); color: white; border-radius: 20px; box-shadow: 0 8px 24px rgba(0, 180, 216, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(0, 180, 216, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(0, 180, 216, 0.3)';">
            <div class="card-body d-flex flex-column" style="padding: 1.75rem;">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white" viewBox="0 0 16 16">
                            <path d="M3 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h8V4a1 1 0 0 0-1-1H5zm7 3H4v5a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V6z"/>
                        </svg>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 0.95rem; font-weight: 500; opacity: 0.95;">Total Barang</h6>
                <h2 class="mb-1 fw-bold" style="font-size: 2.5rem; line-height: 1;">{{ \App\Models\Barang::count() }}</h2>
                <small class="mt-2" style="font-size: 0.9rem; opacity: 0.9;">Jumlah barang terdaftar</small>
            </div>
        </div>
    </div>

    <!-- Total Admin Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #20c997 0%, #17a589 100%); color: white; border-radius: 20px; box-shadow: 0 8px 24px rgba(32, 201, 151, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(32, 201, 151, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(32, 201, 151, 0.3)';">
            <div class="card-body d-flex flex-column" style="padding: 1.75rem;">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white" viewBox="0 0 16 16">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                        </svg>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 0.95rem; font-weight: 500; opacity: 0.95;">Total Admin</h6>
                <h2 class="mb-1 fw-bold" style="font-size: 2.5rem; line-height: 1;">{{ \App\Models\Admin::count() }}</h2>
                <small class="mt-2" style="font-size: 0.9rem; opacity: 0.9;">Jumlah akun admin</small>
            </div>
        </div>
    </div>

    <!-- Total Kategori Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #ff9f43 0%, #ee8328 100%); color: white; border-radius: 20px; box-shadow: 0 8px 24px rgba(255, 159, 67, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(255, 159, 67, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(255, 159, 67, 0.3)';">
            <div class="card-body d-flex flex-column" style="padding: 1.75rem;">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 16px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <i class="fas fa-tags" style="font-size: 32px; color: #fff;"></i>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 0.95rem; font-weight: 500; opacity: 0.95;">Total Kategori</h6>
                <h2 class="mb-1 fw-bold" style="font-size: 2.5rem; line-height: 1;">{{ \App\Models\Kategori::count() }}</h2>
                <small class="mt-2" style="font-size: 0.9rem; opacity: 0.9;">Jumlah kategori barang</small>
            </div>
        </div>
    </div>
</div>

<!-- Second Row: Clock, Total Spending, Charts -->
<div class="row g-4 mb-4">
    <!-- Clock Card -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(102, 126, 234, 0.3)';">
            <div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 2rem;">
                <div style="text-align: center;">
                    <div style="font-size: 0.95rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 10px; letter-spacing: 1px; font-weight: 600;">Waktu Sistem</div>
                    <div id="current-clock" class="fw-bold" style="font-size: 3rem; font-family: 'Courier New', monospace; line-height: 1;">00:00:00</div>
                    <div id="current-day" class="text-white-50 mt-2" style="font-size: 1rem; font-weight: 600;"></div>
                    <div id="current-date" class="text-white-50 mt-1" style="font-size: 0.9rem;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pengeluaran Card -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 20px; box-shadow: 0 8px 24px rgba(245, 87, 108, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(245, 87, 108, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(245, 87, 108, 0.3)';">
            <div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 2rem;">
                <div style="text-align: center;">
                    <div style="font-size: 0.95rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 10px; letter-spacing: 1px; font-weight: 600;">Total Pengeluaran</div>
                    <h2 class="mb-2 fw-bold" style="font-size: 1.8rem; margin: 0;">Rp {{ number_format(\App\Models\Barang::sum('harga_perolehan'), 0, ',', '.') }}</h2>
                    <small class="text-white-50 mt-2" style="font-size: 0.9rem;">Total biaya perolehan barang</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tren Barang Chart -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 4px 16px rgba(87, 123, 184, 0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(87, 123, 184, 0.1)';">
            <div class="card-header bg-white border-0 pt-3 pb-2" style="border-radius: 20px 20px 0 0;">
                <h5 class="card-title mb-0" style="font-size: 1.1rem; font-weight: 700; color: #577BB8;">Tren Barang</h5>
                <p class="text-muted small mb-0" style="font-size: 0.85rem;">Perkembangan barang</p>
            </div>
            <div class="card-body pt-2">
                <canvas id="chartBarang" style="height: 200px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Tren Pengeluaran Chart -->
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 4px 16px rgba(87, 123, 184, 0.1); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 16px rgba(87, 123, 184, 0.1)';">
            <div class="card-header bg-white border-0 pt-3 pb-2" style="border-radius: 20px 20px 0 0;">
                <h5 class="card-title mb-0" style="font-size: 1.1rem; font-weight: 700; color: #577BB8;">Tren Pengeluaran</h5>
                <p class="text-muted small mb-0" style="font-size: 0.85rem;">Perkembangan biaya</p>
            </div>
            <div class="card-body pt-2">
                <canvas id="chartSpending" style="height: 200px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Third Row: Activity and To-Do -->
<div class="row g-4">
    <!-- Aktivitas Admin Card -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 4px 16px rgba(87, 123, 184, 0.1); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';" onmouseout="this.style.boxShadow='0 4px 16px rgba(87, 123, 184, 0.1)';">
            <div class="card-body" style="padding: 2rem;">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #00b4d8 0%, #0096c7 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(0, 180, 216, 0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Aktivitas Admin</h5>
                        <p class="text-muted mb-0" style="font-size: 0.9rem;">Status admin online & offline</p>
                    </div>
                </div>
                
                <div class="admin-list" style="max-height: 300px; overflow-y: auto;">
                    @php
                        $admins = \App\Models\Admin::all();
                        // Get currently logged in admin
                        $currentAdmin = Auth::guard('admin')->user();
                        $currentUsername = $currentAdmin ? $currentAdmin->USERNAME : null;
                    @endphp
                    
                    <!-- Debug info (can view in browser console) -->
                    <script>
                        console.log('=== DASHBOARD SIMPLE - ADMIN STATUS ===');
                        console.log('Current Username:', '{{ $currentUsername }}');
                        console.log('Current Admin:', @json($currentAdmin));
                    </script>
                    
                    @foreach($admins as $admin)
                        @php
                            // Admin is online if their username matches the current logged-in admin
                            $isOnline = $currentUsername && ($admin->USERNAME === $currentUsername);
                            $colors = ['#667eea', '#20c997', '#ff9f43', '#f093fb', '#00b4d8'];
                            $colorIndex = $loop->index % count($colors);
                            $color = $colors[$colorIndex];
                        @endphp
                        <div class="admin-item d-flex align-items-center p-3 mb-3" style="background: {{ $isOnline ? '#f0fdf4' : '#f8f9fa' }}; border-radius: 12px; border-left: 4px solid {{ $color }}; transition: all 0.3s;" onmouseover="this.style.transform='translateX(5px)'; this.style.background='{{ $isOnline ? '#dcfce7' : '#e9ecef' }}';" onmouseout="this.style.transform='translateX(0)'; this.style.background='{{ $isOnline ? '#f0fdf4' : '#f8f9fa' }}';">
                            <div class="position-relative me-3">
                                <div class="avatar d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, {{ $color }} 0%, {{ $color }}dd 100%); color: white; font-weight: 700; font-size: 1.1rem;">
                                    {{ strtoupper(substr($admin->NAMA_ADMIN, 0, 2)) }}
                                </div>
                                <span class="status-indicator position-absolute {{ $isOnline ? 'pulse-dot' : '' }}" style="bottom: 2px; right: 2px; width: 14px; height: 14px; border-radius: 50%; background: {{ $isOnline ? '#22c55e' : '#94a3b8' }}; border: 3px solid white; {{ $isOnline ? 'box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);' : '' }}"></span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0" style="font-size: 1rem; font-weight: 600; color: #2d3748;">{{ $admin->NAMA_ADMIN }}</h6>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted" style="font-size: 0.85rem;">{{ $admin->USERNAME }}</small>
                                    <span class="mx-2" style="color: #cbd5e0;">•</span>
                                    <small style="font-size: 0.85rem; font-weight: 600; color: {{ $isOnline ? '#22c55e' : '#94a3b8' }};">
                                        {{ $isOnline ? '● Online' : '● Offline' }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- To-Do List Card -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 4px 16px rgba(87, 123, 184, 0.1); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';" onmouseout="this.style.boxShadow='0 4px 16px rgba(87, 123, 184, 0.1)';">
            <div class="card-body" style="padding: 2rem;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">To-Do List</h5>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">Daftar tugas harian</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm" onclick="addTodoItem()" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600;">
                        + Tambah
                    </button>
                </div>
                
                <div id="todoList" class="todo-list" style="max-height: 300px; overflow-y: auto;">
                    <div class="todo-item d-flex align-items-start p-3 mb-3" style="background: #f8f9fa; border-radius: 12px; border-left: 4px solid #667eea; transition: all 0.3s;" onmouseover="this.style.background='#e9ecef';" onmouseout="this.style.background='#f8f9fa';">
                        <div class="form-check me-3 mt-1">
                            <input class="form-check-input" type="checkbox" style="width: 20px; height: 20px; cursor: pointer;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1" style="font-size: 1rem; font-weight: 600; color: #2d3748;">Update data inventaris barang</h6>
                            <p class="mb-0 text-muted" style="font-size: 0.9rem;">Periksa dan perbarui semua data barang di gudang</p>
                            <small class="text-muted" style="font-size: 0.8rem;">30 Des 2025, 13:00 WIB</small>
                        </div>
                    </div>

                    <div class="todo-item d-flex align-items-start p-3 mb-3" style="background: #f8f9fa; border-radius: 12px; border-left: 4px solid #20c997; transition: all 0.3s;" onmouseover="this.style.background='#e9ecef';" onmouseout="this.style.background='#f8f9fa';">
                        <div class="form-check me-3 mt-1">
                            <input class="form-check-input" type="checkbox" checked style="width: 20px; height: 20px; cursor: pointer;">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1 text-decoration-line-through" style="font-size: 1rem; font-weight: 600; color: #94a3b8;">Backup database sistem</h6>
                            <p class="mb-0 text-muted text-decoration-line-through" style="font-size: 0.9rem;">Melakukan backup rutin untuk keamanan data</p>
                            <small class="text-success" style="font-size: 0.8rem;">✓ Selesai</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Clock functionality
function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    document.getElementById('current-clock').textContent = `${hours}:${minutes}:${seconds}`;
    
    const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    document.getElementById('current-day').textContent = dayNames[now.getDay()];
    
    const date = now.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('current-date').textContent = date;
}

updateClock();
setInterval(updateClock, 1000);

// Initialize Charts
document.addEventListener('DOMContentLoaded', function() {
    // Tren Barang Chart
    const ctxBarang = document.getElementById('chartBarang');
    if (ctxBarang) {
        new Chart(ctxBarang, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Jumlah Barang',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#00b4d8',
                    backgroundColor: 'rgba(0, 180, 216, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    // Tren Pengeluaran Chart
    const ctxSpending = document.getElementById('chartSpending');
    if (ctxSpending) {
        new Chart(ctxSpending, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Pengeluaran',
                    data: [5000000, 7500000, 6000000, 8500000, 7000000, 9000000],
                    borderColor: '#f5576c',
                    backgroundColor: 'rgba(245, 87, 108, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
});

function handleSearch(value) {
    const resultsDiv = document.getElementById('searchResults');
    if (value.trim() === '') {
        resultsDiv.style.display = 'none';
    } else {
        resultsDiv.style.display = 'block';
    }
}

function addTodoItem() {
    showToast({ title: 'Segera hadir', message: 'Fitur tambah to-do akan segera hadir!', type: 'info' });
}
</script>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
.pulse-dot {
    animation: pulse 2s infinite;
}
</style>

<script>
// Fungsi untuk update jam real-time
function updateClock() {
    const now = new Date();
    
    // Format jam dengan leading zeros (HH:MM:SS)
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    // Update jam di elemen current-clock
    const clockDisplay = document.getElementById('current-clock');
    if (clockDisplay) {
        clockDisplay.textContent = `${hours}:${minutes}:${seconds}`;
    }
    
    // Array nama hari dalam bahasa Indonesia
    const daysIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const dayName = daysIndo[now.getDay()];
    
    // Update hari di elemen current-day
    const dayDisplay = document.getElementById('current-day');
    if (dayDisplay) {
        dayDisplay.textContent = dayName;
    }
    
    // Array nama bulan dalam bahasa Indonesia
    const monthsIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const monthName = monthsIndo[now.getMonth()];
    
    // Format tanggal lengkap (DD Bulan YYYY)
    const date = now.getDate();
    const year = now.getFullYear();
    const dateString = `${date} ${monthName} ${year}`;
    
    // Update tanggal di elemen current-date
    const dateDisplay = document.getElementById('current-date');
    if (dateDisplay) {
        dateDisplay.textContent = dateString;
    }
}

// Jalankan pertama kali saat halaman dimuat
updateClock();

// Update setiap 1000ms (1 detik)
setInterval(updateClock, 1000);

// ===== NAVBAR DROPDOWN FUNCTIONS =====

// Toggle Profile Dropdown
function toggleProfile() {
    const dropdown = document.getElementById('profileDropdown');
    const isVisible = dropdown.style.display === 'block';
    
    // Close dropdown
    dropdown.style.display = isVisible ? 'none' : 'block';
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    // Check if click is outside the profile section
    if (!event.target.closest('.profile-section') && 
        !event.target.closest('#profileDropdown')) {
        document.getElementById('profileDropdown').style.display = 'none';
    }
});

// Handle Search functionality
function handleSearch(value) {
    const resultsDiv = document.getElementById('searchResults');
    const resultsContent = document.getElementById('searchResultsContent');
    
    if (!value.trim()) {
        resultsDiv.style.display = 'none';
        return;
    }
    
    // Mock search results
    const searchResults = [
        { type: 'Barang', name: 'Laptop Dell XPS 13', code: 'BRG001' },
        { type: 'Barang', name: 'Monitor LG 27"', code: 'BRG002' },
        { type: 'Admin', name: 'Ahmad Rizki', role: 'Super Admin' },
        { type: 'Kategori', name: 'Elektronik', total: '45 barang' },
        { type: 'Kategori', name: 'Furniture', total: '12 barang' },
        { type: 'Lokasi', name: 'Ruang Meeting 1', location: 'Lantai 2' }
    ];
    
    const filtered = searchResults.filter(item => 
        item.name.toLowerCase().includes(value.toLowerCase()) ||
        (item.code && item.code.toLowerCase().includes(value.toLowerCase()))
    );
    
    if (filtered.length === 0) {
        resultsContent.innerHTML = '<div style="padding: 20px; text-align: center; color: #94a3b8;">Tidak ada hasil ditemukan</div>';
    } else {
        resultsContent.innerHTML = filtered.map((item, index) => `
            <a href="javascript:void(0)" style="display: block; padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #2d3748; text-decoration: none; transition: all 0.2s;" 
               onmouseover="this.style.backgroundColor='#f7f9fc';" 
               onmouseout="this.style.backgroundColor='transparent';">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-size: 0.9rem; font-weight: 500;">${item.name}</div>
                        <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">${item.type} ${item.code ? '• ' + item.code : item.role ? '• ' + item.role : item.location ? '• ' + item.location : '• ' + item.total}</div>
                    </div>
                    <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 600;">${item.type}</span>
                </div>
            </a>
        `).join('');
    }
    
    resultsDiv.style.display = 'block';
}

// Logout function
function logout() {
    if (confirm('Apakah Anda yakin ingin logout?')) {
        // Submit form logout
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/logout';
        
        // Add CSRF token if available
        const token = document.querySelector('meta[name="csrf-token"]');
        if (token) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = '_token';
            input.value = token.getAttribute('content');
            form.appendChild(input);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Add CSS animation for dropdown slide
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .dropdown-menu {
        animation: slideDown 0.3s ease !important;
    }
`;
document.head.appendChild(style);
</script>

@endsection
