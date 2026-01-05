<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Admin;
use App\Models\LogAktivitas;

echo "=== ADMIN DATA ===\n";
$admins = Admin::all();
echo "Total: " . $admins->count() . "\n";
foreach ($admins as $a) {
    echo "- ID: {$a->ID_ADMIN} | Name: {$a->NAMA_ADMIN} | Username: {$a->USERNAME}\n";
}

echo "\n=== LOG AKTIVITAS ===\n";
$logs = LogAktivitas::with('admin')->get();
echo "Total: " . $logs->count() . "\n";
foreach ($logs as $l) {
    $adminName = $l->admin?->NAMA_ADMIN ?? 'NULL';
    echo "- ID: {$l->id} | ADMIN_ID: {$l->ADMIN_ID} | Admin Name: {$adminName} | Jenis: {$l->JENIS_AKTIVITAS} | Ket: {$l->KETERANGAN}\n";
}

echo "\nDone!\n";
