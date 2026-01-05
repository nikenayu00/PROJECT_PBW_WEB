<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Notification;
use Illuminate\Http\Request;

class InventoryAjaxController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'jumlah' => 'required|integer|min:0',
        ]);

        $barang = Barang::create($data);

        $notif = Notification::create([
            'title' => 'Barang ditambahkan',
            'message' => $barang->nama_barang . ' berhasil ditambahkan',
            'type' => 'success',
            'is_read' => false,
            'read_at' => null,
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Barang berhasil disimpan',
            'barang' => $this->serializeBarang($barang),
            'stats' => $this->stats(),
            'unread' => Notification::unread()->count(),
            'notification' => [
                'id' => $notif->id,
                'title' => $notif->title,
                'message' => $notif->message,
                'type' => $notif->type,
                'is_read' => $notif->is_read,
            ],
        ]);
    }

    public function update(Request $request, Barang $barang)
    {
        $data = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi_id' => 'required|exists:lokasis,id',
            'jumlah' => 'required|integer|min:0',
        ]);

        $barang->update($data);

        $notif = Notification::create([
            'title' => 'Barang diperbarui',
            'message' => $barang->nama_barang . ' berhasil diperbarui',
            'type' => 'info',
            'is_read' => false,
            'read_at' => null,
        ]);

        return response()->json([
            'status' => 'ok',
            'message' => 'Barang berhasil diperbarui',
            'barang' => $this->serializeBarang($barang),
            'stats' => $this->stats(),
            'unread' => Notification::unread()->count(),
            'notification' => [
                'id' => $notif->id,
                'title' => $notif->title,
                'message' => $notif->message,
                'type' => $notif->type,
                'is_read' => $notif->is_read,
            ],
        ]);
    }

    protected function serializeBarang(Barang $barang): array
    {
        $barang->loadMissing(['kategori:id,nama_kategori', 'lokasi:id,nama_lokasi']);
        return [
            'id' => $barang->id,
            'nama_barang' => $barang->nama_barang,
            'jumlah' => $barang->jumlah,
            'kategori' => $barang->kategori->nama_kategori ?? null,
            'lokasi' => $barang->lokasi->nama_lokasi ?? null,
        ];
    }

    protected function stats(): array
    {
        return [
            'barang' => Barang::count(),
            'kategori' => Kategori::count(),
            'admin' => \App\Models\Admin::count(),
            'spending' => (int) Barang::sum('harga_perolehan'),
        ];
    }
}
