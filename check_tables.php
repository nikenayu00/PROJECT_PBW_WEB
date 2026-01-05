<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// Cek list tabel
$tables = DB::select("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE()");

echo "=== TABLES IN DATABASE ===\n";
foreach ($tables as $table) {
    echo "- " . $table->table_name . "\n";
}

// Cek struktur barang table jika ada
if (DB::getSchemaBuilder()->hasTable('barang')) {
    echo "\n=== BARANG TABLE COLUMNS ===\n";
    $columns = DB::getSchemaBuilder()->getColumnListing('barang');
    foreach ($columns as $col) {
        echo "- $col\n";
    }
}

// Cek struktur kategori table jika ada
if (DB::getSchemaBuilder()->hasTable('kategori')) {
    echo "\n=== KATEGORI TABLE COLUMNS ===\n";
    $columns = DB::getSchemaBuilder()->getColumnListing('kategori');
    foreach ($columns as $col) {
        echo "- $col\n";
    }
}

echo "\nDone!\n";
