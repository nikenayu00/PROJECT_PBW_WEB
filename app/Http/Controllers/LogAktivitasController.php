<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    public function index()
    {
        // Muat relasi admin, barang, kategori, dan lokasi supaya tampilan log lebih lengkap
        $logs = LogAktivitas::with(['admin', 'barang.kategori', 'barang.lokasi'])
            ->orderByDesc('WAKTU_AKTIVITAS')
            ->paginate(50);
        return view('log_aktivitas.index', compact('logs'));
    }
}
