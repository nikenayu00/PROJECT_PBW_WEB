<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClearDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear both tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('log_aktivitas')->truncate();
        DB::table('barang')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        $this->command->info('✓ Log Aktivitas cleared');
        $this->command->info('✓ Barang cleared');
        $this->command->info('Sistem siap untuk input data baru!');
    }
}
