

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding: 0 20px;">
    <h3 class="mb-5" style="font-size: 1.85rem; font-weight: 700; color: #2d3748; letter-spacing: -0.5px;">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 12px; color: #577BB8;">
            <path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/>
        </svg>
        Pengaturan Aplikasi
    </h3>

    <form method="POST" action="<?php echo e(route('admin.settings.update')); ?>" id="settingsForm">
        <?php echo csrf_field(); ?>
        
        <div class="row g-4">
            <!-- Pengaturan Menu -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #ff6b9d 0%, #c44569 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(255, 107, 157, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M3 13h2v8H3zm4-8h2v16H7zm4-2h2v18h-2zm4-2h2v20h-2zm4 4h2v16h-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Menu</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Aktifkan/nonaktifkan menu di sidebar</p>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="menuKategori" name="menu[kategori]" value="1" <?php echo e(session('menu.kategori', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="menuKategori" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Menu Kategori</label>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="menuLokasi" name="menu[lokasi]" value="1" <?php echo e(session('menu.lokasi', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="menuLokasi" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Menu Lokasi</label>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="menuBarang" name="menu[barang]" value="1" <?php echo e(session('menu.barang', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="menuBarang" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Menu Barang</label>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="menuAdmin" name="menu[admin]" value="1" <?php echo e(session('menu.admin', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="menuAdmin" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Menu Admin</label>
                        </div>

                        <div class="form-check form-switch" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="menuLogAktivitas" name="menu[log_aktivitas]" value="1" <?php echo e(session('menu.log_aktivitas', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="menuLogAktivitas" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Menu Log Aktivitas</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Tampilan -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm1 17.93V19a1 1 0 0 0-2 0v.93A8.006 8.006 0 0 1 4.07 13H5a1 1 0 0 0 0-2h-.93A8.006 8.006 0 0 1 11 4.07V5a1 1 0 0 0 2 0v-.93A8.006 8.006 0 0 1 19.93 11H19a1 1 0 0 0 0 2h.93A8.006 8.006 0 0 1 13 19.93Z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Tampilan</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Sesuaikan tema dan animasi dashboard</p>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="darkMode" name="dark_mode" value="1" <?php echo e(session('dark_mode', false) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="darkMode" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Dark Mode</label>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="showClock" name="show_clock" value="1" <?php echo e(session('show_clock', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="showClock" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Tampilkan Jam & Tanggal Dashboard</label>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="uiAnimation" name="ui_animation" value="1" <?php echo e(session('ui_animation', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="uiAnimation" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Animasi UI</label>
                        </div>

                        <div class="mb-0" style="padding-left: 0.5rem;">
                            <label for="fontSize" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Ukuran Font Dashboard</label>
                            <select name="font_size" id="fontSize" class="form-select settings-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <?php $currentFontSize = session('font_size', 'medium'); ?>
                                <option value="small" <?php echo e($currentFontSize === 'small' ? 'selected' : ''); ?>>Kecil (14px)</option>
                                <option value="medium" <?php echo e($currentFontSize === 'medium' ? 'selected' : ''); ?>>Sedang (16px)</option>
                                <option value="large" <?php echo e($currentFontSize === 'large' ? 'selected' : ''); ?>>Besar (18px)</option>
                            </select>
                            <div id="fontSizePreview" class="mt-2 p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; display: none;">
                                <div style="font-weight: 600; margin-bottom: 8px; font-size: 0.9rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 6px;">
                                        <path d="M5 4v3h5.5v12h3V7H19V4z"/>
                                    </svg>
                                    Preview Ukuran Font:
                                </div>
                                <div id="fontSizeExample" style="padding: 10px; background: rgba(255,255,255,0.2); border-radius: 6px; text-align: center;">
                                    <span id="fontSizeText" style="font-weight: 500;">Contoh teks dashboard</span>
                                </div>
                                <small style="display: block; margin-top: 8px; font-size: 0.85rem; opacity: 0.9; text-align: center;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="vertical-align: middle; margin-right: 4px;">
                                        <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                        <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                                    </svg>
                                    Klik "Simpan Semua Pengaturan" di bawah untuk menyimpan perubahan
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Sistem -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #20c997 0%, #17a589 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(32, 201, 151, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2H3zm0 4h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Sistem</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Zona waktu, tanggal, bahasa, refresh data</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="timezone" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Zona Waktu</label>
                            <select name="timezone" id="timezone" class="form-select settings-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="Asia/Jakarta" <?php echo e(session('timezone', 'Asia/Jakarta') == 'Asia/Jakarta' ? 'selected' : ''); ?>>WIB - Waktu Indonesia Barat (Jakarta)</option>
                                <option value="Asia/Makassar" <?php echo e(session('timezone') == 'Asia/Makassar' ? 'selected' : ''); ?>>WITA - Waktu Indonesia Tengah (Makassar)</option>
                                <option value="Asia/Jayapura" <?php echo e(session('timezone') == 'Asia/Jayapura' ? 'selected' : ''); ?>>WIT - Waktu Indonesia Timur (Jayapura)</option>
                            </select>
                            <div id="timezonePreview" class="mt-2 p-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; font-size: 0.9rem; font-weight: 600; text-align: center; display: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 6px;">
                                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/>
                                    <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                                </svg>
                                <span id="timezoneTime"></span> <span id="timezoneLabel"></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="dateFormat" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Format Tanggal</label>
                            <select name="date_format" id="dateFormat" class="form-select settings-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="d/m/Y" <?php echo e(session('date_format', 'd/m/Y') == 'd/m/Y' ? 'selected' : ''); ?>>DD/MM/YYYY</option>
                                <option value="m/d/Y" <?php echo e(session('date_format') == 'm/d/Y' ? 'selected' : ''); ?>>MM/DD/YYYY</option>
                                <option value="Y-m-d" <?php echo e(session('date_format') == 'Y-m-d' ? 'selected' : ''); ?>>YYYY-MM-DD</option>
                            </select>
                            <div id="dateFormatPreview" class="mt-2 p-2" style="background: linear-gradient(135deg, #20c997 0%, #0f9d76 100%); border-radius: 8px; color: white; font-size: 0.9rem; font-weight: 600; text-align: center; display: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 6px;">
                                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                                </svg>
                                Contoh: <span id="dateExample"></span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="language" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Bahasa</label>
                            <select name="language" id="language" class="form-select settings-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="id" <?php echo e(session('language', 'id') == 'id' ? 'selected' : ''); ?>>🇮🇩 Indonesia</option>
                                <option value="en" <?php echo e(session('language') == 'en' ? 'selected' : ''); ?>>🇺🇸 English (United States)</option>
                            </select>
                            <div id="languagePreview" class="mt-2 p-2" style="background: linear-gradient(135deg, #ff9f43 0%, #ff6b6b 100%); border-radius: 8px; color: white; font-size: 0.9rem; font-weight: 600; text-align: center; display: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 6px;">
                                    <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm6.93 6h-2.95c-.32-1.25-.78-2.45-1.38-3.56 1.84.63 3.37 1.91 4.33 3.56zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2 0 .68.06 1.34.14 2H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56-1.84-.63-3.37-1.9-4.33-3.56zm2.95-8H5.08c.96-1.66 2.49-2.93 4.33-3.56C8.81 5.55 8.35 6.75 8.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2 0-.68.07-1.35.16-2h4.68c.09.65.16 1.32.16 2 0 .68-.07 1.34-.16 2zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95c-.96 1.65-2.49 2.93-4.33 3.56zM16.36 14c.08-.66.14-1.32.14-2 0-.68-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z"/>
                                </svg>
                                <span id="languageLabel"></span>
                            </div>
                        </div>

                        <div class="form-check form-switch" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="refreshAuto" name="refresh_auto" value="1" <?php echo e(session('refresh_auto', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="refreshAuto" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Refresh Data Otomatis</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Keamanan -->
            <div class="col-lg-12">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #ff9f43 0%, #ff6b6b 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(255, 159, 67, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M12 1a5 5 0 0 0-5 5v4H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-2V6a5 5 0 0 0-5-5Zm-3 5a3 3 0 0 1 6 0v4H9Zm3 14a2 2 0 1 1 2-2 2 2 0 0 1-2 2Z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Keamanan</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Konfirmasi hapus & auto logout</p>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="confirmDelete" name="confirm_delete" value="1" <?php echo e(session('confirm_delete', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="confirmDelete" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Konfirmasi Saat Hapus Data</label>
                        </div>

                        <div class="form-check form-switch" style="padding-left: 3rem;">
                            <input class="form-check-input settings-toggle" type="checkbox" role="switch" id="autoLogout" name="auto_logout" value="1" <?php echo e(session('auto_logout', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="autoLogout" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Auto Logout Jika Tidak Aktif</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-lg-12">
                <div class="d-flex gap-3 justify-content-end">
                    <button type="reset" class="btn btn-light" style="padding: 12px 32px; border-radius: 12px; font-weight: 600; font-size: 1rem; border: 2px solid #e2e8f0; transition: all 0.2s;" onmouseover="this.style.background='#f7fafc'; this.style.borderColor='#cbd5e0';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0';">
                        Reset
                    </button>
                    <button type="submit" class="btn" id="submitBtn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 42px; border-radius: 12px; font-weight: 600; font-size: 1rem; border: none; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 8px;">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .form-check-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
    
    .form-select:focus,
    .form-control:focus {
        outline: none;
    }
    
    .icon-box {
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .card:hover .icon-box {
        transform: scale(1.05) rotate(5deg);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('settingsForm');
    if (!form) {
        console.error('Settings form not found');
        return;
    }
    
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Helper function untuk toast notification
    function showNotif(title, message, type = 'info') {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: title,
                html: `<small style="color: #718096;">${message}</small>`,
                icon: type,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 1500,
                timerProgressBar: true
            });
        } else {
            console.log(`[${type.toUpperCase()}] ${title}: ${message}`);
        }
    }
    
    // Dark Mode Instant Toggle
    const darkModeToggle = document.getElementById('darkMode');
    if (darkModeToggle) {
        if (darkModeToggle.checked && !document.body.classList.contains('dark-mode')) {
            document.body.classList.add('dark-mode');
        }
        
        darkModeToggle.addEventListener('change', function() {
            const isDark = this.checked;
            document.body.classList.toggle('dark-mode', isDark);
            showNotif(
                isDark ? 'Dark Mode Aktif ✨' : 'Light Mode Aktif ☀️',
                'Mode tampilan berubah',
                'success'
            );
        });
    }

    // Menu Toggle Live Update
    const menuToggles = {
        'menuKategori': 'kategori',
        'menuLokasi': 'lokasi',
        'menuBarang': 'barang',
        'menuAdmin': 'admin',
        'menuLogAktivitas': 'log_aktivitas|log-aktivitas'
    };
    
    Object.entries(menuToggles).forEach(([id, menuName]) => {
        const checkbox = document.getElementById(id);
        if (checkbox) {
            checkbox.addEventListener('change', function() {
                const sidebar = document.querySelector('.sidebar');
                if (!sidebar) return;
                
                let navLink = null;
                const selectors = menuName.split('|');
                for (let selector of selectors) {
                    navLink = sidebar.querySelector(`a[href*="${selector}"]`);
                    if (navLink) break;
                }
                
                if (navLink) {
                    const navItem = navLink.closest('.nav-item');
                    if (navItem) {
                        navItem.style.display = this.checked ? 'block' : 'none';
                        const status = this.checked ? 'Ditampilkan' : 'Disembunyikan';
                        const label = this.nextElementSibling?.textContent || 'Menu';
                        showNotif(label, status, 'info');
                    }
                }
            });
        }
    });

    // Display Settings Live Update
    const fontSizeSelect = document.getElementById('fontSize');
    if (fontSizeSelect) {
        fontSizeSelect.addEventListener('change', function() {
            const sizes = { small: '0.85rem', medium: '1rem', large: '1.15rem' };
            document.documentElement.style.fontSize = sizes[this.value] || '1rem';
            showNotif('Ukuran Font', `Font diatur ke ${this.options[this.selectedIndex].text}`, 'info');
        });
    }

    const showClockToggle = document.getElementById('showClock');
    if (showClockToggle) {
        showClockToggle.addEventListener('change', function() {
            const status = this.checked ? 'Ditampilkan' : 'Disembunyikan';
            showNotif('Jam & Tanggal Dashboard', status, 'info');
        });
    }

    const uiAnimationToggle = document.getElementById('uiAnimation');
    if (uiAnimationToggle) {
        uiAnimationToggle.addEventListener('change', function() {
            document.body.style.transition = this.checked ? 'all 0.3s ease' : 'none';
            const status = this.checked ? 'Diaktifkan' : 'Dinonaktifkan';
            showNotif('Animasi UI', status, 'info');
        });
    }

    // System Settings Feedback
    const timezoneSelect = document.getElementById('timezone');
    if (timezoneSelect) {
        timezoneSelect.addEventListener('change', function() {
            showNotif('Zona Waktu', `Diubah ke ${this.options[this.selectedIndex].text}`, 'info');
        });
    }

    const dateFormatSelect = document.getElementById('dateFormat');
    if (dateFormatSelect) {
        dateFormatSelect.addEventListener('change', function() {
            showNotif('Format Tanggal', `Diubah ke ${this.options[this.selectedIndex].text}`, 'info');
        });
    }

    const languageSelect = document.getElementById('language');
    if (languageSelect) {
        languageSelect.addEventListener('change', function() {
            showNotif('Bahasa', `Diatur ke ${this.options[this.selectedIndex].text}`, 'info');
        });
    }

    // Security Settings Feedback
    const confirmDeleteToggle = document.getElementById('confirmDelete');
    if (confirmDeleteToggle) {
        confirmDeleteToggle.addEventListener('change', function() {
            const status = this.checked ? 'Diaktifkan' : 'Dinonaktifkan';
            showNotif('Konfirmasi Hapus Data', status, 'info');
        });
    }

    const autoLogoutToggle = document.getElementById('autoLogout');
    if (autoLogoutToggle) {
        autoLogoutToggle.addEventListener('change', function() {
            const status = this.checked ? 'Diaktifkan' : 'Dinonaktifkan';
            showNotif('Auto Logout', status, 'info');
        });
    }

    // Form Submission - FIXED: No more preventDefault blocking
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            
            // Submit form directly after short delay
            setTimeout(() => {
                form.submit();
            }, 300);
        });
    }
    
    console.log('Settings page initialized successfully');
});
                            <input class="form-check-input" type="checkbox" role="switch" id="uiAnimation" name="ui_animation" value="1" <?php echo e(session('ui_animation', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="uiAnimation" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Animasi UI</label>
                        </div>

                        <div class="mb-0" style="padding-left: 0.5rem;">
                            <label for="fontSize" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Ukuran Font Dashboard</label>
                            <select name="font_size" id="fontSize" class="form-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#667eea'; this.style.boxShadow='0 0 0 3px rgba(102, 126, 234, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <?php $fontSize = session('font_size', 'medium'); ?>
                                <option value="small" <?php echo e($fontSize === 'small' ? 'selected' : ''); ?>>Kecil</option>
                                <option value="medium" <?php echo e($fontSize === 'medium' ? 'selected' : ''); ?>>Sedang</option>
                                <option value="large" <?php echo e($fontSize === 'large' ? 'selected' : ''); ?>>Besar</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Sistem -->
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 h-100" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #20c997 0%, #17a589 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(32, 201, 151, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2H3zm0 4h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Sistem</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Zona waktu, tanggal, bahasa, refresh data</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="timezone" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Zona Waktu</label>
                            <select name="timezone" id="timezone" class="form-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="Asia/Jakarta" <?php echo e(session('timezone', 'Asia/Jakarta') == 'Asia/Jakarta' ? 'selected' : ''); ?>>WIB - Waktu Indonesia Barat (Jakarta)</option>
                                <option value="Asia/Makassar" <?php echo e(session('timezone') == 'Asia/Makassar' ? 'selected' : ''); ?>>WITA - Waktu Indonesia Tengah (Makassar)</option>
                                <option value="Asia/Jayapura" <?php echo e(session('timezone') == 'Asia/Jayapura' ? 'selected' : ''); ?>>WIT - Waktu Indonesia Timur (Jayapura)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="dateFormat" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Format Tanggal</label>
                            <?php $dateFormat = session('date_format', 'd/m/Y'); ?>
                            <select name="date_format" id="dateFormat" class="form-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="d/m/Y" <?php echo e($dateFormat === 'd/m/Y' ? 'selected' : ''); ?>>DD/MM/YYYY</option>
                                <option value="m/d/Y" <?php echo e($dateFormat === 'm/d/Y' ? 'selected' : ''); ?>>MM/DD/YYYY</option>
                                <option value="Y-m-d" <?php echo e($dateFormat === 'Y-m-d' ? 'selected' : ''); ?>>YYYY-MM-DD</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="language" class="form-label" style="font-weight: 600; color: #4a5568; font-size: 0.95rem;">Bahasa</label>
                            <select name="language" id="language" class="form-select" style="border-radius: 12px; border: 2px solid #e2e8f0; padding: 12px 16px; font-size: 1rem; transition: all 0.2s;" onfocus="this.style.borderColor='#20c997'; this.style.boxShadow='0 0 0 3px rgba(32, 201, 151, 0.1)';" onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                                <option value="id" <?php echo e(session('language', 'id') == 'id' ? 'selected' : ''); ?>>🇮🇩 Indonesia</option>
                                <option value="en" <?php echo e(session('language') == 'en' ? 'selected' : ''); ?>>🇺🇸 English (United States)</option>
                            </select>
                        </div>

                        <div class="form-check form-switch" style="padding-left: 3rem;">
                            <input class="form-check-input" type="checkbox" role="switch" id="refreshAuto" name="refresh_auto" value="1" <?php echo e(session('refresh_auto', false) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="refreshAuto" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Refresh Data Otomatis</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Keamanan -->
            <div class="col-lg-12">
                <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(232, 236, 243, 0.95) 100%); border-radius: 20px; box-shadow: 0 8px 24px rgba(87, 123, 184, 0.15); transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 12px 32px rgba(87, 123, 184, 0.2)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(87, 123, 184, 0.15)';">
                    <div class="card-body" style="padding: 2rem;">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box p-3 me-3" style="background: linear-gradient(135deg, #ff9f43 0%, #ff6b6b 100%); border-radius: 16px; box-shadow: 0 4px 15px rgba(255, 159, 67, 0.3);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="white" viewBox="0 0 24 24">
                                    <path d="M12 1a5 5 0 0 0-5 5v4H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-2V6a5 5 0 0 0-5-5Zm-3 5a3 3 0 0 1 6 0v4H9Zm3 14a2 2 0 1 1 2-2 2 2 0 0 1-2 2Z"/>
                                </svg>
                            </div>
                            <div>
                                <h5 class="mb-1" style="font-size: 1.25rem; font-weight: 700; color: #2d3748;">Pengaturan Keamanan</h5>
                                <p class="text-muted mb-0" style="font-size: 0.9rem;">Konfirmasi hapus & auto logout</p>
                            </div>
                        </div>

                        <div class="form-check form-switch mb-3" style="padding-left: 3rem;">
                            <input class="form-check-input" type="checkbox" role="switch" id="confirmDelete" name="confirm_delete" value="1" <?php echo e(session('confirm_delete', true) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="confirmDelete" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Konfirmasi Saat Hapus Data</label>
                        </div>

                        <div class="form-check form-switch" style="padding-left: 3rem;">
                            <input class="form-check-input" type="checkbox" role="switch" id="autoLogout" name="auto_logout" value="1" <?php echo e(session('auto_logout', false) ? 'checked' : ''); ?> style="width: 3rem; height: 1.5rem; cursor: pointer; border: 2px solid #e2e8f0;">
                            <label class="form-check-label" for="autoLogout" style="font-size: 1rem; font-weight: 500; color: #4a5568; margin-left: 0.5rem; cursor: pointer;">Auto Logout Jika Tidak Aktif</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-lg-12">
                <div class="d-flex gap-3 justify-content-end">
                    <button type="reset" class="btn btn-light" style="padding: 12px 32px; border-radius: 12px; font-weight: 600; font-size: 1rem; border: 2px solid #e2e8f0; transition: all 0.2s;" onmouseover="this.style.background='#f7fafc'; this.style.borderColor='#cbd5e0';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#e2e8f0';">
                        Reset
                    </button>
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 12px 42px; border-radius: 12px; font-weight: 600; font-size: 1rem; border: none; box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3); transition: all 0.3s;" onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(102, 126, 234, 0.3)';">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 8px;">
                            <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>


        </div>
    </form>
</div>

<style>
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .form-check-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
    
    .form-select:focus,
    .form-control:focus {
        outline: none;
    }
    
    .icon-box {
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .card:hover .icon-box {
        transform: scale(1.05) rotate(5deg);
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
            transform: scale(1);
        }
        50% {
            opacity: 0.5;
            transform: scale(1.3);
        }
    }

    .admin-list::-webkit-scrollbar,
    .todo-list::-webkit-scrollbar {
        width: 6px;
    }

    .admin-list::-webkit-scrollbar-track,
    .todo-list::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .admin-list::-webkit-scrollbar-thumb,
    .todo-list::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }

    .admin-list::-webkit-scrollbar-thumb:hover,
    .todo-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .todo-input.completed,
    .todo-desc.completed {
        text-decoration: line-through;
        color: #94a3b8 !important;
    }

    .todo-checkbox:checked {
        background-color: #20c997;
        border-color: #20c997;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInSlide {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #timezonePreview, #dateFormatPreview, #languagePreview {
        animation: fadeInSlide 0.3s ease-out;
    }
</style>

<script>
    // Live preview untuk Zona Waktu
    document.getElementById('timezone').addEventListener('change', function() {
        const timezone = this.value;
        const preview = document.getElementById('timezonePreview');
        const timeLabel = document.getElementById('timezoneLabel');
        const timeDisplay = document.getElementById('timezoneTime');
        
        // Mapping timezone ke label
        const labels = {
            'Asia/Jakarta': 'WIB',
            'Asia/Makassar': 'WITA',
            'Asia/Jayapura': 'WIT'
        };
        
        timeLabel.textContent = labels[timezone];
        
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const options = { 
                timeZone: timezone,
                hour: '2-digit', 
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            timeDisplay.textContent = now.toLocaleTimeString('id-ID', options);
        }
        
        updateTime();
        preview.style.display = 'block';
        
        // Update setiap detik
        if (window.timezoneInterval) {
            clearInterval(window.timezoneInterval);
        }
        window.timezoneInterval = setInterval(updateTime, 1000);
    });

    // Live preview untuk Ukuran Font Dashboard
    document.getElementById('fontSize').addEventListener('change', function() {
        const fontSize = this.value;
        const preview = document.getElementById('fontSizePreview');
        const fontSizeText = document.getElementById('fontSizeText');
        
        // Set ukuran font berdasarkan pilihan
        const fontSizes = {
            'small': '0.875rem',
            'medium': '1rem',
            'large': '1.125rem'
        };
        
        const fontSizesPixel = {
            'small': '14px',
            'medium': '16px',
            'large': '18px'
        };
        
        const fontLabels = {
            'small': 'Kecil (14px)',
            'medium': 'Sedang (16px)',
            'large': 'Besar (18px)'
        };
        
        // Apply immediately to show instant preview on current page
        document.body.style.fontSize = fontSizesPixel[fontSize];
        
        fontSizeText.style.fontSize = fontSizes[fontSize];
        fontSizeText.textContent = `Ukuran ${fontLabels[fontSize]} - Contoh teks dashboard dengan ukuran ini`;
        preview.style.display = 'block';
        
        // Keep preview visible (don't auto hide)
        // User will see the reminder to click "Simpan Semua Pengaturan"
    });

    // Live preview untuk Format Tanggal
    document.getElementById('dateFormat').addEventListener('change', function() {
        const format = this.value;
        const preview = document.getElementById('dateFormatPreview');
        const example = document.getElementById('dateExample');
        
        const now = new Date();
        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const year = now.getFullYear();
        
        let formatted;
        if (format === 'd/m/Y') {
            formatted = `${day}/${month}/${year}`;
        } else if (format === 'm/d/Y') {
            formatted = `${month}/${day}/${year}`;
        } else if (format === 'Y-m-d') {
            formatted = `${year}-${month}-${day}`;
        }
        
        example.textContent = formatted;
        preview.style.display = 'block';
    });

    // Live preview untuk Bahasa
    document.getElementById('language').addEventListener('change', function() {
        const lang = this.value;
        const preview = document.getElementById('languagePreview');
        const label = document.getElementById('languageLabel');
        
        if (lang === 'id') {
            label.textContent = 'Bahasa Indonesia telah dipilih';
        } else {
            label.textContent = 'English language selected';
        }
        
        preview.style.display = 'block';
    });

    function toggleTodoComplete(checkbox) {
        const todoItem = checkbox.closest('.todo-item');
        const inputs = todoItem.querySelectorAll('.todo-input, .todo-desc');
        
        inputs.forEach(input => {
            if (checkbox.checked) {
                input.classList.add('completed');
                if (input.classList.contains('todo-input')) {
                    input.style.color = '#94a3b8';
                } else {
                    input.style.color = '#cbd5e0';
                }
            } else {
                input.classList.remove('completed');
                if (input.classList.contains('todo-input')) {
                    input.style.color = '#2d3748';
                } else {
                    input.style.color = '#64748b';
                }
            }
        });
    }

    function removeTodoItem(button) {
        if (confirm('Apakah Anda yakin ingin menghapus item ini?')) {
            button.closest('.todo-item').remove();
        }
    }

    function addTodoItem() {
        const colors = ['#667eea', '#20c997', '#ff9f43', '#f093fb', '#00b4d8'];
        const randomColor = colors[Math.floor(Math.random() * colors.length)];
        
        const now = new Date();
        const dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        
        const todoHTML = `
            <div class="todo-item d-flex align-items-start p-3 mb-3" style="background: white; border-radius: 12px; border-left: 4px solid ${randomColor}; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: all 0.3s;" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.1)';" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)';">
                <div class="form-check me-3 mt-1">
                    <input class="form-check-input todo-checkbox" type="checkbox" style="width: 20px; height: 20px; cursor: pointer; border: 2px solid ${randomColor};" onchange="toggleTodoComplete(this)">
                </div>
                <div class="flex-grow-1">
                    <input type="text" class="form-control todo-input border-0 p-0 mb-2" placeholder="Tulis judul tugas..." style="font-size: 1rem; font-weight: 600; color: #2d3748; background: transparent;">
                    <textarea class="form-control todo-desc border-0 p-0" rows="2" placeholder="Tambahkan keterangan..." style="font-size: 0.9rem; color: #64748b; background: transparent; resize: none;"></textarea>
                    <small class="text-muted" style="font-size: 0.8rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 24 24" style="vertical-align: middle; margin-right: 4px;">
                            <path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8z"/>
                            <path d="M12.5 7H11v6l5.25 3.15.75-1.23-4.5-2.67z"/>
                        </svg>
                        ${dateStr}, ${timeStr} WIB
                    </small>
                </div>
                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="removeTodoItem(this)" style="font-size: 1.2rem;" title="Hapus">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                    </svg>
                </button>
            </div>
        `;
        
        document.getElementById('todoList').insertAdjacentHTML('afterbegin', todoHTML);
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/settings/index.blade.php ENDPATH**/ ?>