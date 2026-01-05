<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\LogAktivitas;
use App\Models\Admin;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BarangController extends Controller
{
    public function index()
    {
        $barangs = Barang::with(['kategori', 'lokasi'])->get();
        $kategoris = Kategori::all();
        $lokasis = Lokasi::all();
        $editing = null;
        if (request()->has('edit')) {
            $editing = Barang::find(request('edit'));
        }
        return view('barang.index', compact('barangs', 'kategoris', 'lokasis', 'editing'));
    }

    public function store(Request $request)
    {
        // Handle JSON request dari AJAX
        if ($request->isJson()) {
            $data = $request->validate([
                'nama_barang' => 'required|string|max:100',
                'kategori_id' => 'required|integer|exists:kategori,ID_KATEGORI',
                'lokasi_id' => 'required|integer|exists:lokasi,ID_LOKASI',
                'jumlah' => 'required|integer|min:0',
                'tanggal_perolehan' => 'nullable|date',
                'jenis_inventaris' => 'nullable|string|max:50',
                'harga_perolehan' => 'nullable|integer|min:0',
                'kondisi' => 'nullable|string|max:50',
            ]);

            // Convert ke uppercase keys sesuai database
            $dbData = [
                'NAMA_BARANG' => $data['nama_barang'],
                'KATEGORI_ID' => $data['kategori_id'],
                'LOKASI_ID' => $data['lokasi_id'],
                'JUMLAH' => $data['jumlah'],
                'TANGGAL_INPUT' => Carbon::now()->format('Y-m-d'),
            ];
            
            if (isset($data['tanggal_perolehan'])) $dbData['TANGGAL_PEROLEHAN'] = $data['tanggal_perolehan'];
            if (isset($data['jenis_inventaris'])) $dbData['JENIS_INVENTARIS'] = $data['jenis_inventaris'];
            if (isset($data['harga_perolehan'])) $dbData['HARGA_PEROLEHAN'] = $data['harga_perolehan'];
            if (isset($data['kondisi'])) $dbData['KONDISI'] = $data['kondisi'];
            
            $barang = Barang::create($dbData);
            $this->logAktivitas($barang, 'create', '');

            return response()->json([
                'success' => true,
                'message' => 'Barang berhasil ditambahkan',
                'data' => $barang
            ]);
        }

        // Handle form request (untuk kompatibilitas)
        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,ID_KATEGORI',
            'lokasi_id' => 'required|exists:lokasi,ID_LOKASI',
            'tanggal_perolehan' => 'nullable|date',
            'jenis_inventaris' => 'nullable|string|max:50',
            'harga_perolehan' => 'nullable|integer|min:0',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'nullable|string|max:50',
            'tanggal_input' => 'nullable|date',
        ]);

        // Convert ke uppercase keys
        $dbData = array_map(function($key, $value) {
            return [strtoupper($key) => $value];
        }, array_keys($data), array_values($data));
        $dbData = array_merge(...$dbData);
        
        if (!isset($dbData['TANGGAL_INPUT'])) {
            $dbData['TANGGAL_INPUT'] = Carbon::now()->format('Y-m-d');
        }

        $barang = Barang::create($dbData);
        $this->logAktivitas($barang, 'create', '');

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return redirect()->route('admin.barang.index')->with('warning', 'Data barang tidak ditemukan.');
        }

        $data = $request->validate([
            'nama_barang' => 'required|string|max:100',
            'kategori_id' => 'required|exists:kategori,ID_KATEGORI',
            'lokasi_id' => 'required|exists:lokasi,ID_LOKASI',
            'tanggal_perolehan' => 'nullable|date',
            'jenis_inventaris' => 'nullable|string|max:50',
            'harga_perolehan' => 'nullable|integer|min:0',
            'jumlah' => 'required|integer|min:0',
            'kondisi' => 'nullable|string|max:50',
            'tanggal_input' => 'nullable|date',
        ]);

        // Convert ke uppercase keys
        $dbData = array_map(function($key, $value) {
            return [strtoupper($key) => $value];
        }, array_keys($data), array_values($data));
        $dbData = array_merge(...$dbData);

        $barang->update($dbData);
        $this->logAktivitas($barang, 'update', '');

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $barang = Barang::find($id);
        if (!$barang) {
            return redirect()->route('admin.barang.index')->with('warning', 'Data barang tidak ditemukan.');
        }

        // Log DULU sebelum delete agar BARANG_ID masih valid
        $this->logAktivitas($barang, 'delete', '');
        
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Barang berhasil dihapus');
    }

    public function show($id)
    {
        return redirect()->route('admin.barang.index')->with('warning', 'Data barang tidak ditemukan atau telah dihapus.');
    }

    private function logAktivitas(?Barang $barang, string $jenis, string $keterangan = ''): void
    {
        $adminId = null;
        $adminName = 'System';
        $jabatan = 'System';
        
        // Cek dari auth guard admin
        if (auth('admin')->check()) {
            $admin = auth('admin')->user();
            if ($admin) {
                $adminId = $admin->ID_ADMIN;
                $adminName = $admin->NAMA_ADMIN ?? 'Admin';
                $jabatan = $admin->JABATAN ?? 'Staff';
            }
        }
        
        // Jika auth tidak work, cek session
        if (!$adminId && session()->has('admin_id')) {
            $adminId = session('admin_id');
            $adminName = session('admin_nama', 'Admin');
            $jabatan = session('admin_jabatan', 'Staff');
        }

        // Generate keterangan lengkap dengan barang info
        if (!$keterangan && $barang) {
            $actions = [
                'create' => 'menambahkan barang',
                'update' => 'memperbarui data barang',
                'delete' => 'menghapus barang',
            ];
            $action = $actions[$jenis] ?? 'melakukan aksi pada barang';
            $kategoriNama = $barang->kategori?->NAMA_KATEGORI ?? '-';
            $lokasiNama = $barang->lokasi?->NAMA_LOKASI ?? '-';
            $keterangan = "Admin {$adminName} ({$jabatan}) {$action} {$barang->NAMA_BARANG} | Kategori: {$kategoriNama} | Lokasi: {$lokasiNama}.";
        } elseif (!$keterangan) {
            $keterangan = "Admin {$adminName} ({$jabatan}) melakukan aksi {$jenis}.";
        }

        LogAktivitas::create([
            'ADMIN_ID' => $adminId,
            'BARANG_ID' => $barang?->ID_BARANG,
            'WAKTU_AKTIVITAS' => Carbon::now('Asia/Jakarta'),
            'JENIS_AKTIVITAS' => $jenis,
            'KETERANGAN' => $keterangan,
        ]);
    }
}
