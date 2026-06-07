<?php $__env->startSection('title', 'Panel Admin'); ?>

<?php $__env->startSection('content'); ?>
<?php $rp = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>

<div class="mb-5">
    <h2 class="font-display text-xl font-bold">Panel Admin</h2>
    <p class="text-sm text-mute">Ringkasan & pengelolaan seluruh sistem.</p>
</div>


<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pengguna</p>
        <p class="amount mt-2 text-3xl font-bold"><?php echo e($totalUsers); ?></p>
        <p class="mt-1 text-xs text-mute"><?php echo e($totalAdmins); ?> di antaranya admin</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Transaksi</p>
        <p class="amount mt-2 text-3xl font-bold"><?php echo e($totalTrx); ?></p>
        <p class="mt-1 text-xs text-mute">seluruh pengguna</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Saldo Bersih Sistem</p>
        <p class="amount mt-2 text-3xl font-bold <?php echo e(($totalIncome - $totalExpense) >= 0 ? 'text-zinc-50' : 'text-rose-400'); ?>">
            <?php echo e($rp($totalIncome - $totalExpense)); ?>

        </p>
        <p class="mt-1 text-xs text-mute">pemasukan − pengeluaran semua user</p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pemasukan (semua user)</p>
        <p class="amount mt-2 text-2xl font-bold text-emerald-400"><?php echo e($rp($totalIncome)); ?></p>
    </div>
    <div class="card p-5">
        <p class="text-sm text-mute">Total Pengeluaran (semua user)</p>
        <p class="amount mt-2 text-2xl font-bold text-rose-400"><?php echo e($rp($totalExpense)); ?></p>
    </div>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-2">
    
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-line p-5">
            <h3 class="font-display font-semibold">Pengguna Terbaru</h3>
            <a href="<?php echo e(route('admin.users')); ?>" class="text-sm font-medium text-brand hover:underline">Kelola semua →</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $recentUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 border-b border-line/60 px-5 py-3.5 last:border-0">
                <div class="grid h-9 w-9 place-items-center rounded-full bg-surface-2 text-sm font-semibold text-brand">
                    <?php echo e(strtoupper(substr($u->name, 0, 1))); ?>

                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium"><?php echo e($u->name); ?></p>
                    <p class="truncate text-xs text-mute"><?php echo e($u->email); ?></p>
                </div>
                <?php if($u->is_admin): ?>
                    <span class="rounded-full bg-violet-500/15 px-2 py-0.5 text-xs text-violet-300">Admin</span>
                <?php endif; ?>
                <span class="text-xs text-mute"><?php echo e($u->transactions_count); ?> trx</span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-10 text-center text-sm text-mute">Belum ada pengguna.</div>
        <?php endif; ?>
    </div>

    
    <div class="card overflow-hidden">
        <div class="flex items-center justify-between border-b border-line p-5">
            <h3 class="font-display font-semibold">Transaksi Terbaru</h3>
            <a href="<?php echo e(route('admin.transactions')); ?>" class="text-sm font-medium text-brand hover:underline">Lihat semua →</a>
        </div>
        <?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 border-b border-line/60 px-5 py-3.5 last:border-0">
                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background: <?php echo e($trx->category->color); ?>"></span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium"><?php echo e($trx->title); ?></p>
                    <p class="truncate text-xs text-mute"><?php echo e($trx->user->name ?? '—'); ?> · <?php echo e($trx->transaction_date->translatedFormat('d M Y')); ?></p>
                </div>
                <span class="amount text-sm font-semibold <?php echo e($trx->category->type === 'income' ? 'text-emerald-400' : 'text-rose-400'); ?>">
                    <?php echo e($trx->category->type === 'income' ? '+' : '−'); ?><?php echo e($rp($trx->amount)); ?>

                </span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="py-10 text-center text-sm text-mute">Belum ada transaksi.</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\anaza\Downloads\fintrack-laravel\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>