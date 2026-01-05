

<?php $__env->startSection('content'); ?>
<!-- Dashboard Updated: <?php echo e(date('Y-m-d H:i:s')); ?> -->
<div class="container-fluid" style="padding: 0 30px; overflow: visible;">

<!-- Top Header with Search & Profile -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; padding: 12px 0; gap: 20px;">
    <!-- Search Bar (Left) -->
    <div style="position: relative; flex: 1; max-width: 600px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#94a3b8" viewBox="0 0 16 16" 
            style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); pointer-events: none; z-index: 1;">
            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
        </svg>
        <input type="text" id="globalSearchInput" placeholder="Cari barang, admin, kategori..." 
            style="width: 100%; height: 48px; padding: 0 16px 0 48px; border: 2px solid #e2e8f0; border-radius: 50px; font-size: 15px; outline: none; transition: all 0.3s; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.05); line-height: 48px;"
            onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.15)'" 
            onblur="setTimeout(() => { this.style.borderColor='#e2e8f0'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'; }, 200);">
        <!-- Search Results -->
        <div id="globalSearchResults" style="display: none; position: absolute; top: 60px; left: 0; width: 100%; background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(0,0,0,0.15); max-height: 500px; overflow-y: auto; padding: 12px; z-index: 1000;">
            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.5; margin-bottom: 12px;">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
                <p style="margin: 0; font-size: 14px;">Ketik untuk mencari...</p>
            </div>
        </div>
    </div>
    
    <!-- User Profile (Right) -->
    <div style="display: flex; align-items: center; gap: 8px; position: relative; z-index: 100;">
        <?php
            $admin = Auth::guard('admin')->user();
            $initials = $admin && isset($admin->NAMA_ADMIN) ? strtoupper(substr($admin->NAMA_ADMIN, 0, 2)) : 'AD';
            $adminName = $admin && isset($admin->NAMA_ADMIN) ? $admin->NAMA_ADMIN : 'Admin';
            $adminRole = $admin && isset($admin->JABATAN) ? $admin->JABATAN : 'Admin';
        ?>
        <div class="profile-section d-flex align-items-center" style="cursor: pointer; height: 48px; padding: 0 16px; background: white; border-radius: 50px; box-shadow: 0 3px 12px rgba(87, 123, 184, 0.2); transition: all 0.3s; position: relative; border: 2px solid rgba(102, 126, 234, 0.15);" onmouseover="this.style.boxShadow='0 5px 20px rgba(87, 123, 184, 0.35)'; this.style.borderColor='rgba(102, 126, 234, 0.4)';" onmouseout="this.style.boxShadow='0 3px 12px rgba(87, 123, 184, 0.2)'; this.style.borderColor='rgba(102, 126, 234, 0.15)';" onclick="toggleProfile()">
            <div class="avatar me-2" style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 0.95rem; box-shadow: 0 3px 12px rgba(102, 126, 234, 0.5); flex-shrink: 0;">
                <?php echo e($initials); ?>

            </div>
            <div class="profile-info me-2" style="min-width: 0; line-height: 1.2;">
                <div class="profile-name" style="font-size: 0.95rem; font-weight: 600; color: #2d3748; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    <?php echo e($adminName); ?>

                </div>
                <div class="profile-role" style="font-size: 0.75rem; color: #94a3b8; white-space: nowrap;"><?php echo e($adminRole); ?></div>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#3730a3" viewBox="0 0 16 16" style="transition: transform 0.3s; flex-shrink: 0;" onmouseover="this.style.transform='rotate(180deg)';" onmouseout="this.style.transform='rotate(0deg)';">
                <path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/>
            </svg>
            
            <!-- Profile Dropdown -->
            <div id="profileDropdown" class="dropdown-menu modal-in" style="display: none; position: absolute; top: 60px; right: 0; background: white; border-radius: 16px; box-shadow: 0 10px 40px rgba(87, 123, 184, 0.3), 0 0 0 1px rgba(0,0,0,0.08); min-width: 240px; z-index: 9999; overflow: hidden; animation: slideDown 0.3s ease;">
                <div style="padding: 0;">
                    <div style="padding: 16px 20px; border-bottom: 2px solid #f0f4f8; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="avatar" style="width: 42px; height: 42px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; color: #667eea; font-weight: 700; font-size: 1rem; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);">
                                <?php echo e($initials); ?>

                            </div>
                            <div>
                                <div style="font-size: 1rem; font-weight: 700; color: white;"><?php echo e($adminName); ?></div>
                                <div style="font-size: 0.8125rem; color: rgba(255, 255, 255, 0.9); margin-top: 2px;"><?php echo e($adminRole); ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding: 8px 0;">
                        <a href="<?php echo e(route('admin.profile.edit')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: #2d3748; text-decoration: none; font-size: 1rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7fafc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';" onclick="closeAllDropdowns()">
                            <span style="font-size: 1.25rem;">👤</span>
                            <span style="font-weight: 500;">Profil Saya</span>
                        </a>
                        <a href="<?php echo e(route('admin.profile.change-password')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: #2d3748; text-decoration: none; font-size: 1rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7fafc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';" onclick="closeAllDropdowns()">
                            <span style="font-size: 1.25rem;">🔐</span>
                            <span style="font-weight: 500;">Ganti Password</span>
                        </a>
                        <a href="<?php echo e(route('admin.activity.index')); ?>" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: #2d3748; text-decoration: none; font-size: 1rem; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f7fafc'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';" onclick="closeAllDropdowns()">
                            <span style="font-size: 1.25rem;">📊</span>
                            <span style="font-weight: 500;">Aktivitas Saya</span>
                        </a>
                        <hr style="margin: 8px 0; border: none; border-top: 1px solid #e2e8f0;">
                        <a href="javascript:void(0)" onclick="logout()" style="display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: #ef4444; text-decoration: none; font-size: 1rem; transition: all 0.2s; font-weight: 500;" onmouseover="this.style.backgroundColor='#fef2f2'; this.style.paddingLeft='24px';" onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='20px';">
                            <span style="font-size: 1.25rem;">🚪</span>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    $kategoriOptions = \App\Models\Kategori::select('ID_KATEGORI','NAMA_KATEGORI')->orderBy('NAMA_KATEGORI')->get();
    $lokasiOptions = \App\Models\Lokasi::select('ID_LOKASI','NAMA_LOKASI')->orderBy('NAMA_LOKASI')->get();
?>

<!-- Menu Modal (reusable for settings / notifications / profile) -->
<div id="menuModalBackdrop" class="menu-modal-backdrop" style="display: none;">
    <div class="menu-modal">
        <div class="menu-modal-header">
            <h6 id="menuModalTitle" class="mb-0">Menu</h6>
            <button type="button" class="menu-modal-close" aria-label="Tutup" onclick="closeMenuModal()">✕</button>
        </div>
        <div id="menuModalContent" class="menu-modal-body"></div>
        <div class="menu-modal-footer" id="menuModalFooter">
            <button type="button" class="btn btn-secondary" onclick="closeMenuModal()">Tutup</button>
            <button type="button" class="btn btn-primary menu-modal-save" id="menuModalSave">Simpan</button>
        </div>
    </div>
</div>

<div class="d-flex align-items-center justify-content-between mb-3" style="gap: 12px; flex-wrap: wrap;">
    <h3 class="mb-0" style="font-size: 2rem; font-weight: 700; color: #2d3748; letter-spacing: -0.5px;">Dashboard</h3>
</div>

<!-- Main Statistics Row -->
<div class="row g-4 mb-3">
    <!-- Total Barang Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #00b4d8 0%, #0096c7 100%); color: white; border-radius: 20px; box-shadow: 0 15px 45px rgba(0, 180, 216, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 25px 60px rgba(0, 180, 216, 0.6), 0 10px 25px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 45px rgba(0, 180, 216, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1)';">
            <div class="card-body d-flex flex-column" style="padding: 2.25rem;">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 18px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="white" viewBox="0 0 16 16">
                            <path d="M3 4a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h8V4a1 1 0 0 0-1-1H5zm7 3H4v5a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V6z"/>
                        </svg>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 1rem; font-weight: 600; opacity: 0.9; letter-spacing: 0.3px;">Total Barang</h6>
                <h2 id="stat-barang-count" class="mb-1 fw-bold" style="font-size: 3rem; line-height: 1;"><?php echo e(\App\Models\Barang::count()); ?></h2>
                <small class="mt-2" style="font-size: 0.875rem; opacity: 0.85;">Jumlah barang terdaftar</small>
            </div>
        </div>
    </div>

    <!-- Total Admin Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #20c997 0%, #17a589 100%); color: white; border-radius: 20px; box-shadow: 0 15px 45px rgba(32, 201, 151, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 25px 60px rgba(32, 201, 151, 0.6), 0 10px 25px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 45px rgba(32, 201, 151, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1)';">
            <div class="card-body d-flex flex-column" style="padding: 2.25rem;">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 18px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="white" viewBox="0 0 16 16">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                        </svg>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 1rem; font-weight: 600; opacity: 0.9; letter-spacing: 0.3px;">Total Admin</h6>
                <h2 class="mb-1 fw-bold" style="font-size: 3rem; line-height: 1;"><?php echo e(\App\Models\Admin::count()); ?></h2>
                <small class="mt-2" style="font-size: 0.875rem; opacity: 0.85;">Jumlah akun admin</small>
            </div>
        </div>
    </div>

    <!-- Total Kategori Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #ff9f43 0%, #ee8328 100%); color: white; border-radius: 20px; box-shadow: 0 15px 45px rgba(255, 159, 67, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 25px 60px rgba(255, 159, 67, 0.6), 0 10px 25px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 45px rgba(255, 159, 67, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1)';">
            <div class="card-body d-flex flex-column" style="padding: 2.25rem;">
                <div class="d-flex align-items-start justify-content-between mb-4">
                    <div class="icon-box p-3" style="background: rgba(255, 255, 255, 0.2); border-radius: 18px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);">
                        <i class="fas fa-tags" style="font-size: 40px; color: #fff;"></i>
                    </div>
                </div>
                <h6 class="mb-2" style="font-size: 1rem; font-weight: 600; opacity: 0.9; letter-spacing: 0.3px;">Total Kategori</h6>
                <h2 class="mb-1 fw-bold" style="font-size: 3rem; line-height: 1;"><?php echo e(\App\Models\Kategori::count()); ?></h2>
                <small class="mt-2" style="font-size: 0.875rem; opacity: 0.85;">Jumlah kategori barang</small>
            </div>
        </div>
    </div>
