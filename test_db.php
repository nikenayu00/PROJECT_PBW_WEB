<?php
// Simple test file to verify data
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// Test kategori
echo "=== KATEGORI DATA ===\n";
$kategoris = DB::table('kategori')->get();
echo "Total Kategori: " . count($kategoris) . "\n";
foreach($kategoris as $k) {
    echo "- ID: " . $k->ID_KATEGORI . " | Nama: " . $k->NAMA_KATEGORI . "\n";
}

echo "\n=== LOKASI DATA ===\n";
$lokasis = DB::table('lokasi')->get();
echo "Total Lokasi: " . count($lokasis) . "\n";
foreach($lokasis as $l) {
    echo "- ID: " . $l->ID_LOKASI . " | Nama: " . $l->NAMA_LOKASI . "\n";
}

echo "\n=== BARANG DATA ===\n";
$barangs = DB::table('barang')->limit(3)->get();
echo "Total Barang: " . DB::table('barang')->count() . "\n";
foreach($barangs as $b) {
    echo "- ID: " . $b->ID_BARANG . " | Nama: " . $b->NAMA_BARANG . " | Kategori_ID: " . $b->KATEGORI_ID . " | Lokasi_ID: " . $b->LOKASI_ID . "\n";
}

echo "\nDone!\n";
