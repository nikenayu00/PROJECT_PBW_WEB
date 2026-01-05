<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\LogAktivitas;
use App\Models\Notification;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed admin data terlebih dahulu
        $this->call([
            AdminSeeder::class,
            MenuSeeder::class,
        ]);
        
        // Buat user admin untuk demo (jika belum ada)
        if (!User::where('email', 'admin@inventaris.local')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@inventaris.local',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]);
        }

        // Admin table sudah di-seed oleh AdminSeeder
        // Ambil admin yang sudah ada
        $admin = Admin::where('USERNAME', 'admin1')->first();
        $admin2 = Admin::where('USERNAME', 'admin2')->first();
        $admin3 = Admin::where('USERNAME', 'admin3')->first();

        // Buat beberapa kategori
        $kategori1 = Kategori::create(['NAMA_KATEGORI' => 'Elektronik', 'KETERANGAN' => 'Perangkat IT dan elektronik']);
        $kategori2 = Kategori::create(['NAMA_KATEGORI' => 'Furniture', 'KETERANGAN' => 'Meja kursi dan lemari']);
        $kategori3 = Kategori::create(['NAMA_KATEGORI' => 'ATK', 'KETERANGAN' => 'Alat tulis kantor']);

        // Buat beberapa lokasi
        $lok1 = Lokasi::create(['NAMA_LOKASI' => 'Ruang Manager', 'KETERANGAN' => 'Lantai 2']);
        $lok2 = Lokasi::create(['NAMA_LOKASI' => 'Ruang IT', 'KETERANGAN' => 'Server room']);
        $lok3 = Lokasi::create(['NAMA_LOKASI' => 'Ruang Gudang', 'KETERANGAN' => 'Gudang utama']);

        // Contoh barang 1: Laptop
        $barang1 = Barang::create([
            'NAMA_BARANG' => 'Laptop Pro 15',
            'KATEGORI_ID' => $kategori1->ID_KATEGORI,
            'LOKASI_ID' => $lok2->ID_LOKASI,
            'TANGGAL_PEROLEHAN' => Carbon::now()->subMonths(3)->format('Y-m-d'),
            'JENIS_INVENTARIS' => 'Aset Tetap',
            'HARGA_PEROLEHAN' => 15000000,
            'JUMLAH' => 10,
            'KONDISI' => 'baik',
            'TANGGAL_INPUT' => Carbon::now()->format('Y-m-d'),
        ]);

        LogAktivitas::create([
            'ADMIN_ID' => $admin->ID_ADMIN,
            'BARANG_ID' => $barang1->ID_BARANG,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta')->subHours(2),
            'JENIS_AKTIVITAS' => 'create',
            'KETERANGAN' => 'Admin '.$admin->NAMA_ADMIN.' ('.$admin->JABATAN.') menambahkan barang Laptop Pro 15.',
        ]);

        // Contoh barang 2: Meja
        $barang2 = Barang::create([
            'NAMA_BARANG' => 'Meja Kantor',
            'KATEGORI_ID' => $kategori2->ID_KATEGORI,
            'LOKASI_ID' => $lok1->ID_LOKASI,
            'TANGGAL_PEROLEHAN' => Carbon::now()->subMonths(6)->format('Y-m-d'),
            'JENIS_INVENTARIS' => 'Aset Tetap',
            'HARGA_PEROLEHAN' => 2500000,
            'JUMLAH' => 15,
            'KONDISI' => 'baik',
            'TANGGAL_INPUT' => Carbon::now()->format('Y-m-d'),
        ]);

        LogAktivitas::create([
            'ADMIN_ID' => $admin2->ID_ADMIN,
            'BARANG_ID' => $barang2->ID_BARANG,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta')->subHours(1),
            'JENIS_AKTIVITAS' => 'create',
            'KETERANGAN' => 'Admin '.$admin2->NAMA_ADMIN.' ('.$admin2->JABATAN.') menambahkan barang Meja Kantor.',
        ]);

        // Contoh barang 3: Kursi
        $barang3 = Barang::create([
            'NAMA_BARANG' => 'Kursi Kantor Ergonomis',
            'KATEGORI_ID' => $kategori2->ID_KATEGORI,
            'LOKASI_ID' => $lok1->ID_LOKASI,
            'TANGGAL_PEROLEHAN' => Carbon::now()->subMonths(4)->format('Y-m-d'),
            'JENIS_INVENTARIS' => 'Aset Tetap',
            'HARGA_PEROLEHAN' => 1800000,
            'JUMLAH' => 20,
            'KONDISI' => 'baik',
            'TANGGAL_INPUT' => Carbon::now()->format('Y-m-d'),
        ]);

        LogAktivitas::create([
            'ADMIN_ID' => $admin3->ID_ADMIN,
            'BARANG_ID' => $barang3->ID_BARANG,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta')->subHours(1),
            'JENIS_AKTIVITAS' => 'create',
            'KETERANGAN' => 'Admin '.$admin3->NAMA_ADMIN.' ('.$admin3->JABATAN.') menambahkan barang Kursi Kantor Ergonomis.',
        ]);

        // Contoh barang 4: Tinta Printer
        $barang4 = Barang::create([
            'NAMA_BARANG' => 'Tinta Printer HP',
            'KATEGORI_ID' => $kategori3->ID_KATEGORI,
            'LOKASI_ID' => $lok3->ID_LOKASI,
            'TANGGAL_PEROLEHAN' => Carbon::now()->subMonths(1)->format('Y-m-d'),
            'JENIS_INVENTARIS' => 'Habis Pakai',
            'HARGA_PEROLEHAN' => 350000,
            'JUMLAH' => 50,
            'KONDISI' => 'baik',
            'TANGGAL_INPUT' => Carbon::now()->format('Y-m-d'),
        ]);

        LogAktivitas::create([
            'ADMIN_ID' => $admin->ID_ADMIN,
            'BARANG_ID' => $barang4->ID_BARANG,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta'),
            'JENIS_AKTIVITAS' => 'create',
            'KETERANGAN' => 'Admin '.$admin->NAMA_ADMIN.' ('.$admin->JABATAN.') menambahkan barang Tinta Printer HP.',
        ]);

        // Log login untuk demo
        LogAktivitas::create([
            'ADMIN_ID' => $admin->ID_ADMIN,
            'BARANG_ID' => null,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta')->subHours(3),
            'JENIS_AKTIVITAS' => 'login',
            'KETERANGAN' => 'Admin '.$admin->NAMA_ADMIN.' ('.$admin->JABATAN.') login ke sistem.',
        ]);

        // Seed Notifications
        Notification::create([
            'title' => 'Barang Masuk',
            'message' => 'Stok barang laptop baru telah ditambahkan ke gudang',
            'type' => 'success',
            'is_read' => false,
            'created_at' => Carbon::now(),
        ]);

        Notification::create([
            'title' => 'Pemeliharaan Server',
            'message' => 'Sistem akan melakukan pemeliharaan rutin pada jam 02:00 WIB',
            'type' => 'warning',
            'is_read' => false,
            'created_at' => Carbon::now()->subHours(2),
        ]);

        Notification::create([
            'title' => 'Barang Rusak Dilaporkan',
            'message' => 'Kursi kantor di ruang meeting mengalami kerusakan',
            'type' => 'error',
            'is_read' => true,
            'created_at' => Carbon::now()->subHours(6),
        ]);

        Notification::create([
            'title' => 'Stock Barang Menipis',
            'message' => 'Stok tinta printer sudah mencapai batas minimum',
            'type' => 'warning',
            'is_read' => true,
            'created_at' => Carbon::now()->subDays(1),
        ]);

        Notification::create([
            'title' => 'Laporan Bulanan Selesai',
            'message' => 'Laporan inventaris bulan Desember telah siap diunduh',
            'type' => 'info',
            'is_read' => true,
            'created_at' => Carbon::now()->subDays(3),
        ]);

        Notification::create([
            'title' => 'Persetujuan Barang Baru',
            'message' => 'Permintaan penambahan 5 unit monitor baru telah disetujui',
            'type' => 'success',
            'is_read' => true,
            'created_at' => Carbon::now()->subDays(5),
        ]);
    }
}
