<?php
// Bootstrap Laravel
require __DIR__ . '/bootstrap/app.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Create a test request that redirects with session flash
session_start();
$_SESSION['success'] = 'Pengaturan aplikasi berhasil disimpan!';

// Simulate the flash message in the current session for this request
\Illuminate\Support\Facades\Session::flash('success', 'Pengaturan aplikasi berhasil disimpan!');

echo "Test flash message created. Check the next page load.";
echo "\n\nSession contents:\n";
var_dump($_SESSION);