</div>

<!-- Second Row: Clock, Total Spending -->
<div class="row g-3 mb-3">
    <!-- Clock Card -->
    <div class="col-lg-6 col-xl-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 20px; box-shadow: 0 15px 45px rgba(102, 126, 234, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s; overflow: hidden; transform: translateY(0);" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 25px 60px rgba(102, 126, 234, 0.6), 0 10px 25px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 45px rgba(102, 126, 234, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1)';">
            <div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 3rem 2.5rem; min-height: 240px; position: relative;">
                <!-- Decorative background element -->
                <div style="position: absolute; top: -50px; right: -50px; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; z-index: 0;"></div>
                
                <div style="text-align: center; width: 100%; position: relative; z-index: 1;">
                    <!-- Label -->
                    <div style="font-size: 1rem; color: rgba(255, 255, 255, 0.85); margin-bottom: 1.5rem; letter-spacing: 1px; font-weight: 600; text-transform: uppercase;">Waktu Sistem</div>
                    
                    <!-- Clock Display -->
                    <div id="current-clock" class="fw-bold" style="font-size: 3.5rem; font-family: 'Courier New', monospace; line-height: 1; margin-bottom: 1.5rem; letter-spacing: 3px; text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);">00 : 00 : 00</div>
                    
                    <!-- Day Display -->
                    <div id="current-day" style="font-size: 1.125rem; font-weight: 600; color: rgba(255, 255, 255, 0.95); margin-bottom: 0.5rem;"></div>
                    
                    <!-- Date Display -->
                    <div id="current-date" style="font-size: 1rem; color: rgba(255, 255, 255, 0.85); line-height: 1.4;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pengeluaran Card -->
    <?php $totalPengeluaran = (int) \App\Models\Barang::sum('HARGA_PEROLEHAN'); ?>
    <div class="col-lg-6 col-xl-6">
        <div class="card border-0 h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 20px; box-shadow: 0 15px 45px rgba(245, 87, 108, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 25px 60px rgba(245, 87, 108, 0.6), 0 10px 25px rgba(0, 0, 0, 0.15)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 15px 45px rgba(245, 87, 108, 0.5), 0 5px 15px rgba(0, 0, 0, 0.1)';">
            <div class="card-body d-flex flex-column justify-content-center align-items-center" style="padding: 2.5rem; min-height: 200px;">
                <div style="text-align: center; width: 100%;">
                    <div style="font-size: 1rem; color: rgba(255, 255, 255, 0.9); margin-bottom: 12px; letter-spacing: 1px; font-weight: 600;">Total Pengeluaran</div>
                    <h2 id="stat-total-pengeluaran" class="mb-2 fw-bold" style="font-size: 2.75rem; margin: 0;">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></h2>
                    <small class="text-white-50 mt-2" style="font-size: 0.875rem;">Total biaya perolehan barang</small>
                </div>
            </div>
        </div>
    </div>


<?php
    $chartMonths = [];
    $chartBarangCounts = [];
    $chartSpendingMonths = [];
    $chartSpendingData = [];
    $isBarangSimulated = false;
    $isSpendingSimulated = false;

    for ($i = 5; $i >= 0; $i--) {
        $start = \Carbon\Carbon::now()->subMonths($i)->startOfMonth();
        $end = \Carbon\Carbon::now()->subMonths($i)->endOfMonth();

        $chartMonths[] = $start->format('M Y');
        $chartSpendingMonths[] = $start->format('M Y');

        $chartBarangCounts[] = \App\Models\Barang::whereBetween('TANGGAL_INPUT', [$start, $end])->count();
        $chartSpendingData[] = round(\App\Models\Barang::whereBetween('TANGGAL_INPUT', [$start, $end])->sum('HARGA_PEROLEHAN') / 1000000, 2);
    }

    // Fallback simulasi bila data kosong, supaya grafik tetap terlihat
    if (array_sum($chartBarangCounts) === 0) {
        $chartBarangCounts = [3, 4, 5, 7, 9, 11];
        $isBarangSimulated = true;
    }
    if (array_sum($chartSpendingData) === 0) {
        $chartSpendingData = [1.2, 1.6, 2.1, 2.8, 3.4, 4.0]; // dalam juta
        $isSpendingSimulated = true;
    }

    $totalBarangSixMonths = array_sum($chartBarangCounts);
    $totalSpendingSixMonths = array_sum($chartSpendingData);

    // Data untuk placeholder SVG sederhana (selalu tampil bila Chart.js gagal)
    $sparkW = 320; $sparkH = 140; $pad = 10;
    $bkMax = max($chartBarangCounts); $bkMin = min($chartBarangCounts);
    $spMax = max($chartSpendingData); $spMin = min($chartSpendingData);
    $bkRange = $bkMax - $bkMin ?: 1; $spRange = $spMax - $spMin ?: 1;
    $bkStep = count($chartBarangCounts) > 1 ? $sparkW / (count($chartBarangCounts) - 1) : 0;
    $spStep = count($chartSpendingData) > 1 ? $sparkW / (count($chartSpendingData) - 1) : 0;
    $bkPath = '';
    foreach ($chartBarangCounts as $i => $val) {
        $x = $i * $bkStep;
        $y = $sparkH - $pad - (($val - $bkMin) / $bkRange) * ($sparkH - 2 * $pad);
        $bkPath .= ($i === 0 ? 'M' : 'L') . round($x, 2) . ' ' . round($y, 2) . ' ';
    }
    $spPath = '';
    foreach ($chartSpendingData as $i => $val) {
        $x = $i * $spStep;
        $y = $sparkH - $pad - (($val - $spMin) / $spRange) * ($sparkH - 2 * $pad);
        $spPath .= ($i === 0 ? 'M' : 'L') . round($x, 2) . ' ' . round($y, 2) . ' ';
    }
?>

<!-- Third Row: Activity and To-Do -->
<div class="row g-3">
    <!-- Aktivitas Admin Card -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 10px 35px rgba(87, 123, 184, 0.15), 0 3px 10px rgba(0, 0, 0, 0.08); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 50px rgba(87, 123, 184, 0.22), 0 6px 18px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 35px rgba(87, 123, 184, 0.15), 0 3px 10px rgba(0, 0, 0, 0.08)';">
            <div class="card-body" style="padding: 2.5rem;">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #00b4d8 0%, #0096c7 100%); border-radius: 18px; box-shadow: 0 4px 15px rgba(0, 180, 216, 0.3);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white" viewBox="0 0 24 24">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Aktivitas Admin</h5>
                        <p class="text-muted mb-0" style="font-size: 1rem;">Status admin online & offline</p>
                    </div>
                </div>
                
                <div class="admin-list" style="max-height: 300px; overflow-y: auto;">
                    <?php
                        $admins = \App\Models\Admin::all();
                        // Get currently logged in admin
                        $currentAdmin = Auth::guard('admin')->user();
                        $currentUsername = $currentAdmin ? $currentAdmin->USERNAME : null;
                        // Debug: Show who is logged in
                        // dd('Current Username: ' . $currentUsername, 'Current Admin ID: ' . ($currentAdmin ? $currentAdmin->ID_ADMIN : 'none'));
                    ?>
                    
                    <!-- Debug info (hidden, can be viewed in browser inspector) -->
                    <div style="display: none;" data-debug-current-username="<?php echo e($currentUsername); ?>" data-debug-current-admin-id="<?php echo e($currentAdmin ? $currentAdmin->ID_ADMIN : 'none'); ?>"></div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            // Admin is online if their username matches the current logged-in admin
                            $isOnline = $currentUsername && ($admin->USERNAME === $currentUsername);
                            $colors = ['#667eea', '#20c997', '#ff9f43', '#f093fb', '#00b4d8'];
                            $colorIndex = $loop->index % count($colors);
                            $color = $colors[$colorIndex];
                            
                            // Calculate last activity time (you can later fetch from log_aktivitas table)
                            if ($isOnline) {
                                $lastSeen = 'Aktif sekarang';
                            } else {
                                // Get last activity from log_aktivitas
                                $lastActivity = \App\Models\LogAktivitas::where('ADMIN_ID', $admin->ID_ADMIN)
                                    ->orderBy('WAKTU_AKTIVITAS', 'desc')
                                    ->first();
                                
                                if ($lastActivity) {
                                    $lastTime = \Carbon\Carbon::parse($lastActivity->WAKTU_AKTIVITAS);
                                    $diffMinutes = $lastTime->diffInMinutes(now());
                                    $diffHours = $lastTime->diffInHours(now());
                                    $diffDays = $lastTime->diffInDays(now());
                                    
                                    if ($diffMinutes < 60) {
                                        $lastSeen = 'Offline ' . $diffMinutes . ' menit yang lalu';
                                    } elseif ($diffHours < 24) {
                                        $lastSeen = 'Offline ' . $diffHours . ' jam yang lalu';
                                    } else {
                                        $lastSeen = 'Offline ' . $diffDays . ' hari yang lalu';
                                    }
                                } else {
                                    $lastSeen = 'Belum ada aktivitas';
                                }
                            }
                        ?>
                        <div class="admin-item d-flex align-items-center p-3 mb-3" 
                             data-username="<?php echo e($admin->USERNAME); ?>" 
                             data-admin-name="<?php echo e($admin->NAMA_ADMIN); ?>"
                             data-is-online="<?php echo e($isOnline ? 'true' : 'false'); ?>"
                             style="background: <?php echo e($isOnline ? '#f0fdf4' : '#f8f9fa'); ?>; border-radius: 12px; border-left: 4px solid <?php echo e($color); ?>; transition: all 0.3s;" 
                             onmouseover="this.style.transform='translateX(5px)'; this.style.background='<?php echo e($isOnline ? '#dcfce7' : '#e9ecef'); ?>'" 
                             onmouseout="this.style.transform='translateX(0)'; this.style.background='<?php echo e($isOnline ? '#f0fdf4' : '#f8f9fa'); ?>'">
                            <div class="position-relative me-3">
                                <div class="avatar d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, <?php echo e($color); ?> 0%, <?php echo e($color); ?>dd 100%); color: white; font-weight: 700; font-size: 1.1rem;">
                                    <?php echo e(strtoupper(substr($admin->NAMA_ADMIN, 0, 2))); ?>

                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isOnline): ?>
                                <span class="status-indicator position-absolute pulse-dot" style="bottom: 2px; right: 2px; width: 14px; height: 14px; border-radius: 50%; background: #22c55e; border: 3px solid white; box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);"></span>
                                <?php else: ?>
                                <span class="status-indicator position-absolute" style="bottom: 2px; right: 2px; width: 14px; height: 14px; border-radius: 50%; background: #94a3b8; border: 3px solid white;"></span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <h6 class="mb-0" style="font-size: 1.05rem; font-weight: 700; color: #2d3748;"><?php echo e($admin->NAMA_ADMIN); ?></h6>
                                    <small class="admin-status-text badge" style="font-size: 0.75rem; font-weight: 600; padding: 4px 10px; border-radius: 20px; background: <?php echo e($isOnline ? '#d1fae5' : '#f1f5f9'); ?>; color: <?php echo e($isOnline ? '#047857' : '#64748b'); ?>;">
                                        <?php echo e($isOnline ? '● Online' : '● Offline'); ?>

                                    </small>
                                </div>
                                <div class="d-flex align-items-center mb-1">
                                    <small class="text-muted" style="font-size: 0.85rem;"><strong>Username:</strong> <span class="admin-username"><?php echo e($admin->USERNAME); ?></span></small>
                                </div>
                                <small class="admin-last-seen text-muted" style="font-size: 0.8rem; display: block; margin-top: 4px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 4px;">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                                    </svg>
                                    <?php echo e($lastSeen); ?>

                                </small>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- To-Do List Card -->
    <div class="col-lg-6">
        <div class="card border-0 h-100" style="background: white; border-radius: 20px; box-shadow: 0 10px 35px rgba(87, 123, 184, 0.15), 0 3px 10px rgba(0, 0, 0, 0.08); transition: all 0.3s; transform: translateY(0);" onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 18px 50px rgba(87, 123, 184, 0.22), 0 6px 18px rgba(0, 0, 0, 0.12)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 35px rgba(87, 123, 184, 0.15), 0 3px 10px rgba(0, 0, 0, 0.08)';">
            <div class="card-body" style="padding: 2.5rem;">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="d-flex align-items-center">
                        <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 18px; box-shadow: 0 4px 15px rgba(245, 87, 108, 0.3);">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="white" viewBox="0 0 24 24">
                                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        </div>
                        <div>
                            <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">To-Do List</h5>
                            <p class="text-muted mb-0" style="font-size: 1rem;">Daftar tugas harian</p>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm" onclick="addTodoItem()" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; padding: 8px 16px; border-radius: 8px; font-weight: 600;">
                        + Tambah
                    </button>
                </div>
                
                <div id="todoList" class="todo-list" style="max-height: 300px; overflow-y: auto; padding-right: 5px;">
                    <!-- To-do items will be loaded here -->
                </div>
                
                <!-- Empty state -->
                <div id="todoEmptyState" class="text-center py-5" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="#cbd5e0" viewBox="0 0 24 24" style="opacity: 0.5;">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1z"/>
                    </svg>
                    <p class="text-muted mt-3" style="font-size: 1rem;">Belum ada tugas</p>
                    <p class="text-muted" style="font-size: 0.875rem;">Klik tombol "+ Tambah" untuk membuat tugas baru</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit To-Do -->
