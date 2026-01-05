@extends('layouts.admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<h4 class="mb-3">Data Admin</h4>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<?php
$editingAdmin = null;
if (request('edit')) {
    $editingAdmin = $admins->firstWhere('ID_ADMIN', request('edit'));
}
?>

<form method="POST" action="{{ request('edit') ? route('admin.admins.update', request('edit')) : route('admin.admins.store') }}" class="card mb-4" autocomplete="off">
    @csrf
    @if(request('edit'))
        @method('PUT')
    @endif
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Admin</label>
                <input type="text" name="KODE_ADMIN" class="form-control @error('KODE_ADMIN') is-invalid @enderror" value="{{ old('KODE_ADMIN', request('edit') ? ($editingAdmin->KODE_ADMIN ?? '') : '') }}" required autocomplete="off">
                @error('KODE_ADMIN')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Username</label>
                <input type="text" name="USERNAME" class="form-control @error('USERNAME') is-invalid @enderror" value="{{ old('USERNAME', request('edit') ? ($editingAdmin->USERNAME ?? '') : '') }}" required autocomplete="off">
                @error('USERNAME')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Password</label>
                <input type="password" name="PASSWORD" class="form-control @error('PASSWORD') is-invalid @enderror" @if(!request('edit')) required @endif placeholder="{{ request('edit') ? 'Kosongkan jika tidak diubah' : '' }}" autocomplete="new-password">
                @error('PASSWORD')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Nama Admin</label>
                <input type="text" name="NAMA_ADMIN" class="form-control @error('NAMA_ADMIN') is-invalid @enderror" value="{{ old('NAMA_ADMIN', request('edit') ? ($editingAdmin->NAMA_ADMIN ?? '') : '') }}" required autocomplete="off">
                @error('NAMA_ADMIN')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="JABATAN" class="form-control @error('JABATAN') is-invalid @enderror" value="{{ old('JABATAN', request('edit') ? ($editingAdmin->JABATAN ?? '') : '') }}" required autocomplete="off">
                @error('JABATAN')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary">{{ request('edit') ? 'Perbarui Admin' : 'Tambah Admin' }}</button>
            @if(request('edit'))
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary ms-2">Batal</a>
            @endif
        </div>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Username</th>
            <th>Nama Admin</th>
            <th>Jabatan</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($admins as $admin)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $admin->KODE_ADMIN }}</td>
            <td>{{ $admin->USERNAME }}</td>
            <td>{{ $admin->NAMA_ADMIN }}</td>
            <td>{{ $admin->JABATAN }}</td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.admins.index', ['edit' => $admin->ID_ADMIN]) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(event, 'admin', '{{ $admin->NAMA_ADMIN }}')">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Data admin belum tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>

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
