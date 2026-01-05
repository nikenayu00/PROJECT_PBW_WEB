<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Tambahkan ADM001 jika belum ada
App\Models\Admin::firstOrCreate(
    ['kode_admin' => 'ADM001'],
    [
        'username' => 'admin',
        'password' => 'password',
        'nama_admin' => 'Administrator',
        'jabatan' => 'Super Admin'
    ]
);

echo "Total Admin sekarang: " . App\Models\Admin::count() . PHP_EOL;

// Tampilkan semua admin
echo "\nDaftar Admin:" . PHP_EOL;
foreach (App\Models\Admin::all() as $admin) {
    echo "- {$admin->kode_admin}: {$admin->nama_admin} ({$admin->jabatan})" . PHP_EOL;
}
