@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-5">
    <h2 class="mb-4">Contoh Action Feedback UI</h2>

    <!-- 
    ============================================
    CONTOH 1: Form Submit AJAX (tanpa reload)
    ============================================
    -->
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Contoh 1: Form dengan AJAX (Tanpa Reload)</h6>
                </div>
                <div class="card-body">
                    <form id="ajaxForm" class="needs-validation">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="Masukkan nama" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="email@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" 
                                      placeholder="Masukkan deskripsi" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Tanpa Reload
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Hasil Toast akan muncul di atas</h6>
                </div>
                <div class="card-body">
                    <h6>Cara Kerja:</h6>
                    <ol class="small">
                        <li>Form disubmit via AJAX</li>
                        <li>Server memproses & return JSON</li>
                        <li>Toast muncul (success/error)</li>
                        <li>Halaman TIDAK reload</li>
                        <li>Toast hilang otomatis 3-5 detik</li>
                    </ol>
                    <hr>
                    <h6>Tipe Response:</h6>
                    <pre class="bg-white p-2 rounded small"><code>{
  "success": true,
  "type": "success",
  "title": "Berhasil",
  "message": "Data disimpan..."
}</code></pre>
                </div>
            </div>
        </div>
    </div>

    <!-- 
    ============================================
    CONTOH 2: Bulk Action (Tandai Semua)
    ============================================
    -->
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">Contoh 2: Bulk Action (Tandai Semua Dibaca)</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Simulasi aksi "tandai semua pesan sebagai dibaca"</p>
                    
                    <div class="list-group mb-3">
                        <div class="list-group-item">
                            <div class="d-flex w-100">
                                <span class="badge bg-primary me-2">Baru</span>
                                <h6 class="mb-0">Pesan 1: Update barang ditambahkan</h6>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex w-100">
                                <span class="badge bg-primary me-2">Baru</span>
                                <h6 class="mb-0">Pesan 2: Admin baru terdaftar</h6>
                            </div>
                        </div>
                        <div class="list-group-item">
                            <div class="d-flex w-100">
                                <span class="badge bg-primary me-2">Baru</span>
                                <h6 class="mb-0">Pesan 3: Laporan sistem siap</h6>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-success" id="markAllBtn">
                        <i class="fas fa-check-double me-2"></i>Tandai Semua Dibaca
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Penjelasan</h6>
                </div>
                <div class="card-body">
                    <h6>Kode JavaScript:</h6>
                    <pre class="bg-white p-2 rounded small"><code>document.getElementById('markAllBtn')
  .addEventListener('click', async () => {
    const res = await fetch(
      '/admin/notifications/mark-all',
      { method: 'POST' }
    );
    const data = await res.json();
    showToast({
      type: data.type,
      title: data.title,
      message: data.message
    });
  });</code></pre>
                </div>
            </div>
        </div>
    </div>

    <!-- 
    ============================================
    CONTOH 3: Delete dengan Konfirmasi
    ============================================
    -->
    <div class="row mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h6 class="mb-0">Contoh 3: Delete dengan Konfirmasi</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Klik tombol delete untuk simulasi</p>
                    
                    <div class="list-group mb-3">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Barang: Laptop Dell XPS</h6>
                                <small class="text-muted">Kode: BRG-001</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="1">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Barang: Monitor LG 27"</h6>
                                <small class="text-muted">Kode: BRG-002</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Flow Delete</h6>
                </div>
                <div class="card-body">
                    <h6>Alur:</h6>
                    <ol class="small">
                        <li>User klik tombol delete</li>
                        <li>Konfirmasi browser (confirm)</li>
                        <li>Send DELETE request ke server</li>
                        <li>Server delete & return JSON</li>
                        <li>Toast muncul (success/error)</li>
                        <li>Item dihapus dari list</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- 
    ============================================
    CONTOH 4: Inline Toast dengan Different Types
    ============================================
    -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">Contoh 4: Berbagai Tipe Toast (untuk testing)</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Klik salah satu tombol di bawah untuk melihat berbagai tipe toast:</p>
                    
                    <div class="btn-group gap-2" role="group">
                        <button type="button" class="btn btn-success" onclick="testToast('success')">
                            <i class="fas fa-check-circle me-1"></i>Success
                        </button>
                        <button type="button" class="btn btn-danger" onclick="testToast('error')">
                            <i class="fas fa-exclamation-circle me-1"></i>Error
                        </button>
                        <button type="button" class="btn btn-warning" onclick="testToast('warning')">
                            <i class="fas fa-exclamation-triangle me-1"></i>Warning
                        </button>
                        <button type="button" class="btn btn-info" onclick="testToast('info')">
                            <i class="fas fa-info-circle me-1"></i>Info
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 
    ============================================
    CONTOH 5: Flash Message dari Session
    ============================================
    -->
    @if(session('toast'))
    <div class="alert alert-info border-0 mb-4">
        <strong>ℹ️ Info:</strong> Pesan di bawah ini datang dari session flash (jika Anda melakukan redirect dari controller)
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast({
                type: '{{ session('toast.type', 'info') }}',
                title: '{{ session('toast.title', 'Info') }}',
                message: '{{ session('toast.message', '') }}',
                duration: 4000
            });
        });
    </script>
    @endif

