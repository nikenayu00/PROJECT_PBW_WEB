<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Admin;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    /**
     * Global search across all tables
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Query minimal 2 karakter',
                'total' => 0,
                'results' => []
            ]);
        }
        
        $results = [
            'barang' => [],
            'kategori' => [],
            'lokasi' => [],
            'admin' => [],
            'log_aktivitas' => []
        ];
        
        // Search Barang
        $barang = Barang::where('NAMA_BARANG', 'LIKE', "%{$query}%")
            ->orWhere('JENIS_INVENTARIS', 'LIKE', "%{$query}%")
            ->orWhere('KONDISI', 'LIKE', "%{$query}%")
            ->with(['kategori', 'lokasi'])
            ->limit(5)
            ->get();
        
        foreach ($barang as $item) {
            $kategori = $item->kategori ? $item->kategori->NAMA_KATEGORI : '-';
            $lokasi = $item->lokasi ? $item->lokasi->NAMA_LOKASI : '-';
            
            $results['barang'][] = [
                'id' => $item->ID_BARANG,
                'title' => $item->NAMA_BARANG,
                'subtitle' => "Kategori: {$kategori} | Stok: {$item->JUMLAH}",
                'url' => route('admin.barang.index'),
                'icon' => 'box-seam'
            ];
        }
        
        // Search Kategori
        $kategori = Kategori::where('NAMA_KATEGORI', 'LIKE', "%{$query}%")
            ->orWhere('KETERANGAN', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get();
        
        foreach ($kategori as $item) {
            $results['kategori'][] = [
                'id' => $item->ID_KATEGORI,
                'title' => $item->NAMA_KATEGORI,
                'subtitle' => $item->KETERANGAN ?? 'Kategori barang',
                'url' => route('admin.kategori.index'),
                'icon' => 'folder'
            ];
        }
        
        // Search Lokasi
        $lokasi = Lokasi::where('NAMA_LOKASI', 'LIKE', "%{$query}%")
            ->orWhere('KETERANGAN', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get();
        
        foreach ($lokasi as $item) {
            $results['lokasi'][] = [
                'id' => $item->ID_LOKASI,
                'title' => $item->NAMA_LOKASI,
                'subtitle' => $item->KETERANGAN ?? 'Lokasi penyimpanan',
                'url' => route('admin.lokasi.index'),
                'icon' => 'geo-alt'
            ];
        }
        
        // Search Admin
        $admins = Admin::where('NAMA_ADMIN', 'LIKE', "%{$query}%")
            ->orWhere('EMAIL', 'LIKE', "%{$query}%")
            ->orWhere('JABATAN', 'LIKE', "%{$query}%")
            ->orWhere('USERNAME', 'LIKE', "%{$query}%")
            ->limit(5)
            ->get();
        
        foreach ($admins as $item) {
            $results['admin'][] = [
                'id' => $item->ID_ADMIN,
                'title' => $item->NAMA_ADMIN,
                'subtitle' => "{$item->JABATAN} | {$item->EMAIL}",
                'url' => route('admin.admins.index'),
                'icon' => 'person'
            ];
        }
        
        // Search Log Aktivitas
        $logs = LogAktivitas::where('JENIS_AKTIVITAS', 'LIKE', "%{$query}%")
            ->orWhere('KETERANGAN', 'LIKE', "%{$query}%")
            ->orWhereHas('admin', function($q) use ($query) {
                $q->where('NAMA_ADMIN', 'LIKE', "%{$query}%");
            })
            ->with('admin')
            ->orderBy('WAKTU_AKTIVITAS', 'desc')
            ->limit(5)
            ->get();
        
        foreach ($logs as $item) {
            $namaAdmin = $item->admin ? $item->admin->NAMA_ADMIN : 'Unknown';
            $results['log_aktivitas'][] = [
                'id' => $item->id,
                'title' => $item->JENIS_AKTIVITAS,
                'subtitle' => "{$namaAdmin} | " . \Carbon\Carbon::parse($item->WAKTU_AKTIVITAS)->format('d/m/Y H:i'),
                'url' => route('admin.log.index'),
                'icon' => 'clock-history'
            ];
        }
        
        // Count total results
        $totalResults = collect($results)->sum(fn($items) => count($items));
        
        return response()->json([
            'success' => true,
            'query' => $query,
            'total' => $totalResults,
            'results' => $results
        ]);
    }
}
