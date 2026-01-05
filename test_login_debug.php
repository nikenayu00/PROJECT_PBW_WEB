<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== TESTING LOGIN CREDENTIALS ===\n\n";

// Test setiap admin
$admins = ['admin1', 'admin2', 'admin3', 'admin4', 'admin5'];
$passwords = [
    'admin1' => 'Passmasuk1@admin1',
    'admin2' => 'Passmasuk2@admin2',
    'admin3' => 'Passmasuk3@admin3',
    'admin4' => 'Passmasuk4@admin4',
    'admin5' => 'Passmasuk5@admin5',
];

foreach ($admins as $username) {
    echo "Testing: $username\n";
    
    $row = DB::table('admin')->where('USERNAME', $username)->first();
    
    if (!$row) {
        echo "  ❌ User tidak ditemukan di database\n\n";
        continue;
    }
    
    echo "  ✓ User ditemukan: {$row->NAMA_ADMIN}\n";
    echo "  ✓ Password di DB: {$row->PASSWORD}\n";
    
    $passwordInput = $passwords[$username];
    $passwordDb = trim((string) $row->PASSWORD);
    
    // Check if bcrypt
    $isBcrypt = str_starts_with($passwordDb, '$2y$') || str_starts_with($passwordDb, '$2a$');
    
    if ($isBcrypt) {
        $match = password_verify($passwordInput, $passwordDb);
        echo "  ✓ Password type: BCRYPT HASH\n";
    } else {
        $match = ($passwordDb === $passwordInput);
        echo "  ✓ Password type: PLAINTEXT\n";
    }
    
    echo "  " . ($match ? "✅ PASSWORD MATCH!" : "❌ PASSWORD NOT MATCH") . "\n";
    echo "  Expected: $passwordInput\n";
    echo "  Got: $passwordDb\n\n";
}

echo "\n=== TOTAL ADMIN COUNT ===\n";
$count = DB::table('admin')->count();
echo "Total admin in database: $count\n";
