<?php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=si_inventaris', 'root', '');

echo "=== ADMIN DATA DARI DB ===\n";
$result = $pdo->query('SELECT ID_ADMIN, KODE_ADMIN, USERNAME, NAMA_ADMIN, JABATAN FROM admin ORDER BY ID_ADMIN');
$i = 1;
foreach ($result as $row) {
    echo "$i. ID: {$row['ID_ADMIN']} | Kode: {$row['KODE_ADMIN']} | Username: {$row['USERNAME']} | Nama: {$row['NAMA_ADMIN']} | Jabatan: {$row['JABATAN']}\n";
    $i++;
}

echo "\nDone!\n";
