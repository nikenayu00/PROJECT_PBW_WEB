@extends('layouts.admin')

@section('content')
<h4 class="mb-3">Data Barang Inventaris</h4>

{{-- Session alerts are handled by inline alert system in layout --}}

{{-- FORM INPUT BARANG --}}
<form method="POST" action="{{ $editing ? route('admin.barang.update', $editing->ID_BARANG) : route('admin.barang.store') }}" class="card mb-4">
    @csrf
    @if($editing)
        @method('PUT')
    @endif
    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Nama Barang</label>
                  <input type="text"
                      name="nama_barang"
                      class="form-control"
                      value="{{ old('nama_barang', $editing->NAMA_BARANG ?? '') }}"
                      required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->ID_KATEGORI }}" @selected(old('kategori_id', $editing->KATEGORI_ID ?? '') == $kategori->ID_KATEGORI)>
                            {{ $kategori->NAMA_KATEGORI }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Lokasi</label>
                <select name="lokasi_id" class="form-select" required>
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasis as $lokasi)
                        <option value="{{ $lokasi->ID_LOKASI }}" @selected(old('lokasi_id', $editing->LOKASI_ID ?? '') == $lokasi->ID_LOKASI)>
                            {{ $lokasi->NAMA_LOKASI }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Jumlah</label>
                <input type="number"
                       name="jumlah"
                       class="form-control"
                       min="0"
                       value="{{ old('jumlah', $editing->JUMLAH ?? 0) }}"
                       required>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Perolehan</label>
                <input type="date" name="tanggal_perolehan" class="form-control" value="{{ old('tanggal_perolehan', $editing && $editing->TANGGAL_PEROLEHAN ? \Carbon\Carbon::parse($editing->TANGGAL_PEROLEHAN)->format('Y-m-d') : '') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Jenis Inventaris</label>
                <input type="text" name="jenis_inventaris" class="form-control" value="{{ old('jenis_inventaris', $editing->JENIS_INVENTARIS ?? '') }}" placeholder="Contoh: Aset Tetap">
            </div>

            <div class="col-md-3">
                <label class="form-label">Harga Perolehan</label>
                <input type="number" name="harga_perolehan" class="form-control" min="0" value="{{ old('harga_perolehan', $editing->HARGA_PEROLEHAN ?? 0) }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Kondisi</label>
                <input type="text" name="kondisi" class="form-control" value="{{ old('kondisi', $editing->KONDISI ?? 'baik') }}" placeholder="Baik/Rusak">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Input</label>
                <input type="date" name="tanggal_input" class="form-control" value="{{ old('tanggal_input', $editing && $editing->TANGGAL_INPUT ? \Carbon\Carbon::parse($editing->TANGGAL_INPUT)->format('Y-m-d') : '') }}">
            </div>

        </div>

        <div class="mt-3">
            <button class="btn btn-success">{{ $editing ? 'Perbarui Barang' : 'Simpan Barang' }}</button>
            @if($editing)
                <a href="{{ route('admin.barang.index') }}" class="btn btn-secondary ms-2">Batal</a>
            @endif
        </div>
    </div>
</form>

{{-- TABEL BARANG --}}
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th width="5%">No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Jenis</th>
            <th>Harga</th>
            <th>Tgl Perolehan</th>
            <th width="14%">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($barangs as $barang)
        <tr>
            <td>{{ $loop->iteration }}</td>
                        <td>{{ $barang->NAMA_BARANG }}</td>
                        <td>{{ $barang->kategori->NAMA_KATEGORI ?? '-' }}</td>
                        <td>{{ $barang->lokasi->NAMA_LOKASI ?? '-' }}</td>
                        <td>{{ $barang->JUMLAH }}</td>
                        <td>{{ $barang->KONDISI }}</td>
                        <td>{{ $barang->JENIS_INVENTARIS }}</td>
                        <td>{{ number_format($barang->HARGA_PEROLEHAN ?? 0,0,',','.') }}</td>
                        <td>{{ $barang->TANGGAL_PEROLEHAN ? format_user_date($barang->TANGGAL_PEROLEHAN) : '' }}</td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.barang.index', ['edit' => $barang->ID_BARANG]) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{ $barang->ID_BARANG }}" data-nama="{{ $barang->NAMA_BARANG }}">
                        Hapus
                    </button>
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="text-center">Data barang belum tersedia</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection

{{-- DELETE CONFIRMATION MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus barang <strong id="deleteBarangName"></strong>?
                <br><small class="text-muted">Tindakan ini tidak dapat dibatalkan.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (e) {
            const button = e.relatedTarget;
            const barangId = button.dataset.id;
            const barangNama = button.dataset.nama;
            document.getElementById('deleteBarangName').textContent = barangNama;
            document.getElementById('deleteForm').action = '{{ route("admin.barang.destroy", ":id") }}'.replace(':id', barangId);
        });
    }

    // Cegah refresh/submit mendadak saat tekan Enter di input form
    const barangForm = document.querySelector('form.card');
    if (barangForm) {
        barangForm.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault();
            }
        });

        // Lindungi dari submit ganda
        barangForm.addEventListener('submit', () => {
            const submitBtn = barangForm.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Menyimpan...';
            }
        });
    }
</script>