<div class="modal fade" id="todoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div class="modal-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 20px 20px 0 0; padding: 1.5rem;">
                <h5 class="modal-title text-white" id="todoModalTitle" style="font-weight: 700;">
                    <i class="fas fa-clipboard-list me-2"></i>Tambah Tugas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 2rem;">
                <form id="todoForm">
                    <div class="mb-4">
                        <label for="todoTitle" class="form-label" style="font-weight: 600; color: #2d3748; font-size: 0.95rem;">
                            Judul Tugas <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="todoTitle" placeholder="Contoh: Update data inventaris barang" 
                               style="border-radius: 10px; padding: 0.75rem; border: 2px solid #e2e8f0; font-size: 0.95rem;"
                               required maxlength="100">
                        <small class="text-muted" style="font-size: 0.8rem;">Maksimal 100 karakter</small>
                    </div>
                    <div class="mb-4">
                        <label for="todoDescription" class="form-label" style="font-weight: 600; color: #2d3748; font-size: 0.95rem;">
                            Deskripsi <span class="text-muted" style="font-weight: 400;">(Opsional)</span>
                        </label>
                        <textarea class="form-control" id="todoDescription" rows="3" placeholder="Tambahkan detail tugas..."
                                  style="border-radius: 10px; padding: 0.75rem; border: 2px solid #e2e8f0; font-size: 0.95rem;"
                                  maxlength="300"></textarea>
                        <small class="text-muted" style="font-size: 0.8rem;">Maksimal 300 karakter</small>
                    </div>
                    <input type="hidden" id="todoIndex" value="">
                </form>
            </div>
            <div class="modal-footer" style="border-top: 2px solid #f1f5f9; padding: 1.5rem;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600;">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                <button type="button" class="btn" onclick="saveTodoFromModal()" 
                        style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border: none; border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600;">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Delete To-Do -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content" style="border-radius: 16px; border: none;">
            <div class="modal-body text-center" style="padding: 2rem;">
                <div class="mb-3">
                    <div style="width: 64px; height: 64px; border-radius: 50%; background: #fee2e2; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-trash-alt" style="font-size: 28px; color: #dc2626;"></i>
                    </div>
                </div>
                <h5 class="mb-2" style="font-weight: 700; color: #2d3748;">Hapus Tugas?</h5>
                <p class="text-muted mb-4" style="font-size: 0.9rem;">Tugas yang dihapus tidak dapat dikembalikan</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600;">
                        Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDeleteTodo()" style="border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600;">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Clock functionality - Update realtime every second
let clockInterval = null;

function updateClock() {
    const now = new Date();
    
    // Format hours, minutes, seconds dengan padding 0
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    
    // Update jam dengan format HH : MM : SS
    const clockElement = document.getElementById('current-clock');
    if (clockElement) {
        clockElement.textContent = `${hours} : ${minutes} : ${seconds}`;
    }
    
    // Array nama hari dalam Bahasa Indonesia
    const dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const dayElement = document.getElementById('current-day');
    if (dayElement) {
        dayElement.textContent = dayNames[now.getDay()];
    }
    
    // Array nama bulan dalam Bahasa Indonesia
    const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    const day = now.getDate();
    const month = monthNames[now.getMonth()];
    const year = now.getFullYear();
    
    // Update tanggal dengan format: tanggal bulan tahun
    const dateElement = document.getElementById('current-date');
    if (dateElement) {
        dateElement.textContent = `${day} ${month} ${year}`;
    }
}

function formatRupiah(value) {
    const number = Number(value || 0);
    return `Rp ${new Intl.NumberFormat('id-ID').format(number)}`;
}

// Jalankan saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    // Debug: Log current admin status
    const debugDiv = document.querySelector('[data-debug-current-username]');
    if (debugDiv) {
        const currentUsername = debugDiv.getAttribute('data-debug-current-username');
        const currentAdminId = debugDiv.getAttribute('data-debug-current-admin-id');
        console.log('=== ADMIN STATUS DEBUG ===');
        console.log('Current Logged In Username:', currentUsername);
        console.log('Current Admin ID:', currentAdminId);
        
        // Check all admin items
        const adminItems = document.querySelectorAll('.admin-item');
        console.log('Total admin items:', adminItems.length);
        adminItems.forEach((item, index) => {
            const username = item.getAttribute('data-username');
            const isOnline = item.getAttribute('data-is-online');
            const adminName = item.getAttribute('data-admin-name');
            console.log(`Admin ${index + 1}: ${adminName} (${username}) - Online: ${isOnline} - Match: ${username === currentUsername}`);
        });
        console.log('=========================');
    }
    
    // Panggil langsung saat DOM siap
    updateClock();
    
    // Initialize notifications on page load
    loadNotifications();
    
    // Update setiap detik (1000ms = 1 detik)
    clockInterval = setInterval(updateClock, 1000);
    
    // Set admin status real-time (online = current logged-in user)
    applyRealAdminStatus();
    
    // Load to-do list from localStorage
    loadTodoList();
});

// Cleanup interval jika halaman ditutup
window.addEventListener('beforeunload', function() {
    if (clockInterval) {
        clearInterval(clockInterval);
    }
});

// Simulasi Aktivitas Admin
function startAdminActivitySimulation() {
    const adminItems = document.querySelectorAll('.admin-item');
    if (adminItems.length === 0) return;
    
    // Definisi status spesifik untuk setiap username
    const adminStatusConfig = {
        'admin1': { isOnline: true, offlineTime: null },
        'admin2': { isOnline: false, offlineTime: '5 menit yang lalu' },
        'admin3': { isOnline: false, offlineTime: '2 jam yang lalu' },
        'admin4': { isOnline: true, offlineTime: null },
        'admin5': { isOnline: false, offlineTime: '1 hari yang lalu' },
        'superadmin': { isOnline: true, offlineTime: null },
        'ADM001': { isOnline: true, offlineTime: null },
        'ADM002': { isOnline: false, offlineTime: '15 menit yang lalu' },
        'ADM003': { isOnline: false, offlineTime: '3 jam yang lalu' },
    };
    
    // Array untuk menyimpan status setiap admin
    const adminStates = Array.from(adminItems).map((item) => {
        const username = item.getAttribute('data-username')?.toLowerCase() || '';
        const config = adminStatusConfig[username] || { 
            isOnline: Math.random() > 0.5, 
            offlineTime: getRandomTimeFormat() 
        };
        
        return {
            element: item,
            username: username,
            isOnline: config.isOnline,
            offlineTime: config.offlineTime,
            lastUpdate: Date.now(),
            updateInterval: Math.random() * 15000 + 10000 // 10-25 detik
        };
    });
    
    // Status admin real (online hanya user yang sedang login)
    function applyRealAdminStatus() {
        const adminItems = document.querySelectorAll('.admin-item');
        if (adminItems.length === 0) return;

        const currentUsername = document.body.getAttribute('data-current-username')?.toLowerCase() || '';

        adminItems.forEach((item) => {
            const username = item.getAttribute('data-username')?.toLowerCase() || '';
            const isOnline = username === currentUsername;
            const offlineText = isOnline ? null : 'Offline';
            updateAdminStatus(item, isOnline, offlineText);
        });
    }
        } else {
            // Gunakan offlineTime yang sudah ditentukan atau generate random
            const timeText = offlineTime || getRandomTimeFormat();
            lastSeenText.innerHTML = `<i class="fas fa-clock" style="margin-right: 4px; font-size: 0.75rem;"></i>Offline ${timeText}`;
        }
    }
    
    // Animasi transisi
    adminElement.style.transition = 'all 0.5s ease';
    adminElement.style.transform = 'scale(1.02)';
    setTimeout(() => {
        adminElement.style.transform = 'scale(1)';
    }, 300);
}

