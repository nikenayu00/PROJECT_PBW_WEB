<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SettingsController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'menu.kategori' => 'nullable|boolean',
            'menu.lokasi' => 'nullable|boolean',
            'menu.barang' => 'nullable|boolean',
            'menu.admin' => 'nullable|boolean',
            'menu.log_aktivitas' => 'nullable|boolean',
            'timezone' => 'nullable|string',
            'language' => 'nullable|in:id,en',
            'date_format' => 'nullable|in:d/m/Y,m/d/Y,Y-m-d',
            'font_size' => 'nullable|in:small,medium,large',
            'dark_mode' => 'nullable|boolean',
            'show_clock' => 'nullable|boolean',
            'ui_animation' => 'nullable|boolean',
            'refresh_auto' => 'nullable|boolean',
            'confirm_delete' => 'nullable|boolean',
            'auto_logout' => 'nullable|boolean',
        ]);

        // Save menu settings to session
        Session::put('menu.kategori', $request->boolean('menu.kategori', true));
        Session::put('menu.lokasi', $request->boolean('menu.lokasi', true));
        Session::put('menu.barang', $request->boolean('menu.barang', true));
        Session::put('menu.admin', $request->boolean('menu.admin', true));
        Session::put('menu.log_aktivitas', $request->boolean('menu.log_aktivitas', true));

        // Save display settings to session
        if ($request->has('timezone')) {
            Session::put('timezone', $request->timezone);
        }
        
        if ($request->has('language')) {
            Session::put('language', $request->language);
        }

        Session::put('date_format', $request->input('date_format', 'd/m/Y'));
        Session::put('font_size', $request->input('font_size', 'medium'));

        Session::put('dark_mode', $request->boolean('dark_mode'));
        Session::put('show_clock', $request->boolean('show_clock'));
        Session::put('ui_animation', $request->boolean('ui_animation'));
        Session::put('refresh_auto', $request->boolean('refresh_auto'));
        Session::put('refresh_interval', 30); // 30 seconds interval
        Session::put('confirm_delete', $request->boolean('confirm_delete'));
        Session::put('auto_logout', $request->boolean('auto_logout'));

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan aplikasi berhasil disimpan!');
    }

    public function updateFontSize(Request $request)
    {
        $request->validate([
            'font_size' => 'required|in:small,medium,large',
        ]);

        Session::put('font_size', $request->font_size);

        return response()->json([
            'success' => true,
            'message' => 'Ukuran font berhasil diubah',
            'font_size' => $request->font_size
        ]);
    }
}
