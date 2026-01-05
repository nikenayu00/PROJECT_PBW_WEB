@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding-left: 40px;">
<h4 class="mb-4" style="font-size: 1.75rem; font-weight: 700;">Log Aktivitas</h4>
<table class="table table-bordered table-striped" style="font-size: 1.05rem;">
    <thead class="table-dark">
        <tr>
            <th style="font-size: 1.1rem; padding: 14px;">No</th>
            <th style="font-size: 1.1rem; padding: 14px;">Waktu</th>
            <th style="font-size: 1.1rem; padding: 14px;">Jenis Aktivitas</th>
            <th style="font-size: 1.1rem; padding: 14px;">Admin</th>
            <th style="font-size: 1.1rem; padding: 14px;">Barang &amp; Lokasi</th>
            <th style="font-size: 1.1rem; padding: 14px;">Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs as $log)
        <tr>
            <td style="padding: 12px;">{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
            <td style="padding: 12px; white-space: nowrap;">
                {{ $log->WAKTU_AKTIVITAS ? format_user_date($log->WAKTU_AKTIVITAS) . ' ' . $log->WAKTU_AKTIVITAS->format('H:i:s') : 'N/A' }}
            </td>
            <td style="padding: 12px;">
                <span class="badge" style="background-color: {{ $log->JENIS_AKTIVITAS === 'create' ? '#28a745' : ($log->JENIS_AKTIVITAS === 'update' ? '#ffc107' : ($log->JENIS_AKTIVITAS === 'delete' ? '#dc3545' : ($log->JENIS_AKTIVITAS === 'login' ? '#007bff' : ($log->JENIS_AKTIVITAS === 'logout' ? '#6c757d' : '#17a2b8')))) }}; padding: 8px 12px; font-size: 0.9rem; color: {{ in_array($log->JENIS_AKTIVITAS, ['update', 'delete']) ? '#000' : '#fff' }};">
                    {{ ucfirst(str_replace('_', ' ', $log->JENIS_AKTIVITAS)) }}
                </span>
            </td>
            <td style="padding: 12px;">
                <div style="font-weight: 700;">{{ $log->admin->NAMA_ADMIN ?? 'System' }}</div>
                <div style="color: #718096; font-size: 0.95rem;">{{ $log->admin->JABATAN ?? 'N/A' }}</div>
                @if($log->admin?->USERNAME)
                    <div style="color: #a0aec0; font-size: 0.9rem;">({{ $log->admin->USERNAME }})</div>
                @endif
            </td>
            <td style="padding: 12px;">
                @php
                    $barangNama = $log->barang?->NAMA_BARANG;
                    $kategoriNama = $log->barang?->kategori?->NAMA_KATEGORI;
                    $lokasiNama = $log->barang?->lokasi?->NAMA_LOKASI;
                    
                    // Jika barang sudah dihapus, cek KETERANGAN untuk ambil info
                    if (!$barangNama && $log->KETERANGAN) {
                        // Parse KETERANGAN: "Admin xxx (yyy) menambahkan barang Laptop | Kategori: xxx | Lokasi: yyy."
                        if (preg_match('/menambahkan barang (.+?)\s*\|\s*Kategori:\s*(.+?)\s*\|\s*Lokasi:\s*(.+?)\./', $log->KETERANGAN, $matches)) {
                            $barangNama = $matches[1];
                            $kategoriNama = $matches[2];
                            $lokasiNama = $matches[3];
                        } elseif (preg_match('/memperbarui data barang (.+?)\s*\|\s*Kategori:\s*(.+?)\s*\|\s*Lokasi:\s*(.+?)\./', $log->KETERANGAN, $matches)) {
                            $barangNama = $matches[1];
                            $kategoriNama = $matches[2];
                            $lokasiNama = $matches[3];
                        } elseif (preg_match('/menghapus barang (.+?)\s*\|\s*Kategori:\s*(.+?)\s*\|\s*Lokasi:\s*(.+?)\./', $log->KETERANGAN, $matches)) {
                            $barangNama = $matches[1];
                            $kategoriNama = $matches[2];
                            $lokasiNama = $matches[3];
                        }
                    }
                @endphp
                <div style="font-weight: 700;">{{ $barangNama ?? '(Sistem)' }}</div>
                <div style="color: #718096; font-size: 0.95rem;">
                    {{ $kategoriNama ? 'Kategori: ' . $kategoriNama : 'Kategori: -' }}
                    @if($lokasiNama)
                        · Lokasi: {{ $lokasiNama }}
                    @endif
                </div>
                <div style="color: #a0aec0; font-size: 0.9rem;">
                    @php
                        $meta = [];
                        if ($log->barang?->JENIS_INVENTARIS) $meta[] = $log->barang->JENIS_INVENTARIS;
                        if (!is_null($log->barang?->JUMLAH)) $meta[] = 'Jumlah: '.$log->barang->JUMLAH;
                        if ($log->barang?->KONDISI) $meta[] = 'Kondisi: '.$log->barang->KONDISI;
                    @endphp
                    {{ $meta ? implode(' · ', $meta) : '' }}
                </div>
            </td>
            <td style="padding: 12px; white-space: normal; max-width: 420px;">{{ $log->KETERANGAN ?? 'N/A' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center" style="padding: 12px;">Belum ada aktivitas tercatat</td>
        </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $logs->links() }}
</div>
</div>
@endsection
