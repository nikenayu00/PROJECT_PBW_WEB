

<?php $__env->startSection('content'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<h4 class="mb-3">Data Admin</h4>

<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
<div class="alert alert-success"><?php echo e(session('success')); ?></div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<?php
$editingAdmin = null;
if (request('edit')) {
    $editingAdmin = $admins->firstWhere('ID_ADMIN', request('edit'));
}
?>

<form method="POST" action="<?php echo e(request('edit') ? route('admin.admins.update', request('edit')) : route('admin.admins.store')); ?>" class="card mb-4" autocomplete="off">
    <?php echo csrf_field(); ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('edit')): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kode Admin</label>
                <input type="text" name="KODE_ADMIN" class="form-control <?php $__errorArgs = ['KODE_ADMIN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('KODE_ADMIN', request('edit') ? ($editingAdmin->KODE_ADMIN ?? '') : '')); ?>" required autocomplete="off">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['KODE_ADMIN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Username</label>
                <input type="text" name="USERNAME" class="form-control <?php $__errorArgs = ['USERNAME'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('USERNAME', request('edit') ? ($editingAdmin->USERNAME ?? '') : '')); ?>" required autocomplete="off">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['USERNAME'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Password</label>
                <input type="password" name="PASSWORD" class="form-control <?php $__errorArgs = ['PASSWORD'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" <?php if(!request('edit')): ?> required <?php endif; ?> placeholder="<?php echo e(request('edit') ? 'Kosongkan jika tidak diubah' : ''); ?>" autocomplete="new-password">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['PASSWORD'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Nama Admin</label>
                <input type="text" name="NAMA_ADMIN" class="form-control <?php $__errorArgs = ['NAMA_ADMIN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('NAMA_ADMIN', request('edit') ? ($editingAdmin->NAMA_ADMIN ?? '') : '')); ?>" required autocomplete="off">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['NAMA_ADMIN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jabatan</label>
                <input type="text" name="JABATAN" class="form-control <?php $__errorArgs = ['JABATAN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('JABATAN', request('edit') ? ($editingAdmin->JABATAN ?? '') : '')); ?>" required autocomplete="off">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['JABATAN'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
        <div class="mt-3">
            <button class="btn btn-primary"><?php echo e(request('edit') ? 'Perbarui Admin' : 'Tambah Admin'); ?></button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('edit')): ?>
                <a href="<?php echo e(route('admin.admins.index')); ?>" class="btn btn-secondary ms-2">Batal</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $admins; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr>
            <td><?php echo e($loop->iteration); ?></td>
            <td><?php echo e($admin->KODE_ADMIN); ?></td>
            <td><?php echo e($admin->USERNAME); ?></td>
            <td><?php echo e($admin->NAMA_ADMIN); ?></td>
            <td><?php echo e($admin->JABATAN); ?></td>
            <td>
                <div class="d-flex gap-1">
                    <a href="<?php echo e(route('admin.admins.index', ['edit' => $admin->ID_ADMIN])); ?>" class="btn btn-warning btn-sm">Edit</a>
                    <form method="POST" action="<?php echo e(route('admin.admins.destroy', $admin)); ?>" class="delete-form">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(event, 'admin', '<?php echo e($admin->NAMA_ADMIN); ?>')">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="6" class="text-center">Data admin belum tersedia</td>
        </tr>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Sistem_Informasi_Inventaris_Barang_Kantor_C050424015\si-inventaris\resources\views/admin/index.blade.php ENDPATH**/ ?>