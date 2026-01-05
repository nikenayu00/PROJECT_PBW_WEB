<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetAdminCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:reset';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset admin data to default (admin1-admin5)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Resetting admin data...');

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate admin table
        DB::table('admin')->truncate();
        $this->info('✓ Admin table cleared');
        
        // Insert default admin data
        DB::table('admin')->insert([
            ['ID_ADMIN' => 1, 'KODE_ADMIN' => 'ADM001', 'USERNAME' => 'admin1', 'PASSWORD' => 'Passmasuk1@admin1', 'NAMA_ADMIN' => 'Budi Santoso', 'JABATAN' => 'Administrator'],
            ['ID_ADMIN' => 2, 'KODE_ADMIN' => 'ADM002', 'USERNAME' => 'admin2', 'PASSWORD' => 'Passmasuk2@admin2', 'NAMA_ADMIN' => 'Siti Aminah', 'JABATAN' => 'Petugas Inventaris'],
            ['ID_ADMIN' => 3, 'KODE_ADMIN' => 'ADM003', 'USERNAME' => 'admin3', 'PASSWORD' => 'Passmasuk3@admin3', 'NAMA_ADMIN' => 'Rizky Pratama', 'JABATAN' => 'Staff IT'],
            ['ID_ADMIN' => 4, 'KODE_ADMIN' => 'ADM004', 'USERNAME' => 'admin4', 'PASSWORD' => 'Passmasuk4@admin4', 'NAMA_ADMIN' => 'Dewi Lestari', 'JABATAN' => 'Staff Umum'],
            ['ID_ADMIN' => 5, 'KODE_ADMIN' => 'ADM005', 'USERNAME' => 'admin5', 'PASSWORD' => 'Passmasuk5@admin5', 'NAMA_ADMIN' => 'Andi Wijaya', 'JABATAN' => 'Supervisor'],
        ]);
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->info('✓ Default admin data inserted (admin1-admin5)');
        
        // Display credentials
        $this->newLine();
        $this->info('=== LOGIN CREDENTIALS ===');
        $this->table(
            ['Username', 'Password', 'Nama', 'Jabatan'],
            [
                ['admin1', 'Passmasuk1@admin1', 'Budi Santoso', 'Administrator'],
                ['admin2', 'Passmasuk2@admin2', 'Siti Aminah', 'Petugas Inventaris'],
                ['admin3', 'Passmasuk3@admin3', 'Rizky Pratama', 'Staff IT'],
                ['admin4', 'Passmasuk4@admin4', 'Dewi Lestari', 'Staff Umum'],
                ['admin5', 'Passmasuk5@admin5', 'Andi Wijaya', 'Supervisor'],
            ]
        );
        
        $this->newLine();
        $this->info('✅ Admin reset completed successfully!');
        
        return Command::SUCCESS;
    }
}
