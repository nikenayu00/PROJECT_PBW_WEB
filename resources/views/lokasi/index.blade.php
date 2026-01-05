@extends('layouts.admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding-left: 40px;">
<h4 class="mb-4" style="font-size: 1.75rem; font-weight: 700;">Data Lokasi</h4>

@if(session('success'))
<div class="alert alert-success" style="font-size: 1.05rem;">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ request('edit') ? route('admin.lokasi.update', request('edit')) : route('admin.lokasi.store') }}" class="mb-4">
    @csrf
    @if(request('edit'))
        @method('PUT')
    @endif
    <div class="row g-3">
        <div class="col-md-6">
            <input type="text"
                   name="NAMA_LOKASI"
                   class="form-control"
                   style="font-size: 1.05rem; padding: 12px 16px;"
                   placeholder="Nama Lokasi"
                   value="{{ old('NAMA_LOKASI', optional($lokasis->firstWhere('ID_LOKASI', request('edit')))->NAMA_LOKASI) }}"
                   required>
        </div>
        <div class="col-md-4">
            <input type="text"
                   name="KETERANGAN"
                   class="form-control"
                   style="font-size: 1.05rem; padding: 12px 16px;"
                   placeholder="Keterangan (opsional)"
                   value="{{ old('KETERANGAN', optional($lokasis->firstWhere('ID_LOKASI', request('edit')))->KETERANGAN) }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" style="font-size: 1.05rem; padding: 12px 16px;">{{ request('edit') ? 'Perbarui' : 'Tambah' }}</button>
        </div>
    </div>
</form>

<table class="table table-bordered table-striped" style="font-size: 1.05rem;">
    <thead class="table-dark">
        <tr>
            <th width="5%" style="font-size: 1.1rem; padding: 14px;">No</th>
            <th style="font-size: 1.1rem; padding: 14px;">Nama Lokasi</th>
            <th style="font-size: 1.1rem; padding: 14px;">Keterangan</th>
            <th width="18%" style="font-size: 1.1rem; padding: 14px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($lokasis as $lokasi)
        <tr>
            <td style="padding: 12px;">{{ $loop->iteration }}</td>
            <td style="padding: 12px;">{{ $lokasi->NAMA_LOKASI }}</td>
            <td style="padding: 12px;">{{ $lokasi->KETERANGAN }}</td>
            <td style="padding: 12px;">
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.lokasi.index', ['edit' => $lokasi->ID_LOKASI]) }}" class="btn btn-warning btn-sm" style="font-size: 0.95rem; padding: 6px 14px;">Edit</a>
                    <form method="POST"
                          action="{{ route('admin.lokasi.destroy', $lokasi) }}"
                          class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" style="font-size: 0.95rem; padding: 6px 14px;" onclick="confirmDelete(event, 'lokasi', '{{ $lokasi->NAMA_LOKASI }}')">
                            Hapus
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center" style="padding: 12px;">Data lokasi belum tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<script>
function confirmDelete(event, type, name) {
    event.preventDefault();
    
    const titleMap = {
        'kategori': 'Hapus Kategori?',
        'lokasi': 'Hapus Lokasi?',
        'barang': 'Hapus Barang?',
        'admin': 'Hapus Admin?'
    };
    
    const messageMap = {
        'kategori': `Anda akan menghapus kategori "<strong>${name}</strong>". Tindakan ini tidak dapat dibatalkan.`,
        'lokasi': `Anda akan menghapus lokasi "<strong>${name}</strong>". Tindakan ini tidak dapat dibatalkan.`,
        'barang': `Anda akan menghapus barang "<strong>${name}</strong>". Tindakan ini tidak dapat dibatalkan.`,
        'admin': `Anda akan menghapus admin "<strong>${name}</strong>". Tindakan ini tidak dapat dibatalkan.`
    };
    
    Swal.fire({
        title: titleMap[type] || 'Konfirmasi Hapus',
        html: messageMap[type] || `Anda akan menghapus "<strong>${name}</strong>". Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: (modal) => {
            const confirmBtn = modal.querySelector('.swal2-confirm');
            confirmBtn.style.borderRadius = '8px';
            confirmBtn.style.padding = '10px 24px';
            confirmBtn.style.fontSize = '1rem';
            confirmBtn.style.fontWeight = '600';
            
            const cancelBtn = modal.querySelector('.swal2-cancel');
            cancelBtn.style.borderRadius = '8px';
            cancelBtn.style.padding = '10px 24px';
            cancelBtn.style.fontSize = '1rem';
            cancelBtn.style.fontWeight = '600';
        }
    }).then((result) => {
        if (result.isConfirmed) {
            event.target.closest('form').submit();
        }
    });
}
</script>
@endsection
