<?php

use Illuminate\Support\Facades\DB;

require __DIR__ . '/bootstrap/app.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

// Clear both tables
DB::table('log_aktivitas')->truncate();
DB::table('barang')->truncate();

echo "✓ Log Aktivitas cleared\n";
echo "✓ Barang cleared\n";
echo "\nSistem siap untuk input data baru!\n";
