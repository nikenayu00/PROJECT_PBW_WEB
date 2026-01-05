<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate table
        DB::table('admin')->truncate();
        
        // Insert default admin data
        DB::table('admin')->insert([
            [
                'ID_ADMIN' => 1,
                'KODE_ADMIN' => 'ADM001',
                'USERNAME' => 'admin1',
                'PASSWORD' => 'Passmasuk1@admin1',
                'NAMA_ADMIN' => 'Budi Santoso',
                'JABATAN' => 'Administrator'
            ],
            [
                'ID_ADMIN' => 2,
                'KODE_ADMIN' => 'ADM002',
                'USERNAME' => 'admin2',
                'PASSWORD' => 'Passmasuk2@admin2',
                'NAMA_ADMIN' => 'Siti Aminah',
                'JABATAN' => 'Petugas Inventaris'
            ],
            [
                'ID_ADMIN' => 3,
                'KODE_ADMIN' => 'ADM003',
                'USERNAME' => 'admin3',
                'PASSWORD' => 'Passmasuk3@admin3',
                'NAMA_ADMIN' => 'Rizky Pratama',
                'JABATAN' => 'Staff IT'
            ],
            [
                'ID_ADMIN' => 4,
                'KODE_ADMIN' => 'ADM004',
                'USERNAME' => 'admin4',
                'PASSWORD' => 'Passmasuk4@admin4',
                'NAMA_ADMIN' => 'Dewi Lestari',
                'JABATAN' => 'Staff Umum'
            ],
            [
                'ID_ADMIN' => 5,
                'KODE_ADMIN' => 'ADM005',
                'USERNAME' => 'admin5',
                'PASSWORD' => 'Passmasuk5@admin5',
                'NAMA_ADMIN' => 'Andi Wijaya',
                'JABATAN' => 'Supervisor'
            ],
        ]);
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Admin data seeded successfully!');
    }
}
