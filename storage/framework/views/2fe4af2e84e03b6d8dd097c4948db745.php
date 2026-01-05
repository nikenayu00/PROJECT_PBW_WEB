<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>SI Inventaris Barang Kantor</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            <?php
                $fontSize = session('font_size', 'medium');
                $fontSizeValue = match($fontSize) {
                    'small' => '14px',
                    'large' => '18px',
                    default => '16px'
                };
            ?>
            --base-font-size: <?php echo e($fontSizeValue); ?>;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #577BB8 0%, #6687C4 15%, #7B90CB 30%, #92A0D6 45%, #A0B0DB 60%, #B8C1E4 75%, #C4CEE7 85%, #E8ECF3 95%, #FFFFFF 100%);
            background-attachment: fixed;
            min-height: 100vh;
            font-size: var(--base-font-size);
        }

        body.dark-mode {
            background: radial-gradient(circle at 20% 20%, rgba(79, 70, 229, 0.25), transparent 25%),
                        radial-gradient(circle at 80% 0%, rgba(14, 165, 233, 0.2), transparent 20%),
                        #0f172a;
            color: #e2e8f0;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 30px 36px;
            min-height: 100vh;
            background: transparent;
            transition: margin-left 0.3s ease;
        }

        body.dark-mode .main-content {
            background: transparent;
            color: #e2e8f0;
        }

        @media (max-width: 992px) {
            .main-content {
                padding: 22px 18px;
                width: 100%;
                margin-left: 0;
            }
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #577BB8 0%, #6687C4 30%, #7B90CB 60%, #92A0D6 100%);
            position: fixed;
            left: 0;
            top: 0;
            padding: 0;
            box-shadow: 2px 0 10px rgba(87, 123, 184, 0.3);
            transition: width 0.3s ease;
        }

        body.dark-mode .sidebar {
            background: linear-gradient(180deg, #1f2937 0%, #111827 50%, #0b1220 100%);
            box-shadow: 2px 0 12px rgba(0,0,0,0.35);
        }

        .resize-handle {
            position: absolute;
            right: 0;
            top: 0;
            width: 6px;
            height: 100%;
            cursor: col-resize;
            background: transparent;
            transition: background 0.2s;
            z-index: 1001;
        }

        .resize-handle:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .resize-handle::after {
            content: '';
            position: absolute;
            right: 2px;
            top: 50%;
            transform: translateY(-50%);
            width: 2px;
            height: 60px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .resize-handle:hover::after {
            opacity: 1;
        }

        .sidebar.resizing {
            transition: none;
        }

        .main-content.resizing {
            transition: none;
        }

        body.resizing {
            cursor: col-resize;
            user-select: none;
        }

        .sidebar-header {
            padding: 25px 20px;
            background: rgba(42, 46, 71, 0.7);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h5 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            text-align: center;
            letter-spacing: 0.5px;
            text-shadow: 0 0 10px rgba(212, 165, 196, 0.6), 0 0 20px rgba(212, 165, 196, 0.4);
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            color: rgba(255,255,255,0.8) !important;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            font-size: 18px;
            border-left: 3px solid transparent;
            text-shadow: 0 0 8px rgba(212, 165, 196, 0.4);
        }

        body.dark-mode .nav-link {
            color: rgba(226,232,240,0.9) !important;
            text-shadow: none;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white !important;
            border-left-color: #3498db;
            text-shadow: 0 0 12px rgba(212, 165, 196, 0.7), 0 0 20px rgba(212, 165, 196, 0.5);
        }

        .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: white !important;
            border-left-color: #3498db;
            font-weight: 600;
            text-shadow: 0 0 12px rgba(212, 165, 196, 0.7), 0 0 20px rgba(212, 165, 196, 0.5);
        }

        .nav-link svg {
            width: 26px;
            height: 26px;
            margin-right: 15px;
            fill: currentColor;
        }

        .logout-section {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
        }

        .btn-logout {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.12);
        }

        body.dark-mode .card {
            background: #111827;
            box-shadow: 0 12px 32px rgba(0,0,0,0.35);
            color: #e2e8f0;
        }

        body.dark-mode .card:hover {
            box-shadow: 0 14px 36px rgba(0,0,0,0.45);
        }

        body.dark-mode h3,
        body.dark-mode h4,
        body.dark-mode h5,
        body.dark-mode h6,
        body.dark-mode p,
        body.dark-mode label,
        body.dark-mode span {
            color: #e2e8f0;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #1f2937;
        }

        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }

        body.dark-mode .alert {
            background-color: #0f172a;
            color: #e2e8f0;
            border-color: #1f2937;
        }

        h3 {
            color: #2c3e50;
            font-weight: 700;
            margin-bottom: 25px;
        }

    </style>
