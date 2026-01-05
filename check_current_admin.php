<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CURRENT ADMIN DATA ===\n\n";

$admins = DB::table('admin')->get();

foreach ($admins as $admin) {
    echo "ID: {$admin->ID_ADMIN}\n";
    echo "Username: {$admin->USERNAME}\n";
    echo "Password: {$admin->PASSWORD}\n";
    echo "Nama: {$admin->NAMA_ADMIN}\n";
    echo "---\n";
}
