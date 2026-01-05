<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Admin;
use App\Models\LogAktivitas;

echo "=== Checking Database Content ===\n\n";

echo "Barang: " . Barang::count() . " records\n";
if (Barang::count() > 0) {
    echo "  Sample: " . Barang::first()->nama_barang . "\n";
}

echo "Kategori: " . Kategori::count() . " records\n";
if (Kategori::count() > 0) {
    echo "  Sample: " . Kategori::first()->nama_kategori . "\n";
}

echo "Lokasi: " . Lokasi::count() . " records\n";
if (Lokasi::count() > 0) {
    echo "  Sample: " . Lokasi::first()->nama_lokasi . "\n";
}

echo "Admin: " . Admin::count() . " records\n";
if (Admin::count() > 0) {
    echo "  Sample: " . Admin::first()->nama . "\n";
}

echo "Log Aktivitas: " . LogAktivitas::count() . " records\n";
if (LogAktivitas::count() > 0) {
    echo "  Sample: " . LogAktivitas::first()->aksi . "\n";
}

echo "\n=== Testing Search Query ===\n\n";
$query = "admin";
echo "Searching for: '$query'\n\n";

$barang = Barang::where('NAMA_BARANG', 'LIKE', "%{$query}%")
    ->orWhere('JENIS_INVENTARIS', 'LIKE', "%{$query}%")
    ->limit(5)
    ->get();
echo "Barang results: " . $barang->count() . "\n";

$kategori = Kategori::where('NAMA_KATEGORI', 'LIKE', "%{$query}%")
    ->limit(5)
    ->get();
echo "Kategori results: " . $kategori->count() . "\n";

$lokasi = Lokasi::where('NAMA_LOKASI', 'LIKE', "%{$query}%")
    ->limit(5)
    ->get();
echo "Lokasi results: " . $lokasi->count() . "\n";

$admin = Admin::where('NAMA_ADMIN', 'LIKE', "%{$query}%")
    ->orWhere('EMAIL', 'LIKE', "%{$query}%")
    ->limit(5)
    ->get();
echo "Admin results: " . $admin->count() . "\n";

$logs = LogAktivitas::where('JENIS_AKTIVITAS', 'LIKE', "%{$query}%")
    ->orWhere('KETERANGAN', 'LIKE', "%{$query}%")
    ->limit(5)
    ->get();
echo "Log Aktivitas results: " . $logs->count() . "\n";

$total = $barang->count() + $kategori->count() + $lokasi->count() + $admin->count() + $logs->count();
echo "\nTotal results: $total\n";
