<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=si_inventaris', 'root', '');

echo "=== ADMIN TABLE ===\n";
$result = $pdo->query('SELECT ID_ADMIN, NAMA_ADMIN, JABATAN, USERNAME FROM admin');
foreach ($result as $row) {
    echo $row['ID_ADMIN'] . ' | ' . $row['NAMA_ADMIN'] . ' | ' . $row['JABATAN'] . ' | ' . $row['USERNAME'] . "\n";
}

echo "\n=== LOG AKTIVITAS ===\n";
$result = $pdo->query('SELECT id, ADMIN_ID, BARANG_ID, JENIS_AKTIVITAS, KETERANGAN FROM log_aktivitas ORDER BY id DESC LIMIT 5');
foreach ($result as $row) {
    echo 'ID: ' . $row['id'] . ' | ADMIN_ID: ' . ($row['ADMIN_ID'] ?? 'null') . ' | BARANG_ID: ' . ($row['BARANG_ID'] ?? 'null') . ' | Jenis: ' . $row['JENIS_AKTIVITAS'] . "\n";
    echo '  Keterangan: ' . $row['KETERANGAN'] . "\n";
}

echo "\nDone!\n";