// Fungsi untuk generate format waktu random yang realistis
function getRandomTimeFormat() {
    const rand = Math.random();
    
    if (rand < 0.3) {
        // Detik (5-59 detik)
        const seconds = Math.floor(Math.random() * 55) + 5;
        return `${seconds} detik yang lalu`;
    } else if (rand < 0.6) {
        // Menit (1-59 menit)
        const minutes = Math.floor(Math.random() * 59) + 1;
        return `${minutes} menit yang lalu`;
    } else if (rand < 0.85) {
        // Jam (1-23 jam)
        const hours = Math.floor(Math.random() * 23) + 1;
        return `${hours} jam yang lalu`;
    } else {
        // Hari (1-7 hari)
        const days = Math.floor(Math.random() * 7) + 1;
        return `${days} hari yang lalu`;
    }
}

function handleSearch(value) {
    const resultsDiv = document.getElementById('searchResults');
    if (value.trim() === '') {
        resultsDiv.style.display = 'none';
    } else {
        resultsDiv.style.display = 'block';
    }
}

// Settings Panel Toggle
function toggleSettingsPanel() {
    if (document.getElementById('settingsPanel')) {
        document.getElementById('settingsPanel').remove();
        return;
    }
    
    const panel = document.createElement('div');
    panel.id = 'settingsPanel';
    panel.innerHTML = `
        <div style="padding: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #f0f0f0;">
                <h6 style="margin: 0; font-size: 1.2rem; font-weight: 700; color: #2d3748;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#667eea" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 8px;">
                        <path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/>
                    </svg>
                    Quick Settings
                </h6>
                <button onclick="document.getElementById('settingsPanel').remove()" style="background: transparent; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer; padding: 0; line-height: 1;" onmouseover="this.style.color='#667eea'" onmouseout="this.style.color='#94a3b8'">×</button>
            </div>
            
            <!-- Setting Total Pengeluaran -->
            <div style="background: linear-gradient(135deg, rgba(240, 147, 251, 0.1) 0%, rgba(245, 87, 108, 0.1) 100%); padding: 1.25rem; border-radius: 12px; margin-bottom: 1rem; border-left: 4px solid #f093fb;">
                <div style="display: flex; align-items: center; margin-bottom: 0.75rem;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; margin-right: 1rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="white" viewBox="0 0 24 24">
                            <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                        </svg>
                    </div>
                    <div style="flex: 1;">
                        <h6 style="margin: 0; font-size: 1rem; font-weight: 700; color: #2d3748;">Setting Total Pengeluaran</h6>
                        <p style="margin: 0; font-size: 0.875rem; color: #64748b;">Card dikunci untuk selalu ditampilkan agar data pengeluaran selalu terlihat.</p>
                    </div>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem; background: white; border-radius: 8px;">
                    <div style="flex: 1;">
                        <div style="font-size: 1rem; font-weight: 600; color: #4a5568;">Card Total Pengeluaran</div>
                        <div style="font-size: 0.875rem; color: #64748b;">Selalu aktif demi konsistensi dashboard.</div>
                    </div>
                    <div class="form-check form-switch" style="margin: 0;">
                        <input class="form-check-input" type="checkbox" role="switch" checked disabled style="width: 3rem; height: 1.5rem; cursor: not-allowed; border: 2px solid #e2e8f0; background-color: #667eea;">
                    </div>
                </div>
                <div style="margin-top: 0.75rem; font-size: 0.8125rem; color: #64748b;">Card akan tetap tampil bahkan jika data kosong (ditampilkan sebagai Rp 0).</div>
            
            </div>
            
            <!-- Link ke Pengaturan Lengkap -->
            <div style="text-align: center; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                <a href="<?php echo e(route('settings.index')); ?>" style="color: #667eea; font-weight: 600; text-decoration: none; font-size: 1rem; display: inline-flex; align-items: center;" onmouseover="this.style.color='#764ba2';" onmouseout="this.style.color='#667eea';">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px;">
                        <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                        <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319z"/>
                    </svg>
                    Lihat Semua Pengaturan
                </a>
            </div>
        </div>
    `;
    panel.style.cssText = 'position: fixed; top: 80px; right: 30px; width: 480px; background: white; border-radius: 20px; box-shadow: 0 12px 40px rgba(87, 123, 184, 0.25); z-index: 9999; animation: slideIn 0.3s ease-out;';
    document.body.appendChild(panel);
    
    // Close on outside click
    setTimeout(() => {
        document.addEventListener('click', function closePanel(e) {
            if (!panel.contains(e.target) && !e.target.closest('.settings-button')) {
                panel.remove();
                document.removeEventListener('click', closePanel);
            }
        });
    }, 100);
}

// Notification system - NO LONGER USE OLD IMPLEMENTATION - Removed in favor of new load-based system

function markAllAsRead() {
    // Call the feedback version
    markAllAsReadWithFeedback();
}

</script>

<style>
@keyframes pulse {
    0%, 100% { 
        opacity: 1; 
        transform: scale(1);
    }
    50% { 
        opacity: 0.7; 
        transform: scale(1.1);
    }
}

@keyframes bounce {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.2); }
}

.barang-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 14000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.barang-modal {
    width: 100%;
    max-width: 500px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 20px 70px rgba(0,0,0,0.25);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    animation: modal-in 0.24s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.barang-modal-header {
    padding: 16px 18px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.barang-modal-body {
    padding: 16px 18px 4px;
}

.barang-modal-footer {
    padding: 12px 18px 16px;
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    background: #f8fafc;
}

.barang-modal-close {
    background: transparent;
    color: #fff;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
}

.pulse-dot {
    animation: pulse 2s infinite;
}

.menu-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 12000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    transition: opacity 0.2s ease;
}

.menu-modal-backdrop.show {
    opacity: 1;
}

.menu-modal {
    width: 100%;
    max-width: 500px;
    height: auto;
    max-height: 85vh;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 20px 70px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.15);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transform: translateY(12px);
    animation: modal-in 0.24s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
}

.menu-modal-header {
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-bottom: none;
    flex-shrink: 0;
}

.menu-modal-header h6 {
    font-size: 1.05rem;
    font-weight: 700;
    color: white;
    margin: 0;
}

.menu-modal-body {
    padding: 14px 20px;
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
}

.menu-modal-body::-webkit-scrollbar {
    width: 6px;
}

.menu-modal-body::-webkit-scrollbar-track {
    background: transparent;
}

.menu-modal-body::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 3px;
}

.menu-modal-body::-webkit-scrollbar-thumb:hover {
    background: #a0aec0;
}

.menu-modal-footer {
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    flex-shrink: 0;
}

.menu-modal-close {
    border: none;
    background: transparent;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    color: #ffffff;
    padding: 2px 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.15s ease;
}

.menu-modal-close:hover {
    transform: scale(1.1);
}

.menu-modal-footer .btn {
    min-width: 90px;
    padding: 8px 16px;
    font-size: 0.9rem;
    font-weight: 500;
}

.menu-modal-footer .btn-secondary {
    background-color: #e2e8f0;
    color: #2d3748;
}

.menu-modal-footer .btn-secondary:hover {
    background-color: #cbd5e0;
    color: #1a202c;
}

.menu-modal-footer .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.menu-modal-footer .btn-primary:hover {
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    transform: translateY(-1px);
}

@keyframes modal-in {
    from { 
        opacity: 0; 
        transform: translateY(12px) scale(0.97);
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1);
    }
}

@media (max-width: 600px) {
    .menu-modal {
        max-width: calc(100% - 32px);
        max-height: 90vh;
        border-radius: 16px;
    }

    .menu-modal-header,
    .menu-modal-footer {
        padding: 16px 16px;
    }

    .menu-modal-body {
        padding: 12px 16px;
    }

    .menu-modal-header h6 {
        font-size: 1rem;
    }
}

@media (max-width: 400px) {
    .menu-modal-backdrop {
        padding: 12px;
    }

    .menu-modal {
        max-height: 95vh;
    }

    .menu-modal-footer {
        flex-direction: column-reverse;
        gap: 8px;
    }

    .menu-modal-footer .btn {
        width: 100%;
    }
}

.notification-dropdown-item {
    position: relative;
}

.notification-dot {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    box-shadow: 0 0 0 6px rgba(240, 147, 251, 0.12);
}

.notification-dropdown-item:not(.unread) .notification-dot {
    display: none;
}

/* Profile dropdown items inside modal */
.dropdown-menu {
    display: none;
}

.dropdown-menu a {
    padding: 12px 16px !important;
    margin: 0 !important;
    border-radius: 8px;
    transition: all 0.2s ease;
    color: #2d3748 !important;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 12px;
}

.dropdown-menu a:hover {
    background-color: #f0f4f8 !important;
    transform: translateX(4px);
}

.dropdown-menu a span {
    flex: 1;
    font-weight: 500;
}

.dropdown-menu a[href*="logout"] {
    color: #ef4444 !important;
}

.dropdown-menu a[href*="logout"]:hover {
    background-color: #fee2e2 !important;
}

.dropdown-menu hr {
    margin: 8px 0;
    border: none;
    border-top: 1px solid #e2e8f0;
}
</style>

