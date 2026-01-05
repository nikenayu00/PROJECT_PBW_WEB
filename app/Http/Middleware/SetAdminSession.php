<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SetAdminSession
{
    public function handle(Request $request, Closure $next)
    {
        // Jika admin sudah login dan session belum set, set sekarang
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin && !$request->session()->has('admin_id')) {
                $request->session()->put([
                    'admin_id' => $admin->ID_ADMIN,
                    'admin_username' => $admin->USERNAME,
                    'admin_nama' => $admin->NAMA_ADMIN,
                    'admin_jabatan' => $admin->JABATAN,
                ]);
            }
        }

        return $next($request);
    }
}