</div>

<script>
// ============================================
// CONTOH 1: Form AJAX Submit
// ============================================
document.getElementById('ajaxForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(this);

    try {
        // Simulasi proses ke server
        const response = await fetch('/api/action-feedback/save', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        // Cek apakah response JSON
        let data = {};
        const contentType = response.headers.get('content-type');
        if (contentType?.includes('application/json')) {
            data = await response.json();
        }

        // Tampilkan toast (success atau error)
        if (response.ok) {
            showToast({
                type: data.type || 'success',
                title: data.title || 'Berhasil',
                message: data.message || 'Data telah disimpan',
                duration: 3200
            });

            // Reset form
            document.getElementById('ajaxForm').reset();

            // Optional: update UI
            console.log('Data saved:', data.data);

        } else {
            showToast({
                type: data.type || 'error',
                title: data.title || 'Gagal',
                message: data.message || 'Terjadi kesalahan saat menyimpan',
                duration: 4000
            });

            // Tampilkan errors jika ada
            if (data.errors) {
                console.error('Validation errors:', data.errors);
            }
        }
    } catch (error) {
        showToast({
            type: 'error',
            title: 'Network Error',
            message: 'Gagal menghubungi server: ' + error.message,
            duration: 4000
        });
        console.error('Fetch error:', error);
    }
});

// ============================================
// CONTOH 2: Mark All Notifications
// ============================================
document.getElementById('markAllBtn')?.addEventListener('click', async () => {
    try {
        const response = await fetch('/admin/notifications/mark-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            showToast({
                type: data.type,
                title: data.title,
                message: data.message,
                duration: 3200
            });

            // Update badge count
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                badge.textContent = '0';
                badge.style.display = 'none';
            }

        } else {
            showToast({
                type: 'error',
                title: 'Gagal',
                message: data.message,
                duration: 4000
            });
        }
    } catch (error) {
        showToast({
            type: 'error',
            title: 'Error',
            message: 'Gagal memproses permintaan: ' + error.message,
            duration: 4000
        });
    }
});

// ============================================
// CONTOH 3: Delete Item
// ============================================
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', async function() {
        const id = this.dataset.id;

        // Konfirmasi
        if (!confirm('Yakin hapus item ini?')) return;

        try {
            const response = await fetch(`/admin/items/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (response.ok) {
                showToast({
                    type: 'success',
                    title: 'Dihapus',
                    message: data.message || 'Item berhasil dihapus',
                    duration: 3200
                });

                // Hapus item dari list
                this.closest('.list-group-item').remove();

            } else {
                showToast({
                    type: 'error',
                    title: 'Gagal',
                    message: data.message || 'Tidak dapat menghapus item',
                    duration: 4000
                });
            }
        } catch (error) {
            showToast({
                type: 'error',
                title: 'Error',
                message: 'Gagal menghapus: ' + error.message,
                duration: 4000
            });
        }
    });
});

// ============================================
// CONTOH 4: Test Toast Types
// ============================================
function testToast(type) {
    const messages = {
        success: {
            title: 'Berhasil!',
            message: 'Operasi berhasil diselesaikan dengan sempurna.'
        },
        error: {
            title: 'Terjadi Kesalahan',
            message: 'Maaf, tidak dapat memproses permintaan Anda. Silakan coba lagi.'
        },
        warning: {
            title: 'Perhatian',
            message: 'Data ini akan dihapus dan tidak dapat dipulihkan kembali.'
        },
        info: {
            title: 'Informasi',
            message: 'Halaman sedang dimuat. Mohon tunggu sebentar.'
        }
    };

    const msg = messages[type] || messages.info;
    showToast({
        type: type,
        title: msg.title,
        message: msg.message,
        duration: 3500
    });
}
</script>

@endsection