<script>
function switchNotificationTab(tab) {
    // Hide all tabs
    document.getElementById('content-now').style.display = 'none';
    document.getElementById('content-past').style.display = 'none';
    
    // Remove active styling from all tabs
    document.getElementById('tab-now').style.color = '#94a3b8';
    document.getElementById('tab-now').style.borderBottomColor = 'transparent';
    document.getElementById('tab-past').style.color = '#94a3b8';
    document.getElementById('tab-past').style.borderBottomColor = 'transparent';
    
    // Show active tab and style it
    if (tab === 'now') {
        document.getElementById('content-now').style.display = 'block';
        document.getElementById('tab-now').style.color = '#667eea';
        document.getElementById('tab-now').style.borderBottomColor = '#667eea';
    } else if (tab === 'past') {
        document.getElementById('content-past').style.display = 'block';
        document.getElementById('tab-past').style.color = '#667eea';
        document.getElementById('tab-past').style.borderBottomColor = '#667eea';
    }
}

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
        clockDisplay.textContent = `${hours} : ${minutes} : ${seconds}`;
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

const dashboardApi = {
    search: '<?php echo e(route('dashboard-api.search')); ?>',
    notifications: '<?php echo e(route('dashboard-api.notifications')); ?>',
    readNotification: (id) => '<?php echo e(route('dashboard-api.notifications.read', ['notification' => 0])); ?>'.replace('/0', '/' + id),
    markAllNotifications: '<?php echo e(route('dashboard-api.notifications.mark-all')); ?>',
    settings: '<?php echo e(route('dashboard-api.settings')); ?>',
    saveSettings: '<?php echo e(route('dashboard-api.settings.save')); ?>',
    items: {
        store: '<?php echo e(route('dashboard-api.items.store')); ?>',
        update: (id) => '<?php echo e(route('dashboard-api.items.update', ['barang' => 0])); ?>'.replace('/0', '/' + id),
    }
};

const safeApiFetch = async (url, options = {}) => {
    const runner = typeof apiFetch === 'function' ? apiFetch : fetch;
    const response = await runner(url, options);

    // If global apiFetch already returned parsed JSON/text
    if (!(response instanceof Response)) {
        return response;
    }

    const contentType = response.headers.get('content-type') || '';
    const isJson = contentType.includes('application/json');
    const body = isJson ? await response.json() : await response.text();

    if (!response.ok) {
        const err = new Error(body?.message || `Request failed (${response.status})`);
        err.status = response.status;
        err.responseJSON = isJson ? body : null;
        throw err;
    }

    return body;
};

const notificationUIDefaults = { toastEnabled: true, toastDuration: 3000, animationEnabled: true, soundEnabled: false, results_limit: 5 };
let navbarSettingsCache = null;
let searchAbortController = null;
const searchMinChars = 2;

// Modal helpers for menus
const menuModalState = (() => {
    const backdrop = document.getElementById('menuModalBackdrop');
    const title = document.getElementById('menuModalTitle');
    const content = document.getElementById('menuModalContent');
    const saveBtn = document.getElementById('menuModalSave');
    const footer = document.getElementById('menuModalFooter');

    function showBackdrop() {
        if (!backdrop) return;
        backdrop.style.display = 'flex';
        requestAnimationFrame(() => backdrop.classList.add('show'));
    }

    function hideBackdrop() {
        if (!backdrop) return;
        backdrop.classList.remove('show');
        setTimeout(() => {
            backdrop.style.display = 'none';
        }, 180);
    }

    function setFooterDefault() {
        const cancelBtn = footer?.querySelector('.btn-secondary');
        if (cancelBtn) cancelBtn.onclick = closeMenuModal;
        if (saveBtn) {
            saveBtn.textContent = 'Simpan';
            saveBtn.onclick = handleMenuSave;
            saveBtn.style.display = 'inline-flex';
        }
    }

    return { backdrop, title, content, saveBtn, footer, showBackdrop, hideBackdrop, setFooterDefault };
})();

function openMenuModal(sourceId, titleText = 'Menu') {
    const source = document.getElementById(sourceId);
    if (!source || !menuModalState.content) return;
    menuModalState.title.textContent = titleText;
    
    // Clone and clean the dropdown content for modal display
    const contentClone = source.cloneNode(true);
    contentClone.style.display = 'block';
    contentClone.style.position = 'relative';
    contentClone.style.top = 'auto';
    contentClone.style.right = 'auto';
    contentClone.style.background = 'transparent';
    contentClone.style.borderRadius = '0';
    contentClone.style.boxShadow = 'none';
    contentClone.style.minWidth = 'auto';
    contentClone.style.animation = 'none';
    contentClone.style.border = 'none';
    
    menuModalState.content.innerHTML = '';
    menuModalState.content.appendChild(contentClone);
    menuModalState.setFooterDefault();
    menuModalState.showBackdrop();
}

function openConfirmModal({ title = 'Konfirmasi', message = '', confirmText = 'Ya', onConfirm = null } = {}) {
    if (!menuModalState.content) return;
    menuModalState.title.textContent = title;
    menuModalState.content.innerHTML = `<p class="mb-3">${message}</p>`;

    const cancelBtn = menuModalState.footer?.querySelector('.btn-secondary');
    if (cancelBtn) cancelBtn.onclick = closeMenuModal;

    if (menuModalState.saveBtn) {
        menuModalState.saveBtn.textContent = confirmText;
        menuModalState.saveBtn.onclick = () => {
            if (typeof onConfirm === 'function') onConfirm();
            closeMenuModal();
        };
        menuModalState.saveBtn.style.display = 'inline-flex';
    }

    menuModalState.showBackdrop();
}

function closeMenuModal() {
    menuModalState.hideBackdrop();
}

function handleMenuSave() {
    showToast({ title: 'Berhasil', message: 'Perubahan disimpan.', type: 'success' });
    closeMenuModal();
}

// Toggle menus as modal pop-up
function toggleSettings() {
    openMenuModal('settingsDropdown', 'Pengaturan');
}

function toggleNotifications() {
    const dropdown = document.getElementById('notificationsDropdown');
    if (!dropdown) return;
    
    loadNotifications();
    
    // Toggle display
    if (dropdown.style.display === 'none' || dropdown.style.display === '') {
        dropdown.style.display = 'block';
    } else {
        dropdown.style.display = 'none';
    }
}

function toggleProfile() {
    openMenuModal('profileDropdown', 'Profil');
}
// Close all menus
function closeAllDropdowns() {
    // Close notifications dropdown
    const notificationsDropdown = document.getElementById('notificationsDropdown');
    if (notificationsDropdown) {
        notificationsDropdown.style.display = 'none';
    }
    
    // Close modal
    closeMenuModal();
}

// Close modal when clicking backdrop
menuModalState.backdrop?.addEventListener('click', function(event) {
    if (event.target === menuModalState.backdrop) {
        closeMenuModal();
    }
});

// ===== ACTION FEEDBACK TOAST SYSTEM =====
// Uses existing showToast() from layouts/admin.blade.php

// Generic save/update handler with feedback
function saveWithFeedback(message = 'Perubahan berhasil disimpan') {
    showToast({ 
        title: 'Berhasil', 
        message: message, 
        type: 'success' 
    });
}

// Handle Search functionality
function handleSearch(value) {
    const resultsDiv = document.getElementById('searchResults');
    const resultsContent = document.getElementById('searchResultsContent');
    if (!resultsDiv || !resultsContent) return;

    const term = value.trim();
    if (term.length < searchMinChars) {
        resultsDiv.style.display = 'none';
        return;
    }

    if (searchAbortController) {
        searchAbortController.abort();
    }

    searchAbortController = new AbortController();
    resultsDiv.style.display = 'block';
    resultsContent.innerHTML = '<div style="padding: 16px; text-align: center; color: #94a3b8;">Memuat hasil...</div>';

    safeApiFetch(`${dashboardApi.search}?q=${encodeURIComponent(term)}`, { signal: searchAbortController.signal })
        .then((data) => {
            const results = data?.results || {};
            const sections = [
                { key: 'barang', label: 'Barang', badgeColor: '#667eea' },
                { key: 'admins', label: 'Admin', badgeColor: '#0ea5e9' },
                { key: 'kategori', label: 'Kategori', badgeColor: '#22c55e' },
                { key: 'lokasi', label: 'Lokasi', badgeColor: '#f97316' },
            ];

            const hasResults = sections.some(section => Array.isArray(results[section.key]) && results[section.key].length > 0);

            if (!hasResults) {
                resultsContent.innerHTML = '<div style="padding: 20px; text-align: center; color: #94a3b8;">Tidak ada hasil ditemukan</div>';
                return;
            }

            resultsContent.innerHTML = sections
                .filter(section => Array.isArray(results[section.key]) && results[section.key].length > 0)
                .map(section => {
                    const items = results[section.key].map(item => {
                        const meta = [item.kategori, item.lokasi, item.username, item.email].filter(Boolean).join(' • ');
                        return `
                            <a href="${item.url}" style="display: block; padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #2d3748; text-decoration: none; transition: all 0.2s;" 
                               onmouseover="this.style.backgroundColor='#f7f9fc';" 
                               onmouseout="this.style.backgroundColor='transparent';">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                                    <div style="min-width: 0;">
                                        <div style="font-size: 1rem; font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${item.name}</div>
                                        <div style="font-size: 0.8125rem; color: #94a3b8; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${meta || section.label}</div>
                                    </div>
                                    <span style="background: ${section.badgeColor}; color: white; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; white-space: nowrap;">${section.label}</span>
                                </div>
                            </a>
                        `;
                    }).join('');

                    return `
                        <div style="padding: 6px 0;">
                            <div style="padding: 6px 16px; font-size: 0.8125rem; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">${section.label}</div>
                            ${items}
                        </div>
                    `;
                })
                .join('');
        })
        .catch((error) => {
            if (error.name === 'AbortError') return;
            console.error('Search error', error);
            resultsContent.innerHTML = '<div style="padding: 16px; text-align: center; color: #ef4444;">Gagal memuat hasil pencarian</div>';
        })
        .finally(() => {
            searchAbortController = null;
        });
}

