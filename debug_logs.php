<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING LOG_AKTIVITAS TABLE ===\n\n";

$logs = DB::table('log_aktivitas')->orderByDesc('WAKTU_AKTIVITAS')->limit(10)->get();

foreach ($logs as $log) {
    echo "ID: {$log->id}\n";
    echo "ADMIN_ID: {$log->ADMIN_ID}\n";
    echo "BARANG_ID: {$log->BARANG_ID}\n";
    echo "WAKTU: {$log->WAKTU_AKTIVITAS}\n";
    echo "JENIS: {$log->JENIS_AKTIVITAS}\n";
    echo "KETERANGAN: {$log->KETERANGAN}\n";
    echo "---\n\n";
}

echo "\nTotal logs: " . DB::table('log_aktivitas')->count() . "\n";
echo "Total barang: " . DB::table('barang')->count() . "\n";
