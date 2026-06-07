<?php $__env->startSection('title', 'Kelola Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <div>
        <h2 class="font-display text-xl font-bold">Kelola Pengguna</h2>
        <p class="text-sm text-mute">Atur peran admin dan hapus akun beserta datanya.</p>
    </div>
    <form method="GET" class="flex gap-2">
        <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="input !w-56" placeholder="Cari nama / email…">
        <button class="btn-primary">Cari</button>
    </form>
</div>

<?php $__errorArgs = ['admin'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
    <div class="mb-5 rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300"><?php echo e($message); ?></div>
<?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Pengguna</th>
                    <th class="px-5 py-3.5 font-medium">Peran</th>
                    <th class="px-5 py-3.5 text-center font-medium">Transaksi</th>
                    <th class="px-5 py-3.5 text-center font-medium">Kategori</th>
                    <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-line/50 transition hover:bg-surface-2/50">
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="grid h-9 w-9 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-brand">
                                    <?php echo e(strtoupper(substr($u->name, 0, 1))); ?>

                                </div>
                                <div class="min-w-0">
                                    <p class="truncate font-medium">
                                        <?php echo e($u->name); ?>

                                        <?php if($u->id === auth()->id()): ?>
                                            <span class="text-xs text-mute">(Anda)</span>
                                        <?php endif; ?>
                                    </p>
                                    <p class="truncate text-xs text-mute"><?php echo e($u->email); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <?php if($u->is_admin): ?>
                                <span class="rounded-full bg-violet-500/15 px-2.5 py-1 text-xs text-violet-300">Admin</span>
                            <?php else: ?>
                                <span class="rounded-full bg-surface-2 px-2.5 py-1 text-xs text-mute">User</span>
                            <?php endif; ?>
                        </td>
                        <td class="amount px-5 py-3.5 text-center text-mute"><?php echo e($u->transactions_count); ?></td>
                        <td class="amount px-5 py-3.5 text-center text-mute"><?php echo e($u->categories_count); ?></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <?php if($u->id !== auth()->id()): ?>
                                    
                                    <form method="POST" action="<?php echo e(route('admin.users.toggle', $u->id)); ?>">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">
                                            <?php echo e($u->is_admin ? 'Cabut Admin' : 'Jadikan Admin'); ?>

                                        </button>
                                    </form>
                                    
                                    <form method="POST" action="<?php echo e(route('admin.users.destroy', $u->id)); ?>"
                                          onsubmit="return confirm('Hapus pengguna ini beserta SEMUA datanya? Tindakan ini permanen.')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" title="Hapus pengguna"
                                            class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-xs text-mute">—</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="px-5 py-12 text-center text-mute">Tidak ada pengguna.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($users->hasPages()): ?>
        <div class="border-t border-line px-5 py-4"><?php echo e($users->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/admin/users.blade.php ENDPATH**/ ?>