<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Menu Kategori',
                'route' => 'kategori.index',
                'icon' => 'bi-grid-3x3-gap',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Menu Lokasi',
                'route' => 'lokasi.index',
                'icon' => 'bi-geo-alt',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Menu Barang',
                'route' => 'barang.index',
                'icon' => 'bi-box-seam',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Menu Admin',
                'route' => 'admin.index',
                'icon' => 'bi-people',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Menu Log Aktivitas',
                'route' => 'log_aktivitas.index',
                'icon' => 'bi-clock-history',
                'order' => 5,
                'is_active' => true,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
