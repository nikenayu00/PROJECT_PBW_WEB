<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Lokasi;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TopbarController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->query('q', ''));
        $limit = (int) ($request->integer('limit') ?: Session::get('navbar_settings.results_limit', 5));
        $limit = max(3, min($limit, 15));

        if ($query === '') {
            return response()->json([
                'results' => [
                    'barang' => [],
                    'admins' => [],
                    'kategori' => [],
                    'lokasi' => [],
                ],
                'total' => 0,
            ]);
        }

        $barang = Barang::with(['kategori:id,nama_kategori', 'lokasi:id,nama_lokasi'])
            ->where(function ($q) use ($query) {
                $q->where('nama_barang', 'like', "%{$query}%")
                    ->orWhere('jenis_inventaris', 'like', "%{$query}%");
            })
            ->orderBy('nama_barang')
            ->limit($limit)
            ->get()
            ->map(function ($item) use ($query) {
                return [
                    'id' => $item->id,
                    'name' => $item->nama_barang,
                    'kategori' => $item->kategori->nama_kategori ?? null,
                    'lokasi' => $item->lokasi->nama_lokasi ?? null,
                    'jumlah' => $item->jumlah,
                    'query' => $query,
                    'url' => route('admin.barang.index', ['search' => $item->nama_barang]),
                    'type' => 'Barang',
                ];
            });

        $admins = Admin::query()
            ->where(function ($q) use ($query) {
                $q->where('nama_admin', 'like', "%{$query}%")
                    ->orWhere('username', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
            ->orderBy('nama_admin')
            ->limit($limit)
            ->get()
            ->map(function ($admin) use ($query) {
                return [
                    'id' => $admin->id,
                    'name' => $admin->nama_admin,
                    'username' => $admin->username,
                    'email' => $admin->email,
                    'query' => $query,
                    'url' => route('admin.admins.index', ['search' => $admin->nama_admin]),
                    'type' => 'Admin',
                ];
            });

        $kategori = Kategori::query()
            ->where('nama_kategori', 'like', "%{$query}%")
            ->orderBy('nama_kategori')
            ->limit($limit)
            ->get()
            ->map(function ($kategori) use ($query) {
                return [
                    'id' => $kategori->id,
                    'name' => $kategori->nama_kategori,
                    'query' => $query,
                    'url' => route('admin.kategori.index', ['search' => $kategori->nama_kategori]),
                    'type' => 'Kategori',
                ];
            });

        $lokasi = Lokasi::query()
            ->where('nama_lokasi', 'like', "%{$query}%")
            ->orderBy('nama_lokasi')
            ->limit($limit)
            ->get()
            ->map(function ($lokasi) use ($query) {
                return [
                    'id' => $lokasi->id,
                    'name' => $lokasi->nama_lokasi,
                    'query' => $query,
                    'url' => route('admin.lokasi.index', ['search' => $lokasi->nama_lokasi]),
                    'type' => 'Lokasi',
                ];
            });

        $total = $barang->count() + $admins->count() + $kategori->count() + $lokasi->count();

        return response()->json([
            'results' => [
                'barang' => $barang,
                'admins' => $admins,
                'kategori' => $kategori,
                'lokasi' => $lokasi,
            ],
            'total' => $total,
        ]);
    }

    public function notifications()
    {
        $notifications = Notification::recent()->limit(10)->get()->map(function ($notification) {
            return [
                'id' => $notification->id,
                'title' => $notification->title,
                'message' => $notification->message,
                'type' => $notification->type,
                'is_read' => (bool) $notification->is_read,
                'time' => optional($notification->created_at)->diffForHumans() ?? 'Baru saja',
            ];
        });

        $unread = Notification::unread()->count();

        return response()->json([
            'notifications' => $notifications,
            'unread' => $unread,
        ]);
    }

    public function markAsRead(Notification $notification)
    {
        if (! $notification->is_read) {
            $notification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        $unread = Notification::unread()->count();

        return response()->json([
            'status' => 'ok',
            'unread' => $unread,
        ]);
    }

    public function markAll()
    {
        Notification::where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        $unread = Notification::unread()->count();

        return response()->json([
            'status' => 'ok',
            'unread' => $unread,
        ]);
    }

    public function settings()
    {
        $defaults = [
            'toastEnabled' => true,
            'toastDuration' => 3000,
            'animationEnabled' => true,
            'soundEnabled' => false,
            'results_limit' => 5,
        ];

        $settings = array_merge($defaults, Session::get('navbar_settings', []));

        return response()->json([
            'settings' => $settings,
        ]);
    }

    public function saveSettings(Request $request)
    {
        $validated = $request->validate([
            'toastEnabled' => 'sometimes|boolean',
            'toastDuration' => 'sometimes|integer|min:1000|max:6000',
            'animationEnabled' => 'sometimes|boolean',
            'soundEnabled' => 'sometimes|boolean',
            'results_limit' => 'sometimes|integer|min:3|max:15',
        ]);

        $settings = [
            'toastEnabled' => $request->boolean('toastEnabled', $validated['toastEnabled'] ?? true),
            'toastDuration' => $validated['toastDuration'] ?? 3000,
            'animationEnabled' => $request->boolean('animationEnabled', $validated['animationEnabled'] ?? true),
            'soundEnabled' => $request->boolean('soundEnabled', $validated['soundEnabled'] ?? false),
            'results_limit' => $validated['results_limit'] ?? 5,
        ];

        Session::put('navbar_settings', $settings);

        return response()->json([
            'status' => 'ok',
            'settings' => $settings,
        ]);
    }
}