// Load notifications into the dropdown
async function loadNotifications() {
    const notificationsList = document.getElementById('notificationsList');
    if (!notificationsList) return;

    notificationsList.innerHTML = '<div style="padding: 16px; text-align: center; color: #94a3b8;">Memuat notifikasi...</div>';

    try {
        const data = await safeApiFetch(dashboardApi.notifications);
        const notifications = data?.notifications || [];
        const unreadCount = data?.unread ?? 0;

        updateNotificationBadge(unreadCount);

        if (!notifications.length) {
            notificationsList.innerHTML = `
                <div style="padding: 40px 20px; text-align: center; color: #94a3b8;">
                    <div style="font-size: 2rem; margin-bottom: 10px;">📭</div>
                    <div style="font-size: 0.9rem; font-weight: 500;">Tidak ada notifikasi</div>
                    <div style="font-size: 0.75rem; color: #cbd5e0; margin-top: 5px;">Anda akan mendapat pemberitahuan saat ada update</div>
                </div>
            `;
            return;
        }

        const iconMap = { barang: '📦', admin: '👤', kategori: '🏷️', lokasi: '📍', info: '🔔', success: '✅', warning: '⚠️', error: '⛔' };

        notificationsList.innerHTML = notifications.map(notif => {
            const unread = !notif.is_read;
            const icon = iconMap[notif.type] || '🔔';
            return `
                <a href="javascript:void(0)" 
                   class="notification-item ${unread ? 'unread' : ''}" 
                   data-notification-item
                   data-notification-id="${notif.id}"
                   style="display: flex; gap: 12px; padding: 14px 20px; color: #2d3748; text-decoration: none; transition: all 0.2s; border-left: 3px solid ${unread ? '#667eea' : 'transparent'}; position: relative; background: ${unread ? '#f0f4f8' : 'white'}; cursor: pointer;" 
                   onmouseover="this.style.backgroundColor='#f7fafc'; this.style.borderLeftColor='#667eea';" 
                   onmouseout="this.style.backgroundColor='${unread ? '#f0f4f8' : 'white'}'; this.style.borderLeftColor='${unread ? '#667eea' : 'transparent'}';" 
                   onclick="markNotificationAsRead('${notif.id}'); closeAllDropdowns();">
                    <span style="font-size: 1.3rem; flex-shrink: 0; user-select: none;">${icon}</span>
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-size: 0.9rem; font-weight: 600; color: #2d3748; margin-bottom: 4px;">${notif.title}</div>
                        <div style="font-size: 0.8rem; color: #64748b; margin-bottom: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${notif.message}</div>
                        <div style="font-size: 0.75rem; color: #94a3b8;">${notif.time}</div>
                    </div>
                    ${unread ? '<span class="notification-indicator" style="position: absolute; top: 50%; right: 16px; transform: translateY(-50%); width: 10px; height: 10px; background: #667eea; border-radius: 50%; animation: pulse 2s infinite;"></span>' : ''}
                </a>
            `;
        }).join('');
    } catch (error) {
        console.error('Load notifications error', error);
        notificationsList.innerHTML = '<div style="padding: 16px; text-align: center; color: #ef4444;">Gagal memuat notifikasi</div>';
    }
}

// Update badge number
function updateNotificationBadge(count) {
    const badge = document.getElementById('notificationBadge');
    if (!badge) return;
    
    badge.textContent = count;
    if (count > 0) {
        badge.style.display = 'flex';
    } else {
        badge.style.display = 'none';
    }
    
    // Also update notificationUI if available
    if (window.notificationUI && typeof window.notificationUI.setCount === 'function') {
        window.notificationUI.setCount(count, { animate: true });
    }
}

// Mark notification as read
async function markNotificationAsRead(notifId) {
    try {
        const data = await safeApiFetch(dashboardApi.readNotification(notifId), { method: 'POST' });
        updateNotificationBadge(data?.unread ?? 0);
        loadNotifications();
    } catch (error) {
        console.error('Mark notification read error', error);
        showToast({ title: 'Notifikasi', message: 'Gagal menandai notifikasi', type: 'error' });
    }
}

// Mark all as read with feedback
async function markAllAsReadWithFeedback() {
    try {
        const data = await safeApiFetch(dashboardApi.markAllNotifications, { method: 'POST' });
        updateNotificationBadge(data?.unread ?? 0);
        loadNotifications();
        showToast({ title: 'Notifikasi', message: 'Semua pesan telah dibaca', type: 'success' });
        closeAllDropdowns();
    } catch (error) {
        console.error('Mark all notifications error', error);
        showToast({ title: 'Notifikasi', message: 'Gagal memperbarui notifikasi', type: 'error' });
    }
}

// ===== NOTIFICATION UI SETTINGS =====
function getNotificationUISettings() {
    return { ...notificationUIDefaults, ...(navbarSettingsCache || {}) };
}

async function hydrateNotificationUISettings() {
    try {
        const data = await safeApiFetch(dashboardApi.settings);
        navbarSettingsCache = { ...notificationUIDefaults, ...(data?.settings || {}) };
    } catch (error) {
        console.error('Load notification UI settings error', error);
        navbarSettingsCache = { ...notificationUIDefaults };
    }
}

async function openNotificationUISettings() {
    await hydrateNotificationUISettings();
    const settings = getNotificationUISettings();
    const modal = menuModalState;
    
    if (!modal) {
        alert('Modal tidak tersedia');
        return;
    }
    
    modal.title.textContent = 'Pengaturan UI Feedback';
    modal.content.innerHTML = `
        <div style="padding: 20px;">
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; margin-bottom: 15px;">
                    <input type="checkbox" id="toastEnabled" ${settings.toastEnabled ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-size: 0.95rem; font-weight: 500; color: #2d3748;">Tampilkan Toast Notifications</span>
                </label>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-left: 30px; margin-top: -10px; margin-bottom: 15px;">
                    Aktifkan/nonaktifkan pesan feedback otomatis
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.95rem; font-weight: 500; color: #2d3748; margin-bottom: 8px;">
                    Durasi Tampil Pesan (ms)
                </label>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <input type="range" id="toastDuration" min="1000" max="6000" step="500" value="${settings.toastDuration}" style="flex: 1; cursor: pointer;">
                    <span id="durationDisplay" style="font-weight: 600; color: #667eea; min-width: 50px; text-align: right;">${settings.toastDuration}ms</span>
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 6px;">
                    Default: 3000ms
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer; margin-bottom: 15px;">
                    <input type="checkbox" id="animationEnabled" ${settings.animationEnabled ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-size: 0.95rem; font-weight: 500; color: #2d3748;">Animasi UI</span>
                </label>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-left: 30px; margin-top: -10px; margin-bottom: 15px;">
                    Aktifkan animasi smooth pada dropdown dan modal
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                    <input type="checkbox" id="soundEnabled" ${settings.soundEnabled ? 'checked' : ''} style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-size: 0.95rem; font-weight: 500; color: #2d3748;">Suara Notifikasi</span>
                </label>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-left: 30px; margin-top: 6px;">
                    Putar suara saat notifikasi muncul (fitur preview)
                </div>
            </div>
            
            <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <button onclick="testNotificationUISettings()" style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 0.9rem; font-weight: 500; margin-right: 10px;">
                    Test Toast
                </button>
                <small style="color: #94a3b8;">Klik untuk preview pesan feedback</small>
            </div>
        </div>
    `;
    
    const saveBtn = modal.saveBtn;
    if (saveBtn) {
        saveBtn.textContent = 'Simpan Pengaturan';
        saveBtn.onclick = saveNotificationUISettingsModal;
        saveBtn.style.display = 'inline-flex';
    }
    
    modal.showBackdrop();
    
    const durationSlider = document.getElementById('toastDuration');
    const durationDisplay = document.getElementById('durationDisplay');
    if (durationSlider) {
        durationSlider.addEventListener('input', function() {
            durationDisplay.textContent = this.value + 'ms';
        });
    }
}

async function saveNotificationUISettingsModal() {
    const settings = {
        toastEnabled: document.getElementById('toastEnabled')?.checked ?? true,
        toastDuration: parseInt(document.getElementById('toastDuration')?.value ?? 3000, 10),
        animationEnabled: document.getElementById('animationEnabled')?.checked ?? true,
        soundEnabled: document.getElementById('soundEnabled')?.checked ?? false,
        results_limit: getNotificationUISettings().results_limit,
    };

    try {
        const data = await safeApiFetch(dashboardApi.saveSettings, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(settings)
        });

        navbarSettingsCache = { ...notificationUIDefaults, ...(data?.settings || settings) };

        showToast({
            title: 'Pengaturan',
            message: 'Pengaturan UI feedback berhasil disimpan',
            type: 'success'
        });
        closeMenuModal();
    } catch (error) {
        console.error('Save notification UI settings error', error);
        showToast({ title: 'Pengaturan', message: 'Gagal menyimpan pengaturan', type: 'error' });
    }
}

function testNotificationUISettings() {
    const settings = getNotificationUISettings();
    if (settings.toastEnabled) {
        showToast({
            title: 'Test',
            message: 'Ini adalah preview pesan feedback Anda',
            type: 'success',
            duration: settings.toastDuration
        });
    }
}

// ===== AJAX BARANG (SAVE WITHOUT RELOAD) =====
function openBarangModal() {
    const backdrop = document.getElementById('barangModal');
    if (!backdrop) return;
    resetBarangForm();
    backdrop.style.display = 'flex';
}

function closeBarangModal() {
    const backdrop = document.getElementById('barangModal');
    if (backdrop) {
        backdrop.style.display = 'none';
    }
}

function resetBarangForm() {
    const form = document.getElementById('ajaxBarangForm');
    if (!form) return;
    form.reset();
    clearBarangErrors();
    setBarangLoading(false);
}

function clearBarangErrors() {
    document.querySelectorAll('[data-error]').forEach(el => {
        el.textContent = '';
        const input = el.previousElementSibling;
        if (input) input.classList.remove('is-invalid');
    });
}

function setBarangLoading(state) {
    const btn = document.getElementById('ajaxBarangSubmit');
    if (!btn) return;
    const spinner = btn.querySelector('.spinner-border');
    const label = btn.querySelector('.label');
    btn.disabled = state;
    if (spinner) spinner.style.display = state ? 'inline-block' : 'none';
    if (label) label.textContent = state ? 'Menyimpan...' : 'Simpan';
}

