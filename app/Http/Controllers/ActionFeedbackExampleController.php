<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * ActionFeedbackExampleController
 * 
 * Demonstrates how to implement ACTION FEEDBACK UI (temporary toast notifications)
 * in your Laravel application. These are temporary, non-database feedback messages
 * for user actions like form submissions, bulk operations, and deletions.
 * 
 * Key Points:
 * - NOT a notification system (no database)
 * - TEMPORARY feedback only (auto-dismiss)
 * - Can use flash session with redirect OR JSON for AJAX
 * - Integrates with showToast() function from layouts/admin.blade.php
 * 
 * Response Format (JSON):
 * {
 *   "success": true,
 *   "type": "success|error|warning|info",
 *   "title": "Berhasil",
 *   "message": "Data telah disimpan",
 *   "data": {...}  // optional
 * }
 */
class ActionFeedbackExampleController extends Controller
{
    /**
     * PATTERN 1: Redirect dengan Flash Session + Toast
     * 
     * Gunakan ketika:
     * - Form disubmit secara tradisional (bukan AJAX)
     * - Perlu redirect ke halaman lain
     * - Ingin tampilkan toast di halaman tujuan
     * 
     * Blade: <form action="/profile/update" method="POST"> ... </form>
     */
    public function exampleWithRedirect(Request $request)
    {
        try {
            // Validasi
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . auth()->id(),
            ]);

            // Proses data
            auth()->user()->update($validated);

            // Flash session + Toast
            return redirect()->route('profile.index')
                ->with('toast', [
                    'type' => 'success',
                    'title' => 'Berhasil!',
                    'message' => 'Profil Anda telah diperbarui.'
                ]);

        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Terjadi Kesalahan',
                    'message' => $e->getMessage()
                ])
                ->withInput();
        }
    }

    /**
     * CONTOH 2: JSON Response untuk AJAX (tanpa reload)
     * 
     * Gunakan ini ketika:
     * - Tidak perlu reload halaman
     * - Ingin user experience seperti aplikasi mobile
     * - Update UI dengan JavaScript
     */
    public function exampleAjaxSuccess(Request $request)
    {
        try {
            // Validasi input
            $data = $request->validate([
                'description' => 'required|string|max:500'
            ]);

            // Proses bisnis
            // Model::create($data);

            // ✅ Return JSON response untuk AJAX
            return response()->json([
                'success' => true,
                'type' => 'success',
                'title' => 'Data Tersimpan',
                'message' => 'Data Anda telah berhasil disimpan tanpa perlu reload halaman.',
                'data' => [
                    'id' => 123,
                    'created_at' => now()->format('d M Y H:i')
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // ❌ Validation error
            return response()->json([
                'success' => false,
                'type' => 'warning',
                'title' => 'Validasi Gagal',
                'message' => 'Silakan periksa kembali input Anda.',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            // ❌ Server error
            return response()->json([
                'success' => false,
                'type' => 'error',
                'title' => 'Terjadi Kesalahan',
                'message' => 'Gagal memproses permintaan Anda. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * CONTOH 3: Mark All As Read (bulk action)
     * 
     * Feedback untuk aksi bulk seperti "tandai semua", "hapus semua", dll
     */
    public function markAllNotificationsAsRead(Request $request)
    {
        try {
            $admin = \Illuminate\Support\Facades\Auth::guard('admin')->user() ?? \Illuminate\Support\Facades\Auth::user();
            $count = 0;

            // Proses: update yang dibaca (misalnya dalam cache/session, bukan database)
            // $count = Notification::where('admin_id', $admin->id)->update(['read_at' => now()]);

            return response()->json([
                'success' => true,
                'type' => 'success',
                'title' => 'Selesai',
                'message' => "Semua $count pesan telah ditandai sebagai dibaca.",
                'updated_count' => $count
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'title' => 'Gagal',
                'message' => 'Tidak dapat menandai semua pesan. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * CONTOH 4: Delete Single Item
     * 
     * Feedback untuk aksi delete dengan konfirmasi
     */
    public function deleteItem(Request $request, $id)
    {
        try {
            // Validasi & proses delete
            // $item = Item::findOrFail($id);
            // $item->delete();

            return response()->json([
                'success' => true,
                'type' => 'success',
                'title' => 'Dihapus',
                'message' => 'Item telah berhasil dihapus dari sistem.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'title' => 'Gagal Dihapus',
                'message' => 'Tidak dapat menghapus item. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * CONTOH 5: Async Operation dengan Status
     * 
     * Feedback untuk operasi yang membutuhkan waktu
     */
    public function processExport(Request $request)
    {
        try {
            // Mulai proses export (bisa ke job queue)
            // ExportJob::dispatch(Auth::user());

            return response()->json([
                'success' => true,
                'type' => 'info',
                'title' => 'Sedang Diproses',
                'message' => 'File export Anda sedang disiapkan. Akan selesai dalam beberapa detik.',
                'job_id' => 'export_123'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'title' => 'Gagal',
                'message' => 'Tidak dapat memproses export. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * CONTOH 6: Form dengan Multiple Steps
     * 
     * Feedback step-by-step
     */
    public function saveFormStep(Request $request)
    {
        try {
            $step = $request->input('step', 1);

            // Proses sesuai step
            switch ($step) {
                case 1:
                    $request->validate(['email' => 'required|email']);
                    // Simpan step 1
                    break;
                case 2:
                    $request->validate(['password' => 'required|min:8']);
                    // Simpan step 2
                    break;
            }

            return response()->json([
                'success' => true,
                'type' => 'success',
                'title' => "Langkah $step Disimpan",
                'message' => "Data langkah $step telah tersimpan. Lanjut ke langkah berikutnya.",
                'next_step' => $step + 1
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'type' => 'warning',
                'title' => 'Validasi Gagal',
                'message' => 'Ada field yang belum benar. Silakan periksa kembali.',
                'errors' => $e->errors()
            ], 422);
        }
    }
}
