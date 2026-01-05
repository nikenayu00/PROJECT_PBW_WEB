

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid" style="max-width: 1400px; margin: 0 auto; padding-left: 40px;">
<h4 class="mb-4" style="font-size: 1.75rem; font-weight: 700;">Data Kategori</h4>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
<div class="alert alert-success" style="font-size: 1.05rem;"><?php echo e(session('success')); ?></div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<form method="POST" action="<?php echo e(request('edit') ? route('admin.kategori.update', request('edit')) : route('admin.kategori.store')); ?>" class="mb-4">
    <?php echo csrf_field(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('edit')): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="row g-3">
        <div class="col-md-6">
            <input type="text"
                   name="NAMA_KATEGORI"
                   class="form-control"
                   style="font-size: 1.05rem; padding: 12px 16px;"
                   placeholder="Nama Kategori"
                   value="<?php echo e(old('NAMA_KATEGORI', optional($kategoris->firstWhere('ID_KATEGORI', request('edit')))->NAMA_KATEGORI)); ?>"
                   required>
        </div>
        <div class="col-md-4">
            <input type="text"
                   name="KETERANGAN"
                   class="form-control"
                   style="font-size: 1.05rem; padding: 12px 16px;"
                   placeholder="Keterangan (opsional)"
                   value="<?php echo e(old('KETERANGAN', optional($kategoris->firstWhere('ID_KATEGORI', request('edit')))->KETERANGAN)); ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" style="font-size: 1.05rem; padding: 12px 16px;"><?php echo e(request('edit') ? 'Perbarui' : 'Tambah'); ?></button>
        </div>
    </div>
</form>

<table class="table table-bordered table-striped" style="font-size: 1.05rem;">
    <thead class="table-dark">
        <tr>
            <th width="5%" style="font-size: 1.1rem; padding: 14px;">No</th>
            <th style="font-size: 1.1rem; padding: 14px;">Nama Kategori</th>
            <th style="font-size: 1.1rem; padding: 14px;">Keterangan</th>
            <th width="18%" style="font-size: 1.1rem; padding: 14px;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td style="padding: 12px;"><?php echo e($loop->iteration); ?></td>
            <td style="padding: 12px;"><?php echo e($kategori->NAMA_KATEGORI); ?></td>
            <td style="padding: 12px;"><?php echo e($kategori->KETERANGAN); ?></td>
            <td style="padding: 12px;">
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('admin.kategori.index', ['edit' => $kategori->ID_KATEGORI])); ?>" class="btn btn-warning btn-sm" style="font-size: 0.95rem; padding: 6px 14px;">Edit</a>
                    <form method="POST"
                          action="<?php echo e(route('admin.kategori.destroy', $kategori)); ?>"
                          class="delete-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="button" class="btn btn-danger btn-sm" style="font-size: 0.95rem; padding: 6px 14px;" onclick="confirmDelete(event, 'kategori', '<?php echo e($kategori->NAMA_KATEGORI); ?>')">
                            Hapus
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="4" class="text-center" style="padding: 12px;">Data kategori belum tersedia</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/kategori/index.blade.php ENDPATH**/ ?>