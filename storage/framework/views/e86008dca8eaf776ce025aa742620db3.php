

<?php $__env->startSection('content'); ?>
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="padding: 12px;"><?php echo e(($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration); ?></td>
            <td style="padding: 12px; white-space: nowrap;">
                <?php echo e($log->WAKTU_AKTIVITAS ? format_user_date($log->WAKTU_AKTIVITAS) . ' ' . $log->WAKTU_AKTIVITAS->format('H:i:s') : 'N/A'); ?>

            </td>
            <td style="padding: 12px;">
                <span class="badge" style="background-color: <?php echo e($log->JENIS_AKTIVITAS === 'create' ? '#28a745' : ($log->JENIS_AKTIVITAS === 'update' ? '#ffc107' : ($log->JENIS_AKTIVITAS === 'delete' ? '#dc3545' : ($log->JENIS_AKTIVITAS === 'login' ? '#007bff' : ($log->JENIS_AKTIVITAS === 'logout' ? '#6c757d' : '#17a2b8'))))); ?>; padding: 8px 12px; font-size: 0.9rem; color: <?php echo e(in_array($log->JENIS_AKTIVITAS, ['update', 'delete']) ? '#000' : '#fff'); ?>;">
                    <?php echo e(ucfirst(str_replace('_', ' ', $log->JENIS_AKTIVITAS))); ?>

                </span>
            </td>
            <td style="padding: 12px;">
                <div style="font-weight: 700;"><?php echo e($log->admin->NAMA_ADMIN ?? 'System'); ?></div>
                <div style="color: #718096; font-size: 0.95rem;"><?php echo e($log->admin->JABATAN ?? 'N/A'); ?></div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($log->admin?->USERNAME): ?>
                    <div style="color: #a0aec0; font-size: 0.9rem;">(<?php echo e($log->admin->USERNAME); ?>)</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </td>
            <td style="padding: 12px;">
                <?php
                    $barangNama = $log->barang?->NAMA_BARANG;
                    $kategoriNama = $log->barang?->kategori?->NAMA_KATEGORI;
                    $lokasiNama = $log->barang?->lokasi?->NAMA_LOKASI;
                    
                    // Jika barang ada, ambil dari relasi; jika tidak, parse dari KETERANGAN
                    if (!$barangNama && $log->KETERANGAN) {
                        // Format baru: "Admin xxx (yyy) menambahkan barang Laptop | Kategori: Elektronik | Lokasi: Ruang IT."
                        if (preg_match('/(menambahkan barang|memperbarui data barang|menghapus barang)\s+(.+?)\s*\|\s*Kategori:\s*(.+?)\s*\|\s*Lokasi:\s*(.+?)\./', $log->KETERANGAN, $matches)) {
                            $barangNama = trim($matches[2]);
                            $kategoriNama = trim($matches[3]);
                            $lokasiNama = trim($matches[4]);
                        }
                    }
                    
                    // Fallback: cek jika masih ada spasi atau masalah parsing, bersihkan
                    if ($barangNama) $barangNama = trim($barangNama);
                    if ($kategoriNama) $kategoriNama = trim($kategoriNama);
                    if ($lokasiNama) $lokasiNama = trim($lokasiNama);
                ?>
                <div style="font-weight: 700;"><?php echo e($barangNama ?? '(Sistem)'); ?></div>
                <div style="color: #718096; font-size: 0.95rem;">
                    <?php echo e($kategoriNama ? 'Kategori: ' . $kategoriNama : 'Kategori: -'); ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lokasiNama): ?>
                        · Lokasi: <?php echo e($lokasiNama); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div style="color: #a0aec0; font-size: 0.9rem;">
                    <?php
                        $meta = [];
                        if ($log->barang?->JENIS_INVENTARIS) $meta[] = $log->barang->JENIS_INVENTARIS;
                        if (!is_null($log->barang?->JUMLAH)) $meta[] = 'Jumlah: '.$log->barang->JUMLAH;
                        if ($log->barang?->KONDISI) $meta[] = 'Kondisi: '.$log->barang->KONDISI;
                    ?>
                    <?php echo e($meta ? implode(' · ', $meta) : ''); ?>

                </div>
            </td>
            <td style="padding: 12px; white-space: normal; max-width: 420px;"><?php echo e($log->KETERANGAN ?? 'N/A'); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="6" class="text-center" style="padding: 12px;">Belum ada aktivitas tercatat</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </tbody>
</table>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    <?php echo e($logs->links()); ?>

</div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/log_aktivitas/index.blade.php ENDPATH**/ ?>