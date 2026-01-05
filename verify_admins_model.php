<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Admin;

// Verifikasi data ada
$admins = Admin::all();
echo "Total admins: " . $admins->count() . "\n";

foreach ($admins as $admin) {
    echo "- ID: {$admin->ID_ADMIN} | Username: {$admin->USERNAME} | Nama: {$admin->NAMA_ADMIN}\n";
}
