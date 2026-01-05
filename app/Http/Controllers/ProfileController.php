<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = auth('admin')->user();
        return view('admin.profile.edit', compact('admin'));
    }

    public function updateProfile(Request $request)
    {
        $admin = auth('admin')->user();

        $data = $request->validate([
            'nama_admin' => 'required|string|max:100',
            'email' => 'nullable|email|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        // Convert ke uppercase keys
        $dbData = [
            'NAMA_ADMIN' => $data['nama_admin'],
            'EMAIL' => $data['email'] ?? null,
            'NO_TELEPON' => $data['no_telepon'] ?? null,
            'ALAMAT' => $data['alamat'] ?? null,
        ];

        $admin->update($dbData);

        // Update session juga
        session([
            'admin_nama' => $admin->NAMA_ADMIN,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

    public function updatePassword(Request $request)
    {
        $admin = auth('admin')->user();

        // Check if user is authenticated
        if (!$admin) {
            return back()->withErrors(['error' => 'Anda harus login terlebih dahulu']);
        }

        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        // Verify password saat ini
        $currentPassword = trim($request->current_password);
        $passwordDb = trim((string) ($admin->PASSWORD ?? ''));
        $isBcrypt = str_starts_with($passwordDb, '$2y$') || str_starts_with($passwordDb, '$2a$');
        $passwordMatches = $isBcrypt ? password_verify($currentPassword, $passwordDb) : ($passwordDb === $currentPassword);

        if (!$passwordMatches) {
            return back()->with('error', 'Password saat ini tidak sesuai');
        }

        // Update password
        $admin->update(['PASSWORD' => bcrypt($request->new_password)]);

        return back()->with('success', 'Password berhasil diubah');
    }
}
