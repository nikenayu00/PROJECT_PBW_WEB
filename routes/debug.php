<?php
/**
 * DEBUG ROUTE - Gunakan hanya untuk testing
 * Hapus setelah testing berhasil
 */

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Route untuk cek data admin di database
Route::get('/debug/admin-data/{username}', function ($username) {
    $row = DB::table('admin')->where('USERNAME', $username)->first();
    
    if (!$row) {
        return response()->json(['error' => 'Username tidak ditemukan']);
    }

    return response()->json([
        'ID_ADMIN' => $row->ID_ADMIN,
        'USERNAME' => $row->USERNAME,
        'PASSWORD_RAW' => $row->PASSWORD,
        'PASSWORD_LENGTH' => strlen($row->PASSWORD),
        'PASSWORD_TRIMMED' => trim($row->PASSWORD),
        'PASSWORD_TRIMMED_LENGTH' => strlen(trim($row->PASSWORD)),
        'NAMA_ADMIN' => $row->NAMA_ADMIN,
        'JABATAN' => $row->JABATAN,
    ]);
})->name('debug.admin-data');

// Route untuk test login tanpa form
Route::get('/debug/test-login/{username}/{password}', function ($username, $password) {
    $passwordInput = trim($password);
    $row = DB::table('admin')->where('USERNAME', $username)->first();
    
    if (!$row) {
        return response()->json(['success' => false, 'message' => 'Username tidak ditemukan']);
    }

    $passwordDb = trim((string) ($row->PASSWORD ?? ''));
    
    return response()->json([
        'username_input' => $username,
        'password_input_raw' => $password,
        'password_input_trimmed' => $passwordInput,
        'password_input_length' => strlen($passwordInput),
        'password_db' => $passwordDb,
        'password_db_length' => strlen($passwordDb),
        'match' => $passwordDb === $passwordInput,
        'success' => $passwordDb === $passwordInput,
    ]);
})->name('debug.test-login');