async function submitBarangAjax() {
    const form = document.getElementById('ajaxBarangForm');
    if (!form) return;
    clearBarangErrors();
    setBarangLoading(true);

    const formData = new FormData(form);
    const payload = Object.fromEntries(formData.entries());
    payload.jumlah = Number(payload.jumlah || 0);

    try {
        const data = await safeApiFetch(dashboardApi.items.store, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        // Update stat count
        if (data?.stats?.barang !== undefined) {
            const el = document.getElementById('stat-barang-count');
            if (el) el.textContent = data.stats.barang;
        }

        if (data?.stats?.spending !== undefined) {
            const spendingEl = document.getElementById('stat-total-pengeluaran');
            if (spendingEl) spendingEl.textContent = formatRupiah(data.stats.spending);
        }

        // Refresh notification badge/list
        updateNotificationBadge(data?.unread ?? 0);
        loadNotifications();

        showToast({ title: 'Berhasil', message: data?.message || 'Data tersimpan', type: 'success' });
        closeBarangModal();
    } catch (error) {
        if (error?.responseJSON && error.responseJSON.errors) {
            renderBarangErrors(error.responseJSON.errors);
        } else {
            showToast({ title: 'Gagal', message: error.message || 'Terjadi kesalahan', type: 'error' });
        }
    } finally {
        setBarangLoading(false);
    }
}

function renderBarangErrors(errors = {}) {
    Object.entries(errors).forEach(([field, messages]) => {
        const slot = document.querySelector(`[data-error="${field}"]`);
        const input = document.querySelector(`[name="${field}"]`);
        if (slot) slot.textContent = Array.isArray(messages) ? messages[0] : messages;
        if (input) input.classList.add('is-invalid');
    });
    showToast({ title: 'Validasi gagal', message: 'Periksa kembali input Anda', type: 'warning' });
}

// Tutup modal barang jika klik backdrop
document.getElementById('barangModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'barangModal') {
        closeBarangModal();
    }
});

document.getElementById('ajaxBarangForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    submitBarangAjax();
});

// Settings Menu Functions
function openGeneralSettings() {
    closeAllDropdowns();
    // Redirect ke halaman pengaturan umum
    window.location.href = '<?php echo e(route("admin.settings.general")); ?>';
}

function openSecuritySettings() {
    closeAllDropdowns();
    // Redirect ke halaman keamanan
    window.location.href = '<?php echo e(route("admin.settings.security")); ?>';
}

function openNotificationSettings() {
    closeAllDropdowns();
    // Redirect ke halaman pengaturan notifikasi
    window.location.href = '<?php echo e(route("admin.settings.notifications")); ?>';
}

// Profile Menu Functions
function openProfile() {
    closeAllDropdowns();
    // Redirect ke halaman profil
    window.location.href = '<?php echo e(route("admin.profile.edit")); ?>';
}

function openChangePassword() {
    closeAllDropdowns();
    // Redirect ke halaman ganti password
    window.location.href = '<?php echo e(route("admin.profile.change-password")); ?>';
}

function openActivity() {
    closeAllDropdowns();
    // Redirect ke halaman aktivitas
    window.location.href = '<?php echo e(route("admin.activity.index")); ?>';
}

// Notification Functions
function viewNotification(type) {
    closeAllDropdowns();
    // Redirect ke detail notifikasi berdasarkan tipe
    // Build route dynamically dengan parameter type
    const baseUrl = '<?php echo e(route("admin.notifications.index")); ?>';
    window.location.href = baseUrl.replace('/index', '') + '/' + encodeURIComponent(type);
}

function viewAllNotifications() {
    closeAllDropdowns();
    // Redirect ke halaman semua notifikasi
    window.location.href = '<?php echo e(route("admin.notifications.index")); ?>';
}

// Logout function sudah ada sebelumnya

function logout() {
    openConfirmModal({
        title: 'Konfirmasi Logout',
        message: 'Keluar dari dashboard sekarang?',
        confirmText: 'Logout',
        onConfirm: () => {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/logout';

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
    });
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

    /* Toast Notification Styles */
    .toast-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10000;
        max-width: 420px;
    }

    .toast {
        background: white;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 12px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: flex-start;
        gap: 12px;
        animation: slideIn 0.3s ease;
        min-width: 320px;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(400px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(400px);
        }
    }

    .toast.exit {
        animation: slideOut 0.3s ease forwards;
    }

    .toast-icon {
        font-size: 1.25rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .toast-content {
        flex: 1;
    }

    .toast-title {
        font-weight: 600;
        font-size: 0.95rem;
        margin-bottom: 4px;
    }

    .toast-message {
        font-size: 0.875rem;
        line-height: 1.4;
    }

    .toast.success {
        border-left: 4px solid #20c997;
    }

    .toast.success .toast-title {
        color: #155724;
    }

    .toast.success .toast-message {
        color: #5a6f5f;
    }

    .toast.error {
        border-left: 4px solid #ef4444;
    }

    .toast.error .toast-title {
        color: #c4185a;
    }

    .toast.error .toast-message {
        color: #8b4c59;
    }

    .toast.warning {
        border-left: 4px solid #ff9f43;
    }

    .toast.warning .toast-title {
        color: #856404;
    }

    .toast.warning .toast-message {
        color: #7d6e5f;
    }

    .toast.info {
        border-left: 4px solid #667eea;
    }

    .toast.info .toast-title {
        color: #0c5460;
    }

    .toast.info .toast-message {
        color: #5a6f7f;
    }
`;
document.head.appendChild(style);

// ============================================
// Toast/Alert Notification System
// ============================================
function showToast(options) {
    const {
        type = 'info',
        title = 'Informasi',
        message = '',
        duration = 4000
    } = options;

    const container = document.getElementById('toastContainer') || (() => {
        const div = document.createElement('div');
        div.id = 'toastContainer';
        div.className = 'toast-container';
        document.body.appendChild(div);
        return div;
    })();

    const icons = {
        success: '✓',
        error: '✕',
        warning: '⚠',
        info: 'ℹ'
    };

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.innerHTML = `
        <div class="toast-icon">${icons[type]}</div>
        <div class="toast-content">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('exit');
        setTimeout(() => toast.remove(), 300);
    }, duration);

    return toast;
}

// ============================================
// Form Autocomplete & Submission
// ============================================
// Initialize data yang bisa diakses globally
window.kategoriOptions = <?php echo json_encode($kategoriOptions, 15, 512) ?>;
window.lokasiOptions = <?php echo json_encode($lokasiOptions, 15, 512) ?>;

// Log untuk debugging
console.log('Kategori Options:', window.kategoriOptions);
console.log('Lokasi Options:', window.lokasiOptions);

document.addEventListener('DOMContentLoaded', function() {
    // Kategori Autocomplete
    const kategoriInput = document.getElementById('kategori_input');
    const kategoriDropdown = document.getElementById('kategori_dropdown');
    const kategoriIdInput = document.getElementById('kategori_id');

    if (kategoriInput) {
        kategoriInput.addEventListener('input', function(e) {
            const value = e.target.value.toLowerCase();
            kategoriDropdown.innerHTML = '';

            if (value.length === 0) {
                kategoriDropdown.style.display = 'none';
                return;
            }

            const filtered = window.kategoriOptions.filter(k => 
                k.NAMA_KATEGORI.toLowerCase().includes(value)
            );

            if (filtered.length === 0) {
                kategoriDropdown.innerHTML = '<div style="padding: 12px 16px; color: #94a3b8; font-size: 0.875rem;">Tidak ada kategori yang cocok</div>';
                kategoriDropdown.style.display = 'block';
            } else {
                filtered.forEach(k => {
                    const item = document.createElement('div');
                    item.style.cssText = 'padding: 10px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; transition: all 0.2s;';
                    item.textContent = k.NAMA_KATEGORI;
                    item.onmouseover = () => item.style.backgroundColor = '#f7fafc';
                    item.onmouseout = () => item.style.backgroundColor = '';
                    item.onclick = () => {
                        kategoriInput.value = k.NAMA_KATEGORI;
                        kategoriIdInput.value = k.ID_KATEGORI;
                        kategoriDropdown.style.display = 'none';
                    };
                    kategoriDropdown.appendChild(item);
                });
                kategoriDropdown.style.display = 'block';
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target !== kategoriInput && e.target !== kategoriDropdown) {
                kategoriDropdown.style.display = 'none';
            }
        });
    }

    // Lokasi Autocomplete
    const lokasiInput = document.getElementById('lokasi_input');
    const lokasiDropdown = document.getElementById('lokasi_dropdown');
    const lokasiIdInput = document.getElementById('lokasi_id');

    if (lokasiInput) {
        lokasiInput.addEventListener('input', function(e) {
            const value = e.target.value.toLowerCase();
            lokasiDropdown.innerHTML = '';

            if (value.length === 0) {
                lokasiDropdown.style.display = 'none';
                return;
            }

            const filtered = window.lokasiOptions.filter(l => 
                l.NAMA_LOKASI.toLowerCase().includes(value)
            );

            if (filtered.length === 0) {
                lokasiDropdown.innerHTML = '<div style="padding: 12px 16px; color: #94a3b8; font-size: 0.875rem;">Tidak ada lokasi yang cocok</div>';
                lokasiDropdown.style.display = 'block';
            } else {
                filtered.forEach(l => {
                    const item = document.createElement('div');
                    item.style.cssText = 'padding: 10px 16px; cursor: pointer; border-bottom: 1px solid #f0f0f0; transition: all 0.2s;';
                    item.textContent = l.NAMA_LOKASI;
                    item.onmouseover = () => item.style.backgroundColor = '#f7fafc';
                    item.onmouseout = () => item.style.backgroundColor = '';
                    item.onclick = () => {
                        lokasiInput.value = l.NAMA_LOKASI;
                        lokasiIdInput.value = l.ID_LOKASI;
                        lokasiDropdown.style.display = 'none';
                    };
                    lokasiDropdown.appendChild(item);
                });
                lokasiDropdown.style.display = 'block';
            }
        });

        document.addEventListener('click', function(e) {
            if (e.target !== lokasiInput && e.target !== lokasiDropdown) {
                lokasiDropdown.style.display = 'none';
            }
        });
    }
});