</head>
<body class="<?php echo e(session('dark_mode') ? 'dark-mode' : ''); ?>" data-current-username="<?php echo e(strtolower(auth('admin')->user()->USERNAME ?? '')); ?>">



<div class="d-flex">
    
    <div class="sidebar">
        <div class="resize-handle"></div>
        <div class="sidebar-header">
            <h5>Laravel</h5>
        </div>

        <ul class="nav flex-column nav-menu">
            <li class="nav-item">
                <a href="<?php echo e(route('home')); ?>" class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                    </svg>
                    Dashboard
                </a>
            </li>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.barang.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.barang.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.barang.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M20 2H4c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM8 20H4v-4h4v4zm0-6H4v-4h4v4zm0-6H4V4h4v4zm6 12h-4v-4h4v4zm0-6h-4v-4h4v4zm0-6h-4V4h4v4zm6 12h-4v-4h4v4zm0-6h-4v-4h4v4zm0-6h-4V4h4v4z"/>
                    </svg>
                    Inventory
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.kategori.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.kategori.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.kategori.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M10 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/>
                    </svg>
                    Kategori
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.lokasi.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.lokasi.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.lokasi.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    Lokasi
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.admins.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.admins.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.admins.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                    Admin
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.profile.edit')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.profile.edit')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.profile.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    Profil
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('admin.log.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('admin.log.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.log.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 7h10v2H7V7zm0 4h10v2H7v-2zm0 4h7v2H7v-2z"/>
                    </svg>
                    Log Aktivitas
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Route::has('settings.index')): ?>
            <li class="nav-item">
                <a href="<?php echo e(route('settings.index')); ?>" class="nav-link <?php echo e(request()->routeIs('settings.*') ? 'active' : ''); ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M19.14,12.94c0.04-0.3,0.06-0.61,0.06-0.94c0-0.32-0.02-0.64-0.07-0.94l2.03-1.58c0.18-0.14,0.23-0.41,0.12-0.61 l-1.92-3.32c-0.12-0.22-0.37-0.29-0.59-0.22l-2.39,0.96c-0.5-0.38-1.03-0.7-1.62-0.94L14.4,2.81c-0.04-0.24-0.24-0.41-0.48-0.41 h-3.84c-0.24,0-0.43,0.17-0.47,0.41L9.25,5.35C8.66,5.59,8.12,5.92,7.63,6.29L5.24,5.33c-0.22-0.08-0.47,0-0.59,0.22L2.74,8.87 C2.62,9.08,2.66,9.34,2.86,9.48l2.03,1.58C4.84,11.36,4.8,11.69,4.8,12s0.02,0.64,0.07,0.94l-2.03,1.58 c-0.18,0.14-0.23,0.41-0.12,0.61l1.92,3.32c0.12,0.22,0.37,0.29,0.59,0.22l2.39-0.96c0.5,0.38,1.03,0.7,1.62,0.94l0.36,2.54 c0.05,0.24,0.24,0.41,0.48,0.41h3.84c0.24,0,0.44-0.17,0.47-0.41l0.36-2.54c0.59-0.24,1.13-0.56,1.62-0.94l2.39,0.96 c0.22,0.08,0.47,0,0.59-0.22l1.92-3.32c0.12-0.22,0.07-0.47-0.12-0.61L19.14,12.94z M12,15.6c-1.98,0-3.6-1.62-3.6-3.6 s1.62-3.6,3.6-3.6s3.6,1.62,3.6,3.6S13.98,15.6,12,15.6z"/>
                    </svg>
                    Pengaturan
                </a>
            </li>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </ul>

        <div class="logout-section">
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    
    <div class="main-content">
        <div id="alert-region" style="position: relative; min-height: 1px;"></div>
        <div id="flash-data"
             data-success="<?php echo e(session('success') ?? ''); ?>"
             data-error="<?php echo e(session('error') ?? ''); ?>"
             data-warning="<?php echo e(session('warning') ?? ''); ?>"
             data-info="<?php echo e(session('info') ?? ''); ?>"></div>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Sidebar Resize Functionality
    (function() {
        const resizeHandle = document.querySelector('.resize-handle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        const body = document.body;

        // Simple sidebar resizing
        if (resizeHandle && sidebar && mainContent) {
            const minWidth = 200;
            const maxWidth = 400;
            resizeHandle.addEventListener('mousedown', (e) => {
                e.preventDefault();
                const startX = e.clientX;
                const startWidth = sidebar.offsetWidth;
                body.classList.add('resizing');

                const handleMove = (ev) => {
                    const delta = ev.clientX - startX;
                    const next = Math.min(maxWidth, Math.max(minWidth, startWidth + delta));
                    sidebar.style.width = `${next}px`;
                    document.documentElement.style.setProperty('--sidebar-width', `${next}px`);
                    if (window.innerWidth > 992) {
                        mainContent.style.marginLeft = `${next}px`;
                        mainContent.style.width = `calc(100% - ${next}px)`;
                    }
                };

                const handleUp = () => {
                    body.classList.remove('resizing');
                    window.removeEventListener('mousemove', handleMove);
                    window.removeEventListener('mouseup', handleUp);
                };

                window.addEventListener('mousemove', handleMove);
                window.addEventListener('mouseup', handleUp);
            });
        }
        // Inline Alert system (single active, auto-hide)
        (function() {
            const alertRegion = document.getElementById('alert-region');
            let hideTimer = null;

            function clearAlert() {
                if (hideTimer) {
                    clearTimeout(hideTimer);
                    hideTimer = null;
                }
                const existing = alertRegion?.querySelector('.inline-alert');
                if (existing) existing.remove();
            }

            function showAlert({ type = 'info', title = 'Info', message = '' } = {}) {
                if (!alertRegion) return;
                clearAlert();
                const map = {
                    success: { cls: 'alert-success', icon: '✅' },
                    error: { cls: 'alert-danger', icon: '⛔' },
                    warning: { cls: 'alert-warning', icon: '⚠️' },
                    info: { cls: 'alert-info', icon: 'ℹ️' },
                };
                const { cls, icon } = map[type] || map.info;
                const div = document.createElement('div');
                div.className = `inline-alert alert ${cls}`;
                div.setAttribute('role', 'alert');
                div.style.marginBottom = '12px';
                div.style.display = 'flex';
                div.style.alignItems = 'center';
                div.style.gap = '10px';
                div.innerHTML = `
                    <div style="font-size:16px;">${icon}</div>
                    <div style="flex:1;">
                        <div style="font-weight:700;">${title}</div>
                        <div>${message}</div>
                    </div>
                    <button type="button" class="btn-close" aria-label="Close"></button>
                `;
                div.querySelector('.btn-close').addEventListener('click', clearAlert);
                alertRegion.prepend(div);
                hideTimer = setTimeout(clearAlert, 4000);
            }

            // Expose globally and alias old showToast for compatibility
            window.showAlert = showAlert;
            window.showToast = showAlert;

            // Show flash messages from backend
            const flash = document.getElementById('flash-data');
            if (flash) {
                const entries = ['success','error','warning','info'];
                for (const key of entries) {
                    const val = flash.dataset[key];
                    if (val) {
                        showAlert({ type: key === 'error' ? 'error' : key, title: key.charAt(0).toUpperCase()+key.slice(1), message: val });
                        break; // only one at a time
                    }
                }
            }

            // Basic front-end validation: warn if required empty
            document.addEventListener('submit', function(e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                const requiredEmpty = Array.from(form.querySelectorAll('[required]')).some(el => !el.value || !String(el.value).trim());
                if (requiredEmpty) {
                    e.preventDefault();
                    showAlert({ type: 'warning', title: 'Validasi', message: 'Semua field wajib harus diisi.' });
                }
            }, true);
        })();

        // Notification UI helpers (badge, dropdown sync, realtime-ready)
        window.notificationUI = (() => {
            let currentCount = null;
            let animationTimer = null;
            const STORAGE_KEY = 'notificationUnreadCount';

            const getBadge = () => document.getElementById('notificationBadge');
            const getDropdownItems = () => document.querySelectorAll('[data-notification-item]');

            function readCountFromDom() {
                const badge = getBadge();
                if (!badge) return 0;
                const raw = (badge.dataset.count ?? badge.textContent ?? '').toString().trim();
                const parsed = parseInt(raw, 10);
                return Number.isFinite(parsed) ? parsed : 0;
            }

            function renderBadge(count) {
                const badge = getBadge();
                if (!badge) return;
                badge.dataset.count = count;
                badge.textContent = count;
                badge.style.display = count > 0 ? 'flex' : 'none';
            }

            function persistCount(count) {
                try {
                    localStorage.setItem(STORAGE_KEY, String(count));
                } catch (err) {
                    // ignore storage issues (private mode, etc.)
                }
            }

            function readStoredCount() {
                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    if (raw === null) return null;
                    const parsed = parseInt(raw, 10);
                    return Number.isFinite(parsed) ? parsed : null;
                } catch (err) {
                    return null;
                }
            }

            function markAllDropdownAsRead() {
                getDropdownItems().forEach(item => item.classList.remove('unread'));
            }

            function dispatchUpdate(count) {
                window.dispatchEvent(new CustomEvent('notification:count-updated', { detail: { count } }));
            }

            function syncDropdownState(count) {
                if (count <= 0) {
                    markAllDropdownAsRead();
                }
            }

            function animateTo(target) {
                clearInterval(animationTimer);
                const badge = getBadge();
                if (!badge) {
                    currentCount = target;
                    return;
                }

                let value = currentCount ?? readCountFromDom();
                renderBadge(value);
                if (value === target) return;

                const step = value < target ? 1 : -1;
                animationTimer = setInterval(() => {
                    value += step;
                    renderBadge(value);
                    if (value === target) {
                        clearInterval(animationTimer);
                        animationTimer = null;
                    }
                }, 220);
                currentCount = target;
            }

            function setCount(target, { animate = true } = {}) {
                const safe = Math.max(0, Number(target) || 0);
                if (animate) {
                    animateTo(safe);
                } else {
                    currentCount = safe;
                    renderBadge(safe);
                }
                persistCount(safe);
                syncDropdownState(safe);
                dispatchUpdate(safe);
            }

            function decrement(step = 1, options = {}) {
                const base = currentCount ?? readCountFromDom();
                const next = Math.max(0, base - step);
                setCount(next, options);
            }

            function hydrate(initialCount) {
                const stored = readStoredCount();
                const base = initialCount ?? stored ?? readCountFromDom();
                currentCount = Math.max(0, Number(base) || 0);
                renderBadge(currentCount);
                syncDropdownState(currentCount);
                dispatchUpdate(currentCount);
            }

            function applyRealtimePayload(payload = {}) {
                if (typeof payload.unreadCount === 'number') {
                    setCount(payload.unreadCount, { animate: false });
                }
            }

            return {
                hydrate,
                setCount,
                decrement,
                markAllDropdownAsRead,
                readCount: () => currentCount ?? readCountFromDom(),
                applyRealtimePayload
            };
        })();

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        async function apiFetch(url, options = {}) {
            const headers = {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                ...(options.headers || {}),
            };

            const response = await fetch(url, { ...options, headers });
            const contentType = response.headers.get('content-type') || '';

            if (!response.ok) {
                const errorBody = contentType.includes('application/json') ? await response.json().catch(() => ({})) : await response.text();
                const message = typeof errorBody === 'object' && errorBody.message ? errorBody.message : `Request failed (${response.status})`;
                throw new Error(message);
            }

            if (contentType.includes('application/json')) {
                return response.json();
            }

            return response.text();
        }

        document.addEventListener('DOMContentLoaded', () => {
            window.notificationUI?.hydrate();
        });
    })();

    // Global Search Functionality
    (function() {
        const searchInput = document.getElementById('globalSearchInput');
        const searchResults = document.getElementById('globalSearchResults');
        let searchTimeout;
        
        if (!searchInput || !searchResults) return;
        
        // Keyboard shortcut: Ctrl+K to focus search
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
            
            // Escape to clear and hide results
            if (e.key === 'Escape' && searchResults.style.display === 'block') {
                hideResults();
            }
        });
        
        function showResults() {
            searchResults.style.display = 'block';
        }
        
        function hideResults() {
            searchResults.style.display = 'none';
        }
        
        // Click outside to close
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                hideResults();
            }
        });
        
        // Search on input
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length < 2) {
                hideResults();
                return;
            }
            
            showLoadingState();
            showResults();
            
            searchTimeout = setTimeout(() => {
                performSearch(query);
            }, 300);
        });
        
        // Focus shows results if there's content
        searchInput.addEventListener('focus', function() {
            if (this.value.trim().length >= 2) {
                showResults();
            }
        });
        
        
        function showLoadingState() {
            searchResults.innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                    <div class="spinner-border spinner-border-sm" role="status" style="margin-bottom: 12px;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p style="margin: 0; font-size: 14px;">Mencari...</p>
                </div>
            `;
        }
        
        function showNoResults(query) {
            searchResults.innerHTML = `
                <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.5; margin-bottom: 12px;">
                        <path d="M6.5 1A1.5 1.5 0 0 0 5 2.5V3H1.5A1.5 1.5 0 0 0 0 4.5v8A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-8A1.5 1.5 0 0 0 14.5 3H11v-.5A1.5 1.5 0 0 0 9.5 1h-3zm0 1h3a.5.5 0 0 1 .5.5V3H6v-.5a.5.5 0 0 1 .5-.5zm1.886 6.914L15 7.151V12.5a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5V7.15l6.614 1.764a1.5 1.5 0 0 0 .772 0zM1.5 4h13a.5.5 0 0 1 .5.5v1.616L8.129 7.948a.5.5 0 0 1-.258 0L1 6.116V4.5a.5.5 0 0 1 .5-.5z"/>
                    </svg>
                    <p style="margin: 0; font-size: 14px; font-weight: 500;">Tidak ada hasil</p>
                    <p style="margin: 8px 0 0 0; font-size: 13px;">Tidak ditemukan hasil untuk "${query}"</p>
                </div>
            `;
        }
        
        async function performSearch(query) {
            try {
                console.log('Searching for:', query);
                const response = await fetch(`/admin/search?q=${encodeURIComponent(query)}`, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    credentials: 'same-origin'
                });
                
                console.log('Response status:', response.status);
                const data = await response.json();
                console.log('Response data:', data);
                
                if (data.success && data.total > 0) {
                    displayResults(data);
                } else {
                    showNoResults(query);
                }
            } catch (error) {
                console.error('Search error:', error);
                searchResults.innerHTML = `
                    <div style="text-align: center; padding: 40px 20px; color: #ef4444;">
                        <p style="margin: 0; font-size: 14px;">Terjadi kesalahan saat mencari</p>
                        <p style="margin: 8px 0 0 0; font-size: 12px;">${error.message}</p>
                    </div>
                `;
            }
        }
        
        function displayResults(data) {
            let html = '';
            
            const categories = [
                { key: 'barang', label: 'Barang', icon: 'box-seam', color: '#3b82f6' },
                { key: 'kategori', label: 'Kategori', icon: 'folder', color: '#8b5cf6' },
                { key: 'lokasi', label: 'Lokasi', icon: 'geo-alt', color: '#10b981' },
                { key: 'admin', label: 'Admin', icon: 'person', color: '#f59e0b' },
                { key: 'log_aktivitas', label: 'Log Aktivitas', icon: 'clock-history', color: '#6366f1' }
            ];
            
            categories.forEach(category => {
                const items = data.results[category.key];
                if (items && items.length > 0) {
                    html += `
                        <div style="margin-bottom: 16px;">
                            <div style="padding: 8px 12px; background: ${category.color}15; border-radius: 8px; margin-bottom: 8px;">
                                <h6 style="margin: 0; font-size: 12px; font-weight: 600; color: ${category.color}; text-transform: uppercase; letter-spacing: 0.5px;">
                                    ${category.label} (${items.length})
                                </h6>
                            </div>
                            ${items.map(item => `
                                <a href="${item.url}" style="display: block; padding: 12px; border-radius: 8px; text-decoration: none; color: inherit; transition: background 0.2s; margin-bottom: 4px;"
                                   onmouseover="this.style.background='#f8fafc'" 
                                   onmouseout="this.style.background='transparent'">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 36px; height: 36px; background: ${category.color}15; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="${category.color}" class="bi bi-${item.icon}" viewBox="0 0 16 16">
                                                ${getIconPath(item.icon)}
                                            </svg>
                                        </div>
                                        <div style="flex: 1; min-width: 0;">
                                            <div style="font-size: 14px; font-weight: 500; color: #1e293b; margin-bottom: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                ${item.title}
                                            </div>
                                            <div style="font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                ${item.subtitle}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            `).join('')}
                        </div>
                    `;
                }
            });
            
            if (html) {
                searchResults.innerHTML = html;
            } else {
                showNoResults(data.query);
            }
        }
        
        function getIconPath(iconName) {
            const icons = {
                'box-seam': '<path d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5l2.404.961L10.404 2l-2.218-.887zm3.564 1.426L5.596 5 8 5.961 14.154 3.5l-2.404-.961zm3.25 1.7-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/>',
                'folder': '<path d="M.54 3.87.5 3a2 2 0 0 1 2-2h3.672a2 2 0 0 1 1.414.586l.828.828A2 2 0 0 0 9.828 3h3.982a2 2 0 0 1 1.992 2.181l-.637 7A2 2 0 0 1 13.174 14H2.826a2 2 0 0 1-1.991-1.819l-.637-7a1.99 1.99 0 0 1 .342-1.31zM2.19 4a1 1 0 0 0-.996 1.09l.637 7a1 1 0 0 0 .995.91h10.348a1 1 0 0 0 .995-.91l.637-7A1 1 0 0 0 13.81 4H2.19zm4.69-1.707A1 1 0 0 0 6.172 2H2.5a1 1 0 0 0-1 .981l.006.139C1.72 3.042 1.95 3 2.19 3h5.396l-.707-.707z"/>',
                'geo-alt': '<path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A31.493 31.493 0 0 1 8 14.58a31.481 31.481 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94zM8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10z"/><path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>',
                'person': '<path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>',
                'clock-history': '<path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022l-.074.997zm2.004.45a7.003 7.003 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.126.342l-.36.933zm1.37.71a7.01 7.01 0 0 0-.439-.27l.493-.87a8.025 8.025 0 0 1 .979.654l-.615.789a6.996 6.996 0 0 0-.418-.302zm1.834 1.79a6.99 6.99 0 0 0-.653-.796l.724-.69c.27.285.52.59.747.91l-.818.576zm.744 1.352a7.08 7.08 0 0 0-.214-.468l.893-.45a7.976 7.976 0 0 1 .45 1.088l-.95.313a7.023 7.023 0 0 0-.179-.483zm.53 2.507a6.991 6.991 0 0 0-.1-1.025l.985-.17c.067.386.106.778.116 1.17l-1 .025zm-.131 1.538c.033-.17.06-.339.081-.51l.993.123a7.957 7.957 0 0 1-.23 1.155l-.964-.267c.046-.165.086-.332.12-.501zm-.952 2.379c.184-.29.346-.594.486-.908l.914.405c-.16.36-.345.706-.555 1.038l-.845-.535zm-.964 1.205c.122-.122.239-.248.35-.378l.758.653a8.073 8.073 0 0 1-.401.432l-.707-.707z"/><path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0v1z"/><path d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5z"/>'
            };
            return icons[iconName] || '';
        }
    })();

    // Auto Refresh Data functionality
    <?php if(session('refresh_auto')): ?>
    (function() {
        // Jangan auto-refresh saat di halaman barang (form input supaya tidak hilang)
        if (window.location.pathname.includes('/barang')) {
            return;
        }

        const refreshInterval = <?php echo e(session('refresh_interval', 30) * 1000); ?>; // Convert to milliseconds
        
        function refreshData() {
            // Only refresh if user is active (not idle)
            const now = Date.now();
            const lastActivity = parseInt(localStorage.getItem('lastActivity') || now);
            const idleTime = now - lastActivity;
            
            // Don't refresh if user has been idle for more than 5 minutes
            if (idleTime < 300000) {
                // Reload current page
                window.location.reload();
            }
        }
        
        // Track user activity
        ['mousedown', 'keydown', 'scroll', 'touchstart'].forEach(event => {
            document.addEventListener(event, () => {
                localStorage.setItem('lastActivity', Date.now());
            }, true);
        });
        
        // Set initial activity time
        localStorage.setItem('lastActivity', Date.now());
        
        // Start auto-refresh interval
        setInterval(refreshData, refreshInterval);
        
        console.log('Auto-refresh enabled: every <?php echo e(session('refresh_interval', 30)); ?> seconds');
    })();
    <?php endif; ?>
</script>
</body>
</html>
<?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/layouts/admin.blade.php ENDPATH**/ ?>