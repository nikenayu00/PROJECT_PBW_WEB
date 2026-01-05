<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $admins = Admin::all();
        return view('admin.index', compact('admins'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'KODE_ADMIN' => 'required|string|max:10|unique:admin,KODE_ADMIN',
            'USERNAME' => 'required|string|max:50|unique:admin,USERNAME',
            'PASSWORD' => 'required|string|min:6',
            'NAMA_ADMIN' => 'required|string|max:100',
            'JABATAN' => 'required|string|max:50',
        ]);

        // Hash password sebelum simpan
        $data['PASSWORD'] = bcrypt($data['PASSWORD']);
        
        Admin::create($data);
        return redirect()->back()->with('success', 'Admin berhasil ditambahkan');
    }

    public function update(Request $request, Admin $admin)
    {
        $data = $request->validate([
            'KODE_ADMIN' => 'required|string|max:10|unique:admin,KODE_ADMIN,' . $admin->ID_ADMIN . ',ID_ADMIN',
            'USERNAME' => 'required|string|max:50|unique:admin,USERNAME,' . $admin->ID_ADMIN . ',ID_ADMIN',
            'PASSWORD' => 'nullable|string|min:6',
            'NAMA_ADMIN' => 'required|string|max:100',
            'JABATAN' => 'required|string|max:50',
        ]);

        // Hash password jika ada perubahan
        if (!empty($data['PASSWORD'])) {
            $data['PASSWORD'] = bcrypt($data['PASSWORD']);
        } else {
            unset($data['PASSWORD']);
        }

        $admin->update($data);
        return redirect()->back()->with('success', 'Admin berhasil diperbarui');
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->back()->with('success', 'Admin berhasil dihapus');
    }
}
