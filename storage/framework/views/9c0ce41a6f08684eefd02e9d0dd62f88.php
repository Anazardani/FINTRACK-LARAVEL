<?php $__env->startSection('title', 'Semua Transaksi'); ?>

<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>

<div class="mb-5">
    <h2 class="font-display text-xl font-bold">Semua Transaksi</h2>
    <p class="text-sm text-mute">Transaksi dari seluruh pengguna sistem.</p>
</div>


<form method="GET" class="card mb-5 grid gap-3 p-4 sm:grid-cols-3">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="input" placeholder="Cari judul…">
    <select name="type" class="input">
        <option value="">Semua tipe</option>
        <option value="income"  <?php if(request('type') === 'income'): echo 'selected'; endif; ?>>Pemasukan</option>
        <option value="expense" <?php if(request('type') === 'expense'): echo 'selected'; endif; ?>>Pengeluaran</option>
    </select>
    <div class="flex gap-2">
        <button class="btn-primary flex-1">Filter</button>
        <a href="<?php echo e(route('admin.transactions')); ?>" class="btn-ghost">Reset</a>
    </div>
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="border-b border-line text-left text-xs uppercase tracking-wide text-mute">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Pemilik</th>
                    <th class="px-5 py-3.5 font-medium">Judul</th>
                    <th class="px-5 py-3.5 font-medium">Kategori</th>
                    <th class="px-5 py-3.5 font-medium">Tanggal</th>
                    <th class="px-5 py-3.5 text-right font-medium">Jumlah</th>
                    <th class="px-5 py-3.5 text-right font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-b border-line/50 transition hover:bg-surface-2/50">
                        <td class="px-5 py-3.5">
                            <p class="font-medium"><?php echo e($trx->user->name ?? '—'); ?></p>
                            <p class="truncate text-xs text-mute"><?php echo e($trx->user->email ?? ''); ?></p>
                        </td>
                        <td class="px-5 py-3.5"><?php echo e($trx->title); ?></td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-line px-2.5 py-1 text-xs">
                                <span class="h-2 w-2 rounded-full" style="background: <?php echo e($trx->category->color); ?>"></span>
                                <?php echo e($trx->category->name); ?>

                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-mute"><?php echo e($trx->transaction_date->translatedFormat('d M Y')); ?></td>
                        <td class="amount px-5 py-3.5 text-right font-semibold <?php echo e($trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400'); ?>">
                            <?php echo e($trx->category->type === 'income' ? '+' : '−'); ?><?php echo e($rp($trx->amount)); ?>

                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex justify-end">
                                <form method="POST" action="<?php echo e(route('admin.transactions.destroy', $trx->id)); ?>"
                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" title="Hapus"
                                        class="grid h-8 w-8 place-items-center rounded-lg text-mute hover:bg-surface-2 hover:text-rose-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-7 0v12a1 1 0 001 1h6a1 1 0 001-1V7"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="6" class="px-5 py-12 text-center text-mute">Tidak ada transaksi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($transactions->hasPages()): ?>
        <div class="border-t border-line px-5 py-4"><?php echo e($transactions->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/admin/transactions.blade.php ENDPATH**/ ?>