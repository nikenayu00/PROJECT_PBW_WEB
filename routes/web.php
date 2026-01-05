<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Features;

use App\Models\Admin;
use App\Models\LogAktivitas;

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\TopbarController;
use App\Http\Controllers\InventoryAjaxController;

/*
|--------------------------------------------------------------------------
| ROOT APPLICATION FLOW (PROFESIONAL)
|--------------------------------------------------------------------------
| - Belum login  -> Login
| - Sudah login  -> Dashboard Inventaris
*/
Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('home');
    }
    return redirect()->route('login');
});

// Alias URL /admin ke halaman login yang sama (tanpa ubah tampilan)
Route::get('/admin', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('home');
    }
    return view('auth.login');
});

// Custom Login Routes
Route::get('/login', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('home');
    }
    return view('auth.login');
})->name('login');

Route::post('/login', function (Illuminate\Http\Request $request) {
    // Auto-seed admin jika tabel kosong (mencegah masalah login)
    if (DB::table('admin')->count() === 0) {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('admin')->insert([
            ['ID_ADMIN' => 1, 'KODE_ADMIN' => 'ADM001', 'USERNAME' => 'admin1', 'PASSWORD' => 'Passmasuk1@admin1', 'NAMA_ADMIN' => 'Budi Santoso', 'JABATAN' => 'Administrator'],
            ['ID_ADMIN' => 2, 'KODE_ADMIN' => 'ADM002', 'USERNAME' => 'admin2', 'PASSWORD' => 'Passmasuk2@admin2', 'NAMA_ADMIN' => 'Siti Aminah', 'JABATAN' => 'Petugas Inventaris'],
            ['ID_ADMIN' => 3, 'KODE_ADMIN' => 'ADM003', 'USERNAME' => 'admin3', 'PASSWORD' => 'Passmasuk3@admin3', 'NAMA_ADMIN' => 'Rizky Pratama', 'JABATAN' => 'Staff IT'],
            ['ID_ADMIN' => 4, 'KODE_ADMIN' => 'ADM004', 'USERNAME' => 'admin4', 'PASSWORD' => 'Passmasuk4@admin4', 'NAMA_ADMIN' => 'Dewi Lestari', 'JABATAN' => 'Staff Umum'],
            ['ID_ADMIN' => 5, 'KODE_ADMIN' => 'ADM005', 'USERNAME' => 'admin5', 'PASSWORD' => 'Passmasuk5@admin5', 'NAMA_ADMIN' => 'Andi Wijaya', 'JABATAN' => 'Supervisor'],
        ]);
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
    
    $data = $request->validate([
        'username' => 'required|string',
        'password' => 'required|string',
    ]);

    $username = trim($data['username']);
    $passwordInput = trim($data['password']);

    // Ambil dari tabel admin (kolom uppercase sesuai struktur)
    $row = DB::table('admin')->where('USERNAME', $username)->first();

    if (!$row) {
        return back()->withErrors(['username' => 'Username atau Password salah'])->onlyInput('username');
    }

    // Password plaintext (atau hash jika ada). Cocokkan keduanya.
    $passwordDb = trim((string) ($row->PASSWORD ?? ''));
    $isBcrypt = str_starts_with($passwordDb, '$2y$') || str_starts_with($passwordDb, '$2a$');
    $passwordMatches = $isBcrypt ? password_verify($passwordInput, $passwordDb) : ($passwordDb === $passwordInput);

    if ($passwordMatches) {
        // Buat model Admin
        $admin = new Admin();
        $admin->exists = true;
        $admin->ID_ADMIN = $row->ID_ADMIN;
        $admin->KODE_ADMIN = $row->KODE_ADMIN;
        $admin->USERNAME = $row->USERNAME;
        $admin->PASSWORD = $row->PASSWORD;
        $admin->NAMA_ADMIN = $row->NAMA_ADMIN;
        $admin->JABATAN = $row->JABATAN;

        // Login via guard admin (persist ke session)
        Auth::guard('admin')->login($admin);

        // Simpan ke SESSION tambahan
        $request->session()->put([
            'admin_id' => $admin->ID_ADMIN,
            'admin_username' => $admin->USERNAME,
            'admin_nama' => $admin->NAMA_ADMIN,
            'admin_jabatan' => $admin->JABATAN,
        ]);
        $request->session()->regenerate();

        // Log login activity
        \App\Models\LogAktivitas::create([
            'ADMIN_ID' => $admin->ID_ADMIN,
            'WAKTU_AKTIVITAS' => \Carbon\Carbon::now('Asia/Jakarta'),
            'JENIS_AKTIVITAS' => 'login',
            'KETERANGAN' => "Admin {$admin->NAMA_ADMIN} ({$admin->JABATAN}) login ke sistem.",
        ]);

        return redirect()->intended(route('home'));
    }

    return back()->withErrors(['username' => 'Username atau Password salah'])->onlyInput('username');
})->name('login.store');

Route::post('/logout', function (Illuminate\Http\Request $request) {
    $admin = Auth::guard('admin')->user();
    
    // Log logout activity
    if ($admin) {
        \App\Models\LogAktivitas::create([
            'ADMIN_ID' => $admin->ID_ADMIN,
            'WAKTU_AKTIVITAS' => \Carbon\Carbon::now('Asia/Jakarta'),
            'JENIS_AKTIVITAS' => 'logout',
            'KETERANGAN' => "Admin {$admin->NAMA_ADMIN} ({$admin->JABATAN}) logout dari sistem.",
        ]);
    }

    Auth::guard('admin')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| DEBUG ROUTES (Hapus setelah testing)
|--------------------------------------------------------------------------
*/
Route::get('/debug/admin-data/{username}', function ($username) {
    $row = DB::table('admin')->where('USERNAME', $username)->first();
    
    if (!$row) {
        return response()->json(['error' => 'Username tidak ditemukan']);
    }

    return response()->json([
        'ID_ADMIN' => $row->ID_ADMIN,
        'USERNAME' => $row->USERNAME,
        'PASSWORD_RAW' => $row->PASSWORD,
        'PASSWORD_LENGTH' => strlen($row->PASSWORD),
        'PASSWORD_TRIMMED' => trim($row->PASSWORD),
        'PASSWORD_TRIMMED_LENGTH' => strlen(trim($row->PASSWORD)),
        'NAMA_ADMIN' => $row->NAMA_ADMIN,
        'JABATAN' => $row->JABATAN,
    ]);
});

Route::get('/debug/test-login/{username}/{password}', function ($username, $password) {
    $passwordInput = trim($password);
    $row = DB::table('admin')->where('USERNAME', $username)->first();
    
    if (!$row) {
        return response()->json(['success' => false, 'message' => 'Username tidak ditemukan']);
    }

    $passwordDb = trim((string) ($row->PASSWORD ?? ''));
    
    // Cek apakah bcrypt atau plaintext
    $isBcrypt = str_starts_with($passwordDb, '$2y$') || str_starts_with($passwordDb, '$2a$');
    $matches = false;
    
    if ($isBcrypt) {
        $matches = password_verify($passwordInput, $passwordDb);
    } else {
        $matches = $passwordDb === $passwordInput;
    }
    
    return response()->json([
        'username_input' => $username,
        'password_input' => $passwordInput,
        'password_db_is_bcrypt' => $isBcrypt,
        'password_db_preview' => substr($passwordDb, 0, 20) . '...',
        'match' => $matches,
        'success' => $matches,
    ]);
});

// Dump isi tabel admin/admins (maks 10 row) - hapus jika sudah selesai
Route::get('/debug/admin-list', function () {
    $rowsAdmin = DB::table('admin')->limit(10)->get();
    $logsAdmin = LogAktivitas::with('admin')->orderByDesc('WAKTU_AKTIVITAS')->limit(10)->get();
    return response()->json([
        'admin_table' => $rowsAdmin,
        'logs_with_admin' => $logsAdmin,
        'logs_raw' => DB::table('log_aktivitas')->orderByDesc('WAKTU_AKTIVITAS')->limit(10)->get(),
    ]);
});

// Seed data admin1-admin5 ke tabel admin (password plaintext)
Route::get('/debug/seed-admin', function () {
    // Disable foreign key checks untuk truncate
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    DB::table('admin')->truncate();
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    
    DB::table('admin')->insert([
        ['ID_ADMIN' => 1, 'KODE_ADMIN' => 'ADM001', 'USERNAME' => 'admin1', 'PASSWORD' => 'Passmasuk1@admin1', 'NAMA_ADMIN' => 'Budi Santoso', 'JABATAN' => 'Administrator'],
        ['ID_ADMIN' => 2, 'KODE_ADMIN' => 'ADM002', 'USERNAME' => 'admin2', 'PASSWORD' => 'Passmasuk2@admin2', 'NAMA_ADMIN' => 'Siti Aminah', 'JABATAN' => 'Petugas Inventaris'],
        ['ID_ADMIN' => 3, 'KODE_ADMIN' => 'ADM003', 'USERNAME' => 'admin3', 'PASSWORD' => 'Passmasuk3@admin3', 'NAMA_ADMIN' => 'Rizky Pratama', 'JABATAN' => 'Staff IT'],
        ['ID_ADMIN' => 4, 'KODE_ADMIN' => 'ADM004', 'USERNAME' => 'admin4', 'PASSWORD' => 'Passmasuk4@admin4', 'NAMA_ADMIN' => 'Dewi Lestari', 'JABATAN' => 'Staff Umum'],
        ['ID_ADMIN' => 5, 'KODE_ADMIN' => 'ADM005', 'USERNAME' => 'admin5', 'PASSWORD' => 'Passmasuk5@admin5', 'NAMA_ADMIN' => 'Andi Wijaya', 'JABATAN' => 'Supervisor'],
    ]);
    
    $count = DB::table('admin')->count();
    return response()->json([
        'success' => true,
        'message' => 'Data admin berhasil di-seed',
        'total' => $count,
        'data' => DB::table('admin')->select('USERNAME', 'NAMA_ADMIN', 'JABATAN')->get(),
    ]);
});

// Debug struktur tabel
Route::get('/debug/table-struktur', function () {
    return response()->json([
        'kategori' => DB::select('DESCRIBE kategori'),
        'lokasi' => DB::select('DESCRIBE lokasi'),
        'barang' => DB::select('DESCRIBE barang'),
    ]);
});

// Debug log aktivitas
Route::get('/debug/logs-info', function () {
    $logs = DB::table('log_aktivitas')
        ->leftJoin('admin', 'log_aktivitas.ADMIN_ID', '=', 'admin.ID_ADMIN')
        ->leftJoin('barang', 'log_aktivitas.BARANG_ID', '=', 'barang.ID_BARANG')
        ->select(
            'log_aktivitas.*',
            'admin.NAMA_ADMIN',
            'admin.JABATAN',
            'admin.USERNAME',
            'barang.NAMA_BARANG',
            'barang.KATEGORI_ID',
            'barang.LOKASI_ID'
        )
        ->orderByDesc('log_aktivitas.WAKTU_AKTIVITAS')
        ->limit(20)
        ->get();

    return response()->json($logs, 200, ['Content-Type' => 'application/json'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
});

Route::get('/debug/reset-password/{username}/{newPassword}', function ($username, $newPassword) {
    $updated = DB::table('admin')
        ->where('USERNAME', $username)
        ->update(['PASSWORD' => password_hash($newPassword, PASSWORD_BCRYPT)]);
    
    return response()->json([
        'success' => $updated > 0,
        'message' => $updated > 0 ? 'Password berhasil diupdate' : 'Username tidak ditemukan',
        'username' => $username,
        'new_password' => $newPassword,
    ]);
});

/*
|--------------------------------------------------------------------------
| Dashboard Inventaris
|--------------------------------------------------------------------------
*/
// Main dashboard route - named 'home' untuk Fortify/Breeze compatibility
Route::view('/dashboard', 'dashboard')
    ->middleware(['auth:admin'])
    ->name('home');

// Alias untuk backward compatibility dengan 'dashboard' name
Route::get('/dashboard-alias', function () {
    return redirect()->route('home');
})->middleware('auth:admin')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard AJAX Endpoints (Navbar / Topbar)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('dashboard-api')->name('dashboard-api.')->group(function () {
    Route::get('/search', [TopbarController::class, 'search'])->name('search');
    Route::get('/notifications', [TopbarController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{notification}/read', [TopbarController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/mark-all', [TopbarController::class, 'markAll'])->name('notifications.mark-all');
    Route::get('/navbar/settings', [TopbarController::class, 'settings'])->name('settings');
    Route::post('/navbar/settings', [TopbarController::class, 'saveSettings'])->name('settings.save');
});

/*
|--------------------------------------------------------------------------
| Settings (Bawaan Breeze / Livewire)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->group(function () {

    // Settings index/list - redirect ke app settings
    Route::get('settings', function () {
        return redirect()->route('admin.settings.index');
    })->name('settings.index');

    // Redirect old profile settings routes to new settings
    Route::get('settings/profile', function () {
        return redirect()->route('admin.settings.index');
    })->name('profile.edit');
    
    Route::get('settings/password', function () {
        return redirect()->route('admin.settings.index');
    })->name('user-password.edit');
    
    Route::get('settings/appearance', function () {
        return redirect()->route('admin.settings.index');
    })->name('appearance.edit');

    Route::get('settings/two-factor', function () {
        return redirect()->route('admin.settings.index');
    })->name('two-factor.show');

    // Settings update route untuk dashboard preferences
    Route::post('settings/update', function (Illuminate\Http\Request $request) {
        // Store preferences ke session atau database
        $user = auth()->user();
        if ($user) {
            // Simpan ke session untuk demonstration
            session()->put('spending_display', $request->input('spending_display'));
            session()->put('income_display', $request->input('income_display'));
            session()->put('balance_display', $request->input('balance_display'));
        }
        return back()->with('success', 'Settings updated successfully');
    })->name('settings.update');
});

/*
|--------------------------------------------------------------------------
| SI INVENTARIS BARANG KANTOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update')->whereNumber('id');
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy')->whereNumber('id');
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show')->whereNumber('id');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::get('/lokasi', [LokasiController::class, 'index'])->name('lokasi.index');
    Route::post('/lokasi', [LokasiController::class, 'store'])->name('lokasi.store');
    Route::put('/lokasi/{lokasi}', [LokasiController::class, 'update'])->name('lokasi.update');
    Route::delete('/lokasi/{lokasi}', [LokasiController::class, 'destroy'])->name('lokasi.destroy');

    // Admin management
    Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
    Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
    Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
    Route::delete('/admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');

    // Log Aktivitas
    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');

    // Profile Management
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'updateProfile'])->name('profile.updateProfile');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::post('/profile/avatar', [\App\Http\Controllers\ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    
    // Profile Menu Routes
    Route::get('/change-password', function() {
        return view('admin.profile.change-password');
    })->name('profile.change-password');
    
    Route::get('/activity', function() {
        return view('admin.activity.index');
    })->name('activity.index');

    // Global Search
    Route::get('/search', [\App\Http\Controllers\GlobalSearchController::class, 'search'])->name('admin.search');
    
    // Settings
    Route::get('/app-settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/app-settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('settings.update');
    
    // Alias routes with admin prefix for consistency
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'update'])->name('admin.settings.update');
    
    // Menu Management
    Route::post('/admin/menus/{id}/toggle', [\App\Http\Controllers\MenuController::class, 'toggleStatus'])->name('menus.toggle');
    
    // Settings Menu Routes
    Route::get('/settings/general', function() {
        return view('admin.settings.general');
    })->name('settings.general');
    
    Route::get('/settings/security', function() {
        return view('admin.settings.security');
    })->name('settings.security');
    
    Route::get('/settings/notifications', function() {
        return view('admin.settings.notifications');
    })->name('settings.notifications');
    
    // Notifications Routes
    Route::get('/notifications', function() {
        return view('admin.notifications.index');
    })->name('notifications.index');
    
    Route::get('/notifications/{type}', function($type) {
        return view('admin.notifications.detail', compact('type'));
    })->name('notifications.detail');
    
    // ACTION FEEDBACK EXAMPLES
    Route::get('/examples/action-feedback', function() {
        return view('examples.action-feedback-example');
    })->name('examples.action-feedback');
    
    // API Endpoints for ACTION FEEDBACK examples
    Route::post('/api/action-feedback/save', [\App\Http\Controllers\ActionFeedbackExampleController::class, 'saveFormWithAjax']);
    Route::post('/notifications/mark-all', [\App\Http\Controllers\ActionFeedbackExampleController::class, 'markAllNotificationsAsRead']);
    Route::delete('/items/{id}', [\App\Http\Controllers\ActionFeedbackExampleController::class, 'deleteItem']);
    Route::post('/api/export', [\App\Http\Controllers\ActionFeedbackExampleController::class, 'processExport']);
    Route::post('/api/form-step', [\App\Http\Controllers\ActionFeedbackExampleController::class, 'saveFormStep']);
});

/*
|--------------------------------------------------------------------------
| AJAX Inventory (Save without reload)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('dashboard-api')->name('dashboard-api.')->group(function () {
    Route::post('/items', [InventoryAjaxController::class, 'store'])->name('items.store');
    Route::put('/items/{barang}', [InventoryAjaxController::class, 'update'])->name('items.update');
});
