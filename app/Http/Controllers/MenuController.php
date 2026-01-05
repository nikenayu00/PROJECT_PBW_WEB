<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    /**
     * Toggle status menu (ON/OFF)
     */
    public function toggleStatus(Request $request, $id)
    {
        try {
            $menu = Menu::findOrFail($id);
            
            // Toggle status
            $menu->is_active = !$menu->is_active;
            $menu->save();
            
            // Log aktivitas
            $admin = Auth::guard('admin')->user();
            $aksi = $menu->is_active ? 'Mengaktifkan' : 'Menonaktifkan';
            
            LogAktivitas::create([
                'nama_admin' => $admin->nama ?? 'Admin',
                'jabatan' => $admin->jabatan ?? 'Administrator',
                'aksi' => "{$aksi} {$menu->name}",
                'waktu' => now(),
            ]);
            
            return response()->json([
                'success' => true,
                'message' => $menu->is_active ? 
                    "{$menu->name} berhasil diaktifkan" : 
                    "{$menu->name} berhasil dinonaktifkan",
                'is_active' => $menu->is_active,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get all menus untuk pengaturan
     */
    public function index()
    {
        $menus = Menu::ordered()->get();
        return view('menus.index', compact('menus'));
    }
}