function submitBarangAjax() {
    const form = document.getElementById('ajaxBarangForm');
    const button = document.getElementById('ajaxBarangSubmit');
    
    // Validasi element
    if (!form || !button) {
        console.error('Form atau button tidak ditemukan');
        showToast({
            type: 'error',
            title: 'Error',
            message: 'Form tidak ditemukan. Silakan refresh halaman.'
        });
        return;
    }
    
    const spinner = button.querySelector('.spinner-border');

    // Validasi input
    const namaBarangInput = form.querySelector('[name="nama_barang"]');
    const kategoriIdInput = document.getElementById('kategori_id');
    const lokasiIdInput = document.getElementById('lokasi_id');
    const jumlahInput = form.querySelector('[name="jumlah"]');

    if (!namaBarangInput || !kategoriIdInput || !lokasiIdInput || !jumlahInput) {
        console.error('Input elements tidak ditemukan');
        showToast({
            type: 'error',
            title: 'Error',
            message: 'Ada input yang tidak ditemukan. Silakan refresh halaman.'
        });
        return;
    }

    const namaBarang = namaBarangInput.value.trim();
    const kategoriId = kategoriIdInput.value;
    const lokasiId = lokasiIdInput.value;
    const jumlah = jumlahInput.value;

    // Validasi data
    if (!namaBarang) {
        showToast({
            type: 'warning',
            title: 'Validasi',
            message: 'Nama barang harus diisi'
        });
        return;
    }

    if (!kategoriId) {
        showToast({
            type: 'warning',
            title: 'Validasi',
            message: 'Pilih kategori barang'
        });
        return;
    }

    if (!lokasiId) {
        showToast({
            type: 'warning',
            title: 'Validasi',
            message: 'Pilih lokasi barang'
        });
        return;
    }

    if (!jumlah || parseInt(jumlah) < 0) {
        showToast({
            type: 'warning',
            title: 'Validasi',
            message: 'Jumlah harus berupa angka positif'
        });
        return;
    }

    // Submit
    button.disabled = true;
    if (spinner) spinner.style.display = 'inline-block';

    fetch('/admin/barang', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
        },
        body: JSON.stringify({
            nama_barang: namaBarang,
            kategori_id: parseInt(kategoriId),
            lokasi_id: parseInt(lokasiId),
            jumlah: parseInt(jumlah)
        })
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) throw new Error('Network error: ' + response.status);
        return response.json();
    })
    .then(data => {
        console.log('Success response:', data);
        
        // Update counter barang di dashboard
        const barangCountElement = document.getElementById('stat-barang-count');
        if (barangCountElement) {
            const currentCount = parseInt(barangCountElement.textContent) || 0;
            barangCountElement.textContent = currentCount + 1;
        }

        showToast({
            type: 'success',
            title: '✓ Berhasil Ditambahkan',
            message: 'Barang "' + namaBarang + '" berhasil disimpan'
        });
        
        setTimeout(() => {
            form.reset();
            kategoriIdInput.value = '';
            lokasiIdInput.value = '';
            closeBarangModal();
            
            // Redirect ke halaman Inventory untuk melihat barang baru
            window.location.href = '/admin/barang';
        }, 2000);
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showToast({
            type: 'error',
            title: '✕ Gagal Disimpan',
            message: 'Error: ' + error.message
        });
    })
    .finally(() => {
        button.disabled = false;
        if (spinner) spinner.style.display = 'none';
    });
}

// ==================== TO-DO LIST FUNCTIONALITY ====================

// Load todos from localStorage
function loadTodoList() {
    const todos = getTodosFromStorage();
    const todoListElement = document.getElementById('todoList');
    const emptyState = document.getElementById('todoEmptyState');
    
    if (!todoListElement) return;
    
    todoListElement.innerHTML = '';
    
    if (todos.length === 0) {
        if (emptyState) emptyState.style.display = 'block';
        return;
    }
    
    if (emptyState) emptyState.style.display = 'none';
    
    todos.forEach((todo, index) => {
        const todoItem = createTodoElement(todo, index);
        todoListElement.appendChild(todoItem);
    });
}

// Create todo element
function createTodoElement(todo, index) {
    const colors = ['#667eea', '#20c997', '#ff9f43', '#f093fb', '#00b4d8', '#e74c3c'];
    const color = colors[index % colors.length];
    
    const div = document.createElement('div');
    div.className = 'todo-item d-flex align-items-start p-3 mb-3';
    div.style.cssText = `background: ${todo.completed ? '#f8f9fa' : '#ffffff'}; border-radius: 12px; border-left: 4px solid ${color}; transition: all 0.3s; box-shadow: 0 2px 8px rgba(0,0,0,0.05);`;
    div.setAttribute('data-index', index);
    
    div.innerHTML = `
        <div class="form-check me-3 mt-1">
            <input class="form-check-input todo-checkbox" type="checkbox" ${todo.completed ? 'checked' : ''} 
                   onchange="toggleTodoStatus(${index})"
                   style="width: 20px; height: 20px; cursor: pointer; border: 2px solid ${color};">
        </div>
        <div class="flex-grow-1">
            <h6 class="mb-1 ${todo.completed ? 'text-decoration-line-through' : ''}" 
                style="font-size: 1rem; font-weight: 600; color: ${todo.completed ? '#94a3b8' : '#2d3748'};">
                ${escapeHtml(todo.title)}
            </h6>
            ${todo.description ? `<p class="mb-1 ${todo.completed ? 'text-decoration-line-through' : ''} text-muted" style="font-size: 0.875rem;">${escapeHtml(todo.description)}</p>` : ''}
            <div class="d-flex align-items-center justify-content-between mt-2">
                <small class="${todo.completed ? 'text-success' : 'text-muted'}" style="font-size: 0.8125rem;">
                    ${todo.completed ? '✓ Selesai' : formatTodoDate(todo.createdAt)}
                </small>
                <div class="todo-actions d-flex gap-2">
                    <button onclick="editTodo(${index})" class="btn btn-sm btn-outline-primary" title="Edit" style="padding: 0.5rem 0.75rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600;">
                        <i class="fas fa-edit me-1"></i>Edit
                    </button>
                    <button onclick="deleteTodo(${index})" class="btn btn-sm btn-outline-danger" title="Hapus" style="padding: 0.5rem 0.75rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600;">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    `;
    
    div.addEventListener('mouseenter', function() {
        if (!todo.completed) {
            this.style.background = '#f8f9fa';
            this.style.transform = 'translateX(5px)';
        }
    });
    
    div.addEventListener('mouseleave', function() {
        if (!todo.completed) {
            this.style.background = '#ffffff';
            this.style.transform = 'translateX(0)';
        }
    });
    
    return div;
}

// Get todos from localStorage
function getTodosFromStorage() {
    const stored = localStorage.getItem('inventarisTodos');
    return stored ? JSON.parse(stored) : [];
}

// Save todos to localStorage
function saveTodosToStorage(todos) {
    localStorage.setItem('inventarisTodos', JSON.stringify(todos));
}

// Add new todo
function addTodoItem() {
    // Reset form
    document.getElementById('todoTitle').value = '';
    document.getElementById('todoDescription').value = '';
    document.getElementById('todoIndex').value = '';
    document.getElementById('todoModalTitle').innerHTML = '<i class="fas fa-clipboard-list me-2"></i>Tambah Tugas Baru';
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('todoModal'));
    modal.show();
    
    // Focus on title input
    setTimeout(() => {
        document.getElementById('todoTitle').focus();
    }, 500);
}

// Toggle todo status
function toggleTodoStatus(index) {
    const todos = getTodosFromStorage();
    if (todos[index]) {
        todos[index].completed = !todos[index].completed;
        saveTodosToStorage(todos);
        loadTodoList();
    }
}

// Edit todo
function editTodo(index) {
    const todos = getTodosFromStorage();
    const todo = todos[index];
    
    if (!todo) return;
    
    // Fill form with existing data
    document.getElementById('todoTitle').value = todo.title;
    document.getElementById('todoDescription').value = todo.description || '';
    document.getElementById('todoIndex').value = index;
    document.getElementById('todoModalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit Tugas';
    
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('todoModal'));
    modal.show();
    
    // Focus on title input
    setTimeout(() => {
        document.getElementById('todoTitle').focus();
    }, 500);
}

// Prevent modal close on space key in inputs
document.addEventListener('DOMContentLoaded', function() {
    const todoModal = document.getElementById('todoModal');
    if (todoModal) {
        todoModal.addEventListener('keydown', function(e) {
            // Allow space in input fields
            if (e.key === ' ' || e.keyCode === 32) {
                const target = e.target;
                if (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA') {
                    e.stopPropagation();
                }
            }
        });
    }
});

// Save todo from modal
function saveTodoFromModal() {
    const title = document.getElementById('todoTitle').value.trim();
    const description = document.getElementById('todoDescription').value.trim();
    const index = document.getElementById('todoIndex').value;
    
    if (!title) {
        showToast({
            type: 'warning',
            title: 'Perhatian',
            message: 'Judul tugas tidak boleh kosong!'
        });
        document.getElementById('todoTitle').focus();
        return;
    }
    
    const todos = getTodosFromStorage();
    
    if (index === '') {
        // Add new todo
        const newTodo = {
            id: Date.now(),
            title: title,
            description: description,
            completed: false,
            createdAt: new Date().toISOString()
        };
        todos.push(newTodo);
        
        showToast({
            type: 'success',
            title: 'Berhasil',
            message: 'Tugas baru ditambahkan'
        });
    } else {
        // Edit existing todo
        todos[index].title = title;
        todos[index].description = description;
        
        showToast({
            type: 'success',
            title: 'Berhasil',
            message: 'Tugas berhasil diperbarui'
        });
    }
    
    saveTodosToStorage(todos);
    loadTodoList();
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('todoModal'));
    modal.hide();
}

// Delete todo
let todoIndexToDelete = null;

function deleteTodo(index) {
    todoIndexToDelete = index;
    const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    modal.show();
}

function confirmDeleteTodo() {
    if (todoIndexToDelete === null) return;
    
    const todos = getTodosFromStorage();
    todos.splice(todoIndexToDelete, 1);
    saveTodosToStorage(todos);
    loadTodoList();
    
    showToast({
        type: 'success',
        title: 'Berhasil',
        message: 'Tugas berhasil dihapus'
    });
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmModal'));
    if (modal) modal.hide();
    
    todoIndexToDelete = null;
}

// Format date for todo
function formatTodoDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diffMs = now - date;
    const diffMins = Math.floor(diffMs / 60000);
    const diffHours = Math.floor(diffMs / 3600000);
    const diffDays = Math.floor(diffMs / 86400000);
    
    if (diffMins < 1) return 'Baru saja';
    if (diffMins < 60) return `${diffMins} menit yang lalu`;
    if (diffHours < 24) return `${diffHours} jam yang lalu`;
    if (diffDays < 7) return `${diffDays} hari yang lalu`;
    
    const day = date.getDate();
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const month = monthNames[date.getMonth()];
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    
    return `${day} ${month} ${year}, ${hours}:${minutes}`;
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/dashboard.blade.php ENDPATH**/ ?>