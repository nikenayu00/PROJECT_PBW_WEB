<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=si_inventaris', 'root', '');

echo "=== ADMIN TABLE STRUCTURE ===\n";
$result = $pdo->query('DESCRIBE admin');
foreach ($result as $row) {
    echo $row['Field'] . ' (' . $row['Type'] . ') - ' . ($row['Null'] == 'YES' ? 'NULL' : 'NOT NULL') . "\n";
}

echo "\n=== ADMIN DATA ===\n";
$result = $pdo->query('SELECT * FROM admin');
foreach ($result as $row) {
    echo "ID: {$row['ID_ADMIN']} | Username: {$row['USERNAME']} | Nama: {$row['NAMA_ADMIN']} | Jabatan: {$row['JABATAN']}\n";
}

echo "\nDone!\n";
